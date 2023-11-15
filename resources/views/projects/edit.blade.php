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

                            <!-- Add other fields with their respective values -->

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
    <!-- Add any additional styles needed for the edit form -->
@endpush

@push("scripts")
    <!-- Add any additional scripts needed for the edit form -->
@endpush
