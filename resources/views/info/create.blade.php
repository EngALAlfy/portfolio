<div wire:ignore.self class="modal fade" id="add-info-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog  modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">@lang('all.add') @lang('all.info')</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="@lang('all.close')">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                @include('includes.status')

                <div class="form-group">
                    <input wire:model="key" name="key"
                           class="form-control @error('key') is-invalid @enderror" placeholder="@lang('all.name')">
                    @error('key')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input class="custom-control-input" id="file_mode" type="checkbox"
                               wire:model="file_mode">
                        <label class="custom-control-label" for="file_mode">
                            @if($file_mode)
                                @lang('all.file_mode')
                            @else
                                @lang('all.text_mode')
                            @endif
                        </label>
                    </div>
                </div>

                @if($file_mode)
                    <div class="form-group">
                        <div class="mb-4 d-flex justify-content-center">
                            @if(!empty($value))
                                @if(in_array($value?->getClientOriginalExtension(), ["jpg" , "jpeg", "png"]))
                                    <img src="{{ $value?->temporaryUrl() ??  asset('assets/img/placeholder.jpg')}}"
                                        alt="example placeholder" style="width: 300px;" />
                                @else
                                    <img src="{{ asset('assets/icons/'.$value?->getClientOriginalExtension().'.png')}}"
                                        alt="example placeholder" style="width: 300px;" />
                                @endif
                            @else
                                <img src="{{ asset('assets/img/placeholder.jpg')}}"
                                    alt="example placeholder" style="width: 300px;" />
                            @endif
                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="btn btn-primary btn-rounded">
                                <label class="form-label text-white m-1" for="value">Choose file</label>
                                <input type="file" class="form-control d-none" wire:model="value" name="value" id="value" />
                            </div>
                        </div>
                        @error('photo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                @else
                    <div class="form-group">
                        <textarea wire:model="value" name="value"
                            class="form-control @error('desc') is-invalid @enderror" placeholder="@lang('all.desc')"
                            rows="4">
                        </textarea>
                        @error('value')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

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
</div>