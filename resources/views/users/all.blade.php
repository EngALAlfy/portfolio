@extends('layouts.admin')
    @section('title')
    جميع المستخدمين | دكتور سي في - باندا
    @endsection

    @section('pagetitle')
        جميع المستخدمين
    @endsection

    @section('pageroutes')

    <li class="breadcrumb-item"><a href="{{route('admin.users.index')}}">المستخدمين</a></li>
    @endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                        @include('tables.users')
                </div>
            </div>
        </div>

    @endsection

