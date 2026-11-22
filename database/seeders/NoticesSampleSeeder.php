<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Notice;
use Illuminate\Database\Seeder;

/**
 * SAMPLE notices (titles carry "(Sample)"). They contain no real dates, rates or amounts:
 * square brackets mark where the administrator must fill in the real details.
 * Edit or delete them in Admin → Notices. Safe to run repeatedly (matched by English title).
 */
class NoticesSampleSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $en) => Category::where('type', 'notice')->where('name_en', $en)->value('id');

        $items = [
            [
                'category' => 'Meeting', 'days_ago' => 2, 'important' => true,
                'title_en' => 'Annual General Assembly notice (Sample)',
                'title_ne' => 'वार्षिक साधारणसभा सम्बन्धी सूचना (नमूना)',
                'body_en' => "All members are hereby informed that the Annual General Assembly of the cooperative will be held as follows.\n\nDate: [add date]\nTime: [add time]\nVenue: [add venue]\n\nAgenda items and supporting documents will be shared with members in advance. All members are requested to attend on time.\n\n(Sample notice. Replace the details in square brackets before publishing.)",
                'body_ne' => "सम्पूर्ण सदस्यहरूलाई जानकारी गराइन्छ कि संस्थाको वार्षिक साधारणसभा देहाय बमोजिम हुनेछ।\n\nमिति: [मिति थप्नुहोस्]\nसमय: [समय थप्नुहोस्]\nस्थान: [स्थान थप्नुहोस्]\n\nछलफलका विषय तथा सम्बन्धित कागजात सदस्यहरूलाई अग्रिम रूपमा उपलब्ध गराइनेछ। सबै सदस्यहरूलाई समयमै उपस्थित हुन अनुरोध छ।\n\n(नमूना सूचना। प्रकाशन गर्नुअघि कोष्ठकमा रहेका विवरण परिवर्तन गर्नुहोस्।)",
            ],
            [
                'category' => 'Loan', 'days_ago' => 5, 'important' => false,
                'title_en' => 'Loan application guidelines for members (Sample)',
                'title_ne' => 'सदस्यहरूका लागि ऋण निवेदन सम्बन्धी जानकारी (नमूना)',
                'body_en' => "Members who wish to apply for a loan are advised to visit the cooperative office with the following:\n\n- A completed loan application form\n- Identity document and recent photograph\n- Supporting documents as required for the loan type\n\nInterest rates, limits and terms: [add official details]. Please contact the office for guidance.\n\n(Sample notice. Add the official requirements before publishing.)",
                'body_ne' => "ऋण लिन चाहने सदस्यहरूले देहायका कागजातसहित संस्थाको कार्यालयमा सम्पर्क गर्न अनुरोध छ।\n\n- भरिएको ऋण निवेदन फारम\n- परिचयपत्र तथा हालसालै खिचिएको फोटो\n- ऋणको प्रकार अनुसार आवश्यक सहायक कागजात\n\nब्याजदर, सीमा तथा सर्त: [आधिकारिक विवरण थप्नुहोस्]। थप जानकारीका लागि कार्यालयमा सम्पर्क गर्नुहोला।\n\n(नमूना सूचना। प्रकाशन गर्नुअघि आधिकारिक आवश्यकता थप्नुहोस्।)",
            ],
            [
                'category' => 'General', 'days_ago' => 9, 'important' => false,
                'title_en' => 'Office hours and holiday notice (Sample)',
                'title_ne' => 'कार्यालय समय तथा बिदा सम्बन्धी सूचना (नमूना)',
                'body_en' => "Members are informed that the office will remain open during regular working hours: [add hours].\n\nThe office will be closed on the following holidays: [add holidays].\n\n(Sample notice. Replace the details before publishing.)",
                'body_ne' => "सदस्यहरूलाई जानकारी गराइन्छ कि कार्यालय नियमित कार्य समय [समय थप्नुहोस्] मा खुला रहनेछ।\n\nनिम्न बिदाका दिनमा कार्यालय बन्द रहनेछ: [बिदा थप्नुहोस्]।\n\n(नमूना सूचना। प्रकाशन गर्नुअघि विवरण परिवर्तन गर्नुहोस्।)",
            ],
            [
                'category' => 'General', 'days_ago' => 14, 'important' => false,
                'title_en' => 'Update your member details (Sample)',
                'title_ne' => 'सदस्य विवरण अद्यावधिक गर्न अनुरोध (नमूना)',
                'body_en' => "All members are requested to keep their contact details, address and nominee information up to date with the cooperative office. Accurate records help us serve you better and keep your account secure.\n\n(Sample notice. Edit as needed before publishing.)",
                'body_ne' => "सबै सदस्यहरूलाई आफ्नो सम्पर्क विवरण, ठेगाना तथा हकवालाको जानकारी संस्थाको कार्यालयमा अद्यावधिक गराउन अनुरोध छ। सही अभिलेखले तपाईंलाई राम्रो सेवा दिन र खाता सुरक्षित राख्न मद्दत गर्छ।\n\n(नमूना सूचना। प्रकाशन गर्नुअघि आवश्यक परिमार्जन गर्नुहोस्।)",
            ],
            [
                'category' => 'General', 'days_ago' => 20, 'important' => false,
                'title_en' => 'Financial literacy awareness programme (Sample)',
                'title_ne' => 'वित्तीय साक्षरता जनचेतना कार्यक्रम (नमूना)',
                'body_en' => "The cooperative plans an awareness programme on saving, borrowing wisely and the principles of cooperation. Members and their families are welcome.\n\nDate: [add date]\nVenue: [add venue]\n\n(Sample notice. Replace the details before publishing.)",
                'body_ne' => "बचत, बुद्धिमानीपूर्वक ऋण लिने तथा सहकारीका सिद्धान्तबारे संस्थाले जनचेतना कार्यक्रम आयोजना गर्दैछ। सदस्य तथा उनीहरूका परिवारलाई स्वागत छ।\n\nमिति: [मिति थप्नुहोस्]\nस्थान: [स्थान थप्नुहोस्]\n\n(नमूना सूचना। प्रकाशन गर्नुअघि विवरण परिवर्तन गर्नुहोस्।)",
            ],
            [
                'category' => 'Meeting', 'days_ago' => 30, 'important' => false,
                'title_en' => 'Board meeting decisions summary (Sample)',
                'title_ne' => 'सञ्चालक समिति बैठकका निर्णयको सारांश (नमूना)',
                'body_en' => "A summary of the key decisions of the board meeting will be published here for the information of members.\n\nDecisions: [add decisions]\n\n(Sample notice. Replace the details before publishing.)",
                'body_ne' => "सञ्चालक समिति बैठकका प्रमुख निर्णयहरूको सारांश सदस्यहरूको जानकारीका लागि यहाँ प्रकाशित गरिनेछ।\n\nनिर्णयहरू: [निर्णय थप्नुहोस्]\n\n(नमूना सूचना। प्रकाशन गर्नुअघि विवरण परिवर्तन गर्नुहोस्।)",
            ],
        ];

        foreach ($items as $row) {
            $notice = Notice::firstOrNew(['type' => Notice::GENERAL, 'title_en' => $row['title_en']]);
            $notice->fill([
                'category_id' => $cat($row['category']),
                'title_ne' => $row['title_ne'],
                'body_en' => $row['body_en'],
                'body_ne' => $row['body_ne'],
                'published_at' => now()->subDays($row['days_ago']),
                'is_important' => $row['important'],
                'is_published' => true,
            ])->save();
        }
    }
}
