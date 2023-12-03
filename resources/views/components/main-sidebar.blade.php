
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/" class="brand-link text-center">
        <img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name') }}"
            class="brand-image" style="opacity: .8">
        <span class="brand-text font-weight-light">{{ config('app.name') }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('storage/photos/users') . '/' . auth()->user()->photo }}"
                    onerror="this.src='{{ asset('assets/img/user.png') }}'" alt="{{ auth()->user()->name }}"
                    class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="{{ route('admin.profile') }}" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu"
                data-accordion="false">

                <li class="nav-item">
                    <a href="{{ route('admin.home') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.home',
                    ])>
                        <i class="nav-icon fa fa-home"></i>
                        <p class="text">@lang('all.home')</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.info.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.info.index',
                    ])>
                        <i class="nav-icon fa fa-info-circle"></i>
                        <p>@lang('all.info')
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.projects.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.projects.index',
                    ])>
                        <i class="nav-icon fa fa-briefcase"></i>
                        <p>@lang('all.projects')
                            <span class="right badge badge-danger">{{ $projects_count }}</span>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.skills.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.skills.index',
                    ])>
                        <i class="nav-icon fa fa-dumbbell"></i>
                        <p class="text">@lang('all.skills')
                            <span class="right badge badge-success">{{ $skills_count }}</span>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.services.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.services.index',
                    ])>
                        <i class="nav-icon fa fa-bell-concierge"></i>
                        <p class="text">@lang('all.services')
                            <span class="right badge badge-warning">{{ $services_count }}</span>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pages.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.pages.index',
                    ])>
                        <i class="nav-icon fab fa-html5"></i>
                        <p class="text">@lang('all.pages')
                            <span class="right badge badge-secondary">{{ $pages_count }}</span>
                        </p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.contacts.index') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.contacts.index',
                    ])>
                        <i class="nav-icon fa fa-sms"></i>
                        <p class="text">@lang('all.contacts')
                            <span class="right badge badge-danger">{{ $contacts_count }}</span>
                        </p>
                    </a>
                </li>

                <li class="nav-header">@lang('all.settings')</li>

                <li @class([
                    'nav-item',
                    'menu-open' => Str::contains(Route::currentRouteName(), 'users'),
                ])>
                    <a href="#" @class([
                        'nav-link',
                        'active' => Str::contains(Route::currentRouteName(), 'users'),
                    ])>
                        <i class="nav-icon fa fa-users"></i>
                        <p>
                            @lang('all.users')
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" @class([
                                'nav-link',
                                'active' => Route::currentRouteName() == 'admin.users.index',
                            ])>
                                <i class="nav-icon fa fa-users"></i>
                                <p class="text">@lang('all.users')</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.users.create') }}" @class([
                                'nav-link',
                                'active' => Route::currentRouteName() == 'admin.users.create',
                            ])>
                                <i class="nav-icon fa fa-plus"></i>
                                <p class="text">@lang('all.add')</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.settings') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.settings',
                    ])>
                        <i class="nav-icon ahi ahi-ui_settings"></i>
                        <p class="text">@lang('all.settings')</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.profile') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'admin.profile',
                    ])>
                        <i class="nav-icon ahi ahi-ui_user_profile"></i>
                        <p class="text">@lang('all.profile')</p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('logout') }}" @class([
                        'nav-link',
                        'active' => Route::currentRouteName() == 'sign_out',
                    ])>
                        <i class="nav-icon fa fa-sign-out-alt"></i>
                        <p class="text">@lang('all.sign_out')</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
