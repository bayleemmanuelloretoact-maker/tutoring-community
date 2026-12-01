<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-plmun-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-plmun-600 focus:bg-plmun-600 active:bg-plmun-800 focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
