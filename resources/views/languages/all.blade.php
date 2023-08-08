@extends('layouts.admin')
    @section('title')
    جميع السي في | دكتور سي في - باندا
    @endsection

    @section('pagetitle')
        جميع السي في
    @endsection

    @section('pageroutes')

    <li class="breadcrumb-item"><a href="{{route('admin.cvs.index')}}">السي فيز</a></li>
    @endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                        @include('tables.cvs')
                </div>
            </div>
        </div>

    @endsection
