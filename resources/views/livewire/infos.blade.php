<div>
    @include('includes.status')


    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <div class=" input-group input-group-sm m-auto" style="width: 150px">
                    <input type="search" wire:model="search" class="form-control" placeholder="@lang('all.search')">
                </div>
            </div>


            <div class="d-flex card-tools">
                <button class="btn btn-success" data-toggle="modal" data-target="#add-info-modal" type="button"><i
                        class="fa fa-plus mr-2"></i> @lang('all.add')
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            @if ($infos == null || count($infos) <= 0)
                <div class="alert alert-info m-l-10 m-r-10">
                    <h5><i class="icon fas fa-info"></i> @lang('all.no_data')</h5>
                </div>
            @else
                <div class="table-responsive">

                    <table class="table table-striped infos">
                        <thead>
                        <tr>
                            <th style="width: 10%">
                                #
                            </th>
                            <th style="width: 30%">
                                @lang('all.name')
                            </th>
                            <th style="width: 40%">
                                @lang('all.desc')
                            </th>
                            <th style="width: 20%">
                                @lang('all.actions')
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($infos as $index => $info)
                            <tr>
                                <td>
                                    {{ $info->id }}
                                </td>
                                <td>
                                    <div class="badge badge-info p-2" style="font-size: medium;">{{ $info->key }}</div>
                                </td>

                                <td>
                                    @if(str_starts_with($info->value , "http"))
                                        <a target="_blank" href="{!! $info->value !!}">{!! $info->value !!}</a>
                                    @else
                                        {!! $info->value !!}
                                    @endif
                                </td>

                                <td class="project-actions text-right">

                                    <button wire:click="edit({{ $info->id }})"
                                            class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit">
                                        </i>
                                        @lang('all.edit')
                                    </button>

                                    @if ($delete_dialog)
                                        <button wire:click="deleteId({{ $info->id }})"
                                                data-target="#delete-modal" data-toggle="modal"
                                                class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash">
                                            </i>
                                            @lang('all.delete')
                                        </button>
                                    @else
                                        @if ($deleteId == $info->id)
                                            <button wire:click="delete" class="btn btn-warning btn-sm">
                                                <i class="fas fa-check">
                                                </i>
                                                @lang('all.are_you_sure')
                                            </button>
                                        @else
                                            <button wire:click="deleteId({{ $info->id }})"
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash">
                                                </i>
                                                @lang('all.delete')
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

            @endif
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
            <span class="float-left">{{ $infos->links() }}</span>

            <div class="form-group float-right">

                <label>
                    <select wire:model="perPage" class="form-control">
                        <option>10</option>
                        <option>50</option>
                        <option>100</option>
                        <option>500</option>
                        <option>1000</option>
                    </select>
                </label>
            </div>
        </div>


    </div>

    @livewire('create-info')
    @livewire('edit-info')

    @push('scripts')
        <script>
            Livewire.on('info_stored', () => {
                $('#add-info-modal').modal('hide');
            });
        </script>

        <script>
            Livewire.on('info_edit', (id) => {
                $('#edit-info-modal').modal('show');
            });

            Livewire.on('info_updated', () => {
                $('#edit-info-modal').modal('hide');
            });
        </script>
    @endpush

    {{-- @include('tests.create') --}}
    @include('includes.delete')
    <!-- /.modal -->
</div>
