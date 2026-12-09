<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SavingsApplication;
use App\Models\SavingsFormField;
use App\Models\SavingsFormSection;
use App\Models\SiteContent;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SavingsApplicationController extends Controller
{
    private function setting(): ?SiteContent
    {
        return SiteContent::where('key', 'savings_form')->first();
    }

    private function enabled(): bool
    {
        $row = $this->setting();

        return ! $row || $row->is_active;
    }

    /** Active sections that still have at least one active field. */
    private function form(): array
    {
        $fields = SavingsFormField::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('section_key');
        $sections = SavingsFormSection::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            ->filter(fn ($s) => $fields->has($s->key))->values();

        return [$sections, $fields];
    }

    /** A section with a show_if rule ("key" or "key=A|B") only applies when it is met. */
    private function applies(SavingsFormSection $section, array $input): bool
    {
        if (! $section->show_if) {
            return true;
        }
        [$key, $values] = array_pad(explode('=', $section->show_if, 2), 2, null);
        $value = data_get($input, 'f.'.$key);
        if ($values === null) {
            return ! empty($value);
        }

        return in_array((string) $value, explode('|', $values), true);
    }

    public function create()
    {
        [$sections, $fields] = $this->form();

        return view('site.savings.apply', [
            'sections' => $sections,
            'fields' => $fields,
            'enabled' => $this->enabled(),
            'setting' => $this->setting(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($this->enabled(), 404);
        [$sections, $fields] = $this->form();
        $all = $sections->filter(fn ($s) => $this->applies($s, $request->all()))
            ->flatMap(fn ($s) => $fields[$s->key]);

        $rules = ['website' => ['nullable', 'max:0']];
        $attributes = [];
        foreach ($all as $f) {
            $k = 'f.'.$f->key;
            $attributes[$k] = $f->label_en;
            $req = $f->is_required ? 'required' : 'nullable';
            $opts = array_keys($f->optionsList());
            switch ($f->type) {
                case 'file':
                    $rules[$k] = [$req, 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'];
                    break;
                case 'check':
                    $rules[$k] = [$f->is_required ? 'accepted' : 'nullable'];
                    break;
                case 'checks':
                    $rules[$k] = [$req, 'array'];
                    $rules[$k.'.*'] = ['string', Rule::in($opts)];
                    break;
                case 'select':
                case 'radio':
                    $rules[$k] = [$req, 'string', Rule::in($opts)];
                    break;
                case 'textarea':
                    $rules[$k] = [$req, 'string', 'max:2000'];
                    break;
                case 'tel':
                    $rules[$k] = [$req, 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'];
                    break;
                case 'number':
                    $rules[$k] = [$req, 'numeric', 'min:0', 'max:1000000000'];
                    break;
                default:
                    $rules[$k] = [$req, 'string', 'max:255'];
            }
        }
        $ne = app()->getLocale() === 'ne';
        $mNp = $ne ? "\u{0915}\u{0943}\u{092A}\u{092F}\u{093E} \u{0928}\u{0947}\u{092A}\u{093E}\u{0932}\u{0940}\u{092E}\u{093E} (\u{0926}\u{0947}\u{0935}\u{0928}\u{093E}\u{0917}\u{0930}\u{0940}) \u{092E}\u{093E}\u{0924}\u{094D}\u{0930} \u{0932}\u{0947}\u{0916}\u{094D}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}\u{0964}" : 'Please type in Nepali (Devanagari) only.';
        $mEn = $ne ? "\u{0915}\u{0943}\u{092A}\u{092F}\u{093E} \u{0905}\u{0902}\u{0917}\u{094D}\u{0930}\u{0947}\u{091C}\u{0940}\u{092E}\u{093E} \u{092E}\u{093E}\u{0924}\u{094D}\u{0930} \u{0932}\u{0947}\u{0916}\u{094D}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}\u{0964}" : 'Please type in English letters only.';
        $digits = [];
        foreach (range(0, 9) as $i) { $digits[mb_chr(0x966 + $i)] = (string) $i; }
        $dateRule = function ($a, $val, $fail) use ($digits) {
            $d = strtr((string) $val, $digits);
            if (! preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/', $d, $m) || $m[1] < 1900 || $m[1] > 2200 || $m[2] < 1 || $m[2] > 12 || $m[3] < 1 || $m[3] > 32) {
                $fail('Enter a valid B.S. date, for example 2050/01/15.');
            }
        };
        $add = function ($key, $rule) use (&$rules) { if (isset($rules['f.'.$key])) { $rules['f.'.$key][] = $rule; } };
        $add('name_np', 'regex:/^[\x{0900}-\x{097F}\x{200C}\x{200D}\s.,()\-\/]+$/u');
        $add('name_en', 'regex:/^[A-Za-z\s.\'\-]+$/');
        $add('mobile', 'regex:/^(?:\+?977-?)?9[78]\d{8}$/');
        $add('app_date', $dateRule);
        $add('dob', $dateRule);
        $add('citizenship_no', 'regex:/^[0-9\x{0900}-\x{097F}\-\/\s]+$/u');
        $add('minor_age', 'regex:/^[0-9\x{0966}-\x{096F}\-\/]{1,10}$/u');
        $add('nominee_age', 'regex:/^[0-9\x{0966}-\x{096F}\-\/]{1,10}$/u');
        $messages = [
            'f.name_np.regex' => $mNp,
            'f.name_en.regex' => $mEn,
            'f.mobile.regex' => 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.',
            'f.citizenship_no.regex' => 'Use digits, - or / only.',
            'f.minor_age.regex' => 'Enter a valid age or date using digits.',
            'f.nominee_age.regex' => 'Enter a valid age or date using digits.',
        ];
        $data = $request->validate($rules, $messages, $attributes);

        $details = [];
        foreach ($all as $f) {
            $value = data_get($data, 'f.'.$f->key);
            if ($f->type === 'file') {
                if ($request->hasFile('f.'.$f->key)) {
                    $details[$f->key] = MediaService::storeFile($request->file('f.'.$f->key), 'savings');
                }
            } elseif ($f->type === 'checks') {
                $details[$f->key] = array_values((array) $value);
            } elseif ($f->type === 'check') {
                $details[$f->key] = (bool) $value;
            } elseif ($value !== null && $value !== '') {
                $details[$f->key] = $value;
            }
        }

        $application = SavingsApplication::create([
            'full_name' => $details['name_np'] ?? ($details['name_en'] ?? null),
            'phone' => $details['mobile'] ?? ($details['phone'] ?? null),
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'details' => $details,
        ]);

        return redirect()->route('savings.thanks')->with('reference', $application->reference_no);
    }

    public function thanks()
    {
        if (! session('reference')) {
            return redirect()->route('savings.apply');
        }

        return view('site.savings.thanks', ['reference' => session('reference')]);
    }
}