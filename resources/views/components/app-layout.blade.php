@props(['header' => null])

<x-layouts.app>
    @isset($header)
        @php($headerContent = $header)
    @endisset
    @if (isset($headerContent))
        @php(ob_start())
            {{ $headerContent }}
        @endphp
        @php($headerSlot = ob_get_clean())
    @endif
    @if (isset($headerSlot))
        @php($header = $headerSlot)
    @endif
    @php(ob_start())
        echo $__env->yieldContent('content');
    @endphp
    @php($slot = ob_get_clean())
    @include('layouts.app', ['header' => $header ?? null, 'slot' => $slot])
</x-layouts.app>
