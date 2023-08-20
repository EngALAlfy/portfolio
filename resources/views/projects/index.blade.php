@extends('layout.panel')

@section('title')
    @lang('all.projects')
@endsection

@section('page_title')
    @lang('all.projects')
@endsection


@section('breadcrumb_title')
    @lang('all.projects')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @livewire('projects' , ['delete_dialog' => $delete_dialog])
            </div>
        </div>
    </div>
@endsection
