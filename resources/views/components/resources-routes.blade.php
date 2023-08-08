 {{-- resources routes --}}
 @foreach (Route::getRoutes() as $route)
 @if (strpos($route->getName(), '.index'))
     @php
         $view_role = 'view_' . explode('.', $route->getName())[count(explode('.', $route->getName())) - 2];
         $create_role = 'create_' . explode('.', $route->getName())[count(explode('.', $route->getName())) - 2];
     @endphp
     @if (Auth()->user()->checkRole($view_role))
         <li class="nav-header">@lang($route->getName())</li>
         <li
             class="nav-item {{ $route->getName() == Route::currentRouteName() ? 'menu-open' : '' }}">
             <a href="#"
                 class="nav-link {{ $route->getName() == Route::currentRouteName() ? 'active' : '' }}">
                 <i class="nav-icon fa fa-square"></i>
                 <p>@lang($route->getName())<i class="right fas fa-angle-left"></i></p>
             </a>

             <ul class="nav nav-treeview">

                 <li class="nav-item">
                     <a href="{{ route($route->getName()) }}"
                         class="nav-link {{ $route->getName() == Route::currentRouteName() ? 'active' : '' }}">
                         <i class="fa fa-square nav-icon"></i>
                         <p>@lang($route->getName())</p>
                     </a>
                 </li>


                 @if (Auth()->user()->checkRole($create_role))
                     @if (Route::has(str_replace('index', 'create', $route->getName())))
                         <li class="nav-item">
                             <a href="{{ route(str_replace('index', 'create', $route->getName())) }}"
                                 class="nav-link {{ str_replace('index', 'create', $route->getName()) == Route::currentRouteName() ? 'active' : '' }}">
                                 <i class="fa fa-plus nav-icon"></i>
                                 <p>@lang(str_replace('index', 'create', $route->getName()))</p>
                             </a>
                         </li>
                     @endif
                 @endif

             </ul>

         </li>
     @endif
 @endif
@endforeach


