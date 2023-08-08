<div class="card">
    <div class="card-body" >
        <table id="table"
           data-toggle="table"
           data-show-columns="true"
           data-search="true"
           data-show-search-clear-button="true"
           data-show-print="true"
           dir="rtl"
           class="table table-striped text-right"
           data-buttons-align="left"
           data-search-align="left"
           data-show-fullscreen="true"
           data-toolbar-align="right"
           data-show-filter-control-switch="true"
           data-filter-control="true"
           data-filter-control-visible="false"
           data-sticky-header="true"
           data-sticky-header="true"
           data-detail-view="true"
           data-pagination="true"
           data-show-pagination-switch="true"
           data-page-list="[10 , 50 , 100 ,300 , 500]"
           data-detail-formatter="detailFormat"
           data-sticky-header-offset-y="57"
           data-sticky-header-offset-left="36"
           data-mobile-responsive="true"
           data-check-on-init="true"
           data-show-columns-toggle-all="true" data-data="{{$cvs}}" >
        <thead>
        <tr>
            <th data-field="id" data-visible="false" data-sortable="true">ID</th>
            <th data-field="photo"  data-formatter="photoFormat" >الصورة</th>
            <th data-field="name" data-filter-control="input"  data-sortable="true">الاسم</th>
            <th data-field="slug" data-formatter="slugFormat" data-filter-control="input"  data-sortable="true">الرابط</th>
            <th data-field="user_name" data-filter-control="input"  data-sortable="true">اسم المستخدم</th>
            <th data-field="email" data-filter-control="input"  data-sortable="true">البريد</th>
            <th data-field="job_title" data-filter-control="select"  data-sortable="true">الوظيفة</th>
            {{-- <th data-field="about" data-filter-control="input"  data-sortable="true">حول</th> --}}
            <th data-field="user"  data-formatter="userFormat" data-visible="false" data-filter-control="select" >بواسطة</th>
            <th data-field="created_at" data-filter-control="datepicker" data-filter-datepicker-options='{"format":"yyyy-mm-dd","autoclose":true,"todayHighlight":true,"clearBtn":true,"zIndexOffset":1035,"language":"ar","weekStart":6}'  data-sortable="true" >تاريخ الانشاء</th>
            <th data-field="id" data-formatter="actionsFormat"  >اجراءات</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
    </div>

</div>


<script>
    function detailFormat(index , row ) {
        var html = '<div class="row" style="max-width:500px;">';

         html += `<p> ${row.about} </p>`;

        html += '</div>';

        return html;
    }

    function slugFormat(value) {
        if(!value) return "--";

        var slugHtml = `<a target="_blank" class="btn btn-outline-info" href="/${value}">${value}</a>`;

        return slugHtml;
    }

    function photoFormat(value , row) {
        var photoHtml = `<a target="_blank" href="{{ url('/') }}/storage/photos/${row.slug}/${value}"><img width="100" class="" height="100" src="{{ url('/') }}/storage/photos/${row.slug}/${value}"></a>`;

        return photoHtml;

    }

    function actionsFormat(value , row){
        var html = '<div style="display:flex;">';

        @if(Auth::user()->checkRole("update_cvs"))
            html += `<div class="px-1"><a href="{{ url('/') }}/admin/CVs/${value}/edit" class="btn btn-info"><i class="fa fa-edit"></i> تعديل </a></div>`;
        @endif



        @if(Auth::user()->checkRole("delete_cvs"))
            html += `<div class="px-1"><a href="{{ url('/') }}/admin/CVs/${value}/delete" class="btn btn-danger"><i class="fa fa-trash"></i> حذف </a></div>`;
        @endif

        html += '</div>';
        return html;
    }


</script>


@section('js')
<script>
    $('#table').bootstrapTable({
        showExport:true,
        exportTypes: ['png','pdf','xlsx'],
        exportOptions:{
            pdfmake:{
                enabled:true,
                docDefinition:{
                    pageOrientation:'landscape',
                    defaultStyle:{
                        font:'Roboto',
                    },
                },
            },
            mso:{
                rtl:true,
            },
        },
    });
</script>
@endsection
