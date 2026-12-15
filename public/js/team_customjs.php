<script>

 if ( ! $.fn.DataTable.isDataTable( '#opd_follow_up' ) ) {
		$.ajaxSetup({
			headers: {
			'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
			}
		});
		var columns     = [{"mData": "empty_cell"},{"mData": "check_id"},{"mData": "id"},{"mData": "uhid"},{"mData": "patient"},{"mData": "doctor"},{"mData": "branch"},{"mData": "app_date"},{"mData":"gender"},{"mData": "age"},{"mData": "contact"},{"mData": "city"}, {"mData": "state"}, {"mData": "created_at"}];

		let table       = "#opd_follow_up";
		let action      =  `${baseUrl}team/appointment/opd_follow_up_datatable`;

	 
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
                 // window.location.href = base_url+'team/login/index';

                    // Some other error - do something here
                }
            }
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
		  drawCallback: function(settings) {
            var api = this.api();
            if (api.rows().count() === 0) {
				$("#bulkassign").removeClass('d-block').addClass('d-none');
            }else{
				$("#bulkassign").removeClass('d-none').addClass('d-block');
			}
        },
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
	   
	 
	  FilterWithDatePicker(datatable1);
	  FilterWithBranch(datatable1);
      FilterWithUhid(datatable1);
      FilterWithCustomerName(datatable1);
	  ClearFilter(datatable1);
	    $( ".daterangepicker" ).delegate( ".ranges li", "click", function() {
			if ($( this ).data('range-key') === 'Custom Range') {
				$("#opd-follow-toggle-form").hide();
			}else{
				$("#opd-follow-toggle-form").show();
			}
		});

	}
	
	/** IPD Follow Up */

	if ( ! $.fn.DataTable.isDataTable( '#ipd_follow_up' ) ) {
		$.ajaxSetup({
			headers: {
			'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
			}
		});
		var columns     = [{"mData": "empty_cell"},{"mData": "check_id"},{"mData": "id"},{"mData": "uhid"},{"mData": "patient"},{"mData": "doctor"},{"mData": "branch"},{"mData": "address"},{"mData":"phone"},{"mData": "gender"},{"mData": "age"},{"mData": "bloodgroup"}, {"mData": "created_at"}];

		let table       = "#ipd_follow_up";
		let action      =  `${baseUrl}team/patient/ipd_follow_up_datatable`;

	 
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
                 // window.location.href = base_url+'team/login/index';

                    // Some other error - do something here
                }
            }
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
		  drawCallback: function(settings) {
            var api = this.api();
            if (api.rows().count() === 0) {
				$("#bulkassign_ipd").removeClass('d-block').addClass('d-none');
            }else{
				$("#bulkassign_ipd").removeClass('d-none').addClass('d-block');
			}
        },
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
	   
	 
	  FilterWithDatePickerIPD(datatable1);
	  FilterWithBranch(datatable1);
      FilterWithUhid(datatable1);
      FilterWithCustomerName(datatable1);
	  ClearFilterIPD(datatable1);
	    $( ".daterangepicker" ).delegate( ".ranges li", "click", function() {
			if ($( this ).data('range-key') === 'Custom Range') {
				$("#ipd-follow-toggle-form").hide();
			}else{
				$("#ipd-follow-toggle-form").show();
			}
		});

	}
	
	
	
	
	
	
		/** Daycare Follow Up */

	if ( ! $.fn.DataTable.isDataTable( '#daycare_follow_up' ) ) {
		$.ajaxSetup({
			headers: {
			'X-CSRF-TOKEN': jQuery('meta[name="csrf_test_name"]').attr('content')
			}
		});
		var columns     = [{"mData": "empty_cell"},{"mData": "check_id"},{"mData": "id"},{"mData": "uhid"},{"mData": "patient"},{"mData": "doctor"},{"mData": "branch"},{"mData": "address"},{"mData":"phone"},{"mData": "gender"},{"mData": "age"},{"mData": "bloodgroup"}, {"mData": "created_at"}];

		let table       = "#daycare_follow_up";
		let action      =  `${baseUrl}team/patient/daycare_follow_up_datatable`;

	 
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
                 // window.location.href = base_url+'team/login/index';

                    // Some other error - do something here
                }
            }
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
		  drawCallback: function(settings) {
            var api = this.api();
            if (api.rows().count() === 0) {
				$("#bulkassign_daycare").removeClass('d-block').addClass('d-none');
            }else{
				$("#bulkassign_daycare").removeClass('d-none').addClass('d-block');
			}
        },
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
	   
	 
	  FilterWithDatePickerDayCare(datatable1);
	  FilterWithBranch(datatable1);
      FilterWithUhid(datatable1);
      FilterWithCustomerName(datatable1);
	  ClearFilterDayCare(datatable1);
	    $( ".daterangepicker" ).delegate( ".ranges li", "click", function() {
			if ($( this ).data('range-key') === 'Custom Range') {
				$("#daycare-follow-toggle-form").hide();
			}else{
				$("#daycare-follow-toggle-form").show();
			}
		});

	}
	
	function FilterWithDatePickerDayCare(datatable1){
		var start   = moment().subtract(29, 'days');
		var end     = moment();
		const cb    = function (start, end) {};
		$('#date_range').daterangepicker({
			startDate: start,
			endDate: end,
			maxDate: moment(),
			"dateLimit": {
				"month": 3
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
			$("#daycare-follow-toggle-form").show();
			ClearFillterBtnShow();
		});
		$('#date_range').on('cancel.daterangepicker', function(ev, picker) {
			$("#daycare-follow-toggle-form").show();
		});
		cb(start, end);
	}

	function FilterWithDatePickerIPD(datatable1){
		var start   = moment().subtract(29, 'days');
		var end     = moment();
		const cb    = function (start, end) {};
		$('#date_range').daterangepicker({
			startDate: start,
			endDate: end,
			maxDate: moment(),
			"dateLimit": {
				"month": 3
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
			$("#ipd-follow-toggle-form").show();
			ClearFillterBtnShow();
		});
		$('#date_range').on('cancel.daterangepicker', function(ev, picker) {
			$("#ipd-follow-toggle-form").show();
		});
		cb(start, end);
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
				"month": 3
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
			$("#opd-follow-toggle-form").show();
			ClearFillterBtnShow();
		});
		$('#date_range').on('cancel.daterangepicker', function(ev, picker) {
			$("#opd-follow-toggle-form").show();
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
			$("#opd-follow-toggle-form").show();

		});
	}
	
	function ClearFilterIPD(datatable){
		$(document).on("click", ".clear-filter-btn", function () {

			$("#form-container").find(':input').not(':button, :submit, :reset, :hidden').val('');
			$("#form-container").find('#filter_branch').val('').trigger('change');
			datatable.search('').columns().search('').draw();
			$('#clear_filter').removeClass('d-block').addClass('d-none');
			$('#date_range_sec').removeClass('col-md-8').addClass('col-md-12');
			$("#ipd-follow-toggle-form").show();

		});
	}
	
	function ClearFilterDayCare(datatable){
		$(document).on("click", ".clear-filter-btn", function () {

			$("#form-container").find(':input').not(':button, :submit, :reset, :hidden').val('');
			$("#form-container").find('#filter_branch').val('').trigger('change');
			datatable.search('').columns().search('').draw();
			$('#clear_filter').removeClass('d-block').addClass('d-none');
			$('#date_range_sec').removeClass('col-md-8').addClass('col-md-12');
			$("#daycare-follow-toggle-form").show();

		});
	}
	$(".history-table").DataTable({
		order: [
			[15, 'desc']
		],
	});
	// dtable = $('#state-saving-datatables').DataTable({
	// 	"processing": true,
	// 	"serverSide": true,
	// 	"searching": true,
	// 	"pageLength": 10,
	// 	"bPaginate": true,
	// 	"scrollX": false,
	// 	"bSort": true,
	// 	"scrollCollapse": false,
	// 	"bLengthChange": false,
	// 	"bFilter": false,
	// 	"autoWidth": false,
	// 	"stateSave": 0,
	// 	"lengthMenu": [10, 50, 70, 100, 150],
	// 	// "ajax": {
	// 	// 	"url": "<?php //echo site_url('team/vopd/ajax_data/'); ?>",
	// 	// 	"dataType": "json",
	// 	// 	"type": "post",
	// 	// 	data: function(d) {
	// 	// 		d.start_date = $("#start_date").val();
	// 	// 		d.end_date = $("#end_date").val();
	// 	// 		d.phone = $("#searchByPhone").val();
	// 	// 		d.status = $("#status").val();
	// 	// 	}
	// 	//
	// 	// },
	// 	order: [
	// 		[0, 'desc']
	// 	],
	// 	language: {
	// 		paginate: {
	// 			previous: "<i class='arrow_carrot-left'>",
	// 			next: "<i class='arrow_carrot-right'>"
	// 		}
	// 	},
	// 	"columns": [{
	// 			"data": "index"
	// 		},
	// 		{
	// 			"data": "id"
	// 		},
	// 		{
	// 			"data": "name"
	// 		},
	// 		{
	// 			"data": "phone_number"
	// 		},
	// 		{
	// 			"data": "disease"
	// 		},
	// 		{
	// 			"data": "data_time"
	// 		},
	// 		{
	// 			"mData": "expert_name",
	// 			'mRender': function(expert_name) {
	// 				if (!expert_name) {
	// 					return 'N/A'
	// 				}
	// 				return expert_name
	// 			}
	//
	// 		},
	//
	// 		{
	// 			"mData": "report",
	// 			'mRender': function(report) {
	// 				if (!report) {
	// 					return 'N/A'
	// 				}
	// 				var file = '';
	// 				var loop = 0;
	// 				$(JSON.parse(report)).each(function(item, val) {
	// 					loop++;
	// 					file += `<a href="<?php echo base_url() . 'public/'; ?>${val}" target="_blank" class="" title="view">file${loop} </a>`;
	// 				})
	// 				return file;
	// 			}
	// 		},
	// 		{
	// 			"mData": "status",
	// 			'mRender': function(status) {
	// 				Vstatus = 'Open';
	// 				bgColor = "#2596be";
	// 				if (status == 'assigned') {
	// 					Vstatus = 'Assigned';
	// 					bgColor = "#be2596";
	// 				} else if (status == 'inprogress') {
	// 					Vstatus = "In-progress";
	// 					bgColor = "#9925be";
	// 				} else if (status == 'closed') {
	// 					Vstatus = "closed";
	// 					bgColor = "#49be25";
	// 				}
	// 				return `<span class="label label-default text-white d-block text-center" style="background-color: ${bgColor} ">${Vstatus}</span>`
	// 			}
	// 		},
	// 		{
	// 			"data": "created_at",
	// 		},
	// 		// {
	// 		// 	"data": "amount"
	// 		// },
	// 		{
	// 			"data": "payment_status"
	// 		},
	// 		{
	// 			"data": "created_by",
	// 			// "visible": $("#is_visible").val()
	// 		},
	// 		// {
	// 		// 	"data": "gender"
	// 		// },
	// 		{
	// 			"mData": "appointment_id",
	// 			'mRender': function(appointment_id) {
	// 				return `<a href="<?php echo site_url('team/vopd/detail/'); ?>${appointment_id}" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
	// 					<a href="<?php echo site_url('team/vopd/history/'); ?>${appointment_id}" class="action-icon" title="view"> <i class="fa fa-history" aria-hidden="true"></i>
	// 					`
	// 			}
	// 		},
	// 	],
	// 	'columnDefs': [{
	// 		'targets': [0, 3, 6], // column index (start from 0)
	// 		'orderable': false, // set orderable false for selected columns
	// 	}]
	//
	// });

  // $("#searchByPhone").keyup(function () {
  //    dtable.draw()
  //   });
  //     $(".searchFields").change(function () {
  //    dtable.draw()
  //   });

	function bulkLeadAssignConfirm(elem) {
		if (!$('input[name=patient_status_change]:checked').length > 0) {
			alert("Please Check atleast one lead");
			$('#allLeadAssignConfirmModal').modal("hide");
			return false;
		} else {
			var puhid = [];
			$('#allLeadAssignConfirmModal').modal('show');
			$.each(jQuery("input[name='patient_status_change']:checked"), function() {
				puhid.push(jQuery(this).val());
			});
			$('#select_patient_uhid').val(puhid);

			var dataType = $(elem).attr("data-type");
			$('#patient_type').val(dataType);

		}

	}
	function agentFollowupProcess(elem) {
		var id = $(elem).attr('data-id');
		$("#agent_followup_id").val(id);
		$('#followupProcessModal').modal('show');
	}

	function addAgentNewFollowup(elem) {
		var id = $(elem).attr('data-id');
		var uhid = $(elem).attr('data-uhid');
		$("#add_agent_followup_id").val(id);
		$("#followup_uhid").val(uhid);
		$('#addNewFollowupModal').modal('show');
	}


	function closeagentFollowupLead(elem) {
		var id = $(elem).attr('data-id');
		$("#close_agent_followup_id").val(id);
		$('#closeAgentFollowupLeadModal').modal('show');
	}

	function get_branch_packages(valueSelected) {
		$.ajax({
			url: "<?php echo base_url('admin/ajaxdata/get_branch_package') ?>",
			type: "get",
			dataType: "json",
			data: {
				branch_id: valueSelected,
				"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
			},
			success: function(response) {
				if (response) {
					$("#pre_booking_package_id").html("<option value=''>--Select--</option>");
					var arraylen = response.length;
					for (var i = 0; i < arraylen; i++) {
						var id = response[i]['id'];
						var name = response[i]['package'];
						$("#pre_booking_package_id").append("<option value='" + id + "'>" + name + "</option>");
					}
				} else {
					$("#pre_booking_package_id").html("<option value=''>--Select--</option>");
				}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});
	}

	$(document).ready(function() {
		$("#branch_id").change(function() {
			// alert("hia");
			var valueSelected = this.value;
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_branch_doctors') ?>",
				type: "get",
				dataType: "json",
				data: {
					branch_id: valueSelected,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#doctor_id").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var id = response[i]['id'];
							var name = response[i]['name'];
							$("#doctor_id").append("<option value='" + id + "'>" + name + "</option>");
							get_branch_packages(valueSelected);
						}
					} else {
						$("#doctor_id").html("<option value=''>--Select--</option>");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});

			//alert("Value has been changed to: "+$(this).val());
			//get_doctor
		});

		$("#pre_booking_package_id").change(function() {
			var valueSelected = this.value;
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_package_details') ?>",
				type: "get",
				dataType: "json",
				data: {
					package_id: valueSelected,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						$("#pre_package_perday_amount").html('Per Day Amount Rs.' + response['price']);

					} else {
						$("#pre_package_perday_amount").html("");
					}

				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});

		});

		$("#registration_type  input[type=radio]").change(function() {
			var valueSelected = this.value;
			if (valueSelected == 'ipd' || valueSelected == 'day_care') {
				$("#date_app, #time_slot").attr('required', false);
				$("#pre_booking_package_id, #start_date, #end_date").attr('required', true);
				$('#appointmentDateTime').hide();
				$('#preBookingPackage').show();
			} else {
				$('#appointmentDateTime').show();
				$('#preBookingPackage').hide();
				$("#pre_booking_package_id, #start_date, #end_date").attr('required', false);
			}
		});

		//search exist patient by contact number

		$("#register_contact_number").on('keyup', function() {
			var contactValue = $("#register_contact_number").val();
			if (contactValue.length > 9 && contactValue.length < 11) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/check_register_patient_exist') ?>",
					type: "get",
					dataType: "json",
					data: {
						contact_number: contactValue,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {
							if ($("#register_contact_number").attr('data-type') == 'booking') {
								let no = "<?php echo $_GET['no']  ?? '' ?>";
								if (!no) {
									location.href = 'create?no=' + contactValue;

								}
							} else {
								location.href = 'prebooking/lead/' + contactValue;
							}
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
				$("#register_contact_number").css('border', '1px solid #dbdbdb');
				$("#phone_error").html("");
			} else {
				$("#register_contact_number").css('border', '1px solid red');
				$("#phone_error").html("Phone number must be 10 digits");
				return false;
			}
		});
		$("#pre_register_contact_number").on('keyup', function() {
			var contactValue = $("#pre_register_contact_number").val();
			if (contactValue.length > 9 && contactValue.length < 11) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/check_pre_register_patient_exist') ?>",
					type: "get",
					dataType: "json",
					data: {
						contact_number: contactValue,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {

							location.href = 'create?no=' + contactValue;



						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
				$("#pre_register_contact_number").css('border', '1px solid #dbdbdb');
				$("#phone_error").html("");
			} else {
				$("#pre_register_contact_number").css('border', '1px solid red');
				$("#phone_error").html("Phone number must be 10 digits");
				return false;
			}
		});
		$('input[name=referral]').click(function() {
			//check to see if this is the yes option
			if ($(this).val() == 'yes') {
				$('#referral_section_doctor').show();
			} else {
				$('#referral_section_doctor').hide();
				$('#referral_section_other').hide();
				$('#referral_section_other2').hide();
			}
		});

		$("#referral_doctor_id").change(function() {
			var referralValue = $('#referral_doctor_id').val();
			if (referralValue == 'other') {
				$('#referral_section_other').show();
				$('#referral_section_other2').show();
			} else {
				$('#referral_section_other').hide();
				$('#referral_section_other2').hide();
			}
		});


		$("#patient_type").change(function() {
			var referralValue = $('#patient_type').val();
			if (referralValue != 'NORMAL') {
				if (referralValue == 'TPA') {
					$('#section_patient_insurance').show();
					$("#ayush_covered").attr('required', true);
					$('#section_patient_type').hide();
					$("#patient_sub_type").attr('required', false);
					$("#patient_sub_type").attr('required', false);
				} else {
					$('#section_patient_type').show();
					$('#section_patient_insurance').hide();
					$("#patient_sub_type").attr('required', true);
					$("#patient_sub_type").attr('required', true);
					$("#ayush_covered").attr('required', false);
				}
			} else {
				$('#section_patient_type').hide();
				$("#patient_sub_type").attr('required', false);
				$("#patient_sub_type").attr('required', false);
				$("#ayush_covered").attr('required', false);
			}

		});

		$("#pin_code").on('keyup', function() {
			var pinCode = $("#pin_code").val();
			if (pinCode.length == 6) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
					type: "get",
					dataType: "json",
					data: {
						pinCode: pinCode,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {
							var state = response['area'][0]['state_name'];
							var district_name = response['area'][0]['districts_name'];
							var tehsil_name = response['area'][0]['tehsil_name'];
							$('#patient_state').val(state).prop('selected', true);

							$("#patient_city").html("<option value=''>--Select--</option>");
							var arraylen = response['districts'].length;
							for (var i = 0; i < arraylen; i++) {
								var city_name = response['districts'][i]['name'];
								var city_id = response['districts'][i]['id'];
								$("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
							}
							$('#patient_city').val(district_name).prop('selected', true);

							$("#patient_tehsil").html("<option value=''>--Select--</option>");
							var arraylen = response['tehsil'].length;
							for (var i = 0; i < arraylen; i++) {
								var tehName = response['tehsil'][i]['name'];
								var tehId = response['tehsil'][i]['id'];
								$("#patient_tehsil").append("<option value='" + tehName + "' data-id='" + tehId + "'>" + tehName + "</option>");
							}
							$('#patient_tehsil').val(tehsil_name).prop('selected', true);

							$("#patient_area").html("<option value=''>--Select--</option>");
							var arraylen = response['area'].length;
							for (var i = 0; i < arraylen; i++) {
								var areaName = response['area'][i]['name'];
								var areaId = response['area'][i]['id'];
								$("#patient_area").append("<option value='" + areaId + "' data-id='" + areaName + "'>" + areaName + "</option>");
							}
						} else {
							$('#patient_state').val();
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
			}
		});

		$("#patient_country").change(function() {
			var countryValue = $('#patient_country option:selected').data("id");
			$.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_state_by_country') ?>",
				type: "get",
				dataType: "json",
				data: {
					country_id: countryValue,
					"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
				},
				success: function(response) {
					if (response) {
						console.log(response);
						$("#patient_state").html("<option value=''>--Select--</option>");
						var arraylen = response.length;
						for (var i = 0; i < arraylen; i++) {
							var state_name = response[i]['name'];
							var state_id = response[i]['id'];
							$("#patient_state").append("<option value='" + state_name + "' data-id='" + state_id + "'>" + state_name + "</option>");
						}
					} else {
						$('#patient_state').val();
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
				}
			});
		});

		$("#patient_state").change(function() {
			var stateValue = $('#patient_state option:selected').data("id");
			if (stateValue) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_districts_by_state') ?>",
					type: "get",
					dataType: "json",
					data: {
						state_id: stateValue,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {
							$("#patient_city").html("<option value=''>--Select--</option>");
							var arraylen = response.length;
							for (var i = 0; i < arraylen; i++) {
								var city_name = response[i]['name'];
								var city_id = response[i]['id'];
								$("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
							}
						} else {
							$('#patient_city').val();
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
			}
		});

		$("#patient_city").change(function() {
			var cityValue = $('#patient_city option:selected').data("id");
			if (cityValue) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_tehsil_by_district') ?>",
					type: "get",
					dataType: "json",
					data: {
						city_id: cityValue,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {
							$("#patient_tehsil").html("<option value=''>--Select--</option>");
							var arraylen = response.length;
							for (var i = 0; i < arraylen; i++) {
								var tehsil_name = response[i]['name'];
								var tehsil_id = response[i]['id'];
								$("#patient_tehsil").append("<option value='" + tehsil_name + "' data-id='" + tehsil_id + "'>" + tehsil_name + "</option>");
							}
						} else {
							$('#patient_tehsil').val();
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
			}
		});

		$("#patient_tehsil").change(function() {
			var tehsilValue = $('#patient_tehsil option:selected').data("id");
			if (tehsilValue) {
				$.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_area_by_tehsil') ?>",
					type: "get",
					dataType: "json",
					data: {
						tehsil_id: tehsilValue,
						"<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
					},
					success: function(response) {
						if (response) {
							$("#patient_area").html("<option value=''>--Select--</option>");
							var arraylen = response.length;
							for (var i = 0; i < arraylen; i++) {
								var area_name = response[i]['name'];
								var area_id = response[i]['id'];
								$("#patient_area").append("<option value='" + area_id + "' data-id='" + area_name + "'>" + area_name + "</option>");
							}
						} else {
							$('#patient_area').val();
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.log(textStatus, errorThrown);
					}
				});
			}
		});

		$("#patient_diagnosis").change(function() {
			var diagValue = $('#patient_diagnosis').val();
			if (diagValue == 'OTHERS') {
				$("#diagnosis_other").show();
				$("#diagnosis_other").focus();
				$("#diagnosis_other").attr('required', true);
				$("#patient_diagnosis").attr('required', false);
			} else {
				$("#diagnosis_other").hide();
				$("#diagnosis_other").attr('required', false);
				$("#patient_diagnosis").attr('required', true);
			}
		});

		$("#patient_diagnosis_ipd").change(function() {
			var diagValue = $('#patient_diagnosis_ipd').val();
			if (diagValue == 'OTHERS') {
				$("#diagnosis_other_ipd").show();
				$("#diagnosis_other_ipd").focus();
				$("#diagnosis_other_ipd").attr('required', true);
				$("#patient_diagnosis_ipd").attr('required', false);
			} else {
				$("#diagnosis_other_ipd").hide();
				$("#diagnosis_other_ipd").attr('required', false);
				$("#patient_diagnosis_ipd").attr('required', true);
			}
		});

	$('#show_hidden_form').click(function() {
      $('.hidden_form').toggle("slide");
	  $('.open_free_medicine_hidden_form').hide();
    });

  $("#registration_type  input[type=radio]").change(function(){
	   var valueSelected = this.value;
	     if (valueSelected=='ipd' || valueSelected=='day_care'){
		  $("#date_app, #time_slot").attr('required', false);
          $("#pre_booking_package_id, #start_date, #end_date").attr('required', true);
	      $('#appointmentDateTime').hide();
		  $('#preBookingPackage').show();
		  $('#preBookingAmount').show();
		 }else{
		  $('#appointmentDateTime').show();
		  $('#preBookingPackage').hide();
		  $('#preBookingAmount').hide();
	      $("#pre_booking_package_id, #start_date, #end_date").attr('required', false);
		 }
 });
 
 $("#diagnose_category").change(function(){
			var valueSelected = this.value;
			$.ajax({
			 url: "<?php echo base_url('admin/ajaxdata/get_diagnosis_subcategory') ?>",
			 type: "get",
			 dataType: "json",
			 data: {diagnose_category:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			 success: function (response) {
					 if(response){
							 $("#sub_diagnosis").html("<option value=''>--Select--</option>");
							 var arraylen = response.length;
						 for( var i = 0; i<arraylen; i++){
							var id = response[i]['id'];
							var name = response[i]['name'];
							$("#sub_diagnosis").append("<option value='"+id+"'>"+name+"</option>");
						}
					 }else{
						$("#sub_diagnosis").html("<option value=''>--Select--</option>");
					 }

			 },
			 error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
			 }
		 });

				//alert("Value has been changed to: "+$(this).val());
		//get_doctor
		 });
		 
	});
	
 function patientReportExportDateChange(id,report){
	  var valueSelected = $("#"+id).val();
	     if (valueSelected=='date_range'){
		  $("#report_start_date"+report).attr('required', true);
		   $("#report_end_date"+report).attr('required', true);
          $("#report_date_range"+report).show();
		 }else{
	  	  $("#report_date_range"+report).hide();
		  $("#report_start_date"+report).attr('required', false);
          $("#report_end_date"+report).attr('required', false);
	     }

 }
</script>
