<select {{ $attributes->merge(['class' => 'block w-full rounded-lg border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-blue-600 focus:ring-blue-600']) }}>
    {{ $slot }}
</select>