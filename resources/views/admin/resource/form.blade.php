@extends('layouts.admin')
@php $editing = $model->exists; @endphp
@section('title', ($editing ? 'Edit ' : 'New ').strtolower($def['singular']))

@section('content')
<div class="mx-auto {{ $resource === 'website_notice' ? 'max-w-7xl' : 'max-w-5xl' }}">
    <a href="{{ route('admin.resource.index', $resource) }}" class="mb-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-700"><x-icon name="chevron-left" class="h-4 w-4" />Back to {{ strtolower($def['label']) }}</a>

    @php
        $noticePublished = session()->hasOldInput()
            ? (bool) old('is_published', false)
            : (bool) $model->is_published;
        $noticeTitle = old('title_en', $model->title_ne ?: $model->title_en);
        $noticeBody = old('body_en', $model->body_ne ?: $model->body_en);
    @endphp
    <form method="POST" enctype="multipart/form-data" data-loading="Saving…"
          action="{{ $editing ? route('admin.resource.update', [$resource, $model->id]) : route('admin.resource.store', $resource) }}"
          @if ($resource === 'website_notice') data-notice-editor data-notice-editing="{{ $editing ? 'true' : 'false' }}" @endif class="card p-5 sm:p-8">
        @csrf
        @if ($editing) @method('PUT') @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-bold">Please correct the highlighted fields.</p>
            </div>
        @endif

        @if ($resource === 'website_notice')
            <div class="grid items-start gap-8 xl:grid-cols-2">
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($def['fields'] as $f)
                        @php
                            $name = $f['name'];
                            $stored = $editing
                                ? ($model->getAttribute($name) ?? ($f['default'] ?? null))
                                : ($f['default'] ?? null);
                            if ($name === 'title_en') {
                                $stored = $model->title_ne ?: $stored;
                            } elseif ($name === 'body_en') {
                                $stored = $model->body_ne ?: $stored;
                            }
                            $value = $f['type'] === 'checkbox'
                                ? (session()->hasOldInput() ? (bool) old($name, false) : (bool) $stored)
                                : (in_array($f['type'], ['image', 'file']) ? null : old($name, $stored));
                            $current = in_array($f['type'], ['image', 'file']) && $editing ? $model->getAttribute($name) : null;
                        @endphp
                        @include('admin.partials.field', ['f' => $f, 'value' => $value, 'current' => $current, 'locked' => $editing && ! empty($f['locked_on_edit'])])
                    @endforeach
                </div>

                <aside class="min-w-0 xl:sticky xl:top-24">
                    <h2 class="mb-2 text-sm font-bold text-slate-800">Live notice preview</h2>
                    <p class="mb-3 text-xs text-slate-500">This is the same fixed design visitors will see on the website.</p>
                    <div class="max-h-[75dvh] overflow-y-auto rounded-xl border border-slate-200 bg-slate-100 p-2 sm:p-3">
                        <x-notice-design
                            :title="$noticeTitle"
                            :body="$noticeBody"
                            :image="$model->image ? public_url($model->image) : null"
                            :notice-logo="$model->notice_logo"
                            :cooperative-name="old('cooperative_name', $model->cooperative_name)"
                            :cooperative-tagline="old('cooperative_tagline', $model->cooperative_tagline)"
                            :header-text="old('header_text', $model->header_text)"
                            :signature-name="old('signature_name', $model->signature_name)"
                            :signature-designation="old('signature_designation', $model->signature_designation)"
                            :footer-text="old('footer_text', $model->footer_text)"
                            :contact-address="old('contact_address', $model->contact_address)"
                            :contact-phone="old('contact_phone', $model->contact_phone)"
                            :contact-email="old('contact_email', $model->contact_email)"
                            :contact-website="old('contact_website', $model->contact_website)"
                            :preview="true"
                        />
                    </div>
                </aside>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($def['fields'] as $f)
                    @php
                        $name = $f['name'];
                        $stored = $editing ? $model->getAttribute($name) : ($f['default'] ?? null);
                        $value = $f['type'] === 'checkbox'
                            ? (session()->hasOldInput() ? (bool) old($name, false) : (bool) $stored)
                            : (in_array($f['type'], ['image', 'file']) ? null : old($name, $stored));
                        $current = in_array($f['type'], ['image', 'file']) && $editing ? $model->getAttribute($name) : null;
                    @endphp
                    @include('admin.partials.field', ['f' => $f, 'value' => $value, 'current' => $current, 'locked' => $editing && ! empty($f['locked_on_edit'])])
                @endforeach
            </div>
        @endif

        @if ($resource === 'banners' && $editing)
            <div class="mt-6 rounded-xl border border-slate-200 p-4">
                <p class="label">More banner images (each becomes its own slide)</p>
                @if (! empty($model->extra_images))
                    <div class="mb-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($model->extra_images as $p)
                            <label class="block text-xs"><img src="{{ public_url($p) }}" alt="" class="aspect-video w-full rounded-lg object-cover"><span class="mt-1 flex items-center gap-1.5 text-slate-600"><input type="checkbox" name="remove_extra[]" value="{{ $p }}" class="rounded border-slate-300">Remove</span></label>
                        @endforeach
                    </div>
                @endif
                <input type="file" id="extra_images" name="extra_images[]" multiple accept="image/jpeg,image/png,image/webp" class="field file:mr-3 file:rounded-md file:border-0 file:bg-brand-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-brand-800">
                <div id="extra_prev" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                <p class="help">Select several at once. Existing images are kept unless you tick Remove.</p>
            </div>
            <script>document.getElementById('extra_images').addEventListener('change',function(e){var w=document.getElementById('extra_prev');w.innerHTML='';Array.from(e.target.files).forEach(function(f){var i=document.createElement('img');i.src=URL.createObjectURL(f);i.className='aspect-video w-full rounded-lg object-cover';w.appendChild(i);});});</script>
        @endif

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">
            <button type="submit" @if ($resource === 'website_notice') data-notice-submit @endif class="btn btn-primary px-8">{{ $resource === 'website_notice' ? ($noticePublished ? 'Save and publish' : 'Save as draft') : ($editing ? 'Save changes' : 'Create') }}</button>
            <a href="{{ route('admin.resource.index', $resource) }}" class="btn bg-slate-100 text-slate-700 hover:bg-slate-200">Cancel</a>
        </div>
    </form>
</div>
@endsection
