<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/multi_step_style.css">
<h5 class="font-20 mt-15 mb-1">IPD Shift Process</h5>
<!--Form to save data-->

<div class="card">
   <div class="card-body"> 
    <div class="content">
  <!--content inner-->
  <div class="content__inner">
    <div class="container">
      <!--content title-->
      <?php echo form_open_multipart('clinic/patient/ipd_Shift_process/'.$patient['id'],array("class"=>"pick-animation my-4")); ?>
     
      </form>
      <!--content title-->
      
    </div>
    <div class="container overflow-hidden">
      <!--multisteps-form-->
      <div class="multisteps-form">
        <!--progress bar-->
        <div class="row">
          <div class="col-12">
            <div class="multisteps-form__progress">
              <button class="multisteps-form__progress-btn js-active" type="button" title="Package">Package</button>
              <button class="multisteps-form__progress-btn" type="button" title="Room">Room</button>
            </div>
          </div>
        </div>
        <!--form panels-->
        <div class="row">
          <div class="col-12">
		  <?php echo form_open_multipart('clinic/patient/ipd_Shift_process/'.$patient['id'],array("class"=>"multisteps-form__form my-4")); ?>
              <!--single form panel-->
              <div class="multisteps-form__panel shadow p-4 rounded bg-white js-active" data-animation="scaleIn">
                <h4 class="multisteps-form__title">Add Package</h4>
                <div class="multisteps-form__content">
                         <div class="form-group"> 
						  <label for="package_id" class="col-md-4 control-label">Package <span class="text-danger">*</span></label> 
						  <div class="col-md-8"> 
						   <?php 
							 $branchID=$this->session->userdata('login_branch');	
							 $this->CI->load->model('Package_model'); 
							 $pkgArr = $this->CI->Package_model->get_branch_package($branchID); 
						  ?> 
						  <select name="package_id"  id="package_id"  class="form-control" required> 
							<option value="">--Select--</option> 
							<?php 
							 for($i=0;$i<count($pkgArr);$i++) 
							 {  
							?> 
							<option value="<?=$pkgArr[$i]['id']?>"><?=ucfirst($pkgArr[$i]['package'])?></option> 
							<?php 
							 } 
							?> 
						  </select> 		 
						  </div> 
						   </div>
						<div class="form-group"> 
						  <label for="doctor_id" class="col-md-4 control-label">Doctor <span class="text-danger">*</span></label> 
						  <div class="col-md-8"> 
						   <?php 
							 $this->CI->load->model('Doctor_model'); 
							 $doctorArr = $this->CI->Doctor_model->get_branch_doctors($branchID); 
						  ?> 
						  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
							<option value="">--Select--</option> 
							<?php 
							 for($i=0;$i<count($doctorArr);$i++) 
							 {  
							?> 
							<option value="<?=$doctorArr[$i]['id']?>" <?php if($patient['doctor_id']==$doctorArr[$i]['id']) echo 'selected'; ?>><?=$doctorArr[$i]['name']?></option> 
							<?php 
							 } 
							?> 
						  </select>  
						  </div> 
						   </div>
					    <div class="row">
                     	 <div class="col-md-4">					  
						<div class="form-group"> 
						  <label for="start_date" class="col-md-4 control-label">Start Date <span class="text-danger">*</span></label> 
						  <div class="col-md-8"> 
						   <input type="text" name="start_date"  id="start_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off" class="form-control-static datepicker" readonly required>
						  </div> 
						   </div>
						</div>
                         <div class="col-md-4">						
						<div class="form-group"> 
						  <label for="end_date" class="col-md-4 control-label">End Date <span class="text-danger">*</span></label> 
						  <div class="col-md-8"> 
						  <input type="text" name="end_date"  id="end_date"  value="" autocomplete="off" class="form-control-static end_datepicker" readonly required>
						  </div> 
						 </div>
						</div>
                        </div>	
                        <div class="form-group"> 
						  <label for="pkg_remark" class="col-md-4 control-label">Remark <span class="text-danger"></span></label> 
						  <div class="col-md-8"> 
						  <textarea name="pkg_remark" class="form-control" id="pkg_remark"></textarea>
						  </div> 
						 </div>
						
                    <div class="button-row d-flex mt-4">
                    <button id="btn_next_first" class="btn btn-primary ml-auto js-btn-next" type="button" title="Next">Next</button>
                  </div>
                </div>
              </div>
              <!--single form panel-->
              <div class="multisteps-form__panel shadow p-4 rounded bg-white" data-animation="scaleIn">
                <h4 class="multisteps-form__title">Add Room & Bed</h4>
                <div class="multisteps-form__content">
					<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchID; ?>">
                  <div class="form-group"> 
						 <label for="floor_id" class="col-md-4 control-label">Select Floor <span class="text-danger">*</span></label> 
						<div class="col-md-8"> 
						   <?php 
							 $this->CI->load->model('Room_model'); 
							 $dataArr = $this->CI->Room_model->get_all_floor(); 
							?> 
							<select name="floor_id"  id="search_floor_id"  class="form-control" required> 
							 <option value="">--Select--</option> 
							 <?php 
							 for($i=0;$i<count($dataArr);$i++) 
							 {  
							 ?> 
							 <option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['floor'])?></option> 
							 <?php } ?> 
						  </select> 
						 </div>
						</div>
					 <div class="form-group"> 
						 <label for="room_id" class="col-md-4 control-label">Select Room <span class="text-danger">*</span></label> 
						<div class="col-md-8">
							<?php 
							 $this->CI->load->model('Room_model'); 
							 $dataArr = $this->CI->Room_model->get_all_room(); 
							?> 
							<select name="room_id"  id="beds_room_id"  class="form-control" required> 
							 <option value="">--Select--</option> 
							 <?php 
							 for($i=0;$i<count($dataArr);$i++) 
							 {  
							 ?> 
							 <option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['room_type'])?> (<?=$dataArr[$i]['room_number']?>)</option> 
							 <?php } ?> 
						  </select> 
						</div>
					  </div>
						
					 <div class="form-group"> 
						 <label for="bed_number" class="col-md-4 control-label">Select Bed <span class="text-danger">*</span></label> 
					   <div class="col-md-8">
						   <select name="bed_number"  id="bed_number"  class="form-control" required> 
							<option value="">--Select--</option> 
						   </select> 
						  </div>
						</div>
					 <div class="form-group"> 
						 <label for="room_attendant_id" class="col-md-4 control-label">Select Attendant</label> 
					   <div class="col-md-8">
						 <?php 
								$this->CI->load->model('Nurse_model');
								$dataArr = $this->CI->Nurse_model->get_branch_nurse($branchID);
							  ?>
							  <select name="room_attendant_id"  id="room_attendant_id"  class="form-control"> 
								<option value="">--Select--</option> 
								<?php 
								 for($i=0;$i<count($dataArr);$i++) 
								 {  
								?> 
								 <option value="<?=$dataArr[$i]['id']?>"><?=$dataArr[$i]['name']?></option> 
								<?php 
								 } 
								?> 
							  </select>
						  </div>
					   </div>
					 <div class="form-group"> 
						 <label for="room_remark" class="col-md-4 control-label">Remark</label> 
					   <div class="col-md-8">
						 <input type="text" name="room_remark" class="form-control" id="room_remark">
					   </div>
					 </div>
                  <div class="button-row d-flex mt-4">
                    <button class="btn btn-primary js-btn-prev" type="button" title="Prev">Prev</button>
                    <input id="btn_next_second" class="btn btn-primary ml-auto js-btn-next" type="submit" title="Submit" value="Submit">
                  </div>
                </div>
              </div>
           <?php echo form_close(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>	
</div>
</div>
<!--End of Form to save data//-->	
<!--JQuery-->

<script  src="<?php echo base_url(); ?>public/js/multi_step_script.js"></script>
<script>
$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	minDate: 0,
    onSelect: function(startDate, inst) 
		 { 
		  var endDate=$(".end_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{ 
	        alert("Start Date must be less then end date"); 
		    $(".datepicker").val('');
		   }
	    }	
});
      
   
$( ".end_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	minDate: 0,
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) < new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".end_datepicker").val('');
		}
	 }	
});

 $("#btn_next_first").on('click',function(){
	 var package_id=$('#package_id').val();
	 var doctor_id=$('#doctor_id').val();
	 var start_date=$('#start_date').val();
	 var end_date=$('#end_date').val();
	 if(package_id=="" || doctor_id=="" || start_date=="" || end_date==""){		 
	  if(package_id==""){ $('#package_id').focus(); }
	  else if(doctor_id==""){ $('#doctor_id').focus(); }
	  else if(start_date==""){ $('#start_date').focus(); }
	  else if(end_date==""){ $('#end_date').focus(); }
	  return false;
	 }else{
	  return true;
	 }
 });

$("#btn_next_second").on('click',function(){ 
	 var floor_id=$('#search_floor_id').val();
	 var room_id=$('#room_id').val();
	 var beds_room_id=$('#beds_room_id').val();
	 var bed_number=$('#bed_number').val();
	 var room_attendant_id=$('#room_attendant_id').val();
	 if(floor_id=="" || room_id=="" || beds_room_id=="" || room_attendant_id=="" || bed_number==""){		 
	  if(floor_id==""){ $('#search_floor_id').focus(); }
	  else if(room_id==""){ $('#room_id').focus(); }
	  else if(beds_room_id==""){ $('#beds_room_id').focus(); }
	  else if(bed_number==""){ $('#bed_number').focus(); }
	  else if(room_attendant_id==""){ $('#room_attendant_id').focus(); }
	  return false;
	 }else{
	  return true;
	 }
 }); 	
   //get bed number by room id
  $("#beds_room_id").change(function(){
		   var roomValue = $('#beds_room_id').val();
		//    alert(roomValue);
		  if(roomValue>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_available_beds_by_room') ?>",
				type: "get",
				dataType: "json",
				data: {room_id:roomValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  //console.log(response);
					      $("#bed_number").html("<option value=''>--Select--</option>");
						 $("#bed_number_attend").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var bed_number = response[i]['bed_number'];
						   $("#bed_number").append("<option value='"+id+"'>"+bed_number+"</option>");
						  $("#bed_number_attend").append("<option value='"+id+"'>"+bed_number+"</option>");
						 }
					  }else{
					   $("#bed_number").html("<option value=''>--Select--</option>");
					   $("#bed_number_attend").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }
      });

	    //get bed number by room id
  $("#search_floor_id").change(function(){
		   var floorValue = $('#search_floor_id').val();
		   var branchValue =$('#branch_id').val();
		   // alert(floorValue);
		  if(floorValue>0){
		   $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_rooms_with_bedsCount') ?>",
				type: "get",
				dataType: "json",
				data: {floor_id:floorValue,branch_id:branchValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  console.log(response);
					      $("#beds_room_id").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;
						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var room_type = response[i]['room_type'];
						   var room_number = response[i]['room_number'];
						   var total_beds = response[i]['total_beds'];
						   $("#beds_room_id").append("<option value='"+id+"'>"+room_type+'-'+room_number+' (Available beds'+total_beds+")</option>"); 
						 }
					  }else{
					   $("#beds_room_id").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
		  }

      });
</script>