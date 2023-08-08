<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>


    <link href="{{  asset('assets/bootstrap/dist/css/bootstrap.css') }}" rel="stylesheet"/>
    <link href="{{  asset('assets/css/fontawesome/css/all.css') }}" rel="stylesheet"/>

    <!-- summernote -->
    <link rel="stylesheet" href="{{  asset('assets/adminLTE/plugins/summernote/summernote.css')}}">
</head>

<body>

<div class="container">
    @yield('content')
</div>

</body>
</html>
