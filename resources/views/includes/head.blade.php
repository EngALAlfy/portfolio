<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title')</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/dist/css/adminlte.min.css')}}">
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/select2/css/select2.min.css')}}">

  <!-- Bootstrap 4 RTL
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">
  -->
  <!-- Custom style for RTL -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/dist/css/custom.css')}}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
    <link href="{{  asset('assets/css/bootstrap-table.min.css') }}" rel="stylesheet"/>
    <link href="{{  asset('assets/css/bootstrap-datepicker.min.css') }}" rel="stylesheet"/>
    <link href="{{  asset('assets/css/bootstrap-table-sticky-header.css') }}" rel="stylesheet"/>

  <!-- jQuery -->
<script src="{{ asset('assets/adminLTE/plugins/jquery/jquery.min.js')}}"></script>

<!-- jquery ui -->
<link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/jquery-ui/jquery-ui.css')}}">
<!-- jquery taginput -->
<link rel="stylesheet" href="{{  asset('assets/adminLTE/plugins/jquery-tagsinput/jquery.tagsinput-revisited.min.css') }}">
<!-- summernote -->
<!-- include codemirror (codemirror.css, codemirror.js, xml.js, formatting.js) -->
<link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/codemirror.css">
<link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/theme/monokai.css">
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/codemirror.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/mode/html/html.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/mode/css/css.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/mode/xml/xml.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/mode/htmlmixed/htmlmixed.js"></script>
<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/2.36.0/formatting.js"></script>
<link rel="stylesheet" href="{{  asset('assets/adminLTE/plugins/summernote/summernote.css')}}">

<!-- picedit
<link rel="stylesheet" href="{{  asset('assets/css/picedit.css')}}">
-->

<!-- cropperJS -->
<link rel="stylesheet" href="{{  asset('assets/css/cropper.css')}}">

<!--toastr -->
<link rel="stylesheet" href="{{  asset('assets/adminLTE/plugins/toastr/toastr.css')}}">



<style>
    /* for horizontal scroll */
   /*
   .fixed-table-body{
        max-height: 500px;
        overflow-y: overlay!important;
    }
    */


    .error-page > .error-content {
        margin-left: unset!important;
    }

    .error-page > .headline {
        float: unset!important;
     }

     .bootstrap-table .fixed-table-container .table tbody tr .card-view .card-view-title {
        text-align: right!important;
     }

     .codeview  * {
        text-align: right!important;
     }
</style>

@stack('styles')
@yield('css')
