<!DOCTYPE html>
<html lang="{{$locale ?? "ar"}}" dir="{{ $rtl ? "rtl" : "ltr" }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" href="favicon.ico">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    @if($rtl)
    <link href="{{ asset('assets/website/plugins/bootstrap/css/bootstrap.rtl.css') }}" rel="stylesheet" />
    @else
    <link href="{{ asset('assets/website/plugins/bootstrap/css/bootstrap.css') }}" rel="stylesheet" />
    @endif
    <script defer src="{{ asset('assets/website/plugins/fontawesome/js/all.js')}}"></script>
    <!-- Theme CSS -->
    <link id="theme-style" rel="stylesheet" href="{{ asset('assets/website/css/styles.css') }}">


    @stack('styles')
    @yield('css')


</head>

<body>

  @yield('header')

    <div class="container sections-wrapper py-5">
        @yield('content')
    </div>

    <!-- ******FOOTER****** -->
    <footer class="footer">
        <div class="container text-center">
            <!--/* This template is free as long as you keep the attribution link below. Thank you for your support. :) If you'd like to use the template without the attribution, you can buy the commercial license via our website: themes.3rdwavemedia.com */-->
            <small class="copyright">Designed with <i class="fas fa-heart"></i> by <a
                    href="https://themes.3rdwavemedia.com" target="_blank">Xiaoying Riley</a> for developers</small>
        </div>
        <!--//container-->
    </footer>
    <!--//footer-->


    <!-- Javascript -->
      <!-- jQuery -->
<script src="{{ asset('assets/adminLTE/plugins/jquery/jquery.min.js')}}"></script>

    <script type="text/javascript" src="{{ asset('assets/website/plugins/popper.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/website/plugins/bootstrap/js/bootstrap.js') }}"></script>
    {{-- <script type="text/javascript" src="assets/plugins/vanilla-rss/dist/rss.global.min.js"></script> --}}
    <script type="text/javascript" src="{{ asset('assets/website/plugins/dark-mode-switch/dark-mode-switch.min.js')}}"></script>
    {{-- <!-- github calendar plugin -->
    <script type="text/javascript" src="assets/plugins/github-calendar/dist/github-calendar.min.js"></script>
    <!-- github activity plugin -->
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/mustache.js/0.7.2/mustache.min.js"></script>
    <script type="text/javascript" src="assets/plugins/github-activity/src/github-activity.js"></script>
    <!-- custom js --> --}}
    <script type="text/javascript" src="{{ asset('assets/website/js/main.js') }}"></script>

    @stack('scripts')
    @yield('js')

</body>

</html>
