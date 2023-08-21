@extends('layout.panel')

@section('title')
    @lang('all.info')
@endsection

@section('page_title')
    @lang('all.info')
@endsection


@section('breadcrumb_title')
    @lang('all.info')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @livewire('infos' , ['delete_dialog' => $delete_dialog])
            </div>
        </div>
    </div>
@endsection
