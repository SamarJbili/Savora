@props(['name', 'label', 'type' => 'text', 'icon' => null, 'value' => '', 'placeholder' => ''])
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <div class="input-icon">
        @if ($icon) <i class="fa-solid {{ $icon }}"></i> @endif
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'form-control '.($errors->has($name) ? 'is-invalid' : '')]) }}>
        @if ($type === 'password') <button type="button" class="toggle-password" aria-label="Show password"><i class="fa-regular fa-eye"></i></button> @endif
    </div>
    @error($name) <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>
