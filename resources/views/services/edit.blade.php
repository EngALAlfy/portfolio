@extends('layout.panel')

@section('title')
    @lang('all.edit') @lang('all.service')
@endsection

@section('page_title')
    @lang('all.edit') @lang('all.service')
@endsection

@push('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">@lang('all.services')</a></li>
    <li class="breadcrumb-item active">@lang('all.edit')</li>
@endpush

@section('breadcrumb_title')
    @lang('all.edit') @lang('all.service')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <form method="post" enctype="multipart/form-data" action="{{ route('admin.services.update', $service->id) }}">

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
                                       placeholder="@lang('all.name')" value="{{ $service->name }}">

                                @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            @include('includes.image-with-preview', ["height" => 300, "width" => 300, "field_name" => "image", "image_url" => $service->image_url])

                            <div dir="ltr" class="form-group text-left">
                                <label for="description" class="text-right w-100">@lang('all.desc')</label>
                                <textarea id="description" name="description"
                                          class="@error('description') is-invalid @enderror">{{ $service->description }}</textarea>
                                @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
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
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>
    <script>
        $(document).ready(function () {
            var simplemde = new SimpleMDE({
                element: $("#description")[0],
                autosave: {
                    enabled: true,
                    uniqueId: "service_readme",
                    delay: 1000,
                },
                placeholder:"Enter Markdown Readme",
                hideIcons:[
                    'side-by-side'
                ]
            });

        });

    </script>
@endpush
