@php
    $k = $f->key;
    $name = 'f['.$k.']';
    $id = 'f_'.$k;
    $err = $errors->first('f.'.$k) ?: $errors->first('f.'.$k.'.*');
    $opts = $f->optionsList();
    $old = old('f.'.$k);
@endphp
<div class="{{ $f->width === 'half' ? '' : 'md:col-span-2' }}">
    @if ($f->type === 'check')
        <label class="flex items-start gap-3 rounded-xl bg-brand-50 p-4 text-sm">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked($old) @required($f->is_required) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-600">
            <span>{{ $f->tr('label') }} @if ($f->is_required)<span class="text-red-600">*</span>@endif</span>
        </label>
    @else
        <label class="label" for="{{ $id }}">{{ $f->tr('label') }} @if ($f->is_required)<span class="text-red-600">*</span>@endif</label>
        @if ($f->type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="3" maxlength="2000" @required($f->is_required) class="field {{ $err ? 'field-error' : '' }}">{{ $old }}</textarea>
        @elseif ($f->type === 'select')
            <select id="{{ $id }}" name="{{ $name }}" @required($f->is_required) class="field {{ $err ? 'field-error' : '' }}">
                <option value="">--</option>
                @foreach ($opts as $v => $l)<option value="{{ $v }}" @selected($old === $v)>{{ $l }}</option>@endforeach
            </select>
        @elseif ($f->type === 'radio')
            <div class="flex flex-wrap gap-x-6 gap-y-2 pt-1">
                @foreach ($opts as $v => $l)
                    <label class="inline-flex items-center gap-2 text-sm"><input type="radio" name="{{ $name }}" value="{{ $v }}" @checked($old === $v) @required($f->is_required) class="h-4 w-4 border-slate-300 text-brand-600">{{ $l }}</label>
                @endforeach
            </div>
        @elseif ($f->type === 'checks')
            <div @if ($f->is_required) data-req-group @endif class="grid gap-2 rounded-xl p-1 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($opts as $v => $l)
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"><input type="checkbox" name="{{ $name }}[]" value="{{ $v }}" @checked(in_array($v, (array) $old, true)) class="h-4 w-4 rounded border-slate-300 text-brand-600">{{ $l }}</label>
                @endforeach
            </div>
        @elseif ($f->type === 'file')
            <input type="file" id="{{ $id }}" name="{{ $name }}" accept=".jpg,.jpeg,.png,.pdf" @required($f->is_required) class="field {{ $err ? 'field-error' : '' }}">
            <p class="help">JPG, PNG or PDF, up to 4 MB.</p>
        @else
            <input type="{{ in_array($f->type, ['tel', 'number'], true) ? $f->type : 'text' }}" id="{{ $id }}" name="{{ $name }}" value="{{ $old }}" maxlength="255" @required($f->is_required) class="field {{ $err ? 'field-error' : '' }}" @if ($f->type === 'tel') inputmode="tel" @endif>
        @endif
    @endif
    @if ($err)<p class="err">{{ $err }}</p>@endif
</div>