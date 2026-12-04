@props(['type' => 'success'])

<div {{ $attributes->merge(['class' => $type === 'error' ? 'rounded bg-red-50 p-3 text-red-800' : 'rounded bg-emerald-50 p-3 text-emerald-800']) }}>
    {{ $slot }}
</div>
