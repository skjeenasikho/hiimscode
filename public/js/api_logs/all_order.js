if ( ! $.fn.DataTable.isDataTable( '#all-order-datatable' ) ) {
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
    }
});
  var branch_id   = $("#branch_id").val();
  const baseUrl   = $('meta[name=base_url]').attr('content');
  const csrfToken = $('meta[name=csrf_test_name]').attr('content');
  const csrfName  = 'csrf_test_name';

   var columns     = [{"mData": "id"},{"mData": "branch"},{"mData": "order_id"},{"mData": "uhid"},{"mData": "customer_name"},{"mData": "customer_phone"},{"mData": "saleforce_id"},{"mData": "api_source"},{"mData":"order_type"},{"mData":"status"},{"mData":"ks_status"}, {"mData": "created_at"},{"mData": "action"}];
  

      let table       	= "#all-order-datatable";
      let action      	=  `${baseUrl}/admin/SalesForceApi/all_order_datatable`;
      var datatable1   	=  $(table).DataTable({
          "columnDefs": [
              { "orderable": true, "targets": 0 },
              { "orderable": false, "targets": '_all' }
          ],
          processing: true,
          pageLength: 20,
          
          serverSide: true,
          responsive: true,
          searching: true,
          bLengthChange : true,
          lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
          pageLength: 10, // Set the default number of records to display

          ajax: {
              url: action,
              type: "post",
              dataType: "json"
              
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
       
      });

      if(branch_id == 0){
        $('#filter_branch').select2();
      }
      FilterWithDatePicker(datatable1);
      FilterWithBranch(datatable1);
      FilterWithUhid(datatable1);
      FilterWithCustomerName(datatable1);
      FilterWithMobileNumber(datatable1);
      FilterWithApiSource(datatable1);
      FilterWithSaleforceId(datatable1);
      FilterWithStatus(datatable1);
      FilterWithorderId(datatable1);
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

function FilterWithBranch(datatable1){
  $('#filter_branch').on('change', function () {
      var inputValue = $(this).val();
      datatable1.column(2).search('').column(2).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}

function FilterWithUhid(datatable1){
  $('[name="uhid"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(3).search('').column(3).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithCustomerName(datatable1){
  $('[name="customer_name"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(4).search('').column(4).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithMobileNumber(datatable1){
  $('[name="contact_no"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(5).search('').column(5).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithSaleforceId(datatable1){
  $('[name="saleforce_id"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(6).search('').column(6).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithApiSource(datatable1){
  $('[name="api_source"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(7).search('').column(7).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}

function FilterWithStatus(datatable1){
  $('#filter_status').on('change', function () {
    var inputValue = $(this).val();
      datatable1.column(8).search('').column(8).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithorderId(datatable1){
  $('[name="order_id"]').on('input', function(){
      var inputValue = $(this).val();
      //alert(inputValue);
      datatable1.column(9).search('').column(9).search(inputValue).draw();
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