@extends('layout.panel')

@section('title')
    @lang('all.service') : {{$service->name}}
@endsection

@section('page_title')
    @lang('all.details')
@endsection


@section('breadcrumb_title')
    {{$service->name}}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('includes.status')

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>#{{$service->id}} {{ $service->name}}</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-9 text-center mb-5">
                                <img src="{{$service->image_url}}" class="img-fluid image-previewed ml-auto"
                                     alt="{{$service->image_name}}">
                            </div>

                            <div class="col-md-10 text-left bg-gray-light p-5" style="direction: ltr">
                                {!! \Illuminate\Support\Str::markdown($service->description) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <form class="d-inline-block" action="{{route("admin.services.destroy" , $service)}}" method="post">
                            @csrf
                            @method("DELETE")

                        <button class="btn btn-danger"><i
                                class="fa fa-trash mr-2"></i>@lang("all.delete")</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
