if ( ! $.fn.DataTable.isDataTable( '#all-bed-occupied-status-datatable' ) ) {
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

    var columns     = [{"mData": "id"},{"mData": "branch_name"},{"mData":"building"},{"mData":"floor"}, {"mData": "room_type"},{"mData": "room"},{"mData": "bed"},{"mData": "uhid"},{"mData": "patient_name"},{"mData": "age"},{"mData":"gender"},{"mData": "disease"},{"mData": "ipd_doctor"},{"mData": "patient_type"}, {"mData": "admission_date"}];
    //,{"mData": "action"}
  }else{
    var columns     = [{"mData": "id"},{"mData":"building"},{"mData":"floor"}, {"mData": "room_type"},{"mData": "room"},{"mData": "bed"},{"mData": "uhid"},{"mData": "patient_name"},{"mData": "age"},{"mData":"gender"},{"mData": "disease"},{"mData": "ipd_doctor"},{"mData": "patient_type"}, {"mData": "admission_date"}];
    //,{"mData": "action"}
  }

      let table       	= "#all-bed-occupied-status-datatable";
      let action      	=  `${baseUrl}admin/beds/all_bed_occupied_status_datatable/${branch_id}`;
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
               //   window.location.href = base_url+'admin/login/index';
                  // Some other error - do something here
                }
            }
          },
          aoColumns: columns,
          orderCellsTop: true,
          fixedHeader: false,
          dom: '<"top"lBf>rt<"bottom"ip><"clear">',
          buttons: [
            {
                text: 'Excel',
                action: function (e, dt, node, config) {
                    // Redirect to server-side export
                    window.location = `${baseUrl}admin/beds/export_bed_occupied_excel`;
                }
            },
            ],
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
      FilterWithBranch(datatable1);
      FilterWithCustomerName(datatable1);
      FilterWithUhid(datatable1);
      FilterWithFloor(datatable1);
      FilterWithRoomType(datatable1);
      FilterWithBuilding(datatable1);
      FilterWithRoomNumber(datatable1);
      FilterWithBedNumber(datatable1);
      ClearFilter(datatable1)
    
}


function FilterWithBranch(datatable1){
  $('#filter_branch').on('change', function () {
      var inputValue = $(this).val();
      datatable1.column(4).search('').column(4).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithFloor(datatable1){
  $('#filter_floor').on('change', function () {
      var inputValue = $(this).val();
      datatable1.column(5).search('').column(5).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithRoomType(datatable1){
  $('#filter_room_type').on('change', function () {
      var inputValue = $(this).val();
      datatable1.column(6).search('').column(6).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithBuilding(datatable1){
  $('#filter_building').on('change', function () {
      var inputValue = $(this).val();
      datatable1.column(7).search('').column(7).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithRoomNumber(datatable1){
  $('[name="room_no"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(8).search('').column(8).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}
function FilterWithBedNumber(datatable1){
  $('[name="bed_no"]').on('input', function(){
      var inputValue = $(this).val();
      datatable1.column(9).search('').column(9).search(inputValue).draw();
      ClearFillterBtnShow();
  });
}

function FilterWithCustomerName(datatable1){
  $('[name="customer_name"]').on('input', function(){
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
function getBuildingFloorByBranchId(branchValue){
  const baseUrl   = $('meta[name=base_url]').attr('content');
  var csrf_token_name = $('#csrf_token_name').val();
  var csrf_hash = $('#csrf_hash').val();
  let action_url      	=  `${baseUrl}admin/ajaxdata/get_building_by_branchid`;
		   $.ajax({
				url: action_url,
				type: "get",
				dataType: "json",
				data: {branch_id:branchValue, csrf_token_name:csrf_hash,},
				success: function (response) {
                $("#filter_building").html("<option value=''>Select Building</option>");
                $("#filter_floor").html("<option value=''>Select Floor</option>");
					     //populate building
                if (response.building && response.building.length > 0) {
                    $.each(response.building, function (i, b) {
                        $("#filter_building").append(
                            "<option value='" + b.id + "'>" + b.name + "</option>"
                        );
                    });
                }
						   
						     // Populate floors
              if (response.floor && response.floor.length > 0) {
                  $.each(response.floor, function (i, f) {
                      $("#filter_floor").append(
                          "<option value='" + f.id + "'>" + f.floor + "</option>"
                      );
                  });
              }
        },
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
}
$(document).ready(function() {
  var branchValue = $('#branch_id').val();
  if(branchValue > 0){
    getBuildingFloorByBranchId(branchValue);
  }
});

$("#filter_branch").change(function(){
		  var branchValue = $('#filter_branch').val();
      if(branchValue>0){
       getBuildingFloorByBranchId(branchValue);
		  }
    });
$("#filter_floor").change(function(){
		  var branchValue = $('#filter_branch').val();
      if(!branchValue || branchValue.trim() === ""){
          var branchValue = $('#branch_id').val();
      }
      var floorValue = $('#filter_floor').val();
      if(branchValue>0){
       let action_url      	=  `${baseUrl}admin/ajaxdata/get_room_type_by_floor_id`;
		   $.ajax({
				url: action_url,
				type: "get",
				dataType: "json",
				data: {branch_id:branchValue, floor_id:floorValue},
				success: function (response) {

            let roomTypes = [{ value: "private", label: "Private" },
                          { value: "semi-private", label: "Semi Private" },
                          { value: "general-ward", label: "General Ward" },
                          { value: "vip", label: "VIP" },
                          { value: "emergency", label: "Emergency" },
                          { value: "staff", label: "Staff" },
                          { value: "medical", label: "Medical" },
                          { value: "cottage", label: "Cottage" },
                          { value: "panchakarma", label: "Panchakarma" },
                          { value: "hall", label: "Hall" }];

						    $("#filter_room_type").html("<option value=''>Select Room Type</option>");
					      if (response.room && response.room.length > 0) {
                    $.each(response.room, function (i, b) {
                      let match = roomTypes.find(rt => rt.value === b.room_type);
                      let label = match ? match.label : b.room_type;   
                      $("#filter_room_type").append("<option value='" + b.room_type + "'>" + label + "</option>");
                    });
                }
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });