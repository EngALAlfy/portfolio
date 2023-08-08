  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-primary elevation-4">
      <!-- Brand Logo -->
      <a href="/" class="brand-link text-center">
          <img width="80" height="80" src="{{ asset('assets/img/logo.png') }}" alt="" class=""
              style="opacity: .8">
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
          <!-- Sidebar user panel (optional) -->
          <div class="user-panel mt-3 pb-3 mb-3 d-flex">
              <div class="image">
                  <img src="dist/img/user2-160x160.jpg" width="160" height="160"
                      onerror="this.src='{{ asset('assets/img/user.png') }}'" class="img-circle elevation-2"
                      alt="User Image">
              </div>
              <div class="info">
                  <a href="#" class="d-block">{{ Auth::user()->name }}</a>
              </div>

              <a href="{{ route('logout') }}" class="text-center mr-auto"><i class=" nav-icon fa fa-arrow-left"
                      style="vertical-align:bottom"></i></a>
          </div>



          <!-- Sidebar Menu -->
          <nav class="mt-2 pb-5">
              <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                  data-accordion="false">


                  <li class="nav-item">
                      <a href="/" class="nav-link">
                          <i class="fa fa-home nav-icon"></i>
                          <p>@lang('admin.home.index')</p>
                      </a>
                  </li>

                  <x-resources-routes />

                </ul>

          </nav>
          <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
  </aside>
