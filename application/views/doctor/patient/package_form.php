<a  href="<?php echo site_url('doctor/patient/package/'.$package['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Update Package</h5>
<!--Form to save data-->
<?php echo form_open_multipart('doctor/patient/package_save/'.$package['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">    
        <div class="form-group"> 
          <label for="Name" class="col-md-4 control-label">Package</label> 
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
            <option value="<?=$pkgArr[$i]['id']?>" <?php if($pkgArr[$i]['id']==$package['package_id']) echo "selected"; ?>><?=ucfirst($pkgArr[$i]['package'])?></option> 
            <?php 
             } 
            ?> 
          </select> 		 
          </div> 
           </div>
        <div class="form-group"> 
          <label for="Address" class="col-md-4 control-label">Doctor</label> 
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
            <option value="<?=$doctorArr[$i]['id']?>" <?php  if($doctorArr[$i]['id']==$package['doctor_id']) echo "selected"; ?>><?=$doctorArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select>  
          </div> 
           </div>
        <div class="form-group"> 
          <label for="Description" class="col-md-4 control-label">Start Date</label> 
          <div class="col-md-8"> 
           <input type="text" name="start_date"  id="start_date"  value="<?php echo ($this->input->post('start_date') ? $this->input->post('start_date') : $package['start_date']); ?>" class="form-control-static datepicker" required>
          </div> 
           </div>
        <div class="form-group"> 
          <label for="branch_code" class="col-md-4 control-label">End Date</label> 
          <div class="col-md-8"> 
          <input type="text" name="end_date"  id="end_date"  value="<?php echo ($this->input->post('end_date') ? $this->input->post('end_date') : $package['end_date']); ?>" class="form-control-static end_datepicker" required>
          </div> 
         </div>
      </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</div>
</div>

<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<!--JQuery-->
<style>
.datepicker, .end_datepicker {width:142px; }
</style>
<script>
$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',    	
});
      
   
$( ".end_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	   	 
});


 
</script>			
			