@extends('layout.panel')

@section('title')
@lang('all.home')
@endsection

@section('page_title')
@lang('all.home')
@endsection


@section('breadcrumb_title')
@lang('all.home')
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-6 col-sm-3 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fa fa-th-list"
                        ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.projects_count")</span>
                    <span class="info-box-number">
                        {{ $projects_count }}
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fa fa-th-list"
                        ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.projects_count")</span>
                    <span class="info-box-number">
                        {{ $projects_count }}
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-6 col-sm-3 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fa fa-th-list"
                        ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.projects_count")</span>
                    <span class="info-box-number">
                        {{ $projects_count }}
                    </span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-6 col-sm-4 col-md-4">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fa fa-list"
                    ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.skills_count")</span>
                    <span class="info-box-number">{{ $skills_count }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-6 col-sm-4 col-md-4">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fa fa-box-open"
                    ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.contacts_count")</span>
                    <span class="info-box-number">{{ $contacts_count }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

        <div class="col-6 col-sm-4 col-md-4">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fa fa-list-alt"
                    ></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">@lang("all.services_count")</span>
                    <span class="info-box-number">{{ $services_count }}</span>
                </div>
                <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
        </div>

    </div>

</div>
@endsection



