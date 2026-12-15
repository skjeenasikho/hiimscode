if ( ! $.fn.DataTable.isDataTable( '#ccm-followup-datatable' ) ) {
      $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
          }
      });
      const baseUrl   = $('meta[name=base_url]').attr('content');
      const csrfToken = $('meta[name=csrf_test_name]').attr('content');
      const csrfName  = 'csrf_test_name';
      var branch_id   = $("#branch_id").val();
        var columns     = [{"mData": "id"},{"mData": "patient_name"},{"mData": "contact_number"},{"mData": "delivered_date"},{"mData": "expert_name"},{"mData": "emp_id"},{"mData": "scheme_name"},{"mData":"order_status"},{"mData": "cod_amount"},{"mData": "created_at"},{"mData": "action"}];
      
		    let table       	= "#ccm-followup-datatable";
        let action      	=  `${baseUrl}team/ccmfollowup/ccm_followup_datatable`;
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
        ClearFilter(datatable1)
      
}

 function FilterWithDatePicker(datatable1) {
    // When search button is clicked
    $('#searchFollowupSubmit').on('click', function (e) {
        e.preventDefault();

        // Get the selected values
        var startDate = $('#datepicker').val();
        var endDate = $('#to_datepicker').val();

        // Optional: set hidden inputs (if used in form submission later)
        $('#start_date').val(startDate);
        $('#end_date').val(endDate);

        // Validation (basic)
        if (!startDate || !endDate) {
            alert("Please select both Start Date and End Date.");
            return;
        }

        // Format for backend filtering (can be customized)
        var filterValue = startDate + ',' + endDate;

        // Apply to DataTable (assuming date filter is on column index 1)
        datatable1.column(1).search(filterValue).draw();

        // Optional function to show "Clear Filter" button
        ClearFillterBtnShow();
    });
}
function FilterWithDatePicker_old(datatable1){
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