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
  if(branch_id == 0){

    var columns     = [{"mData": "id"},{"mData": "branch"},{"mData": "order_no"},{"mData": "uhid"},{"mData": "customer_name"},{"mData": "type"},{"mData": "sell_type"},{"mData":"payment_mode"},{"mData": "order_price"},{"mData": "discount"},{"mData": "arogya_points"},{"mData": "ks_order_id"}, {"mData": "status"}, {"mData": "delivery_status"}, {"mData": "created_at"},{"mData": "action"}];
  }else{
    var columns     = [{"mData": "id"},{"mData": "order_no"},{"mData": "uhid"},{"mData": "customer_name"},{"mData": "type"},{"mData": "sell_type"},{"mData":"payment_mode"},{"mData": "order_price"},{"mData": "discount"},{"mData": "arogya_points"},{"mData": "ks_order_id"}, {"mData": "status"}, {"mData": "delivery_status"}, {"mData": "created_at"},{"mData": "action"}];
  }

      let table       	= "#all-order-datatable";
      let action      	=  `${baseUrl}admin/orders/all_order_datatable`;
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
              dataType: "json",
              error: function (jqXHR, textStatus, error) {
                if (jqXHR && jqXHR.status == 440) {
                    // Session expired - do something here
                   // alert('expired')
                } else if (jqXHR && jqXHR.status == 408) {
                    // Request timeout - do something here
                   // alert('timeout')
                } else {
                  //alert('timeout1')
                  window.location.href = base_url+'admin/login/index';

                    // Some other error - do something here
                }
            }
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
          initComplete: function () {
          var api = this.api();
              // For each column
              api
                  .columns([0])
                  .eq(0)
                  .each(function (colIdx) {
                      // Set the header cell to contain the input element
                      var cell = $(table).find('.filters th').eq(
                          $(api.column(colIdx).header()).index()
                      );
                      var title = $(cell).text();
                      $(cell).html('<input type="text"  id="'+colIdx+'" class="form-control" placeholder="Search ' + title + '" />');
                      // On every keypress in this input
                      $(table).find(
                          '#'+colIdx,
                          $('.filters th').eq($(api.column(colIdx).header()).index())
                          )
                          .off('keyup change')
                          .on('keyup change', function (e) {
                          e.stopPropagation();
                          // Get the search value
                          $(this).attr('title', $(this).val());
                         // console.log('val',$(this).val());
                          var regexr = '{filter_search}';
                          var cursorPosition = this.selectionStart;
                          // Search the column for that value
                          api
                              .column(colIdx)
                              .search(
                                  this.value != '' ?
                                  this.value :
                                  '',
                                  this.value != '',
                                  this.value == ''
                              )
                              .draw();
                          });
                  });
              },
      });

      if(branch_id == 0){
        $('#filter_branch').select2();
      }
      FilterWithDatePicker(datatable1);
      FilterWithBranch(datatable1);
      FilterWithUhid(datatable1);
      FilterWithCustomerName(datatable1);
      FilterWithMobileNumber(datatable1);
      FilterWithOrderID(datatable1);
      FilterWithKsOrderID(datatable1);
      FilterWithStatus(datatable1);
      FilterWithDeliveryStatus(datatable1);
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
function FilterWithOrderID(datatable1){
  $('[name="order_id"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(6).search('').column(6).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithKsOrderID(datatable1){
  $('[name="ks_order_id"]').on('input', function(){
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
function FilterWithDeliveryStatus(datatable1){
  $('[name="delivery_status"]').on('input', function(){
      var inputValue = $(this).val();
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