<?php

namespace Database\Seeders;

use App\Models\LoanService;
use App\Support\AdminResources;
use Illuminate\Database\Seeder;

class LoansExtraSampleSeeder extends Seeder
{
    public function run(): void
    {
        $icons = AdminResources::ICONS;
        $next = (int) LoanService::max('sort_order');
        $items = [
            [
                'name_en' => 'Vehicle Loan (Sample)', 'name_ne' => 'सवारी साधन ऋण (नमूना)',
                'summary_en' => 'Sample loan to help members buy a vehicle.', 'summary_ne' => 'सदस्यहरूलाई सवारी साधन खरिद गर्न सहयोग गर्ने नमूना ऋण।',
                'rate' => 12.5, 'max' => 1500000, 'icon' => 'loan',
            ],
            [
                'name_en' => 'Agriculture Loan (Sample)', 'name_ne' => 'कृषि ऋण (नमूना)',
                'summary_en' => 'Sample loan to support farming and agri-business.', 'summary_ne' => 'कृषि तथा कृषि व्यवसायलाई सहयोग गर्ने नमूना ऋण।',
                'rate' => 10.0, 'max' => 500000, 'icon' => 'business',
            ],
        ];
        foreach ($items as $i => $d) {
            $m = LoanService::firstOrNew(['name_en' => $d['name_en']]);
            $m->forceFill([
                'name_ne' => $d['name_ne'],
                'summary_en' => $d['summary_en'],
                'summary_ne' => $d['summary_ne'],
                'description_en' => 'Sample entry. Replace with the official loan details. [Details to be added]',
                'description_ne' => 'नमूना विवरण। आधिकारिक ऋण विवरण यहाँ राख्नुहोस्। [विवरण थप्नुहोस्]',
                'interest_rate' => $d['rate'],
                'max_amount' => $d['max'],
                'icon' => isset($icons[$d['icon']]) ? $d['icon'] : null,
                'is_draft' => true,
                'is_active' => true,
                'sort_order' => $next + $i + 1,
            ])->save();
        }
    }
}
