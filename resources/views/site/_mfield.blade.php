@php
    $opts = $name === 'membership_type_id' ? $types->mapWithKeys(fn ($t) => [$t->id => $t->name()])->all() : ($f['options'] ?? []);
    $req = $f['required'];
    $bad = $errors->has($name);
    $cls = $bad ? 'field field-error' : 'field';
@endphp
<div @class(['sm:col-span-2' => ! $f['col'] || in_array($f['type'], ['textarea', 'radio', 'checkbox'])])>
@if ($f['type'] === 'table')
<p class="label">{{ $f['label'] }}</p>
<div class="space-y-3">
@foreach ($f['rowlabels'] as $r => $rl)
<div class="rounded-xl border border-slate-200 p-3"><p class="mb-2 text-xs font-bold text-slate-500">{{ $rl }}</p>
<div class="grid gap-3 sm:grid-cols-2">
@foreach ($f['cols'] as $ck => $cl)
<input name="{{ $name }}[{{ $r }}][{{ $ck }}]" value="{{ old($name.'.'.$r.'.'.$ck) }}" placeholder="{{ $cl }}" aria-label="{{ $cl }}" maxlength="190" class="field">
@endforeach
</div></div>
@endforeach
</div>
@elseif (in_array($f['type'], ['radio', 'checkbox']))
<p class="label">{{ $f['label'] }} @if ($req)<span class="text-accent-500">*</span>@endif</p>
<div class="flex flex-wrap" style="gap:.75rem 1.5rem">
@foreach ($opts as $k => $l)
<label class="flex items-center text-sm" style="gap:.6rem;padding:.35rem 0"><input type="{{ $f['type'] }}" name="{{ $name }}{{ $f['type'] === 'checkbox' ? '[]' : '' }}" value="{{ $k }}" @required($req && $f['type'] === 'radio') @checked($f['type'] === 'checkbox' ? in_array($k, (array) old($name, [])) : (string) old($name) === (string) $k) class="h-4 w-4 border-slate-300 text-brand-600 focus:ring-brand-600">{{ $l }}</label>
@endforeach
</div>
@else
<label class="label" for="{{ $name }}">{{ $f['label'] }} @if ($req)<span class="text-accent-500">*</span>@endif</label>
@if ($f['type'] === 'select')
<select id="{{ $name }}" name="{{ $name }}" @required($req) class="{{ $cls }}">
<option value="">{{ ui('common.select') }}</option>
@foreach ($opts as $k => $l)<option value="{{ $k }}" @selected((string) old($name) === (string) $k)>{{ $l }}</option>@endforeach
</select>
@elseif ($f['type'] === 'textarea')
<textarea id="{{ $name }}" name="{{ $name }}" rows="3" maxlength="2000" @required($req) class="{{ $cls }}">{{ old($name) }}</textarea>
@elseif ($f['type'] === 'file')
<input id="{{ $name }}" type="file" name="{{ $name }}" accept=".pdf,.jpg,.jpeg,.png" class="{{ $cls }} file:mr-3 file:rounded-full file:border-0 file:bg-brand-100 file:px-4 file:py-1.5 file:text-sm file:font-semibold file:text-brand-700">
<p class="help">{{ ui('membership.document_help') }}</p>
@else
<input id="{{ $name }}" type="{{ $f['type'] }}" name="{{ $name }}" value="{{ old($name, $name === 'declaration_date' ? now()->toDateString() : '') }}" maxlength="190" @required($req) @if ($name === 'date_of_birth') max="{{ now()->subDay()->toDateString() }}" @endif @if ($f['type'] === 'number') min="0" step="any" inputmode="decimal" @endif class="{{ $cls }}">
@endif
@endif
@error($name)<p class="err">{{ $message }}</p>@enderror
</div>
