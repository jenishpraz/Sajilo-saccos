@extends('layouts.site')
@section('title', $title)

@section('content')
<x-page-hero :title="$title" />
<section class="section">
    <div class="container-x max-w-5xl">
        @if ($downloads->isEmpty())
            <x-empty-state icon="download" :title="ui('downloads.none')" />
        @else
            <div class="space-y-3">
                @foreach ($downloads as $d)
                    <div class="card flex flex-wrap items-center gap-4 p-4 sm:p-5">
                        <span class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-brand-100 text-brand-800"><x-icon name="file" class="h-5 w-5" /><span class="text-[10px] font-extrabold">{{ $d->extension() }}</span></span>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-extrabold">{{ $d->tr('title') }}</h2>
                            @if ($d->sizeLabel())<p class="mt-0.5 text-xs text-slate-500">{{ $d->sizeLabel() }}</p>@endif
                            @if ($d->tr('description'))<p class="mt-1 text-sm text-slate-600">{{ $d->tr('description') }}</p>@endif
                        </div>
                        <span class="flex flex-wrap items-center gap-2">@if (strtolower(pathinfo($d->file, PATHINFO_EXTENSION)) === 'pdf')<a href="{{ route('downloads.preview', $d) }}" target="_blank" rel="noopener" class="btn btn-outline">{{ app()->getLocale() === 'ne' ? "\u{0939}\u{0947}\u{0930}\u{094D}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}" : 'Preview' }}</a>@endif<a href="{{ route('downloads.file', $d) }}" class="btn btn-primary"><x-icon name="download" class="h-4 w-4" />{{ ui('common.download') }}</a></span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection