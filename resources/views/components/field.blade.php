@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}{{ $required ? ' *' : '' }}</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if($required) required @endif
        {{ $attributes->class('field-input') }}
    >
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
