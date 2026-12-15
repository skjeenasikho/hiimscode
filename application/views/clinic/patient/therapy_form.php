<a  href="<?php echo site_url('clinic/patient/therapy/'.$therapy['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1"><?php if($id<0){echo "Save";}else { echo "Update";} echo " "; echo str_replace('_',' ','Therapy'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/patient/therapy_edit/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
<input type="hidden" name="therapy_type"  id="therapy_type"  class="form-control" value="paid"> 
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
         <div class="form-group"> 
          <label for="doctor_id" class="col-md-8 control-label">Doctor</label> 
          <div class="col-md-10"> 
		  <?php 
		        $branchID=$this->session->userdata('login_branch');	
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
            <option value="panchkarma" <?php if($therapy['therapy_category']=='panchkarma') echo "selected"; ?>>Panchkarma</option> 
            <option value="naturopathy" <?php if($therapy['therapy_category']=='naturopathy') echo "selected"; ?>>Naturopathy</option> 
          </select> 
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="therapy_id" class="col-md-8 control-label">Therapy</label> 
          <div class="col-md-10"> 
          <select name="therapy_id"  id="therapy_id"  class="form-control" required>
          <?php $this->CI->load->model('Therapy_model');
		        $therapyData=$this->CI->Therapy_model->get_all_therapy();  
				foreach($therapyData as $thpy){
				 if($therapy['therapy_category']==$thpy['category']){ ?>
				  <option value="<?=$thpy['id']?>" <?php if($therapy['therapy_id']==$thpy['id']) echo "selected"; ?>><?=$thpy['medicine_name']?></option> 	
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
		    <div class="form-group">
			 <label for="therapy_type" class="col-md-8 control-label">Therapy Created Date</label> 
			  <div class="col-md-10"> 
			 <input type="text" name="registration_date"  id="registration_date"  value="<?php echo date("Y-m-d", strtotime($therapy['created_at'])); ?>" class="form-control-static datepicker" readonly required>
			 </div>
       </div>
	   </div>
    </div>
	 <?php if($therapy['status']=='pending' || $therapy['status']=='completed'){ ?>
	  <div class="row">
	    <div class="col-md-6"> 
		  <div class="form-group"> 
           <label for="completed_date" class="col-md-8 control-label">Therapy Completed Date</label> 
          <div class="col-md-10"> 
          <input type="text" name="completed_date"  id="completed_date"  value="<?php echo date("Y-m-d", strtotime($therapy['therapy_date'])); ?>" class="form-control-static datepicker" readonly required>
         </div> 
           </div>
		</div>
		<div class="col-md-6"> 
		  <div class="form-group"> 
           <label for="therapist_remark" class="col-md-8 control-label">Therapist Remark</label> 
          <div class="col-md-10"> 
          <input type="text" name="therapist_remark"  id="therapist_remark"  value="<?php echo $therapy['therapist_remark']; ?>" class="form-control" required>
         </div> 
           </div>
		</div>
	   </div>
	   <?php } ?>
	   <div class="row"> 
		<div class="col-md-6"> 
           <label for="status" class="col-md-8 control-label">Status</label> 
          <div class="col-md-10"> 
          <select name="status"  id="status"  class="form-control">
          	 <option value="completed" <?php if($therapy['status']=='completed') echo "selected"; ?>>Completed</option> 
             <option value="pending" <?php if($therapy['status']=='pending') echo "selected"; ?>>Pending</option> 			 
			</select> 
         </div> 
         </div>
		</div>
   <div class="form-group mt-3">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Update</button>
    </div>
  </div>
</div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
  			<script>
$(".datepicker" ).datepicker({
dateFormat: "yy-mm-dd", 
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});

</script>			