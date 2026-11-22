<?php

namespace Database\Seeders;

use App\Models\ListItem;
use Illuminate\Database\Seeder;

/**
 * Detailed, generic objectives for a savings & credit cooperative.
 * No figures, rates or legal claims: everything is editable in Admin → Objectives.
 * Safe to run repeatedly (matched by English title; existing rows are updated, not duplicated).
 */
class ObjectivesDetailSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'Encourage the habit of regular saving among members.',
                'सदस्यहरूमा नियमित बचतको बानी विकास गर्ने।',
                'We help members build a disciplined saving habit through simple, flexible plans, so that even small regular deposits grow into a dependable financial cushion for family needs, education, health emergencies and future goals.',
                'सरल र लचिला बचत योजनामार्फत सदस्यहरूमा अनुशासित बचतको बानी बसाल्न हामी सहयोग गर्छौं, जसले साना नियमित जम्माहरूलाई पनि पारिवारिक आवश्यकता, शिक्षा, स्वास्थ्य आकस्मिकता र भविष्यका लक्ष्यका लागि भरपर्दो आर्थिक आधारमा बदल्छ।',
                'savings',
            ],
            [
                'Provide affordable and timely credit for members\' needs.',
                'सदस्यहरूको आवश्यकता अनुसार सुलभ र समयमै ऋण उपलब्ध गराउने।',
                'Members can borrow for productive and genuine needs such as business, agriculture, housing, education and emergencies, with a clear application process, fair terms and decisions made without unnecessary delay.',
                'सदस्यहरूले व्यवसाय, कृषि, आवास, शिक्षा र आकस्मिक आवश्यकता जस्ता उत्पादनमूलक र वास्तविक कामका लागि स्पष्ट आवेदन प्रक्रिया, उचित सर्त र अनावश्यक ढिलाइ नगरी गरिने निर्णयसहित ऋण लिन सक्छन्।',
                'loan',
            ],
            [
                'Support the economic and social development of members.',
                'सदस्यहरूको आर्थिक तथा सामाजिक विकासमा सहयोग गर्ने।',
                'Beyond financial services, the cooperative works to improve members\' livelihoods and wellbeing by supporting small enterprises, self-employment and community-level social initiatives.',
                'आर्थिक सेवाभन्दा पर, साना उद्यम, स्वरोजगार र सामुदायिक स्तरका सामाजिक पहलहरूलाई सहयोग गरेर सदस्यहरूको जीविकोपार्जन र समग्र कल्याण सुधार्न सहकारीले काम गर्छ।',
                'users',
            ],
            [
                'Practise transparency, accountability and good governance.',
                'पारदर्शिता, जवाफदेहिता र सुशासनको अभ्यास गर्ने।',
                'Decisions are taken openly through elected committees and the general assembly. Accounts are kept accurately, information is shared with members on time, and every office-bearer remains answerable to the membership.',
                'निर्णयहरू निर्वाचित समिति तथा साधारणसभामार्फत खुला रूपमा गरिन्छन्। लेखा सही रूपमा राखिन्छ, सदस्यहरूलाई जानकारी समयमै उपलब्ध गराइन्छ र हरेक पदाधिकारी सदस्यप्रति जवाफदेही रहन्छन्।',
                'shield',
            ],
            [
                'Safeguard member savings and manage risk prudently.',
                'सदस्यको बचतको सुरक्षा गर्दै जोखिमको विवेकपूर्ण व्यवस्थापन गर्ने।',
                'Member deposits are handled with care. We lend responsibly, follow sound internal policies and monitor repayments regularly so that members\' savings stay protected and the cooperative remains financially stable.',
                'सदस्यहरूको जम्मा रकम सावधानीपूर्वक व्यवस्थापन गरिन्छ। जिम्मेवारीपूर्वक ऋण लगानी गर्ने, सुदृढ आन्तरिक नीति पालना गर्ने र किस्ता असुलीको नियमित अनुगमन गर्ने गरी सदस्यको बचत सुरक्षित र संस्था आर्थिक रूपमा स्थिर राखिन्छ।',
                'target',
            ],
            [
                'Promote financial literacy and cooperative education.',
                'वित्तीय साक्षरता र सहकारी शिक्षाको प्रवर्द्धन गर्ने।',
                'We organise awareness sessions and share simple guidance on budgeting, saving, borrowing wisely and the principles of cooperation, so members can make confident and informed financial decisions.',
                'बजेट बनाउने, बचत गर्ने, बुद्धिमानीपूर्वक ऋण लिने तथा सहकारीका सिद्धान्तबारे जनचेतनामूलक कार्यक्रम र सरल मार्गदर्शन उपलब्ध गराई सदस्यहरूलाई आत्मविश्वासका साथ सूचित आर्थिक निर्णय लिन सक्षम बनाउँछौं।',
                'education',
            ],
            [
                'Ensure inclusion of women, youth and marginalised groups.',
                'महिला, युवा तथा सीमान्तकृत वर्गको समावेशीकरण सुनिश्चित गर्ने।',
                'Membership and leadership are open to everyone in the community. We encourage the active participation of women, young people and disadvantaged groups in savings, credit, committees and decision-making.',
                'सदस्यता र नेतृत्व समुदायका सबैका लागि खुला छन्। बचत, ऋण, समिति र निर्णय प्रक्रियामा महिला, युवा तथा विपन्न वर्गको सक्रिय सहभागितालाई हामी प्रोत्साहन गर्छौं।',
                'handshake',
            ],
            [
                'Deliver prompt, courteous and member-first service.',
                'छिटो, विनम्र र सदस्यलाई प्राथमिकता दिने सेवा प्रदान गर्ने।',
                'Every member is treated with respect. We aim to keep procedures simple, respond to queries promptly and continuously improve our counter, digital and outreach services based on member feedback.',
                'हरेक सदस्यलाई सम्मानपूर्वक व्यवहार गरिन्छ। प्रक्रिया सरल राख्ने, जिज्ञासाको छिटो जवाफ दिने र सदस्यका सुझावका आधारमा काउन्टर, डिजिटल तथा सम्पर्क सेवा निरन्तर सुधार्ने हाम्रो लक्ष्य हो।',
                'heart',
            ],
            [
                'Strengthen the cooperative through sound management and growth.',
                'सुदृढ व्यवस्थापन र विस्तारमार्फत सहकारीलाई सशक्त बनाउने।',
                'We build a capable team and reliable systems, plan growth carefully and expand services and reach step by step, so the cooperative can serve more members for many years to come.',
                'सक्षम टोली र भरपर्दो प्रणाली निर्माण गर्दै, वृद्धिको योजना सावधानीपूर्वक बनाएर सेवा र पहुँचलाई चरणबद्ध रूपमा विस्तार गर्ने, जसले आगामी वर्षहरूमा थप सदस्यलाई सेवा दिन सहकारीलाई सक्षम बनाओस्।',
                'building',
            ],
            [
                'Comply with the cooperative law, regulations and ethical practice.',
                'सहकारी ऐन, नियमावली तथा नैतिक आचरणको पालना गर्ने।',
                'The cooperative operates in line with applicable cooperative laws, its own bylaws and the decisions of its general assembly, and upholds honesty and fairness in all its dealings.',
                'लागू हुने सहकारी ऐन, आफ्नो विधान तथा साधारणसभाका निर्णयअनुसार संस्था सञ्चालन गरिन्छ र सबै कारोबारमा इमानदारी र निष्पक्षता कायम राखिन्छ।',
                'award',
            ],
        ];

        foreach ($items as $i => [$titleEn, $titleNe, $descEn, $descNe, $icon]) {
            // Go through the model so the content cache is refreshed on save.
            $item = ListItem::firstOrNew(['type' => ListItem::OBJECTIVE, 'title_en' => $titleEn]);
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
