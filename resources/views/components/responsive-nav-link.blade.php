@props(['active' => false])

@php
$baseClasses = 'block w-full ps-4 pe-4 py-2 rounded-md text-base font-medium transition-all duration-200';
$activeClasses = 'text-yellow-300 bg-white/10';
$inactiveClasses = 'text-white hover:bg-white/10 hover:text-yellow-200';
@endphp

<a {{ $attributes->class([$baseClasses, $active ? $activeClasses : $inactiveClasses]) }}>
	{{ $slot }}
</a>
