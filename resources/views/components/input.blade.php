<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
    <div class="mb-3">
        <label for="" class="form-label">{{ $label }}</label>
        <input type="{{$type}}" name="{{$name}}" class="form-control" id="name" value="{{ old('name') }}">
        <span class="text-danger">
            @error($name)
            {{ $message }}
            @enderror
        </span>

    </div>
</div>