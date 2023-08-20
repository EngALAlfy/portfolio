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
                <button class="btn btn-success" data-toggle="modal" data-target="#add-skill-modal" type="button"><i
                        class="fa fa-plus mr-2"></i> @lang('all.add')
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            @if ($skills == null || count($skills) <= 0)
                <div class="alert alert-info m-l-10 m-r-10">
                    <h5><i class="icon fas fa-info"></i> @lang('all.no_data')</h5>
                </div>
            @else
                <div class="table-responsive">

                    <table class="table table-striped projects">
                        <thead>
                        <tr>

                            <th style="width: 10%">
                                #
                            </th>
                            <th style="width: 25%">
                                @lang('all.name')
                            </th>
                            <th style="width: 30%">
                                @lang('all.photo')
                            </th>
                            <th style="width: 15%">
                                @lang('all.percent')
                            </th>
                            <th style="width: 20%">
                                @lang('all.actions')
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($skills as $skill)
                            <tr>
                                <td>
                                    #{{ $skill->id }}
                                </td>

                                <td>
                                        {{ $skill->name }}
                                </td>

                                <td>
                                    {!! $skill->imageHtml !!}                                </td>
                                <td>
                                    {{ $skill->percent }}%
                                </td>

                                <td class="project-actions text-right">

                                    @if ($delete_dialog)
                                        <button wire:click="deleteId({{ $skill->id }})"
                                                data-target="#delete-modal" data-toggle="modal"
                                                class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash">
                                            </i>
                                            @lang('all.delete')
                                        </button>
                                    @else
                                        @if ($deleteId == $skill->id)
                                            <button wire:click="delete" class="btn btn-warning btn-sm">
                                                <i class="fas fa-check">
                                                </i>
                                                @lang('all.are_you_sure')
                                            </button>
                                        @else
                                            <button wire:click="deleteId({{ $skill->id }})"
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
            <span class="float-left">{{ $skills->links() }}</span>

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

    @livewire('create-skill')

    @push('scripts')
        <script>
            Livewire.on('skill_stored', () => {
                $('#add-skill-modal').modal('hide');
            });
        </script>
    @endpush

    {{-- @include('tests.create') --}}
    @include('includes.delete')
    <!-- /.modal -->
</div>
