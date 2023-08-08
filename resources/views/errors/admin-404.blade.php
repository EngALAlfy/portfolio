@extends('layouts.admin')

@section('title')
    طلبك غير موجود | خطأ 404
@endsection

    @section('pagetitle')
    خطأ 404
    @endsection

    @section('pageroutes')
      <li class="breadcrumb-item"><a href="/admin">errors</a></li>
    @endsection

    @section('content')
    <div class="error-page">
        <h2 class="headline text-warning">404</h2>

        <div class="error-content">
          <h3><i class="fas fa-exclamation-triangle text-warning"></i> اوبس! طلب غير موجود</h3>

          <p>
            لا نستطيع ايجاد الصفحه المطلوبه
            غير ذلك, بامكانك  <a href="/admin">العودة للرئيسية </a>
          </p>


        </div>
        <!-- /.error-content -->
      </div>
      <!-- /.error-page -->
      @endsection

