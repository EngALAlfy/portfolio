@extends('layout.panel')

@section('title')
    @lang('all.services')
@endsection

@section('page_title')
    @lang('all.services')
@endsection


@section('breadcrumb_title')
    @lang('all.services')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @livewire('services' , ['delete_dialog' => $delete_dialog])
            </div>
        </div>
    </div>
@endsection
