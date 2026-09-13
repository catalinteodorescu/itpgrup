@props(['label', 'name', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => null])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}{{ $required ? ' *' : '' }}</label>
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        @if($required) required @endif
        {{ $attributes->class('field-input') }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
