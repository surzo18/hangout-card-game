<div class="form-group col-md-3">
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="text" class="form-control" id="{{ $name }}" name="{{ $name }}" value="{{ request($name) }}" placeholder="{{ $placeholder }}">
</div>
