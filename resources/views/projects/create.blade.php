<div wire:ignore.self class="modal fade" id="add-project-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog  modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">@lang('all.add') @lang('all.project')</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="@lang('all.close')">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                @include('includes.status')

                <div class="form-group">
                    <input wire:model.defer="name" name="name"
                           class="form-control @error('name') is-invalid @enderror" placeholder="@lang('all.name')">
                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                @include('includes.image-input' , ["height" => 300 , "width" => 300])

                <div class="form-group">
                    <input wire:model.defer="github_url" name="github_url"
                           class="form-control @error('github_url') is-invalid @enderror"
                           placeholder="@lang('all.github_url')">
                    @error('github_url')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <input wire:model.defer="demo_url" name="demo_url"
                           class="form-control @error('demo_url') is-invalid @enderror"
                           placeholder="@lang('all.demo_url')">
                    @error('demo_url')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <textarea wire:model.defer="description" name="description"
                           class="form-control @error('description') is-invalid @enderror"
                              placeholder="@lang('all.desc')" rows="4"></textarea>
                    @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div  wire:ignore class="form-group text-center">
                    <input
                        type="checkbox"
                        class="@error('is_private') is-invalid @enderror"
                        name="is_private" checked
                        id="is_private"
                        data-bootstrap-switch
                        data-size="large"
                        data-on-text="@lang("all.private")"
                        data-off-text="@lang("all.public")"
                        data-off-color="danger" data-on-color="success">

                    @error('is_private')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('all.cancel')</button>
                <button wire:click="store" class="btn btn-primary">
                    @lang('all.save')
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->

    @push("styles")
        <link rel="stylesheet" href="{{asset("assets/adminLTE/plugins/bootstrap-switch/css/bootstrap2/bootstrap-switch.css")}}">
    @endpush

    @push("scripts")
        <script src="{{asset("assets/adminLTE/plugins/bootstrap-switch/js/bootstrap-switch.js")}}"></script>
        <script>
            $(document).ready(function () {
                @this.set("is_private" , $("#is_private").prop('checked'));

                $("#is_private").bootstrapSwitch('state', $("#is_private").prop('checked'));

                Livewire.hook('element.updated', (el, component) => {
                    $("#is_private").bootstrapSwitch('state', $("#is_private").prop('checked'));
                });

                $('#is_private').bootstrapSwitch("onSwitchChange" ,function (e , state) {
                   @this.set("is_private" , state);
                });
            });

        </script>
    @endpush

</div>


