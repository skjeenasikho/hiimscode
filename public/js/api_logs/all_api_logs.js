if ( ! $.fn.DataTable.isDataTable( '#all-apilog-datatable' ) ) {
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
    }
});
  var branch_id   = $("#branch_id").val();
  const baseUrl   = $('meta[name=base_url]').attr('content');
  const csrfToken = $('meta[name=csrf_test_name]').attr('content');
  const csrfName  = 'csrf_test_name';

   var columns     = [{"mData": "id"},{"mData": "end_point"},{"mData": "api_source"},{"mData": "api_status_code"},{"mData":"status"}, {"mData": "created_at"},{"mData": "action"}];
  

      let table       	= "#all-apilog-datatable";
      let action      	=  `${baseUrl}/admin/SalesForceApi/all_apilog_datatable`;
      var datatable1   	=  $(table).DataTable({
          "columnDefs": [
              { "orderable": true, "targets": 0 },
              { "orderable": false, "targets": '_all' }
          ],
          processing: true,
          
          serverSide: true,
          responsive: true,
          searching: true,
          bLengthChange : true,
          lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
          pageLength: 100, // Set the default number of records to display

          ajax: {
              url: action,
              type: "post",
              dataType: "json"
              
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
       
      });

     
      FilterWithDatePicker(datatable1);
      FilterWithApiSource(datatable1);
      FilterWithApiStatusCode(datatable1);
      FilterWithApiEndPoint(datatable1);
      FilterWithStatus(datatable1);
      ClearFilter(datatable1)
    
}

function FilterWithDatePicker(datatable1){
  var start   = moment().subtract(29, 'days');
  var end     = moment();
  const cb    = function (start, end) {};
  $('#date_range').daterangepicker({
      startDate: start,
      endDate: end,
      maxDate: moment(),
      "dateLimit": {
          "month": 1
      },
      ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
          
        }
  }, cb);

  $('#date_range').on('apply.daterangepicker', function (ev, picker) {
      var selectedValue = picker.startDate.format('YYYY-MM-DD') + ',' + picker.endDate.format('YYYY-MM-DD');
      datatable1.column(1).search(selectedValue).draw();
      ClearFillterBtnShow();

  });
  cb(start, end);
}


function FilterWithApiSource(datatable1){
  $('#filter_api_source').on('change', function(){
      var inputValue = $(this).val();
      datatable1.column(3).search('').column(3).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithApiStatusCode(datatable1){
  $('#filter_api_status_code').on('change', function(){
      var inputValue = $(this).val();
      datatable1.column(4).search('').column(4).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}

function FilterWithApiEndPoint(datatable1){
  $('#filter_end_point').on('change', function(){
      var inputValue = $(this).val();
      datatable1.column(2).search('').column(2).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithStatus(datatable1){
  $('#filter_status').on('change', function () {
    var inputValue = $(this).val();
      datatable1.column(5).search('').column(5).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}


function ClearFillterBtnShow(){
  $('#clear_filter').removeClass('d-none').addClass('d-block');
  $('#date_range_sec').removeClass('col-md-12').addClass('col-md-7');
}

function ClearFilter(datatable){
  $(document).on("click", ".clear-filter-btn", function () {

      $("#form-container").find(':input').not(':button, :submit, :reset, :hidden').val('');
      $("#form-container").find('#filter_branch').val('').trigger('change');
      datatable.search('').columns().search('').draw();
      $('#clear_filter').removeClass('d-block').addClass('d-none');
      $('#date_range_sec').removeClass('col-md-8').addClass('col-md-12');
  });
}