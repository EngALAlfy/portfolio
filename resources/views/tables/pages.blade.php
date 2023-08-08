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
           data-show-columns-toggle-all="true" data-data="{{$pages}}" >
        <thead>
        <tr>
            <th data-field="id" data-visible="false" data-sortable="true">ID</th>
            <th data-field="title" data-filter-control="input"  data-sortable="true">العنوان</th>
            <th data-field="name" data-filter-control="input"  data-sortable="true">الاسم</th>
            <th data-field="slug"  data-formatter="slugFormat" data-visible="false" data-filter-control="input"  data-sortable="true">الرابط</th>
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

        html += `<div class="row col-12 m-1 border-info">`;
        html += `<div class="col-6">رقم الصفحه</div>`;
        html += `<div class="col-6">${row.id}</div>`;
        html += `</div>`;


        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">العنوان</div>`;
        html += `<div class="col-6">${row.title}</div>`;
        html += `</div>`;


        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">رابط الصفحه</div>`;
        html += `<div class="col-6">${slugFormat(row.slug)}</div>`;
        html += `</div>`;


        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">الاسم</div>`;
        html += `<div class="col-6">${row.name}</div>`;
        html += `</div>`;



        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">المستخدم ( بواسطة )</div>`;
        html += `<div class="col-6">${userFormat(row.user)}</div>`;
        html += `</div>`;


        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">تاريخ الانشاء</div>`;
        html += `<div class="col-6">${row.created_at}</div>`;
        html += `</div>`;


        html += `<div class="row col-12 m-1 pt-1 border-top border-info">`;
        html += `<div class="col-6">تاريخ اخر تحديث</div>`;
        html += `<div class="col-6">${row.updated_at}</div>`;
        html += `</div>`;


        html += '</div>';

        return html;
    }





    function slugFormat(value) {
        if(!value) return "--";

        var slugHtml = `<a target="_blank" class="btn btn-outline-info" href="/${value}">${value}</a>`;

        return slugHtml;
    }

    function userFormat(value) {
        if(!value) return "--";

        var userHtml = `<a target="_blank" class="btn btn-outline-primary" href="/admin/users/${value.id}">${value.name}</a>`;

        return userHtml;
    }



    function actionsFormat(value , row){
        var html = '<div style="display:flex;width:350px;">';

        @can('update' , Auth::user() , \App\Models\Page::class )
            html += `<div class="px-1"><a href="{{ url('/') }}/admin/pages/${value}/edit" class="btn btn-info"><i class="fa fa-edit"></i> تعديل </a></div>`;
        @endcan

        @can('delete' , Auth::user() , \App\Models\Page::class)
            html += `<div class="px-1"><a href="{{ url('/') }}/admin/pages/${value}/delete" class="btn btn-danger"><i class="fa fa-trash"></i> حذف </a></div>`;
        @endcan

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
