@extends('layout.panel')

@section('title')
    @lang('all.project') : {{$project->name}}
@endsection

@section('page_title')
    {{$project->name}}
@endsection


@section('breadcrumb_title')
    {{$project->name}}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

            </div>
        </div>
    </div>
@endsection
