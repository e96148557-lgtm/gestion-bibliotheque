@props(['active' => false])

@php
$baseClasses = 'inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200';
$activeClasses = 'text-slate-900 bg-slate-100';
$inactiveClasses = 'text-slate-700 hover:bg-slate-100 hover:text-slate-900';
@endphp

<a {{ $attributes->class([$baseClasses, $active ? $activeClasses : $inactiveClasses]) }}>
	{{ $slot }}
</a>
