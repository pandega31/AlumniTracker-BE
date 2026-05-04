<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl bg-teal-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
