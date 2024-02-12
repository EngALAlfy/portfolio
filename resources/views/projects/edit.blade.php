@extends('layout.panel')

@section('title')
    @lang('all.edit') @lang('all.project')
@endsection

@section('page_title')
    @lang('all.edit') @lang('all.project')
@endsection

@push('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">@lang('all.projects')</a></li>
    <li class="breadcrumb-item active">@lang('all.edit')</li>
@endpush

@section('breadcrumb_title')
    @lang('all.edit') @lang('all.project')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <form method="post" enctype="multipart/form-data" action="{{ route('admin.projects.update', $project->id) }}">

                    @csrf
                    @method('put')

                    <div class="card">
                        <div class="card-body">
                            @include('includes.status')

                            <div class="form-group">
                                <label for="name">
                                    @lang("all.name")
                                </label>
                                <input id="name" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="@lang('all.name')" value="{{ $project->name }}">

                                @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            @include('includes.image-with-preview', ["height" => 300, "width" => 300, "field_name" => "image", "image_url" => $project->image_url])

                            <div class="form-group">
                                <label for="github_url">@lang('all.github_url')</label>
                                <input id="github_url" name="github_url"
                                       class="form-control @error('github_url') is-invalid @enderror"
                                       placeholder="@lang('all.github_url')" value="{{ $project->github_url }}">
                                @error('github_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="demo_url">@lang('all.demo_url')</label>
                                <input id="demo_url" name="demo_url"
                                       class="form-control @error('demo_url') is-invalid @enderror"
                                       placeholder="@lang('all.demo_url')" value="{{ $project->demo_url }}">
                                @error('demo_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div dir="ltr" class="form-group text-left">
                                <label for="description" class="text-right w-100">@lang('all.desc')</label>
                                <textarea id="description" name="description"
                                          class="@error('description') is-invalid @enderror">{{ $project->description }}</textarea>
                                @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                            <div class="form-group  align-items-center col-6">
                                <label for="is_private">@lang('all.source_type')</label>
                                <br>
                                <input type="hidden" name="is_private" value="0">
                                <input
                                    type="checkbox"
                                    class="@error('is_private') is-invalid @enderror"
                                    name="is_private" {{ $project->is_private ? 'checked' : '' }}
                                    id="is_private"
                                    value="1"
                                    data-bootstrap-switch
                                    data-size="large"
                                    data-toggle='toggle'
                                    data-style='ios'
                                    data-on-text="@lang("all.private")"
                                    data-off-text="@lang("all.public")"
                                    data-off-color="danger" data-on-color="success">

                                @error('is_private')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6">
                                <label for="order">@lang('all.order')</label>
                                <input id="order" type="number" name="order"
                                       class="form-control @error('order') is-invalid @enderror"
                                       placeholder="@lang('all.order')" value="{{$project->order}}">
                                @error('order')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        </div>

                        <div class="card-footer justify-content-between">
                            <button type="reset" class="btn btn-default">@lang('all.cancel')</button>
                            <button type="submit" class="btn btn-primary">
                                @lang('all.save')
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push("styles")
    <link rel="stylesheet" href="{{asset("assets/adminLTE/plugins/bootstrap-switch/css/bootstrap2/bootstrap-switch.css")}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.css">

    <style>
        .editor-toolbar.fullscreen{
            margin-top: 57px!important;
        }

        .CodeMirror-fullscreen{
            margin-top: 57px!important;
        }
    </style>

@endpush

@push("scripts")
    <script src="{{asset("assets/adminLTE/plugins/bootstrap-switch/js/bootstrap-switch.js")}}"></script>
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>
    <script>
        $(document).ready(function () {

            $('#is_private').bootstrapSwitch({

            });

            var simplemde = new SimpleMDE({
                element: $("#description")[0],
                autosave: false,
                placeholder:"Enter Markdown Readme",
                hideIcons:[
                    'side-by-side'
                ]
            });

        });

    </script>
@endpush
