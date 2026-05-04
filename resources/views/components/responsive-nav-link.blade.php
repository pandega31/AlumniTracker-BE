@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg border-l-4 border-teal-500 bg-teal-50 ps-3 pe-4 py-2 text-start text-base font-semibold text-teal-800 transition'
            : 'block w-full rounded-lg border-l-4 border-transparent ps-3 pe-4 py-2 text-start text-base font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
