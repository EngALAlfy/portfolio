<div class="form-group">

    @php
        $field_name = $field_name ??"new-image";
    @endphp
    <label>@lang('all.photo')</label>

    <input type="file" class="d-none" name="{{$field_name}}" id="{{$field_name}}" accept="image/*">


    <div id="{{$field_name}}-input-zone" data-toggle="tooltip" title="@lang('all.choose_photo')"
         class="row justify-content-center m-0"
         style="border: 1px dashed @error('image') red @enderror;border-radius: 10px;">
        <div class="col-md-12 d-flex justify-content-center align-items-center"
             style="cursor: pointer;height: {{ $height }}px;">
            <img style="max-height: {{ $height - 40 }}px;"
                 class="m-t-20 m-b-20 img-fluid" id="image-preview"
                 src="{{asset('assets/img/file-input-placeholder.png') }}">
        </div>
    </div>

    @error('image')
    <small class="form-text text-danger">{{$message}}</small>
    @enderror

    <small class="form-text text-muted">@lang('all.photo_allow_dim', ['height' => $height, 'width' => $width])</small>
    <small class="form-text text-muted">@lang('all.photo_allow_size')</small>
    <small class="form-text text-muted">@lang('all.photo_allow_mimes')</small>

</div>

@push('scripts')
    <script>
        $(function () {

            initPhotoEdit();

            $('#{{$field_name}}-input-zone').click(function () {
                $('#{{$field_name}}').click();
            });

        });

        function initPhotoEdit() {
            $('#{{$field_name}}').on('change', function () {
                const originalFile = this.files[0];

                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#image-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(originalFile);
            });
        }

    </script>
@endpush
