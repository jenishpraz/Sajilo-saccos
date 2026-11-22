<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerBulkController extends Controller
{
    public function create()
    {
        return view('admin.banners-bulk');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => ['required', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $order = (int) Banner::max('sort_order');
        $n = 0;
        foreach ($request->file('images') as $file) {
            $title = Str::limit(Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 180, '');
            $b = new Banner();
            $b->forceFill([
                'title_en' => $title, 'title_ne' => $title,
                'image' => MediaService::storeImage($file, 'banners', 1920),
                'sort_order' => ++$order, 'is_active' => true,
            ])->save();
            $n++;
        }
        return redirect()->route('admin.resource.index', 'banners')->with('success', $n.' banner(s) added.');
    }
}