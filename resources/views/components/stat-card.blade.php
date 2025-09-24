<div {{ $attributes->merge(['class' => 'rounded-card border border-slate-200 bg-white shadow-sm p-4 transition-transform duration-200 hover:-translate-y-0.5 hover:shadow-md']) }}>
    <div class="flex items-center gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 text-indigo-700">
            {{ $icon ?? '📚' }}
        </span>
        <div class="min-w-0">
            <div class="text-xs font-medium tracking-wide text-slate-500 uppercase truncate">{{ $label ?? '' }}</div>
            <div class="text-slate-900 text-2xl font-semibold leading-tight">
                <span class="kpi-value" data-target="{{ is_numeric($value ?? null) ? (int) $value : '' }}">{{ $value ?? '' }}</span>
            </div>
            @isset($slot)
                <div class="mt-1 text-xs text-slate-500">{{ $slot }}</div>
            @endisset
        </div>
    </div>
</div>


