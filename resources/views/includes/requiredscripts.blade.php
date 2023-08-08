<!-- REQUIRED SCRIPTS -->

<!-- Bootstrap 4 -->
<script src="{{ asset('assets/adminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('assets/adminLTE/plugins/moment/moment.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('assets/adminLTE/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/adminLTE/dist/js/adminlte.js')}}"></script>
{{-- <!-- Select2 -->
<script src="{{ asset('assets/adminLTE/plugins/select2/js/select2.full.min.js')}}"></script> --}}


<script src="{{  asset('assets/js/FileSaver/FileSaver.min.js') }}"></script>

<script src="{{  asset('assets/js/js-xlsx/xlsx.core.min.js') }}"></script>

<script src="{{  asset('assets/js/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{  asset('assets/js/pdfmake/mirza_fonts.js') }}"></script>

<script src="{{  asset('assets/js/html2canvas/html2canvas (1).js') }}"></script>

<script src="{{  asset('assets/js/tableExport.js') }}"></script>

<script src="{{  asset('assets/js/bootstrap-table.min.js') }}"></script>
<script src="{{  asset('assets/js/bootstrap-table-print.min.js') }}"></script>
<script src="{{  asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{  asset('assets/js/bootstrap-table-filter-control.min.js')}}"></script>
<script src="{{  asset('assets/js/bootstrap-table-export.min.js')}}"></script>
<script src="{{  asset('assets/js/bootstrap-table-sticky-header.min.js')}}"></script>
<script src="{{  asset('assets/js/bootstrap-table-mobile.min.js')}}"></script>

{{-- <!-- jquery-validation -->
<script src="{{  asset('assets/adminLTE/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{  asset('assets/adminLTE/plugins/jquery-validation/localization/messages_ar.js') }}"></script>
<script src="{{  asset('assets/adminLTE/plugins/jquery-validation/additional-methods.min.js') }}"></script> --}}

{{-- <!-- jquery ui -->
<script src="{{  asset('assets/adminLTE/plugins/jquery-ui/jquery-ui.js') }}"></script>
<!-- jquery taginput -->
<script src="{{  asset('assets/adminLTE/plugins/jquery-tagsinput/jquery.tagsinput-revisited.min.js') }}"></script>
<!-- summer notes -->
<script src="{{  asset('assets/adminLTE/plugins/summernote/summernote.js') }}"></script>
<script src="{{  asset('assets/adminLTE/plugins/summernote/lang/summernote-ar-AR.js') }}"></script>
<!-- picedit
<script src="{{  asset('assets/js/picedit.js') }}"></script>
 --> --}}

<!-- toastr -->
<script src="{{  asset('assets/adminLTE/plugins/toastr/toastr.min.js') }}"></script>

    <!-- on loading scripts -->
    <script>

        // $(function(){
        //     //Initialize Select2 Elements
        //     $('.select2').select2()
        // });


    function userFormat(value) {
        if(!value) return "--";

        var userHtml = `<a target="_blank" class="btn btn-outline-primary" href="/admin/users/${value.id}">${value.name}</a>`;

        return userHtml;
    }



    </script>


@stack('scripts')

@yield('js')

