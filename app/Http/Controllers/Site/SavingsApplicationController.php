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
        $data = $request->validate($rules, [], $attributes);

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