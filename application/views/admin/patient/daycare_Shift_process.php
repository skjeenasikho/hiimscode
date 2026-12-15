<h5 class="font-20 mt-15 mb-1">Daycare Shift Process</h5>
<!--Form to save data-->

<div class="card">
   <div class="card-body">
    <h6>Add Package</h6>
  <?php echo form_open_multipart('admin/patient/daycare_Shift_process/'.$patient['id'],array("class"=>"form-horizontal")); ?>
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
            <option value="<?=$pkgArr[$i]['id']?>" <?php if($pkgArr[$i]['id']==$patientPkg[0]['package_id']) echo 'selected'; ?>><?=ucfirst($pkgArr[$i]['package'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
	     </div>
        </div>
		<div class="form-group"> 
		  <label for="doctor_id" class="col-md-4 control-label">Select Doctor<span class="text-danger">*</span></label> 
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
		   <input type="text" name="start_date"  id="start_date" value="<?php echo $patientPkg[0]['start_date'] ? $patientPkg[0]['start_date'] : date('Y-m-d'); ?>" autocomplete="off" class="form-control-static datepicker" readonly required>
		  </div> 
		   </div>
		</div>
		 <div class="col-md-4">						
		<div class="form-group"> 
		  <label for="end_date" class="col-md-4 control-label">End Date <span class="text-danger">*</span></label> 
		  <div class="col-md-8"> 
		  <input type="text" name="end_date"  id="end_date" value="<?php echo $patientPkg[0]['end_date']; ?>" autocomplete="off" class="form-control-static end_datepicker" readonly required>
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
		  <div class="form-group"> 
			<button type="submit" id="btnSubmit" class="btn btn-success">Submit</button>
		</div>
 <?php echo form_close(); ?>	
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

$("#btnSubmit").on('click',function(){ 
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
</script>