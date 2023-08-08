@extends('layouts.admin')
@section('title')
اضافة صفحه | للنساء فقط - باندا
@endsection

@section('pagetitle')
    اضافة صفحه
@endsection

@section('pageroutes')

<li class="breadcrumb-item"><a href="{{route('admin.pages.index')}}">الصفحات</a></li>
@endsection

    @section('content')
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                     <!-- general form elements -->
            <div class="card card-primary">
                <div class="card-header">
                  <h3 class="card-title">اضافة صفحه جديد</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->

                <!-- enctype="application/x-www-form-urlencoded" -->

                <form method="POST" enctype="multipart/form-data"  action="{{ route('admin.pages.store') }}">
                    @csrf

                      <div class="card-body">

                        <div class="form-group">
                            <label for="title">العنوان</label>
                            <input type="text"  class="form-control" id="title" value="{{old('title')}}" name="title" placeholder="">
                          </div>

                          <div class="form-group">
                            <label for="name">الاسم</label>
                            <input type="text" class="form-control" value="{{old('name')}}"  id="name" name="name" placeholder="">
                          </div>


                        <div class="form-group">
                            <label>محتوي الصفحه</label>
                            <textarea id="summernote" name="content">
                                {!!old('content')!!}
                            </textarea>
                        </div>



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


    <style>
        .note-toolbar{
            direction: ltr !important;
        }

        /* Limit image width to avoid overflow the container */
        img {
            max-width: 100% !important; /* This rule is very important, please do not ignore this! */
        }

    </style>

    @section('js')
    <script>
$(function () {


     $('#summernote').summernote({
        lang: 'ar-AR',
        placeholder: 'ادخل محتوي الصفحه',
        addDefaultFonts: false,
        fontNames: ['cairo' , 'alhurra'],
        focus: true,
        prettifyHtml: false,
        codemirror: { // codemirror options
            theme: 'monokai',
            mode: 'htmlmixed',
            tabMode: "indent",
            lineNumbers: true,
        }
     });



    });




    </script>

    @endsection
