@props(['type' => 'success'])

<div {{ $attributes->merge(['class' => $type === 'error' ? 'rounded-xl border border-red-300/20 bg-red-300/10 p-4 text-red-200' : 'rounded-xl border border-emerald-300/20 bg-emerald-300/10 p-4 text-emerald-200']) }}>
    {{ $slot }}
</div>
