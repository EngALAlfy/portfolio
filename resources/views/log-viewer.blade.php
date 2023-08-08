@extends('layouts.admin')
    @section('title')
الاخطاء | دكتور سي في - باندا
    @endsection

    @section('pagetitle')
        سجل الاخطاء
    @endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                        @include('tables.logs')
                </div>
            </div>
        </div>

    @endsection
