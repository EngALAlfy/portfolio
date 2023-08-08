<!DOCTYPE html >
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>طلبك غير موجود | 404</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/dist/css/adminlte.min.css')}}">

  <!-- Bootstrap 4 RTL
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">
  -->
  <!-- Custom style for RTL -->
  <link rel="stylesheet" href="{{ asset('assets/adminLTE/dist/css/custom.css')}}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('assets/adminLTE/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">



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

     .wrapper {
    background-color: #f4f6f9;
}

</style>

</head>
<body class="">
<div class="wrapper">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Main content -->
    <div class="content">

        <div class="error-page">
            <h2 class="headline text-warning">404</h2>

            <div class="error-content">
              <h3><i class="fas fa-exclamation-triangle text-warning"></i> اوبس! طلب غير موجود</h3>

              <p>
                لا نستطيع ايجاد الصفحه المطلوبه
                غير ذلك, بامكانك  <a href="/">العودة للرئيسية </a>
              </p>


            </div>
            <!-- /.error-content -->
          </div>
          <!-- /.error-page -->


    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

</div>
<!-- ./wrapper -->
</body>
</html>


