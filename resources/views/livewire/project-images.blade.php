<div class="card">
    <div class="card-header">
        <div class="card-title">
            <h3>@lang("all.media")</h3>
        </div>
        <div class="d-flex card-tools">
            <button class="btn btn-success" data-toggle="modal" data-target="#add-project-image-modal" type="button"><i
                    class="fa fa-plus mr-2"></i> @lang('all.add')
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($images as $image)
                <div class="col-md-3 mb-4">
                    <div class="card position-relative">
                        <img src="{{ $image->imageUrl }}" alt="{{ $image->imageName }}" class="card-img-top img-fluid">
                        <div style="top:5px;right:5px;" class="position-absolute p-2">

                            @if ($delete_dialog)
                                <button wire:click="deleteId({{ $image->id }})"
                                        data-target="#delete-modal" data-toggle="modal"
                                        class="btn btn-danger btn-sm rounded-circle">
                                    <i class="fas fa-trash p-1">
                                    </i>
                                </button>
                            @else
                                @if ($deleteId == $project->id)
                                    <button wire:click="delete" class="btn btn-warning btn-sm">
                                        <i class="fas fa-check">
                                        </i>
                                        @lang('all.are_you_sure')
                                    </button>
                                @else
                                    <button wire:click="deleteId({{ $image->id }})"
                                            class="btn btn-danger  btn-sm rounded-circle">
                                        <i class="fas fa-trash p-1">
                                        </i>
                                    </button>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @livewire('create-project-image' , ["projectId" => $projectId])

    @push('scripts')
        <script>
            Livewire.on('project_image_stored', () => {
                $('#add-project-image-modal').modal('hide');
            });
        </script>
    @endpush

    @include('includes.delete')

</div>
