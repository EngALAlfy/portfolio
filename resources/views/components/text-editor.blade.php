<div class="form-group">
    <label>حول</label>
    <textarea id="summernote" name="about">
        {!!old('about')!!}
    </textarea>
</div>

<style>

    .note-toolbar{
        direction: ltr !important;
    }

</style>

<!-- summer notes -->
<script src="{{  asset('assets/adminLTE/plugins/summernote/summernote.js') }}"></script>
<script src="{{  asset('assets/adminLTE/plugins/summernote/lang/summernote-ar-AR.js') }}"></script>

@push('scripts')
<script> $('#summernote').summernote({
    lang: 'ar-AR',
    placeholder: 'ادخل  نبذة عن نفسك',
    addDefaultFonts: false,
    fontNames: ['cairo' , 'alhurra'],
    focus: false,
 });</script>
@endpush
