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
                        <a href="{{ route('downloads.file', $d) }}" class="btn btn-primary"><x-icon name="download" class="h-4 w-4" />{{ ui('common.download') }}</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection