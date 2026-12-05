@props(['name' => 'images', 'label' => 'Images', 'multiple' => false, 'current' => []])
<label class="form-label">{{ $label }}</label>
<label class="upload-zone" for="{{ $name }}">
    <i class="fa-solid fa-cloud-arrow-up"></i><strong>Click to upload</strong> <span class="small d-block">PNG or JPG, up to 4&nbsp;MB</span>
    <input type="file" class="d-none" id="{{ $name }}" name="{{ $name }}{{ $multiple ? '[]' : '' }}" accept="image/*" @if($multiple) multiple @endif data-preview="#{{ $name }}-preview">
</label>
<div class="preview-grid" id="{{ $name }}-preview">
    @foreach ((array) $current as $src) <img src="{{ $src }}" alt="" onerror="this.style.display='none'"> @endforeach
</div>
