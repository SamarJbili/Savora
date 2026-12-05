@props(['name', 'label', 'options' => [], 'selected' => null, 'placeholder' => null])
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <select name="{{ $name }}" id="{{ $name }}" {{ $attributes->merge(['class' => 'form-select']) }}>
        @if ($placeholder) <option value="">{{ $placeholder }}</option> @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected(old($name, $selected) == $key)>{{ $text }}</option>
        @endforeach
    </select>
</div>
