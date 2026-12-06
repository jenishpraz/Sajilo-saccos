<?php

namespace App\Http\Requests;

use App\Support\MembershipForm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembershipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];
        foreach (MembershipForm::steps() as $step) {
            foreach ($step['fields'] as $name => $f) {
                $r = [$f['required'] ? 'required' : 'nullable'];
                switch ($f['type']) {
                    case 'table': $r = ['nullable', 'array']; $rules[$name.'.*.*'] = ['nullable', 'string', 'max:190']; break;
                    case 'file': $r = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096']; break;
                    case 'date': $r[] = 'date'; break;
                    case 'number': array_push($r, 'numeric', 'min:0', 'max:999999999999'); break;
                    case 'tel': array_push($r, 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'); break;
                    case 'email': array_push($r, 'email:rfc', 'max:190'); break;
                    case 'textarea': array_push($r, 'string', 'max:2000'); break;
                    case 'checkbox':
                        $r = ['nullable', 'array'];
                        $rules[$name.'.*'] = [Rule::in(array_keys($f['options']))];
                        break;
                    default: array_push($r, 'string', 'max:190');
                }
                if (in_array($f['type'], ['radio', 'select'], true) && $f['options']) {
                    $r[] = Rule::in(array_keys($f['options']));
                }
                $rules[$name] = $r;
            }
        }
        $rules['date_of_birth'] = ['required', 'date', 'before:today', 'after:1900-01-01'];
        $rules['declaration_date'] = ['required', 'date', 'before_or_equal:tomorrow'];
        $rules['membership_type_id'] = ['nullable', Rule::exists('categories', 'id')->where('type', 'membership')];
        $rules['consent'] = ['accepted'];
        $rules['website'] = ['nullable', 'max:0'];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => ui('membership.consent_required'),
            'phone.regex' => ui('membership.phone_invalid'),
        ];
    }

    public function attributes(): array
    {
        $a = [];
        foreach (MembershipForm::steps() as $step) {
            foreach ($step['fields'] as $name => $f) {
                $a[$name] = $f['label'];
            }
        }

        return $a;
    }
}
