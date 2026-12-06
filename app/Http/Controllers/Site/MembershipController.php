<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\MembershipApplicationRequest;
use App\Models\Category;
use App\Models\MembershipApplication;
use App\Services\MediaService;
use Illuminate\Support\Str;

class MembershipController extends Controller
{
    private const CORE = ['full_name', 'date_of_birth', 'gender', 'phone', 'email', 'occupation', 'membership_type_id'];
    private const FILES = ['document', 'voter_id_document', 'passport_document'];

    public function create()
    {
        return view('site.membership', ['types' => Category::ofType('membership')->get()]);
    }

    public function store(MembershipApplicationRequest $request)
    {
        $v = $request->safe()->except(['website', 'consent', ...self::FILES]);
        $data = array_intersect_key($v, array_flip(self::CORE));

        foreach (self::FILES as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = MediaService::storeFile($request->file($file), 'applications');
            }
        }

        $details = array_filter(
            array_diff_key($v, array_flip(self::CORE)),
            fn ($x) => $x !== null && $x !== '' && $x !== []
        );

        $data['permanent_address'] = $this->address($v, 'perm');
        $data['current_address'] = $this->address($v, 'temp') ?: null;
        $data['details'] = $details;

        $application = MembershipApplication::create($data + [
            'status' => 'pending',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('membership.thanks')->with('reference', $application->reference_no);
    }

    private function address(array $v, string $p): string
    {
        $ward = ! empty($v[$p.'_ward']) ? 'Ward '.$v[$p.'_ward'] : null;
        $parts = [$v[$p.'_tole'] ?? null, $v[$p.'_municipality'] ?? null, $ward, $v[$p.'_district'] ?? null, $v[$p.'_province'] ?? null];

        return Str::limit(implode(', ', array_filter($parts)), 250, '');
    }

    public function thanks()
    {
        $reference = session('reference');

        if (! $reference) {
            return redirect()->route('membership.create');
        }

        return view('site.membership-thanks', compact('reference'));
    }
}
