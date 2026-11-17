@props(['size' => 'lg'])

@php
    $max = ['md' => 'max-w-3xl', 'lg' => 'max-w-7xl'][$size];
@endphp

<div class="py-8">
    <div {{ $attributes->merge(['class' => "mx-auto {$max} space-y-6 px-4 sm:px-6 lg:px-8"]) }}>
        {{ $slot }}
    </div>
</div>