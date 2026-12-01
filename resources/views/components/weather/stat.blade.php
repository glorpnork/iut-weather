@props(['label'])

<div {{ $attributes->class('bg-white p-4') }}>
    <dt class="text-sm text-slate-600">{{ $label }}</dt>
    <dd class="mt-1 text-xl font-semibold">{{ $slot }}</dd>
</div>
