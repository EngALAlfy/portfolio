@extends('layouts.blank')

@section('title')
    دكتور سي في
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/adminLTE/dist/css/adminlte.min.css') }}">
@endpush

@section('content')
    <div class="row justify-content-center  py-5">


        @foreach ($cvs as $cv)

                <div class="col-4  my-2 mx-2">
                    <a href="{{url("/") ."/". $cv->slug}}">
                    <div class="card card-widget widget-user">
                        <div class="widget-user-header bg-info">
                            <h3 class="widget-user-username">{{ $cv->user_name }}</h3>
                            <h5 class="widget-user-desc">{{ $cv->job_title }}</h5>
                        </div>
                        <div class="widget-user-image">
                            <img class="img-circle elevation-2"
                                src="{{ url('/') . '/storage/photos/' . $cv->slug . '/' . $cv->photo }}"
                                onerror="this.src='/assets/img/user.png'" alt="User Avatar">
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="description-block">
                                        <h5 class="description-header">{{ $cv->skills_count }}</h5>
                                        <span class="description-text">مهارات</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4 border-right">
                                    <div class="description-block">
                                        <h5 class="description-header">{{ $cv->works_count }}</h5>
                                        <span class="description-text">خبرات عمل</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-4">
                                    <div class="description-block">
                                        <h5 class="description-header">{{ $cv->projects_count }}</h5>
                                        <span class="description-text">مشاريع</span>
                                    </div>
                                    <!-- /.description-block -->
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
                        </div>
                    </div>
                </a>
                </div>

        @endforeach

    </div>
@endsection
