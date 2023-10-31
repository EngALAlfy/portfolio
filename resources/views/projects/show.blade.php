@extends('layout.panel')

@section('title')
    @lang('all.project') : {{$project->name}}
@endsection

@section('page_title')
    @lang('all.details')
@endsection


@section('breadcrumb_title')
    {{$project->name}}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('includes.status')

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>#{{$project->id}} {{ $project->name}}</h3>
                        </div>
                        <div class="card-tools">
                            @if($project->is_private)
                                <i class="fa fa-2x fa-lock text-success" data-toggle="tooltip" title="@lang("all.private")" data-placement="center"></i>
                            @else
                                <i class="fa fa-2x fa-lock-open text-danger"></i>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-9 text-center mb-5">
                                <img src="{{$project->image_url}}" class="img-fluid image-previewed ml-auto"
                                     alt="{{$project->image_name}}">
                            </div>

                            <div class="col-md-10 text-left bg-gray-light p-5" style="direction: ltr">
                                {!! \Illuminate\Support\Str::markdown($project->description) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a class="btn btn-primary" href="{{$project->demo_url}}"><i
                                class="fa fa-eye mr-2"></i> @lang("all.demo_url")</a>
                        <a class="btn btn-secondary" href="{{$project->github_url}}"><i
                                class="fab fa-github mr-2"></i>@lang("all.github_url")</a>

                        <form class="d-inline-block" action="{{route("admin.projects.destroy" , $project)}}" method="post">
                            @csrf
                            @method("DELETE")

                        <button class="btn btn-danger"><i
                                class="fa fa-trash mr-2"></i>@lang("all.delete")</button>
                        </form>
                    </div>

                </div>
            </div>

            <div class="col-12">
                @livewire("project-images" , ["projectId" => $project->id])
            </div>
        </div>
    </div>
@endsection
