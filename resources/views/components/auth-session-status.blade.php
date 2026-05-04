@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-teal-200 bg-teal-50 px-3 py-2 text-sm font-medium text-teal-700']) }}>
        {{ $status }}
    </div>
@endif
