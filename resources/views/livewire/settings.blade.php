<div>

    @include('includes.status')

    <div class="card">
        <div class="card-body">
            <div class=" row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" id="fixed_navbar" type="checkbox"
                                           wire:model="fixed_navbar">
                                    <label class="custom-control-label"
                                           for="fixed_navbar">@lang('all.fixed_navbar')</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" id="collaps_sidebar" type="checkbox"
                                           wire:model="collaps_sidebar">
                                    <label class="custom-control-label"
                                           for="collaps_sidebar">@lang('all.collaps_sidebar')</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" id="fullscreen" data-widget="fullscreen"
                                           type="checkbox">
                                    <label class="custom-control-label" for="fullscreen">@lang('all.fullscreen')</label>
                                </div>
                            </div>


                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" id="dark_mode" type="checkbox"
                                           wire:model="dark_mode">
                                    <label class="custom-control-label" for="dark_mode">@lang('all.dark_mode')</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" id="delete_dialog" type="checkbox"
                                           wire:model="delete_dialog">
                                    <label class="custom-control-label"
                                           for="delete_dialog">@lang('all.delete_dialog')</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 ">
                            <a class="btn btn-sm btn-warning btn-block text-right"
                               href="{{ route('deployment.clear-cache') }}"><i
                                    class="fa fa-trash mr-2"></i>@lang('all.clear_cache')</a>
                            <a class="btn btn-sm btn-info btn-block text-right" href="{{ route('backup.index') }}"
                               target="_blank"><i class="fa fa-retweet mr-2"></i>@lang('all.backup')</a>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="font">@lang('all.font')</label>
                                <select class="custom-select @error('font') is-invalid @enderror" id="font"
                                        wire:model="font" placeholder="@lang('all.font')">

                                    <option id="sans-serif" value="sans-serif">@lang('all.font_num_0')</option>

                                    @for ($i = 1; $i <= 5; $i++)
                                        <option id="font-{{ $i }}" value="{{ $i }}.ttf">
                                            {{ __('all.font_num_' . $i) }}</option>
                                    @endfor

                                </select>
                                @error('font')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        @push('styles')
            <style>
                #sans-serif {
                    font-family: sans-serif;
                }
            </style>
        @endpush
        @push('styles')
            @for ($i = 1; $i <= 5; $i++)
                <style>
                    @font-face {
                        font-family: '{{ $i }}.ttf';
                        src: url('{{ asset('assets/fonts/' . $i . '.ttf') }}');
                        font-weight: 400;
                        font-style: normal
                    }

                    #font-{{ $i }}             {
                        font-family: '{{ $i }}.ttf';
                    }
                </style>
            @endfor
        @endpush

        @push('scripts')
            <script>
                $('#collaps_sidebar').on('click', function () {
                    if ($(this).is(':checked')) {
                        $('body').addClass('sidebar-collapse')
                        $(window).trigger('resize')
                    } else {
                        $('body').removeClass('sidebar-collapse')
                        $(window).trigger('resize')
                    }
                });

                $('#fixed_navbar').on('click', function () {
                    if ($(this).is(':checked')) {
                        $('body').addClass('layout-navbar-fixed')
                    } else {
                        $('body').removeClass('layout-navbar-fixed')
                    }
                });

                $('#dark_mode').on('click', function () {
                    if ($(this).is(':checked')) {
                        $('body').addClass('dark-mode')
                        $('nav.navbar').addClass('navbar-dark')
                        $('nav.navbar').removeClass('navbar-light')
                        $('nav.navbar').removeClass('navbar-white')
                    } else {
                        $('body').removeClass('dark-mode')
                        $('nav.navbar').removeClass('navbar-dark')
                        $('nav.navbar').addClass('navbar-light')
                        $('nav.navbar').addClass('navbar-white')
                    }
                });
            </script>
        @endpush
    </div>

    <div class="card card-primary">
        <div class="card-header">
            <div class="card-title">
                <h5>@lang("all.appearance")</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="theme">@lang('all.theme')</label>
                        <select class="custom-select @error('theme') is-invalid @enderror" id="theme"
                                wire:model="theme" placeholder="@lang('all.theme')">

                            <option value="default">Default</option>
                            <option value="portfolio_theme_1">Theme 1</option>
                            <option value="portfolio_theme_2">Theme 2</option>
                            <option value="portfolio_theme_3">Theme 3</option>
                            <option value="portfolio_theme_4">Theme 4</option>
                            <option value="portfolio_theme_5">Theme 5</option>

                        </select>
                        @error('theme')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="color">@lang('all.color')</label>
                        <div class="input-group">
                            <input class="form-control @error('color') is-invalid @enderror" id="color"
                                   wire:model="color" placeholder="@lang('all.color')"/>

                            <div class="input-group-append">
                                <div class="input-group-text"><i style="color: {{$color}};" class="fa fa-square"></i></div>
                            </div>
                        </div>
                        @error('color')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card card-primary">
        <div class="card-header">
            <div class="card-title">
                <h5>@lang("all.data")</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="site_name">@lang('all.site_name')</label>
                        <input class="form-control @error('site_name') is-invalid @enderror" id="site_name"
                               wire:model="site_name" placeholder="@lang('all.site_name')"/>
                        @error('site_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="site_icon">@lang('all.site_icon')</label>
                        <input class="form-control @error('site_icon') is-invalid @enderror" id="site_icon"
                               wire:model="site_icon" placeholder="@lang('all.site_icon')"/>
                        @error('site_icon')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
