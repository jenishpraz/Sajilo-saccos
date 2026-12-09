<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Download;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $query = Download::active()->with('category')->ordered();

        if (($term = trim((string) $request->input('q'))) !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(fn ($w) => $w->where('title_en', 'like', $like)->orWhere('title_ne', 'like', $like)
                ->orWhere('description_en', 'like', $like));
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        return view('site.downloads', [
            'downloads' => $query->paginate(12)->withQueryString(),
            'categories' => Category::ofType('download')->get(),
        ]);
    }

    public function forms()
    {
        return $this->section(['Membership forms', 'Loan application forms'], 'Application Forms', 'आवेदन फारमहरू');
    }

    public function rawList()
    {
        return $this->section(['Raw member list'], 'Raw Member List', 'कच्चा सदस्य सूची');
    }

    private function section(array $names, string $en, string $ne)
    {
        $ids = Category::ofType('download')->whereIn('name_en', $names)->pluck('id');
        $downloads = Download::active()->with('category')->ordered()->whereIn('category_id', $ids)->get();

        return view('site.downloads-section', ['downloads' => $downloads, 'title' => app()->getLocale() === 'ne' ? $ne : $en]);
    }

    public function preview(Download $download)
    {
        $path = MediaService::absolutePath($download->file);
        abort_unless($download->is_active && $path && File::isFile($path) && strtolower(pathinfo($download->file, PATHINFO_EXTENSION)) === 'pdf', 404);

        return response()->file($path, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline']);
    }
    public function file(Download $download)
    {
        $path = MediaService::absolutePath($download->file);
        abort_unless($download->is_active && $path && File::isFile($path), 404);

        $download->increment('download_count');

        $name = (Str::slug($download->title_en) ?: 'document').'.'.pathinfo($download->file, PATHINFO_EXTENSION);

        return response()->download($path, $name);
    }
}
