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
            @forelse($images as $image)
                <div class="col-md-3 mb-4" style="height: 250px;">
                    <div class="card position-relative h-100">
                        <img src="{{ $image->imageUrl }}" style="object-fit: scale-down" alt="{{ $image->imageName }}"
                             class="card-img-top img-fluid h-100 image-previewed">
                        <div style="top:5px;right:5px;" class="position-absolute p-2">

                            @if ($delete_dialog)
                                <button wire:click="deleteId({{ $image->id }})"
                                        data-target="#delete-modal" data-toggle="modal"
                                        class="btn btn-danger rounded-circle">
                                    <i class="fa fa-trash-alt">
                                    </i>
                                </button>
                            @else
                                @if ($deleteId == $image->id)
                                    <button wire:click="delete" class="btn btn-warning btn-sm">
                                        <i class="fas fa-check">
                                        </i>
                                        @lang('all.are_you_sure')
                                    </button>
                                @else
                                    <button wire:click="deleteId({{ $image->id }})"
                                            class="btn btn-danger rounded-circle">
                                        <i class="fa fa-trash-alt">
                                        </i>
                                    </button>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info m-l-10 m-r-10">
                        <h5><i class="icon fas fa-info"></i> @lang('all.no_data')</h5>
                    </div>
                </div>
            @endforelse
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
