

    @extends('layouts.admin')
    @section('title')
    جميع الصفحات | دكتور سي في - باندا
    @endsection

    @section('pagetitle')
        جميع الصفحات
    @endsection

    @section('pageroutes')

    <li class="breadcrumb-item"><a href="{{route('admin.pages.index')}}">الصفحات</a></li>
    @endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                        @include('tables.pages')
                </div>
            </div>
        </div>

    @endsection

