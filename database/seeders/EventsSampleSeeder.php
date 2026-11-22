<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EventsSampleSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = null;
        try {
            $categoryId = Category::where('type', 'event')->orderBy('id')->value('id');
        } catch (\Throwable $e) {
            $categoryId = null;
        }

        $items = [
            [
                'title_en' => 'Financial Literacy Programme (Sample)',
                'title_ne' => 'वित्तीय साक्षरता कार्यक्रम (नमूना)',
                'days' => 10, 'span' => 0,
                'description_en' => 'Sample entry. Replace with the real programme details: topics, facilitator, time and registration. [Details to be added]',
                'description_ne' => 'नमूना विवरण। वास्तविक कार्यक्रमको विषय, प्रशिक्षक, समय र दर्ता विवरण यहाँ राख्नुहोस्। [विवरण थप्नुहोस्]',
            ],
            [
                'title_en' => 'Member Orientation Programme (Sample)',
                'title_ne' => 'सदस्य अभिमुखीकरण कार्यक्रम (नमूना)',
                'days' => 21, 'span' => 0,
                'description_en' => 'Sample entry. Replace with the real orientation schedule for new members. [Details to be added]',
                'description_ne' => 'नमूना विवरण। नयाँ सदस्यहरूका लागि वास्तविक अभिमुखीकरण तालिका यहाँ राख्नुहोस्। [विवरण थप्नुहोस्]',
            ],
            [
                'title_en' => 'Annual General Assembly (Sample)',
                'title_ne' => 'वार्षिक साधारण सभा (नमूना)',
                'days' => 45, 'span' => 0,
                'description_en' => 'Sample entry. Replace with the official date, agenda and notice once decided. [Details to be added]',
                'description_ne' => 'नमूना विवरण। मिति, एजेन्डा र सूचना निर्णय भएपछि यहाँ राख्नुहोस्। [विवरण थप्नुहोस्]',
            ],
            [
                'title_en' => 'Savings Awareness Campaign (Sample)',
                'title_ne' => 'बचत सचेतना अभियान (नमूना)',
                'days' => -20, 'span' => 2,
                'description_en' => 'Sample past activity. Replace with the real campaign summary. [Details to be added]',
                'description_ne' => 'नमूना विगतको गतिविधि। वास्तविक अभियानको सारांश यहाँ राख्नुहोस्। [विवरण थप्नुहोस्]',
            ],
        ];

        foreach ($items as $i) {
            $e = Event::firstOrNew(['title_en' => $i['title_en']]);
            $start = now()->addDays($i['days'])->startOfDay();
            $e->forceFill([
                'title_ne' => $i['title_ne'],
                'event_date' => $start->toDateString(),
                'end_date' => $i['span'] ? $start->copy()->addDays($i['span'])->toDateString() : null,
                'location_en' => '[Venue]',
                'location_ne' => '[स्थान]',
                'description_en' => $i['description_en'],
                'description_ne' => $i['description_ne'],
                'is_published' => true,
            ]);
            if ($categoryId) {
                $e->category_id = $categoryId;
            }
            $e->save();
        }
    }
}
