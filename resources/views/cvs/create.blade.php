@extends('layouts.admin')
@section('title')
    اضافة سي في | دكتور سي في - باندا
@endsection

@section('pagetitle')
    اضافة سي في
@endsection

@section('pageroutes')
    <li class="breadcrumb-item"><a href="{{ route('admin.cvs.index') }}">سي في</a></li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">اضافة بوست جديد</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->

                    <!-- enctype="application/x-www-form-urlencoded" -->
                    <form id="create_form" method="POST" enctype="multipart/form-data"
                        action="{{ route('admin.cvs.store') }}">
                        @csrf

                        <div class="card-body">

                            <div class="form-group">
                                <label for="job_title">الوظيفة</label>
                                <input type="text" class="form-control" id="job_title" value="{{ old('job_title') }}"
                                    name="job_title" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="name">اسم السي في</label>
                                <input type="text" class="form-control" id="name" value="{{ old('name') }}" name="name"
                                    placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="user_name">اسم الشخص</label>
                                <input type="text" class="form-control" id="user_name" value="{{ old('user_name') }}"
                                    name="user_name" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="email">البريد</label>
                                <input type="email" class="form-control" id="email" value="{{ old('email') }}"
                                    name="email" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="address">العنوان</label>
                                <input type="text" class="form-control" id="address" value="{{ old('address') }}"
                                    name="address" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="phone">الهاتف</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                        class="form-control">
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="website">الموقع</label>
                                <input type="text" class="form-control" id="website" value="{{ old('website') }}"
                                    name="website" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="twitter">رابط حساب تويتر</label>
                                <input type="text" class="form-control" id="twitter" value="{{ old('twitter') }}"
                                    name="twitter" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="facebook">رابط حساب فيسبوك</label>
                                <input type="text" class="form-control" id="facebook" value="{{ old('facebook') }}"
                                    name="facebook" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="linkedin">رابط حساب لينكد ان</label>
                                <input type="text" class="form-control" id="linkedin" value="{{ old('linkedin') }}"
                                    name="linkedin" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="github">رابط حساب جيت هاب</label>
                                <input type="text" class="form-control" id="github" value="{{ old('github') }}"
                                    name="github" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="stackoverflow">رابط حساب ستاك اوفر فلو</label>
                                <input type="text" class="form-control" id="stackoverflow"
                                    value="{{ old('stackoverflow') }}" name="stackoverflow" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="whatsapp">رابط حساب واتساب</label>
                                <input type="text" class="form-control" id="whatsapp" value="{{ old('whatsapp') }}"
                                    name="whatsapp" placeholder="">
                            </div>


                            <div class="form-group">
                                <div class="icheck-primary">
                                    <input type="checkbox" {{ old('rtl') ? "checked" : "" }} name="rtl" id="rtl">
                                    <label for="rtl">RTL</label>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group">
                                <div class="icheck-primary">
                                    <input type="checkbox" {{ old('is_marraied') ? "checked" : "" }} name="is_marraied" id="is_marraied">
                                    <label for="is_marraied">متزوج</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="icheck-primary">
                                    <input type="checkbox" {{ old('have_car') ? "checked" : "" }} name="have_car" id="have_car">
                                    <label for="have_car">لديك سيارة</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="icheck-primary">
                                    <input type="checkbox" {{ old('have_driving_licence') ? "checked" : "" }} name="have_driving_licence" id="have_driving_licence">
                                    <label for="have_driving_licence">لديك رخصة قيادة</label>
                                </div>
                            </div>




                            <x-image-copper />
                            <x-text-editor />




                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>

                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- jquery-validation -->
    <script src="{{ asset('assets/adminLTE/plugins/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('assets/adminLTE/plugins/jquery-validation/localization/messages_ar.js') }}"></script>
    <script src="{{ asset('assets/adminLTE/plugins/jquery-validation/additional-methods.min.js') }}"></script>

    <script>
        $('#create_form').validate({
            ignore: "",
            rules: {
                email: {
                    required: true,
                    email: true,
                    maxlength: 100,
                },
                user_name: {
                    required: true,
                    minlength: 5,
                    maxlength: 100,
                },about: {
                    required: true,
                    minlength: 10,
                    maxlength: 1000,
                },
                name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    alphanumeric:true,
                },
                phone: {
                    required: false,
                    minlength: 10,
                    maxlength: 11,
                    number:true,
                },
                photo: {
                    required: true,
                    maxlength: 2000,
                    accept:'image/*',
                },
                stackoverflow: {
                    required: false,
                    url: true
                },
                facebook: {
                    required: false,
                    url: true
                },
                linkedin: {
                    required: false,
                    url: true
                },
                github: {
                    required: false,
                    url: true
                },
                website: {
                    required: false,
                    url: true
                },
                whatsapp: {
                    required: false,
                    url: true
                },
            },

            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    </script>
@endpush
