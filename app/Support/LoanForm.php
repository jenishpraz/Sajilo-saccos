<?php

namespace App\Support;

use App\Services\UiTextService;
use Illuminate\Validation\Rule;

/**
 * Digital version of the paper loan application form (Karja maag aabedan form).
 *
 * This class only describes the structure (keys, types, required flags, option
 * values, validation). Every visible text lives in lang/{en,ne}/site.php under
 * the "loan" group (loan.s.* sections, loan.f.* fields, loan.o.* options,
 * loan.g.* group headings) and can be edited in the admin "Language & Content".
 * Option values are stored in English and never change with the language.
 */
class LoanForm
{
    private static function f(string $key, string $type, bool $req = false, array $x = []): array
    {
        return ['key' => $key, 'type' => $type, 'required' => $req] + $x;
    }

    private static function slug(string $v): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($v)), '_');
    }

    /** Options: the English value is what gets stored; the label is loan.o.<slug>. */
    private static function o(array $values): array
    {
        return array_map(fn ($v) => ['en' => $v, 'k' => self::slug($v)], $values);
    }

    private static function addr(string $p, string $group): array
    {
        $h = ['w' => 'half', 'group' => $group];

        return [
            self::f($p.'_province', 'text', true, $h),
            self::f($p.'_district', 'text', true, $h),
            self::f($p.'_municipality', 'text', true, $h),
            self::f($p.'_ward', 'text', true, $h),
            self::f($p.'_block', 'text', false, $h),
            self::f($p.'_tole', 'text', false, $h),
        ];
    }

    /** Structure only, no text. */
    private static function definition(): array
    {
        $half = ['w' => 'half'];
        $occ = self::o(['Business', 'Agriculture', 'Employee', 'Housewife', 'Other']);
        $sign = ['w' => 'half', 'mimes' => 'jpg,jpeg,png,pdf', 'accept' => '.jpg,.jpeg,.png,.pdf'];
        $img = ['w' => 'half', 'mimes' => 'jpg,jpeg,png', 'accept' => '.jpg,.jpeg,.png'];

        $security = [
            self::f('g_name', 'text', false, $half + ['group' => 'guarantor']),
            self::f('g_address', 'text', false, $half),
            self::f('g_dob', 'text', false, $half),
            self::f('g_age', 'number', false, $half + ['max' => 120]),
            self::f('g_father', 'text', false, $half),
            self::f('g_grandfather', 'text', false, $half),
            self::f('g_spouse', 'text', false, $half),
            self::f('g_cno', 'text', false, $half),
            self::f('g_cissue', 'text', false, $half),
            self::f('g_occupation', 'checks', false, ['options' => $occ]),
            self::f('g_office', 'text', false, $half),
            self::f('g_office_phone', 'tel', false, $half),
            self::f('g_business', 'text', false, $half),
            self::f('g_business_phone', 'tel', false, $half),
            self::f('g_income', 'money', false, $half),
            self::f('g_phone', 'tel', false, $half),
            self::f('g_mobile', 'tel', false, $half),
            self::f('g_email', 'email', false, $half),
            self::f('g_for', 'text', false, $half),
            self::f('g_amount', 'money', false, $half),
            self::f('g_member', 'text', false, $half),
            self::f('g_photo', 'file', false, $img),
            self::f('g_sign', 'file', false, $sign),
            self::f('o_name', 'text', false, ['group' => 'property']),
            self::f('o_cno', 'text', false, $half),
            self::f('o_cissue', 'text', false, $half),
            self::f('o_father', 'text', false, $half),
            self::f('o_grandfather', 'text', false, $half),
            self::f('o_spouse', 'text', false, $half),
            self::f('o_photo', 'file', false, $img),
        ];
        foreach ([1, 2] as $i) {
            $c = ['w' => 'half', 'group' => 'land'.$i];
            foreach (['district', 'municipality', 'ward', 'kisim', 'kitta', 'area', 'east', 'west', 'north', 'south'] as $part) {
                $security[] = self::f("land{$i}_{$part}", 'text', false, $c);
            }
        }
        array_push($security,
            self::f('h_joint', 'radio', false, ['options' => self::o(['Cement joining', 'Mud joining']), 'group' => 'house']),
            self::f('h_type', 'radio', false, ['options' => self::o(['RCC', 'RBC', 'Tin / other'])]),
            self::f('h_floors', 'number', false, $half + ['max' => 50]),
            self::f('h_rooms', 'number', false, $half + ['max' => 500]),
            self::f('h_purpose', 'radio', false, ['options' => self::o(['Residence', 'Business', 'Factory'])]),
            self::f('h_facilities', 'checks', false, ['options' => self::o(['Kachhi road', 'Pakki road', 'Footpath', 'Electricity', 'Drainage', 'Drinking water', 'Other'])]),
            self::f('h_value_house', 'money', false, $half),
            self::f('h_value_land', 'money', false, $half),
            self::f('h_value_total', 'money', false, $half),
        );

        return [
            ['key' => 'loan', 'fields' => [
                self::f('app_date', 'date', true, $half),
                self::f('amount', 'money', true, $half),
                self::f('amount_words', 'text', true),
                self::f('photo', 'file', true, $img),
            ]],
            ['key' => 'personal', 'fields' => [
                self::f('name_np', 'text', true),
                self::f('name_en', 'letters', true, ['boxes' => 30]),
                self::f('occupation', 'checks', true, ['options' => $occ]),
                self::f('occupation_other', 'text', false, $half),
                self::f('dob', 'text', true, $half),
                self::f('age', 'number', true, $half + ['max' => 120]),
                self::f('father', 'text', true, $half),
                self::f('grandfather', 'text', true, $half),
                self::f('spouse', 'text', false, $half),
                self::f('citizenship_no', 'text', true, $half),
                self::f('citizenship_date', 'text', true, $half),
                self::f('citizenship_office', 'text', true, $half),
                self::f('phone', 'tel', false, $half),
                self::f('mobile1', 'tel', true, $half),
                self::f('mobile2', 'tel', false, $half),
                self::f('email', 'email', false, $half),
            ]],
            ['key' => 'marital', 'fields' => [
                self::f('marital', 'radio', true, ['options' => self::o(['Unmarried', 'Married'])]),
            ]],
            ['key' => 'address', 'fields' => array_merge(self::addr('perm', 'perm'), self::addr('cur', 'cur'))],
            ['key' => 'employment', 'fields' => [
                self::f('office_name', 'text', false, $half),
                self::f('designation', 'text', false, $half),
                self::f('office_address', 'text', false, $half),
                self::f('office_phone', 'tel', false, $half),
                self::f('work_months', 'number', false, $half + ['max' => 11]),
                self::f('work_years', 'number', false, $half + ['max' => 60]),
                self::f('emp_type', 'radio', false, ['options' => self::o(['Permanent', 'Temporary'])]),
            ]],
            ['key' => 'declaration', 'fields' => [
                self::f('consent', 'check', true),
                self::f('applicant_sign', 'file', true, $sign),
                self::f('membership_no', 'text', false, $half),
            ]],
            ['key' => 'security', 'optional' => true, 'fields' => $security],
        ];
    }

    /**
     * Sections with translated text. "label" is the section title, each field has
     * "label", "group_label" (when it starts a group) and options have "label".
     * $locale defaults to the current site language ('en' or 'ne').
     */
    public static function sections(?string $locale = null): array
    {
        $ui = app(UiTextService::class);
        $t = fn (string $k) => $ui->get('loan.'.$k, [], $locale);

        $out = [];
        foreach (self::definition() as $s) {
            $s['label'] = $t('s.'.$s['key']);
            foreach ($s['fields'] as $i => $f) {
                $f['label'] = $t('f.'.$f['key']);
                if (isset($f['group'])) {
                    $f['group_label'] = $t('g.'.$f['group']);
                }
                foreach ($f['options'] ?? [] as $j => $o) {
                    $f['options'][$j]['label'] = $t('o.'.$o['k']);
                }
                $s['fields'][$i] = $f;
            }
            $out[] = $s;
        }

        return $out;
    }

    /** Every field (translated). */
    public static function all(?string $locale = null): array
    {
        return array_merge(...array_column(self::sections($locale), 'fields'));
    }

    public static function rules(): array
    {
        $rules = [];
        foreach (array_merge(...array_column(self::definition(), 'fields')) as $f) {
            $req = $f['required'] ? 'required' : 'nullable';
            $k = $f['key'];
            $vals = array_column($f['options'] ?? [], 'en');
            switch ($f['type']) {
                case 'letters': $rules[$k] = [$req, 'string', 'max:'.($f['boxes'] ?? 30), "regex:/^[A-Za-z .'-]+$/"]; break;
                case 'tel': $rules[$k] = [$req, 'regex:/^[0-9+\-\s()]{6,20}$/']; break;
                case 'email': $rules[$k] = [$req, 'email', 'max:190']; break;
                case 'date': $rules[$k] = [$req, 'date']; break;
                case 'number': $rules[$k] = [$req, 'numeric', 'min:0', 'max:'.($f['max'] ?? 99999999999)]; break;
                case 'money': $rules[$k] = [$req, 'numeric', 'min:0', 'max:99999999999']; break;
                case 'radio': $rules[$k] = [$req, Rule::in($vals)]; break;
                case 'checks': $rules[$k] = [$req, 'array']; $rules[$k.'.*'] = [Rule::in($vals)]; break;
                case 'check': $rules[$k] = [$f['required'] ? 'accepted' : 'nullable']; break;
                case 'file': $rules[$k] = [$req, 'file', 'mimes:'.($f['mimes'] ?? 'jpg,jpeg,png'), 'max:4096']; break;
                default: $rules[$k] = [$req, 'string', 'max:190'];
            }
        }

        return $rules;
    }
}
