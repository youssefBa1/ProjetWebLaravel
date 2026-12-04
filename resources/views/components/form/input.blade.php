@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-medium text-[#c1bdb5]">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           {{ $attributes->except('value')->merge(['class' => 'cp-input w-full']) }}>
    @error($name)
        <p class="text-sm text-red-300">{{ $message }}</p>
    @enderror
</div>
