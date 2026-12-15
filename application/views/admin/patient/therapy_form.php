<a  href="<?php echo site_url('admin/patient/therapy/'.$therapy['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Therapy'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/patient/therapy_edit/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<?php $branchID=$this->session->userdata('login_branch'); ?>
<input type="hidden" name="patient_branch_id" id="patient_branch_id" value="<?php echo $branchID; ?>">
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
         <div class="form-group"> 
          <label for="doctor_id" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-10"> 
		  <?php 
		        $this->CI->load->model('Doctor_model');
			    $dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
			  ?>
			  <select name="doctor_id"  id="doctor_id"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($therapy['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
           </div> 
          </div>   
        <div class="form-group"> 
           <label for="therapy_category" class="col-md-8 control-label">Therapy Category</label> 
          <div class="col-md-10"> 
          <select name="therapy_category"  id="therapy_category"  class="form-control" required> 
            <option value="">--Select--</option>           
            <option value="Panchakarma" <?php if($therapy['service_subcategory']=='Panchakarma') echo "selected"; ?>>Panchakarma</option> 
            <option value="Naturopathy" <?php if($therapy['service_subcategory']=='Naturopathy') echo "selected"; ?> disabled>Naturopathy</option> 
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="therapy_id" class="col-md-8 control-label">Therapy</label> 
          <div class="col-md-10"> 
          <select name="therapy_id"  id="therapy_id"  class="form-control select_search select2-selection__rendered" required>
          <?php $this->CI->load->model('Therapy_model');
		        $therapyData=$this->CI->Therapy_model->get_all_therapy_services();  
				foreach($therapyData as $thpy){
				if($therapy['service_subcategory']==$thpy['sub_category']){ ?>
				  <option value="<?=$thpy['id']?>" <?php if($therapy['service_id']==$thpy['id']) echo "selected"; ?>><?=$thpy['name']?></option> 	
				<?php  }				
				}
				?>
          </select> 
         </div> 
           </div>
       </div>
       <div class="col-md-6 mt-5"> 
	     <div class="form-group mt-18"> 
          <label for="therapist_id" class="col-md-8 control-label">Therapist</label> 
          <div class="col-md-10"> 
		   <?php 
		     $this->CI->load->model('Users_model'); 
             $therapistArr = $this->CI->Users_model->get_users_therapist(); 
	      ?> 
		  <select name="therapist_id"  id="therapist_id"  class="form-control" required> 
            <option value="">--Select--</option> 
	        <?php 
             for($i=0;$i<count($therapistArr);$i++) 
             {  
            ?> 
            <option value="<?=$therapistArr[$i]['id']?>" <?php if($therapistArr[$i]['id']==$therapy['therapist_id']) echo "selected";?>><?=ucfirst($therapistArr[$i]['name'])?></option> 
            <?php 
             } 
            ?> 
          </select> 
          </div> 
           </div>
           <div class="form-group mt-18"> 
            <label for="therapist_id" class="col-md-8 control-label">Time Slot</label> 
            <div class="col-md-10"> 
		        <input type="datetime-local" id="time_slot" name="time_slot" class="time_slots" value="<?php echo $therapy['time_slot'] ?>" class="form-control cst-size" >
            </div> 
           </div>
	   </div>
    </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
  </div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
$('.select_search').select2();
$('.time_slots').on('change', function() {
    var inputDate = $(this).val();
    var time = inputDate.slice(-5,-3);
    if (time < 08 || time > 20) {
        alert('Date/time must be between 8am and 8pm');
        $(this).val('');
    } 
});
</script>	
 			