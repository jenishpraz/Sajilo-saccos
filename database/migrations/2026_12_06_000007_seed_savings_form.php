<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $sections = [
            ["application", "Application", "\u{928}\u{93f}\u{935}\u{947}\u{926}\u{928}", "Please complete every step carefully. Fields marked * are required.", "\u{92e}\u{932}\u{93e}\u{908}/\u{939}\u{93e}\u{92e}\u{940}\u{932}\u{93e}\u{908} \u{924}\u{94d}\u{92f}\u{938} \u{938}\u{902}\u{938}\u{94d}\u{925}\u{93e}\u{92e}\u{93e} \u{916}\u{93e}\u{924}\u{93e} \u{916}\u{94b}\u{932}\u{94d}\u{928}\u{947} \u{907}\u{91a}\u{94d}\u{91b}\u{93e} \u{92d}\u{90f}\u{915}\u{94b}\u{932}\u{947} \u{936}\u{94d}\u{930}\u{940}\u{92e}\u{93e}\u{928}\u{94d} \u{938}\u{92e}\u{915}\u{94d}\u{937} \u{92f}\u{94b} \u{928}\u{93f}\u{935}\u{947}\u{926}\u{928} \u{92a}\u{947}\u{936} \u{917}\u{930}\u{947}\u{915}\u{94b} \u{92c}\u{94d}\u{92f}\u{939}\u{94b}\u{930}\u{93e} \u{905}\u{928}\u{941}\u{930}\u{94b}\u{927} \u{91b} \u{964} \u{92e}\u{947}\u{930}\u{94b} \u{92c}\u{94d}\u{92f}\u{915}\u{94d}\u{924}\u{93f}\u{917}\u{924} \u{935}\u{93f}\u{935}\u{930}\u{923}\u{939}\u{930}\u{941} \u{928}\u{93f}\u{92e}\u{94d}\u{928} \u{92c}\u{92e}\u{94b}\u{91c}\u{93f}\u{92e} \u{939}\u{941}\u{928}\u{947}\u{91b} \u{964}", 1],
            ["personal", "Personal details", "\u{92c}\u{94d}\u{92f}\u{915}\u{94d}\u{924}\u{93f}\u{917}\u{924} \u{935}\u{93f}\u{935}\u{930}\u{923}", "", "", 2],
            ["nominee", "Nominee details", "\u{907}\u{91a}\u{94d}\u{91b}\u{93e}\u{90f}\u{915}\u{94b} \u{935}\u{94d}\u{92f}\u{915}\u{94d}\u{924}\u{93f}\u{915}\u{94b} \u{935}\u{93f}\u{935}\u{930}\u{923}", "", "", 3],
            ["savings", "Savings type", "\u{92c}\u{91a}\u{924}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930}", "Select the savings type(s) you want to open.", "\u{916}\u{94b}\u{932}\u{94d}\u{928} \u{91a}\u{93e}\u{939}\u{947}\u{915}\u{94b} \u{92c}\u{91a}\u{924}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930} \u{91b}\u{93e}\u{928}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{964}", 4],
            ["minor", "If the account holder is a minor", "\u{916}\u{93e}\u{924}\u{93e}\u{935}\u{93e}\u{932} \u{928}\u{93e}\u{92c}\u{93e}\u{932}\u{915} \u{92d}\u{90f}\u{92e}\u{93e}", "Fill this step only if the account is for a minor.", "\u{916}\u{93e}\u{924}\u{93e} \u{928}\u{93e}\u{92c}\u{93e}\u{932}\u{915}\u{915}\u{94b} \u{92d}\u{90f} \u{92e}\u{93e}\u{924}\u{94d}\u{930} \u{92d}\u{930}\u{94d}\u{928}\u{941}\u{939}\u{94b}\u{938}\u{94d} \u{964}", 5],
            ["signatories", "Specimen signature", "\u{926}\u{938}\u{94d}\u{924}\u{916}\u{924} \u{928}\u{92e}\u{942}\u{928}\u{93e}", "", "", 6],
            ["declaration", "Introducer & declaration", "\u{92a}\u{930}\u{93f}\u{91a}\u{92f} \u{930} \u{918}\u{94b}\u{937}\u{923}\u{93e}", "", "", 7],
        ];
        foreach ($sections as [$key, $te, $tn, $de, $dn, $sort]) {
            DB::table('savings_form_sections')->updateOrInsert(['key' => $key], [
                'title_en' => $te, 'title_ne' => $tn, 'description_en' => $de ?: null, 'description_ne' => $dn ?: null,
                'sort_order' => $sort, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        $fields = [
            ["application", "app_date", "text", 1, "half", "Date (B.S.)", "\u{92e}\u{93f}\u{924}\u{93f}", "", "", 1],
            ["application", "photo", "file", 1, "half", "Passport size photo", "\u{92b}\u{94b}\u{91f}\u{94b}", "", "", 2],
            ["personal", "name_np", "text", 1, "full", "Full name (Nepali)", "\u{967}. \u{928}\u{93e}\u{92e} \u{925}\u{930}", "", "", 3],
            ["personal", "name_en", "text", 1, "full", "Full name in English (block letters)", "English", "", "", 4],
            ["personal", "addr_citizen", "text", 1, "half", "Address as per citizenship", "\u{968}. \u{920}\u{947}\u{917}\u{93e}\u{928}\u{93e}: \u{928}\u{93e}\u{917}\u{930}\u{93f}\u{915}\u{924}\u{93e} \u{905}\u{928}\u{941}\u{938}\u{93e}\u{930}", "", "", 5],
            ["personal", "addr_current", "text", 1, "half", "Current address", "\u{939}\u{93e}\u{932}\u{915}\u{94b} \u{920}\u{947}\u{917}\u{93e}\u{928}\u{93e}", "", "", 6],
            ["personal", "dob", "text", 1, "half", "Date of birth (B.S.)", "\u{969}. \u{91c}\u{928}\u{94d}\u{92e}\u{92e}\u{93f}\u{924}\u{93f}", "", "", 7],
            ["personal", "citizenship_no", "text", 1, "half", "Citizenship certificate no.", "\u{96a}. \u{928}\u{93e}.\u{92a}\u{94d}\u{930}.\u{928}\u{902}.", "", "", 8],
            ["personal", "citizenship_issue", "text", 1, "full", "Issue date / district", "\u{91c}\u{93e}\u{930}\u{940} \u{92e}\u{93f}\u{924}\u{93f}/\u{91c}\u{93f}\u{932}\u{94d}\u{932}\u{93e}", "", "", 9],
            ["personal", "occupation", "text", 0, "full", "Occupation", "\u{96a}. \u{92a}\u{947}\u{936}\u{93e}", "", "", 10],
            ["personal", "phone", "tel", 0, "half", "Phone no.", "\u{96b}. \u{92b}\u{94b}\u{928} \u{928}\u{902}.", "", "", 11],
            ["personal", "mobile", "tel", 1, "half", "Mobile no.", "\u{92e}\u{94b}\u{92c}\u{93e}\u{907}\u{932} \u{928}\u{902}.", "", "", 12],
            ["personal", "father", "text", 1, "half", "Father's name", "\u{96d}. \u{92c}\u{93e}\u{92c}\u{941}\u{915}\u{94b} \u{928}\u{93e}\u{92e}", "", "", 13],
            ["personal", "grandfather", "text", 0, "half", "Grandfather / father-in-law's name", "\u{96e}. \u{92c}\u{93e}\u{91c}\u{947}/\u{938}\u{938}\u{941}\u{930}\u{93e}\u{915}\u{94b} \u{928}\u{93e}\u{92e}", "", "", 14],
            ["personal", "spouse", "text", 0, "full", "Husband / wife's name", "\u{96f}. \u{92a}\u{924}\u{93f}/\u{92a}\u{924}\u{94d}\u{928}\u{93f}\u{915}\u{94b} \u{928}\u{93e}\u{92e}", "", "", 15],
            ["nominee", "nominee_name", "text", 0, "half", "Nominee name, surname", "\u{928}\u{93e}\u{92e}, \u{925}\u{930}", "", "", 16],
            ["nominee", "nominee_age", "text", 0, "half", "Age / date of birth", "\u{909}\u{92e}\u{947}\u{930}/\u{91c}\u{928}\u{94d}\u{92e}\u{92e}\u{93f}\u{924}\u{93f}", "", "", 17],
            ["nominee", "nominee_relation", "text", 0, "half", "Relation", "\u{928}\u{93e}\u{924}\u{93e}", "", "", 18],
            ["nominee", "nominee_contact", "tel", 0, "half", "Contact", "\u{938}\u{92e}\u{94d}\u{92a}\u{930}\u{94d}\u{915}", "", "", 19],
            ["savings", "savings_types", "checks", 1, "full", "Savings type", "\u{92c}\u{91a}\u{924}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930}", "Voluntary Savings\nRegular Savings\nRecurring Savings\nWomen's Savings\nChild Savings\nSenior Citizen Savings\nFixed Deposit", "\u{90f}\u{91a}\u{94d}\u{91b}\u{93f}\u{915} \u{92c}\u{91a}\u{924}\n\u{928}\u{93f}\u{92f}\u{92e}\u{93f}\u{924} \u{92c}\u{91a}\u{924}\n\u{915}\u{94d}\u{930}\u{92e}\u{93f}\u{915} \u{92c}\u{91a}\u{924}\n\u{928}\u{93e}\u{930}\u{940} \u{92c}\u{91a}\u{924}\n\u{92c}\u{93e}\u{932} \u{92c}\u{91a}\u{924}\n\u{91c}\u{947}\u{937}\u{94d}\u{920} \u{92c}\u{91a}\u{924}\n\u{92e}\u{941}\u{926}\u{94d}\u{926}\u{924}\u{940} \u{92c}\u{91a}\u{924}", 20],
            ["minor", "minor_age", "text", 0, "half", "Minor's age", "\u{928}\u{93e}\u{92c}\u{93e}\u{932}\u{915}\u{915}\u{94b} \u{909}\u{92e}\u{947}\u{930}", "", "", 21],
            ["minor", "guardian_name", "text", 0, "half", "Guardian's name", "\u{905}\u{92d}\u{93f}\u{92d}\u{93e}\u{935}\u{915}\u{915}\u{94b} \u{928}\u{93e}\u{92e}", "", "", 22],
            ["minor", "minor_relation", "text", 0, "half", "Minor's relation", "\u{928}\u{93e}\u{92c}\u{93e}\u{932}\u{915}\u{915}\u{94b} \u{928}\u{93e}\u{924}\u{93e}", "", "", 23],
            ["signatories", "account_type", "text", 0, "half", "Type of account", "\u{916}\u{93e}\u{924}\u{93e}\u{915}\u{94b} \u{92a}\u{94d}\u{930}\u{915}\u{93e}\u{930}", "", "", 24],
            ["signatories", "operation", "radio", 0, "half", "Account operation", "\u{916}\u{93e}\u{924}\u{93e} \u{938}\u{902}\u{91a}\u{93e}\u{932}\u{928}", "Single\nJoint\nOther", "\u{90f}\u{915}\u{932}\u{948}\n\u{938}\u{902}\u{92f}\u{941}\u{915}\u{94d}\u{924}\n\u{905}\u{928}\u{94d}\u{92f}", 25],
            ["signatories", "sign1_name", "text", 0, "half", "Signatory 1 - name", "\u{967}) \u{928}\u{93e}\u{92e}", "", "", 26],
            ["signatories", "sign1_file", "file", 0, "half", "Signatory 1 - thumbprint & signature", "\u{967}) \u{914}\u{902}\u{920}\u{93e} \u{91b}\u{93e}\u{92a}, \u{926}\u{938}\u{94d}\u{924}\u{916}\u{924}", "", "", 27],
            ["signatories", "sign2_name", "text", 0, "half", "Signatory 2 - name", "\u{968}) \u{928}\u{93e}\u{92e}", "", "", 28],
            ["signatories", "sign2_file", "file", 0, "half", "Signatory 2 - thumbprint & signature", "\u{968}) \u{914}\u{902}\u{920}\u{93e} \u{91b}\u{93e}\u{92a}, \u{926}\u{938}\u{94d}\u{924}\u{916}\u{924}", "", "", 29],
            ["signatories", "sign3_name", "text", 0, "half", "Signatory 3 - name", "\u{969}) \u{928}\u{93e}\u{92e}", "", "", 30],
            ["signatories", "sign3_file", "file", 0, "half", "Signatory 3 - thumbprint & signature", "\u{969}) \u{914}\u{902}\u{920}\u{93e} \u{91b}\u{93e}\u{92a}, \u{926}\u{938}\u{94d}\u{924}\u{916}\u{924}", "", "", 31],
            ["signatories", "sign4_name", "text", 0, "half", "Signatory 4 - name", "\u{96a}) \u{928}\u{93e}\u{92e}", "", "", 32],
            ["signatories", "sign4_file", "file", 0, "half", "Signatory 4 - thumbprint & signature", "\u{96a}) \u{914}\u{902}\u{920}\u{93e} \u{91b}\u{93e}\u{92a}, \u{926}\u{938}\u{94d}\u{924}\u{916}\u{924}", "", "", 33],
            ["signatories", "special_instruction", "textarea", 0, "full", "Special instructions for operating the account", "\u{916}\u{93e}\u{924}\u{93e} \u{938}\u{902}\u{91a}\u{93e}\u{932}\u{928}\u{915}\u{94b} \u{932}\u{93e}\u{917}\u{93f} \u{935}\u{93f}\u{936}\u{947}\u{937} \u{928}\u{93f}\u{930}\u{94d}\u{926}\u{947}\u{936}\u{928}", "", "", 34],
            ["declaration", "introducer_name", "text", 0, "half", "Introducer's name", "\u{92a}\u{930}\u{93f}\u{91a}\u{92f} \u{917}\u{930}\u{93e}\u{909}\u{928}\u{947}\u{915}\u{94b} \u{928}\u{93e}\u{92e}", "", "", 35],
            ["declaration", "introducer_sign", "file", 0, "half", "Introducer's signature", "\u{92a}\u{930}\u{93f}\u{91a}\u{92f} \u{917}\u{930}\u{93e}\u{909}\u{928}\u{947}\u{915}\u{94b} \u{926}\u{938}\u{94d}\u{924}\u{916}\u{924}", "", "", 36],
            ["declaration", "applicant_sign", "file", 1, "full", "Applicant's signature", "\u{928}\u{93f}\u{935}\u{947}\u{926}\u{915}\u{915}\u{94b} \u{939}\u{938}\u{94d}\u{924}\u{93e}\u{915}\u{94d}\u{937}\u{930}", "", "", 37],
            ["declaration", "consent", "check", 1, "full", "I confirm that the details above are correct, accept legal action if false, and will follow the cooperative's rules and terms.", "\u{92e}\u{93e}\u{925}\u{93f} \u{909}\u{932}\u{94d}\u{932}\u{947}\u{916}\u{93f}\u{924} \u{935}\u{93f}\u{935}\u{930}\u{923} \u{938}\u{939}\u{940} \u{91b}\u{928}\u{94d} \u{964} \u{92d}\u{941}\u{920}\u{94b} \u{92d}\u{90f} \u{915}\u{93e}\u{928}\u{941}\u{928} \u{92c}\u{92e}\u{94b}\u{91c}\u{93f}\u{92e} \u{938}\u{91c}\u{93e}\u{92f} \u{92d}\u{94b}\u{917}\u{94d}\u{928} \u{92e}\u{91e}\u{94d}\u{91c}\u{941}\u{930}\u{940} \u{91b}, \u{930} \u{938}\u{902}\u{938}\u{94d}\u{925}\u{93e}\u{915}\u{94b} \u{928}\u{93f}\u{92f}\u{92e} \u{924}\u{925}\u{93e} \u{936}\u{930}\u{94d}\u{924}\u{915}\u{94b} \u{92a}\u{942}\u{930}\u{94d}\u{923}\u{924} \u{92a}\u{93e}\u{932}\u{928}\u{93e} \u{917}\u{930}\u{94d}\u{928}\u{947}\u{91b}\u{941}/\u{91b}\u{94c}\u{902} \u{964}", "", "", 38],
        ];
        foreach ($fields as [$sec, $key, $type, $req, $width, $le, $ln, $oe, $on, $sort]) {
            DB::table('savings_form_fields')->updateOrInsert(['key' => $key], [
                'section_key' => $sec, 'type' => $type, 'is_required' => (bool) $req, 'width' => $width,
                'label_en' => $le, 'label_ne' => $ln, 'options_en' => $oe ?: null, 'options_ne' => $on ?: null,
                'sort_order' => $sort, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        DB::table('site_contents')->where('key', 'savings_cta')->where('button_url', '/documents')
            ->update(['button_url' => '/open-savings-account', 'updated_at' => $now]);
    }

    public function down(): void
    {
        DB::table('savings_form_fields')->truncate();
        DB::table('savings_form_sections')->truncate();
    }
};