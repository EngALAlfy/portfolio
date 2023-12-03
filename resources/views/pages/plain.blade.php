@extends('layout.blank')

@section('title')
    {{ $page->title }}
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
