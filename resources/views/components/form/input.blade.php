@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-medium text-stone-700">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           {{ $attributes->except('value')->merge(['class' => 'w-full rounded border border-stone-300 bg-white px-3 py-2']) }}>
    @error($name)
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
