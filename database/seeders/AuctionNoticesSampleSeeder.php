<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Notice;
use Illuminate\Database\Seeder;

/**
 * SAMPLE auction notices (titles carry "(Sample)"). No real borrower, property, price or date is
 * used: square brackets mark what the administrator must fill in. Edit or delete them in
 * Admin → Auction Notices. Safe to run repeatedly (matched by English title).
 */
class AuctionNoticesSampleSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('type', 'notice')->where('name_en', 'Auction')->value('id');

        $items = [
            [
                'published_days_ago' => 3, 'expires_in_days' => 25, 'important' => true,
                'title_en' => 'Auction of mortgaged land for loan recovery (Sample)',
                'title_ne' => 'ऋण असुलीका लागि धितो राखिएको जग्गाको लिलाम सूचना (नमूना)',
                'body_en' => "Notice is hereby given that the following property, mortgaged against an unpaid loan, will be sold by public auction to recover the outstanding amount.\n\nProperty: land\nLocation: [add ward, municipality, district]\nPlot number: [add plot number]\nArea: [add area]\nStarting (reserve) price: [add amount]\n\nSealed bids: submit at the cooperative office by [add last date and time].\nAuction date and venue: [add date, time and venue]\n\nInterested parties may contact the office for details and inspection of the documents.\n\n(Sample notice. Replace every detail in square brackets before publishing.)",
                'body_ne' => "भुक्तानी हुन बाँकी ऋणको धितोमा राखिएको देहायको सम्पत्ति बाँकी रकम असुल गर्न सार्वजनिक लिलामीद्वारा बिक्री गरिने भएकोले सम्बन्धित सबैको जानकारीका लागि यो सूचना प्रकाशन गरिएको छ।\n\nसम्पत्ति: जग्गा\nठेगाना: [वडा, नगरपालिका, जिल्ला थप्नुहोस्]\nकित्ता नम्बर: [कित्ता नम्बर थप्नुहोस्]\nक्षेत्रफल: [क्षेत्रफल थप्नुहोस्]\nन्यूनतम (आधार) मूल्य: [रकम थप्नुहोस्]\n\nसिलबन्दी बोलकबोल: [अन्तिम मिति र समय थप्नुहोस्] भित्र संस्थाको कार्यालयमा पेस गर्नुपर्नेछ।\nलिलाम हुने मिति, समय र स्थान: [मिति, समय र स्थान थप्नुहोस्]\n\nइच्छुक पक्षले विवरण तथा कागजात हेर्न कार्यालयमा सम्पर्क गर्न सक्नुहुनेछ।\n\n(नमूना सूचना। प्रकाशन गर्नुअघि कोष्ठकमा रहेका सबै विवरण परिवर्तन गर्नुहोस्।)",
            ],
            [
                'published_days_ago' => 7, 'expires_in_days' => 18, 'important' => false,
                'title_en' => 'Auction of mortgaged vehicle (Sample)',
                'title_ne' => 'धितो राखिएको सवारी साधनको लिलाम सूचना (नमूना)',
                'body_en' => "A vehicle held as security against an unpaid loan will be sold by public auction.\n\nVehicle type and model: [add details]\nRegistration number: [add number]\nStarting (reserve) price: [add amount]\n\nBids must reach the cooperative office by [add last date and time].\nInspection of the vehicle: [add date, time and place]\n\n(Sample notice. Replace every detail in square brackets before publishing.)",
                'body_ne' => "भुक्तानी हुन बाँकी ऋणको धितोमा रहेको सवारी साधन सार्वजनिक लिलामीद्वारा बिक्री गरिनेछ।\n\nसवारी साधनको प्रकार र मोडेल: [विवरण थप्नुहोस्]\nदर्ता नम्बर: [नम्बर थप्नुहोस्]\nन्यूनतम (आधार) मूल्य: [रकम थप्नुहोस्]\n\nबोलकबोल [अन्तिम मिति र समय थप्नुहोस्] भित्र संस्थाको कार्यालयमा पुग्नुपर्नेछ।\nसवारी साधन निरीक्षण: [मिति, समय र स्थान थप्नुहोस्]\n\n(नमूना सूचना। प्रकाशन गर्नुअघि कोष्ठकमा रहेका सबै विवरण परिवर्तन गर्नुहोस्।)",
            ],
            [
                'published_days_ago' => 40, 'expires_in_days' => -10, 'important' => false,
                'title_en' => 'Auction notice: bidding closed (Sample)',
                'title_ne' => 'लिलाम सूचना: बोलकबोल अवधि सम्पन्न (नमूना)',
                'body_en' => "This is an example of an earlier auction notice whose bidding period has ended. Expired notices stay available for reference and are marked as expired.\n\nProperty: [add details]\nResult: [add outcome, if it is to be published]\n\n(Sample notice. Delete it or replace its details.)",
                'body_ne' => "यो पहिले प्रकाशित भएको र बोलकबोल अवधि सकिएको लिलाम सूचनाको उदाहरण हो। म्याद सकिएका सूचनाहरू सन्दर्भका लागि उपलब्ध रहन्छन् र म्याद सकिएको भनी चिनो लगाइन्छ।\n\nसम्पत्ति: [विवरण थप्नुहोस्]\nनतिजा: [प्रकाशन गर्नुपर्ने भए नतिजा थप्नुहोस्]\n\n(नमूना सूचना। यसलाई हटाउनुहोस् वा विवरण परिवर्तन गर्नुहोस्।)",
            ],
        ];

        foreach ($items as $row) {
            $notice = Notice::firstOrNew(['type' => Notice::AUCTION, 'title_en' => $row['title_en']]);
            $notice->fill([
                'category_id' => $category,
                'title_ne' => $row['title_ne'],
                'body_en' => $row['body_en'],
                'body_ne' => $row['body_ne'],
                'published_at' => now()->subDays($row['published_days_ago']),
                'expires_at' => now()->addDays($row['expires_in_days']),
                'is_important' => $row['important'],
                'is_published' => true,
            ])->save();
        }
    }
}
