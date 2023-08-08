@extends('layouts.api')
    @section('title')
    {{ $page->title }}
    @endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                        {!! $page->content !!}
                </div>
            </div>
        </div>

    @endsection

