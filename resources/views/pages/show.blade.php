@extends('layout.panel')

@section('title')
    @lang('all.page') : {{ $page->title }}
@endsection

@section('page_title')
    @lang('all.page') : {{ $page->title }}
@endsection

@push('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.pages.index') }}">@lang('all.pages')</a></li>
@endpush

@section('breadcrumb_title')
    {{ $page->name }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                {!! $page->content !!}
            </div>
        </div>
    </div>
@endsection
