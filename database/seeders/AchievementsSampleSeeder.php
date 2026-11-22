<?php

namespace Database\Seeders;

use App\Models\ListItem;
use Illuminate\Database\Seeder;

/**
 * SAMPLE institutional achievements. They are placeholders (titles carry "(Sample)")
 * with no dates, figures or awards. Replace each from Admin → Institutional Achievements.
 * Safe to run repeatedly (matched by English title).
 */
class AchievementsSampleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'Cooperative established and registered (Sample)',
                'सहकारी स्थापना तथा दर्ता (नमूना)',
                'Sample entry: add the year of establishment and registration details here.',
                'नमूना विवरण: यहाँ स्थापना साल र दर्ता सम्बन्धी विवरण थप्नुहोस्।',
                'building',
            ],
            [
                'Growing membership base (Sample)',
                'सदस्य संख्यामा निरन्तर वृद्धि (नमूना)',
                'Sample entry: describe how membership has grown, with the official member count once confirmed.',
                'नमूना विवरण: सदस्य संख्या कसरी बढ्यो भन्ने कुरा, आधिकारिक संख्या पुष्टि भएपछि, यहाँ लेख्नुहोस्।',
                'users',
            ],
            [
                'Regular savings and credit services to members (Sample)',
                'सदस्यहरूलाई नियमित बचत तथा ऋण सेवा (नमूना)',
                'Sample entry: summarise the savings and loan services delivered, with verified figures if available.',
                'नमूना विवरण: उपलब्ध गराइएका बचत तथा ऋण सेवाको सारांश, प्रमाणित तथ्याङ्कसहित, यहाँ लेख्नुहोस्।',
                'savings',
            ],
            [
                'Annual general assembly and member participation (Sample)',
                'वार्षिक साधारणसभा तथा सदस्य सहभागिता (नमूना)',
                'Sample entry: note the assemblies held and how members take part in decisions.',
                'नमूना विवरण: सम्पन्न साधारणसभा र निर्णयमा सदस्यको सहभागिताबारे यहाँ उल्लेख गर्नुहोस्।',
                'handshake',
            ],
            [
                'Awards and recognition (Sample)',
                'पुरस्कार तथा सम्मान (नमूना)',
                'Sample entry: list any awards or recognition actually received, with the awarding body and year.',
                'नमूना विवरण: वास्तवमा प्राप्त पुरस्कार वा सम्मान, प्रदान गर्ने निकाय र सालसहित, यहाँ सूचीबद्ध गर्नुहोस्।',
                'award',
            ],
            [
                'Community and social initiatives (Sample)',
                'सामुदायिक तथा सामाजिक पहल (नमूना)',
                'Sample entry: describe community programmes, awareness sessions or social support carried out.',
                'नमूना विवरण: सञ्चालन गरिएका सामुदायिक कार्यक्रम, चेतनामूलक सत्र वा सामाजिक सहयोगबारे यहाँ लेख्नुहोस्।',
                'heart',
            ],
        ];

        foreach ($items as $i => [$titleEn, $titleNe, $descEn, $descNe, $icon]) {
            // Go through the model so the content cache is refreshed on save.
            $item = ListItem::firstOrNew(['type' => ListItem::ACHIEVEMENT, 'title_en' => $titleEn]);
            $item->fill([
                'title_ne' => $titleNe,
                'description_en' => $descEn,
                'description_ne' => $descNe,
                'icon' => $icon,
                'sort_order' => $i + 1,
                'is_active' => true,
            ])->save();
        }
    }
}
