<?php

namespace Database\Seeders;

use App\Models\ListItem;
use App\Support\AdminResources;
use Illuminate\Database\Seeder;

class HighlightsSeeder extends Seeder
{
    public function run(): void
    {
        $icons = AdminResources::ICONS;
        $items = [
            ['Trusted by Our Community', 'समुदायको विश्वास', 'users'],
            ['Growing Together Since 2006', '२००६ देखि सँगै बढ्दै', 'handshake'],
            ['Secure & Reliable Services', 'सुरक्षित र भरोसायोग्य सेवा', 'shield'],
            ['Building a Better Tomorrow', 'उज्यालो भोलिको निर्माण', 'chart'],
        ];
        foreach ($items as $i => [$en, $ne, $icon]) {
            $m = ListItem::firstOrNew(['type' => ListItem::HIGHLIGHT, 'title_en' => $en]);
            $m->forceFill([
                'title_ne' => $ne,
                'icon' => isset($icons[$icon]) ? $icon : null,
                'sort_order' => $i + 1,
                'is_active' => true,
            ])->save();
        }
    }
}
