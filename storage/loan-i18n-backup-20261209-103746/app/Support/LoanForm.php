<?php

namespace App\Support;

use Illuminate\Validation\Rule;

/** Digital version of the paper loan application form (कर्जा माग आवेदन फाराम). */
class LoanForm
{
    private static function w(): array
    {
        return [
            'name' => "\u{928}\u{93E}\u{92E}", 'thar' => "\u{925}\u{930}",
            'np' => "\u{928}\u{947}\u{92A}\u{93E}\u{932}\u{940}\u{92E}\u{93E}",
            'en' => "\u{905}\u{902}\u{917}\u{94D}\u{930}\u{947}\u{91C}\u{940}\u{92E}\u{93E}",
            'occ' => "\u{92A}\u{947}\u{936}\u{93E}",
            'biz' => "\u{935}\u{94D}\u{92F}\u{93E}\u{92A}\u{93E}\u{930}",
            'agri' => "\u{915}\u{943}\u{937}\u{93F}",
            'emp' => "\u{915}\u{930}\u{94D}\u{92E}\u{91A}\u{93E}\u{930}\u{940}",
            'house' => "\u{917}\u{943}\u{939}\u{938}\u{94D}\u{925}\u{940}",
            'other' => "\u{905}\u{928}\u{94D}\u{92F}",
            'dob' => "\u{91C}\u{928}\u{94D}\u{92E} \u{92E}\u{93F}\u{924}\u{93F}",
            'age' => "\u{909}\u{92E}\u{947}\u{930}",
            'father' => "\u{92C}\u{93E}\u{92C}\u{941}\u{915}\u{94B} \u{928}\u{93E}\u{92E}",
            'gf' => "\u{92C}\u{93E}\u{91C}\u{947}/\u{938}\u{938}\u{941}\u{930}\u{093E}\u{915}\u{94B} \u{928}\u{93E}\u{92E}",
            'spouse' => "\u{92A}\u{924}\u{93F}/\u{92A}\u{924}\u{94D}\u{928}\u{940}\u{915}\u{94B} \u{928}\u{93E}\u{92E}",
            'cno' => "\u{928}\u{93E}\u{917}\u{930}\u{93F}\u{915}\u{924}\u{93E} \u{92A}\u{94D}\u{930}\u{92E}\u{93E}\u{923} \u{92A}\u{924}\u{94D}\u{930} \u{928}\u{902}.",
            'cdate' => "\u{91C}\u{93E}\u{930}\u{940} \u{92E}\u{93F}\u{924}\u{93F}",
            'coffice' => "\u{91C}\u{93E}\u{930}\u{940} \u{917}\u{930}\u{947}\u{915}\u{94B} \u{915}\u{93E}\u{930}\u{94D}\u{92F}\u{93E}\u{932}\u{92F}",
            'phone' => "\u{92B}\u{94B}\u{928} \u{928}\u{92E}\u{94D}\u{92C}\u{930}",
            'mobile' => "\u{92E}\u{94B}\u{92C}\u{93E}\u{908}\u{932} \u{928}\u{92E}\u{94D}\u{92C}\u{930}",
            'email' => "\u{907}\u{92E}\u{947}\u{932}",
            'marital' => "\u{935}\u{948}\u{935}\u{93E}\u{939}\u{93F}\u{915} \u{938}\u{94D}\u{925}\u{93F}\u{924}\u{93F}",
            'unmar' => "\u{905}\u{935}\u{93F}\u{935}\u{93E}\u{939}\u{93F}\u{924}",
            'mar' => "\u{935}\u{93F}\u{935}\u{93E}\u{939}\u{93F}\u{924}",
            'addr' => "\u{920}\u{947}\u{917}\u{93E}\u{928}\u{93E}",
            'perm' => "\u{938}\u{94D}\u{925}\u{93E}\u{92F}\u{940} \u{920}\u{947}\u{917}\u{93E}\u{928}\u{93E}",
            'cur' => "\u{939}\u{93E}\u{932}\u{915}\u{94B} \u{920}\u{947}\u{917}\u{93E}\u{928}\u{93E}",
            'citz' => "\u{928}\u{93E}\u{917}\u{930}\u{93F}\u{915}\u{924}\u{93E} \u{905}\u{928}\u{941}\u{938}\u{93E}\u{930}",
            'prov' => "\u{92A}\u{94D}\u{930}\u{926}\u{947}\u{936} \u{928}\u{902}.",
            'dist' => "\u{91C}\u{93F}\u{932}\u{94D}\u{932}\u{93E}",
            'mun' => "\u{928}.\u{92A}\u{93E}./\u{917}\u{93E}.\u{935}\u{93F}.\u{938}.",
            'ward' => "\u{935}\u{921}\u{93E} \u{928}\u{902}.",
            'block' => "\u{92C}\u{94D}\u{932}\u{915} \u{928}\u{902}.",
            'tole' => "\u{91F}\u{94B}\u{932}",
            'office' => "\u{915}\u{93E}\u{930}\u{94D}\u{92F}\u{93E}\u{932}\u{92F}\u{915}\u{94B} \u{928}\u{93E}\u{92E}",
            'post' => "\u{92A}\u{926}",
            'dur' => "\u{915}\u{93E}\u{930}\u{94D}\u{92F}\u{93E}\u{935}\u{927}\u{93F}",
            'month' => "\u{92E}\u{939}\u{93F}\u{928}\u{93E}",
            'year' => "\u{935}\u{930}\u{94D}\u{937}",
            'pe' => "\u{938}\u{94D}\u{925}\u{93E}\u{92F}\u{940}",
            'te' => "\u{905}\u{938}\u{94D}\u{925}\u{93E}\u{92F}\u{940}",
            'member' => "\u{938}\u{926}\u{938}\u{94D}\u{92F}\u{924}\u{93E} \u{928}\u{902}.",
            'sign' => "\u{926}\u{938}\u{94D}\u{924}\u{916}\u{924}",
            'date' => "\u{92E}\u{93F}\u{924}\u{93F}",
            'amt' => "\u{915}\u{930}\u{94D}\u{91C}\u{93E} \u{930}\u{915}\u{92E} \u{930}\u{941}.",
            'words' => "\u{905}\u{915}\u{94D}\u{937}\u{930}\u{947}\u{92A}\u{940} \u{930}\u{941}.",
            'photo' => "\u{92A}\u{93E}\u{938}\u{92A}\u{94B}\u{930}\u{94D}\u{91F} \u{938}\u{93E}\u{907}\u{91C}\u{915}\u{94B} \u{92B}\u{94B}\u{91F}\u{94B}",
            'title' => "\u{915}\u{930}\u{94D}\u{91C}\u{93E} \u{92E}\u{93E}\u{917} \u{906}\u{935}\u{947}\u{926}\u{928} \u{92B}\u{93E}\u{930}\u{93E}\u{92E}",
            'personal' => "\u{928}\u{93F}\u{935}\u{947}\u{926}\u{915}\u{915}\u{94B} \u{935}\u{94D}\u{92F}\u{915}\u{94D}\u{924}\u{93F}\u{917}\u{924} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'emp_if' => "\u{915}\u{930}\u{94D}\u{92E}\u{91A}\u{93E}\u{930}\u{940} \u{92D}\u{90F}",
            'consent' => "\u{909}\u{92A}\u{930}\u{94B}\u{915}\u{94D}\u{924} \u{935}\u{93F}\u{935}\u{930}\u{923} \u{920}\u{940}\u{915} \u{938}\u{93E}\u{901}\u{91A}\u{94B} \u{91B}, \u{92B}\u{930}\u{915} \u{92A}\u{930}\u{947}\u{92E}\u{93E} \u{915}\u{93E}\u{928}\u{942}\u{928} \u{92C}\u{92E}\u{94B}\u{91C}\u{93F}\u{92E} \u{938}\u{939}\u{941}\u{901}\u{932}\u{93E}, \u{92C}\u{941}\u{91D}\u{93E}\u{909}\u{901}\u{932}\u{93E}\u{964}",
            'security' => "\u{918}\u{93F}\u{924}\u{94B} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'guar' => "\u{935}\u{94D}\u{92F}\u{915}\u{94D}\u{924}\u{93F}\u{917}\u{924} \u{927}\u{928} \u{91C}\u{92E}\u{93E}\u{928}\u{940} \u{92C}\u{938}\u{94D}\u{928}\u{947}\u{915}\u{94B} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'prop' => "\u{918}\u{930}/\u{91C}\u{917}\u{94D}\u{917}\u{93E}\u{915}\u{94B} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'land' => "\u{91C}\u{917}\u{94D}\u{917}\u{93E}\u{915}\u{94B} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'houseinfo' => "\u{918}\u{930}\u{915}\u{94B} \u{935}\u{93F}\u{935}\u{930}\u{923}",
            'kisim' => "\u{915}\u{93F}\u{938}\u{93F}\u{92E}",
            'kitta' => "\u{915}\u{93F}\u{924}\u{94D}\u{924}\u{93E} \u{928}\u{902}.",
            'area' => "\u{915}\u{94D}\u{937}\u{947}\u{924}\u{94D}\u{930}\u{92B}\u{932}",
            'east' => "\u{92A}\u{942}\u{930}\u{94D}\u{935}", 'west' => "\u{92A}\u{936}\u{94D}\u{91A}\u{93F}\u{92E}",
            'north' => "\u{909}\u{924}\u{94D}\u{924}\u{930}", 'south' => "\u{926}\u{915}\u{94D}\u{937}\u{93F}\u{923}",
            'income' => "\u{92E}\u{93E}\u{938}\u{93F}\u{915} \u{916}\u{941}\u{926} \u{906}\u{92E}\u{94D}\u{926}\u{93E}\u{928}\u{940} \u{930}\u{941}.",
            'shri' => "\u{90B}\u{923} \u{928}\u{93F}\u{935}\u{947}\u{926}\u{915} \u{936}\u{94D}\u{930}\u{940}",
            'owner' => "\u{918}\u{930}/\u{91C}\u{917}\u{94D}\u{917}\u{93E} \u{927}\u{928}\u{940}\u{915}\u{94B} \u{928}\u{93E}\u{92E}, \u{920}\u{947}\u{917}\u{93E}\u{928}\u{93E}",
            'cement' => "\u{938}\u{93F}\u{92E}\u{947}\u{928}\u{94D}\u{91F} \u{91C}\u{94B}\u{921}\u{93E}\u{908}",
            'mud' => "\u{92E}\u{93E}\u{91F}\u{94B} \u{91C}\u{94B}\u{921}\u{93E}\u{908}",
            'floors' => "\u{92D}\u{941}\u{907}\u{901} (\u{924}\u{932}\u{94D}\u{932}\u{93E})",
            'rooms' => "\u{915}\u{94B}\u{920}\u{93E}",
            'resi' => "\u{906}\u{935}\u{93E}\u{938}", 'fact' => "\u{915}\u{93E}\u{930}\u{916}\u{93E}\u{928}\u{93E}",
            'v_house' => "\u{918}\u{930}\u{915}\u{94B} \u{92A}\u{94D}\u{930}\u{91A}\u{932}\u{93F}\u{924} \u{905}\u{928}\u{941}\u{92E}\u{93E}\u{928}\u{93F}\u{924} \u{92E}\u{942}\u{932}\u{94D}\u{92F} \u{930}\u{941}.",
            'v_land' => "\u{91C}\u{917}\u{94D}\u{917}\u{93E}\u{915}\u{94B} \u{92A}\u{94D}\u{930}\u{91A}\u{932}\u{93F}\u{924} \u{905}\u{928}\u{941}\u{92E}\u{93E}\u{928}\u{93F}\u{924} \u{92E}\u{942}\u{932}\u{94D}\u{92F} \u{930}\u{941}.",
            'v_total' => "\u{905}\u{928}\u{941}\u{92E}\u{93E}\u{928}\u{93F}\u{924} \u{91C}\u{92E}\u{94D}\u{92E}\u{93E} \u{92E}\u{942}\u{932}\u{94D}\u{92F} \u{930}\u{941}.",
            'road' => "\u{915}\u{91A}\u{94D}\u{91A}\u{940}", 'pakki' => "\u{92A}\u{915}\u{94D}\u{915}\u{940}",
            'foot' => "\u{917}\u{94B}\u{930}\u{947}\u{91F}\u{94B} \u{92C}\u{93E}\u{91F}\u{94B}",
            'elec' => "\u{935}\u{93F}\u{926}\u{94D}\u{92F}\u{941}\u{924}", 'drain' => "\u{922}\u{932}",
            'water' => "\u{916}\u{93E}\u{928}\u{947}\u{92A}\u{93E}\u{928}\u{940}",
        ];
    }

    private static function f(string $key, string $type, string $ne, string $en, bool $req = false, array $x = []): array
    {
        return ['key' => $key, 'type' => $type, 'ne' => $ne, 'en' => $en, 'required' => $req] + $x;
    }

    private static function o(array $pairs): array
    {
        return array_map(fn ($p) => ['en' => $p[0], 'ne' => $p[1] ?? ''], $pairs);
    }

    private static function addr(string $p, array $g, array $w): array
    {
        $h = ['w' => 'half', 'group' => $g];

        return [
            self::f($p.'_province', 'text', $w['prov'], 'Province No.', true, $h),
            self::f($p.'_district', 'text', $w['dist'], 'District', true, $h),
            self::f($p.'_municipality', 'text', $w['mun'], 'Municipality / Rural Municipality', true, $h),
            self::f($p.'_ward', 'text', $w['ward'], 'Ward No.', true, $h),
            self::f($p.'_block', 'text', $w['block'], 'Block No.', false, $h),
            self::f($p.'_tole', 'text', $w['tole'], 'Tole', false, $h),
        ];
    }

    public static function sections(): array
    {
        $w = self::w();
        $half = ['w' => 'half'];
        $occ = self::o([['Business', $w['biz']], ['Agriculture', $w['agri']], ['Employee', $w['emp']], ['Housewife', $w['house']], ['Other', $w['other']]]);
        $sign = ['w' => 'half', 'mimes' => 'jpg,jpeg,png,pdf', 'accept' => '.jpg,.jpeg,.png,.pdf'];
        $img = ['w' => 'half', 'mimes' => 'jpg,jpeg,png', 'accept' => '.jpg,.jpeg,.png'];

        $security = [
            self::f('g_name', 'text', $w['name'].', '.$w['thar'], 'Name, surname', false, $half + ['group' => [$w['guar'], 'Personal / guarantor details']]),
            self::f('g_address', 'text', $w['cur'], 'Current address', false, $half),
            self::f('g_dob', 'text', $w['dob'], 'Date of birth (B.S.)', false, $half),
            self::f('g_age', 'number', $w['age'], 'Age (years)', false, $half + ['max' => 120]),
            self::f('g_father', 'text', $w['father'], "Father's name", false, $half),
            self::f('g_grandfather', 'text', $w['gf'], "Grandfather's / father-in-law's name", false, $half),
            self::f('g_spouse', 'text', $w['spouse'], "Husband's / wife's name", false, $half),
            self::f('g_cno', 'text', $w['cno'], 'Citizenship certificate no.', false, $half),
            self::f('g_cissue', 'text', $w['cdate'].' / '.$w['coffice'], 'Issue date / issuing office', false, $half),
            self::f('g_occupation', 'checks', $w['occ'], 'Occupation', false, ['options' => $occ]),
            self::f('g_office', 'text', $w['office'].' / '.$w['addr'], 'Office name / address', false, $half),
            self::f('g_office_phone', 'tel', $w['phone'], 'Office phone', false, $half),
            self::f('g_business', 'text', $w['biz'].' '.$w['addr'], 'Business name / address', false, $half),
            self::f('g_business_phone', 'tel', $w['phone'], 'Business phone', false, $half),
            self::f('g_income', 'money', $w['income'], 'Monthly net income (NPR)', false, $half),
            self::f('g_phone', 'tel', $w['phone'], 'Telephone', false, $half),
            self::f('g_mobile', 'tel', $w['mobile'], 'Mobile', false, $half),
            self::f('g_email', 'email', $w['email'], 'Email', false, $half),
            self::f('g_for', 'text', $w['shri'], 'On behalf of loan applicant (Mr./Ms.)', false, $half),
            self::f('g_amount', 'money', $w['amt'], 'Loan amount (NPR)', false, $half),
            self::f('g_member', 'text', $w['member'], 'Guarantor membership no.', false, $half),
            self::f('g_photo', 'file', $w['photo'], 'Guarantor passport-size photo', false, $img),
            self::f('g_sign', 'file', $w['sign'], 'Guarantor signature', false, $sign),
            self::f('o_name', 'text', $w['owner'], 'House / land owner: name and address', false, ['group' => [$w['prop'], 'House / land details']]),
            self::f('o_cno', 'text', $w['cno'], 'Citizenship no.', false, $half),
            self::f('o_cissue', 'text', $w['cdate'].' / '.$w['coffice'], 'Issue date / office', false, $half),
            self::f('o_father', 'text', $w['father'], "Father's name", false, $half),
            self::f('o_grandfather', 'text', $w['gf'], "Grandfather's / father-in-law's name", false, $half),
            self::f('o_spouse', 'text', $w['spouse'], "Husband's / wife's name", false, $half),
            self::f('o_photo', 'file', $w['photo'], 'Owner passport-size photo', false, $img),
        ];
        foreach ([1, 2] as $i) {
            $g = ['group' => [$w['land'].' '.$i, 'Land details - plot '.$i]];
            $c = ['w' => 'half'] + $g;
            array_push($security,
                self::f("land{$i}_district", 'text', $w['dist'], 'District', false, $c),
                self::f("land{$i}_municipality", 'text', $w['mun'], 'Municipality / VDC', false, $c),
                self::f("land{$i}_ward", 'text', $w['ward'], 'Ward no.', false, $c),
                self::f("land{$i}_kisim", 'text', $w['kisim'], 'Land type', false, $c),
                self::f("land{$i}_kitta", 'text', $w['kitta'], 'Plot (kitta) no.', false, $c),
                self::f("land{$i}_area", 'text', $w['area'], 'Area (ropani / sq. m.)', false, $c),
                self::f("land{$i}_east", 'text', $w['east'], 'East boundary', false, $c),
                self::f("land{$i}_west", 'text', $w['west'], 'West boundary', false, $c),
                self::f("land{$i}_north", 'text', $w['north'], 'North boundary', false, $c),
                self::f("land{$i}_south", 'text', $w['south'], 'South boundary', false, $c),
            );
        }
        array_push($security,
            self::f('h_joint', 'radio', $w['cement'].' / '.$w['mud'], 'Cement joining / mud joining', false, ['options' => self::o([['Cement joining', $w['cement']], ['Mud joining', $w['mud']]]), 'group' => [$w['houseinfo'], 'House details']]),
            self::f('h_type', 'radio', 'RCC / RBC / '.$w['road'], 'Structure type', false, ['options' => self::o([['RCC', ''], ['RBC', ''], ['Tin / other', '']])]),
            self::f('h_floors', 'number', $w['floors'], 'Number of floors', false, $half + ['max' => 50]),
            self::f('h_rooms', 'number', $w['rooms'], 'Number of rooms', false, $half + ['max' => 500]),
            self::f('h_purpose', 'radio', $w['resi'].' / '.$w['biz'].' / '.$w['fact'], 'Use of building', false, ['options' => self::o([['Residence', $w['resi']], ['Business', $w['biz']], ['Factory', $w['fact']]])]),
            self::f('h_facilities', 'checks', $w['road'].' / '.$w['pakki'].' / '.$w['foot'], 'Facilities', false, ['options' => self::o([['Kachhi road', $w['road']], ['Pakki road', $w['pakki']], ['Footpath', $w['foot']], ['Electricity', $w['elec']], ['Drainage', $w['drain']], ['Drinking water', $w['water']], ['Other', $w['other']]])]),
            self::f('h_value_house', 'money', $w['v_house'], 'Estimated current value of house (NPR)', false, $half),
            self::f('h_value_land', 'money', $w['v_land'], 'Estimated current value of land (NPR)', false, $half),
            self::f('h_value_total', 'money', $w['v_total'], 'Total estimated value (NPR)', false, $half),
        );

        return [
            ['key' => 'loan', 'ne' => $w['title'], 'en' => 'Loan request', 'fields' => [
                self::f('app_date', 'date', $w['date'], 'Application date', true, $half),
                self::f('amount', 'money', $w['amt'], 'Requested loan amount (NPR)', true, $half),
                self::f('amount_words', 'text', $w['words'], 'Loan amount in words', true),
                self::f('photo', 'file', $w['photo'], 'Passport-size photograph', true, $img),
            ]],
            ['key' => 'personal', 'ne' => '1) '.$w['personal'], 'en' => "Applicant's personal details", 'fields' => [
                self::f('name_np', 'text', $w['name'].', '.$w['thar'].' ('.$w['np'].')', 'Full name (Nepali)', true),
                self::f('name_en', 'letters', $w['name'].', '.$w['thar'].' ('.$w['en'].')', 'Full name (English, block letters)', true, ['boxes' => 30]),
                self::f('occupation', 'checks', $w['occ'], 'Occupation', true, ['options' => $occ]),
                self::f('occupation_other', 'text', $w['other'], 'Other occupation (specify)', false, $half),
                self::f('dob', 'text', $w['dob'], 'Date of birth (B.S., e.g. 2050/01/15)', true, $half),
                self::f('age', 'number', $w['age'], 'Age (years)', true, $half + ['max' => 120]),
                self::f('father', 'text', $w['father'], "Father's name", true, $half),
                self::f('grandfather', 'text', $w['gf'], "Grandfather's / father-in-law's name", true, $half),
                self::f('spouse', 'text', $w['spouse'], "Husband's / wife's name", false, $half),
                self::f('citizenship_no', 'text', $w['cno'], 'Citizenship certificate no.', true, $half),
                self::f('citizenship_date', 'text', $w['cdate'], 'Citizenship issue date (B.S.)', true, $half),
                self::f('citizenship_office', 'text', $w['coffice'], 'Citizenship issuing office', true, $half),
                self::f('phone', 'tel', $w['phone'], 'Telephone number', false, $half),
                self::f('mobile1', 'tel', $w['mobile'].' (1)', 'Mobile number 1', true, $half),
                self::f('mobile2', 'tel', $w['mobile'].' (2)', 'Mobile number 2', false, $half),
                self::f('email', 'email', $w['email'], 'Email address', false, $half),
            ]],
            ['key' => 'marital', 'ne' => '2) '.$w['marital'], 'en' => 'Marital status', 'fields' => [
                self::f('marital', 'radio', $w['marital'], 'Marital status', true, ['options' => self::o([['Unmarried', $w['unmar']], ['Married', $w['mar']]])]),
            ]],
            ['key' => 'address', 'ne' => '3) '.$w['addr'], 'en' => 'Address details', 'fields' => array_merge(
                self::addr('perm', [$w['perm'].' ('.$w['citz'].')', 'Permanent address (as per citizenship)'], $w),
                self::addr('cur', [$w['cur'], 'Current address'], $w),
            )],
            ['key' => 'employment', 'ne' => '4) '.$w['emp_if'], 'en' => 'Employment details (if employed)', 'fields' => [
                self::f('office_name', 'text', $w['office'], 'Office / organization name', false, $half),
                self::f('designation', 'text', $w['post'], 'Designation / position', false, $half),
                self::f('office_address', 'text', $w['addr'], 'Office address', false, $half),
                self::f('office_phone', 'tel', $w['phone'], 'Office phone number', false, $half),
                self::f('work_months', 'number', $w['dur'].': '.$w['month'], 'Working duration (months)', false, $half + ['max' => 11]),
                self::f('work_years', 'number', $w['dur'].': '.$w['year'], 'Working duration (years)', false, $half + ['max' => 60]),
                self::f('emp_type', 'radio', $w['pe'].' / '.$w['te'], 'Employment type', false, ['options' => self::o([['Permanent', $w['pe']], ['Temporary', $w['te']]])]),
            ]],
            ['key' => 'declaration', 'ne' => $w['sign'], 'en' => 'Applicant declaration and signature', 'fields' => [
                self::f('consent', 'check', $w['consent'], 'I declare that the above details are true and correct, and I will be answerable under the law if found otherwise.', true),
                self::f('applicant_sign', 'file', $w['sign'], "Applicant's signature (photo/scan)", true, $sign),
                self::f('membership_no', 'text', $w['member'], 'Membership number', false, $half),
            ]],
            ['key' => 'security', 'ne' => $w['security'], 'en' => 'Security details (optional)', 'optional' => true, 'fields' => $security],
        ];
    }

    public static function all(): array
    {
        return array_merge(...array_column(self::sections(), 'fields'));
    }

    public static function rules(): array
    {
        $rules = [];
        foreach (self::all() as $f) {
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