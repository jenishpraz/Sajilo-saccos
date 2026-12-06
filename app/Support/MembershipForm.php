<?php

namespace App\Support;

class MembershipForm
{
    private static function f(string $type, string $label, bool $req = false, ?array $opts = null, bool $col = false): array
    {
        return ['type' => $type, 'label' => $label, 'required' => $req, 'options' => $opts, 'col' => $col];
    }

    private static function t(string $label, array $cols, $rows): array
{
        $rl = is_array($rows) ? $rows : array_map('strval', range(1, $rows));

        return ['type' => 'table', 'label' => $label, 'required' => false, 'options' => null, 'col' => false, 'cols' => $cols, 'rowlabels' => $rl];
}

    public static function steps(): array
    {
        $steps = self::base();
        if (app()->getLocale() === 'en') {
            return $steps;
        }
        $tr = fn ($k, $d) => \Illuminate\Support\Facades\Lang::has('site.mform.'.$k) ? __('site.mform.'.$k) : $d;
        foreach ($steps as $sk => &$s) {
            $s['title'] = $tr('s.'.$sk, $s['title']);
            foreach ($s['fields'] as $n => &$f) {
                $f['label'] = $tr('f.'.$n, $f['label']);
                foreach (($f['options'] ?? []) as $k => $l) {
                    $f['options'][$k] = $tr('o.'.$n.'.'.$k, $tr('o.'.$k, $l));
                }
                foreach (($f['cols'] ?? []) as $k => $l) {
                    $f['cols'][$k] = $tr('c.'.$n.'.'.$k, $l);
                }
                foreach (($f['rowlabels'] ?? []) as $k => $l) {
                    $f['rowlabels'][$k] = $tr('r.'.$n.'.'.$k, $l);
                }
            }
            unset($f);
        }
        unset($s);

        return $steps;
    }

    public static function base(): array
    {
        $inc = ['upto_4' => 'Up to Rs 4 lakh', '4_10' => 'Above Rs 4 lakh to Rs 10 lakh', '10_25' => 'Above Rs 10 lakh to Rs 25 lakh', '25_50' => 'Above Rs 25 lakh to Rs 50 lakh', 'over_50' => 'Above Rs 50 lakh'];
        $yn = ['yes' => 'Yes', 'no' => 'No'];
        $addr = fn ($p) => [
            $p.'_province' => self::f('text', 'Province', $p === 'perm'),
            $p.'_district' => self::f('text', 'District', $p === 'perm'),
            $p.'_municipality' => self::f('text', 'Municipality / Rural municipality', $p === 'perm'),
            $p.'_ward' => self::f('text', 'Ward no.', $p === 'perm'),
            $p.'_tole' => self::f('text', 'Village / Tole'),
            $p.'_house_no' => self::f('text', 'House no.'),
        ];

        return [
            'personal' => ['title' => 'Personal information', 'fields' => [
                'full_name' => self::f('text', 'Full name (name, surname)', true, null, true),
                'date_of_birth' => self::f('date', 'Date of birth', true, null, true),
                'gender' => self::f('radio', 'Gender', true, ['female' => 'Female', 'male' => 'Male', 'other' => 'Third gender / other'], true),
                'citizenship_no' => self::f('text', 'Citizenship certificate no. / National ID no.', true),
                'issuing_office' => self::f('text', 'Issuing office', true),
                'issuing_district' => self::f('text', 'Issuing district', true),
                'membership_type_id' => self::f('select', 'Membership type', false, null, true),
            ]],
            'family' => ['title' => 'Family information', 'fields' => [
                'father_name' => self::f('text', "Father's name", true),
                'mother_name' => self::f('text', "Mother's name", true),
                'marital_status' => self::f('radio', 'Marital status', true, ['married' => 'Married', 'unmarried' => 'Unmarried', 'single' => 'Single'], false),
                'spouse_name' => self::f('text', "Spouse's name (if married)"),
                'family_type' => self::f('radio', 'Family type', false, ['joint_same' => 'Joint, same kitchen', 'joint_separate' => 'Joint, separate kitchen', 'nuclear' => 'Nuclear / single household']),
                'family_details' => self::f('textarea', 'Other family details (optional)'),
                'high_position' => self::f('radio', 'Have you or a family member held a high public position?', false, $yn),
                'high_position_name' => self::f('text', 'Name (if yes)'),
                'high_position_relation' => self::f('text', 'Relation (if yes)'),
                'high_position_role' => self::f('text', 'Position or public role (if yes)'),
            ]],
            'occupation' => ['title' => 'Occupation details', 'fields' => [
                'occupation' => self::f('select', 'Main occupation', true, ['agriculture' => 'Agriculture', 'job' => 'Job / service', 'foreign_employment' => 'Foreign employment', 'business' => 'Business', 'retired' => 'Retired / nuclear household', 'other' => 'Other'], true),
                'occupation_detail' => self::f('text', 'Specify (job, business, country or other)'),
                'pan_no' => self::f('text', 'Permanent account number (PAN)'),
                'spouse_occupation' => self::f('select', "Spouse's main occupation", false, ['agriculture' => 'Agriculture', 'job' => 'Job / service', 'foreign_employment' => 'Foreign employment', 'business' => 'Business', 'retired' => 'Retired / nuclear household', 'other' => 'Other']),
                'earner_relation' => self::f('text', 'Other earning family member: relation'),
                'earner_occupation' => self::f('text', 'Other earning family member: occupation'),
            ]],
            'address' => ['title' => 'Address details', 'fields' => $addr('perm') + [
                'phone' => self::f('tel', 'Contact number', true, null, true),
                'email' => self::f('email', 'Email', false, null, true),
            ] + $addr('temp') + [
                'voter_id_no' => self::f('text', 'Voter ID no.'),
                'polling_place' => self::f('text', 'Polling place'),
                'months_in_area' => self::f('text', 'Months per year spent in the service area'),
                'passport_no' => self::f('text', 'Passport no. (if any)'),
                'service_area_residence' => self::f('radio', 'Residence in the cooperative service area', false, ['permanent' => 'Permanent', 'temporary' => 'Temporary']),
            ]],
            'cooperative' => ['title' => 'Cooperative membership', 'fields' => [
                'join_purpose' => self::f('textarea', 'Purpose of becoming a member', true),
                'other_coop' => self::f('radio', 'Are you a member of another cooperative?', true, $yn),
                'other_coop_details' => self::f('textarea', 'If yes: cooperative name, address and member no.'),
                'family_coop' => self::f('radio', 'Is another family member a member of a cooperative?', false, $yn),
                'family_coop_details' => self::f('textarea', 'If yes: name, relation, cooperative and member no.'),
                'dual_purpose' => self::f('textarea', 'Purpose of dual or multiple membership (if applicable)'),
                'my_coops' => self::t('Other cooperatives you are a member of', ['name_address' => 'Cooperative name and address', 'member_no' => 'Member no.'], 4),
                'family_coops' => self::t('Family members who are members of other cooperatives', ['name' => 'Name, surname', 'relation' => 'Relation', 'name_address' => 'Cooperative name and address', 'member_no' => 'Member no.'], 4),
                'family_dual_purpose' => self::f('textarea', 'Purpose of dual or multiple membership of family members (if applicable)'),
                'family_in_this_coop' => self::f('radio', 'Is another family member also a member of this cooperative?', false, $yn),
                'family_here' => self::t('Family members who are members of this cooperative', ['name_address' => 'Name and address', 'member_no' => 'Member no.'], 3),
            ]],
            'financial' => ['title' => 'Financial information', 'fields' => [
                'income_range' => self::f('select', 'Annual family income', true, $inc),
                'income_sources' => self::f('checkbox', 'Income sources', false, ['agriculture' => 'Agriculture', 'business' => 'Business', 'domestic_employment' => 'Domestic employment', 'foreign_employment' => 'Foreign employment', 'other' => 'Other']),
                'shares_amount' => self::f('number', 'Share amount to deposit (Rs)'),
                'savings_amount' => self::f('number', 'Savings amount to deposit (Rs)'),
                'other_deposit_amount' => self::f('number', 'Other deposits (Rs)'),
                'txn_per_year' => self::f('number', 'Expected number of transactions per year'),
                'est_annual_deposit' => self::f('number', 'Estimated total annual deposit (Rs)'),
                'est_loan_amount' => self::f('number', 'Estimated loan amount from the cooperative (Rs)'),
                'financial_notes' => self::f('textarea', 'Other details to record (optional)'),
                'income_table' => self::t('Income sources and amounts (if annual income is above Rs 4 lakh)', ['amount' => 'Amount (Rs)'], ['Agriculture', 'Business', 'Domestic employment', 'Foreign employment', 'Other (specify)']),
            ]],
            'documents' => ['title' => 'Supporting documents', 'fields' => [
                'document' => self::f('file', 'Citizenship certificate copy', false, null, true),
                'voter_id_document' => self::f('file', 'Voter ID copy (if available)', false, null, true),
                'passport_document' => self::f('file', 'Passport copy (if available)', false, null, true),
            ]],
            'recommendation' => ['title' => 'Recommendation', 'fields' => [
                'rec1_name' => self::f('text', 'Recommending member 1: name'),
                'rec1_member_no' => self::f('text', 'Recommending member 1: member no.'),
                'rec2_name' => self::f('text', 'Recommending member 2: name'),
                'rec2_member_no' => self::f('text', 'Recommending member 2: member no.'),
            ]],
            'declaration' => ['title' => 'Self-declaration', 'fields' => [
                'declaration_name' => self::f('text', 'Type your full name as signature', true),
                'declaration_member_no' => self::f('text', 'Member no. (if any)'),
                'declaration_date' => self::f('date', 'Date', true),
            ]],
        ];
    }
}
