@extends('layouts.admin')
@section('title', 'Add several banners')
@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ route('admin.banners.bulk.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="images">Banner images (select several)</label>
            <input id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required class="field">
            <p class="help">Wide images (about 1920x900) work best. Each image becomes one active banner, titled from its file name. Edit titles and order afterwards.</p>
            @error('images')<p class="err">{{ $message }}</p>@enderror
            @error('images.*')<p class="err">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary">Upload banners</button>
        <a href="{{ route('admin.resource.index', 'banners') }}" class="btn btn-outline">Cancel</a>
    </form>
</div>
@endsection