@props(['label', 'name', 'value' => null, 'required' => false, 'rows' => 3])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}{{ $required ? ' *' : '' }}</label>
    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        @if($required) required @endif
        {{ $attributes->class('field-input') }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
