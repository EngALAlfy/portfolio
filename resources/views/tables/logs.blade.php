<div class="card">
    <div class="card-body">
        <table id="table"
         data-toggle="table"
         data-show-columns="true"
          data-search="true"
            data-show-search-clear-button="true"
             dir="ltr"
              class="table table-striped text-left"
            data-buttons-align="left"
            data-search-align="left"
             data-show-fullscreen="true"
              data-toolbar-align="right"
            data-show-filter-control-switch="true" data-filter-control="true" data-filter-control-visible="false"
            data-sticky-header="true" data-sticky-header="true" data-pagination="true"
            data-show-pagination-switch="true" data-page-list="[10 , 50 , 100 ,300 , 500]"
            data-sticky-header-offset-y="57" data-sticky-header-offset-left="36"
            data-mobile-responsive="true" data-check-on-init="true" data-show-columns-toggle-all="true"
            data-data="{{ json_encode($logs) }}">
            <thead>
                <tr>
                    <th data-field="time" data-filter-control="datepicker"
                        data-filter-datepicker-options='{"format":"yyyy-mm-dd","autoclose":true,"todayHighlight":true,"clearBtn":true,"zIndexOffset":1035,"language":"ar","weekStart":6}'
                        data-sortable="true">الوقت </th>
                    <th data-field="env" data-filter-control="select" data-sortable="true">البيئة</th>
                    <th data-field="type" data-filter-control="select" data-sortable="true">النوع</th>
                    <th data-field="message" data-filter-control="input" data-sortable="true">الرسالة</th>
                    <th data-field="time" data-formatter="actionsFormat">اجراءات</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>


<script>



    function actionsFormat(value, row) {
        var html = '<div style="display:flex;">';

        html +=
            `<div class="px-1"><a href="{{ url('/') }}/error-viewer/${value}/delete" class="btn btn-danger"><i class="fa fa-trash"></i> حذف </a></div>`;

        html += '</div>';
        return html;
    }
</script>


@section('js')
    <script>
        $('#table').bootstrapTable({
            showExport: true,
            exportTypes: ['png', 'pdf', 'xlsx'],
            exportOptions: {
                pdfmake: {
                    enabled: true,
                    docDefinition: {
                        pageOrientation: 'landscape',
                        defaultStyle: {
                            font: 'Roboto',
                        },
                    },
                },
                mso: {
                    rtl: true,
                },
            },
        });
    </script>
@endsection
