<a  href="<?php echo site_url('clinic/appointment/service_list/'.$therapy['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Update Service</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/appointment/service_edit/'.$therapy['id'],array("class"=>"form-horizontal")); ?>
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
           <label for="service_therapy_category" class="col-md-8 control-label">Service Category</label> 
          <div class="col-md-10"> 
		   <?php 
			   $this->CI->load->model('Therapy_model');
			    $serviceDataArr = $this->CI->Therapy_model->get_service_category_list($branchID);
			  ?>
			  <select name="service_subcategory"  id="service_therapy_category"  class="form-control" required> 
				<option value="">--Select--</option> 
				<?php 
				 for($i=0;$i<count($serviceDataArr);$i++) 
				 {  
				?> 
				 <option value="<?=$serviceDataArr[$i]['category']?>" <?php if($therapy['service_category']==$serviceDataArr[$i]['category']) echo "selected"; ?>><?=$serviceDataArr[$i]['category']?></option> 
				<?php 
				 } 
				?> 
			  </select>
	     </div> 
           </div>
		    <div class="form-group"> 
           <label for="therapy_id" class="col-md-8 control-label">Service</label> 
          <div class="col-md-10"> 
          <select name="service_id"  id="therapy_id"  class="form-control select_search select2-selection__rendered" required>
          <?php $this->CI->load->model('Therapy_model');
		        $therapyData=$this->CI->Therapy_model->get_all_services_list();  
				foreach($therapyData as $thpy){
				 if($therapy['service_subcategory']==$thpy['sub_category']){ ?>
				  <option value="<?=$thpy['id']?>" <?php if($therapy['service_id']==$thpy['id']) echo "selected"; ?>><?=$thpy['name']?></option> 	
				<?php  }				
				}
				?>
          </select> 
         </div> 
           </div>
		   <?php if($therapy['status']=='pending'){ ?>
		    <div class="form-group"> 
           <label for="status" class="col-md-8 control-label">Status</label> 
          <div class="col-md-10"> 
          <select name="status"  id="status"  class="form-control">
          	 <option value="completed" <?php if($therapy['status']=='completed') echo "selected"; ?>>Completed</option> 
             <option value="pending" <?php if($therapy['status']=='pending') echo "selected"; ?>>Pending</option> 			 
			</select> 
         </div> 
           </div>
		   <?php } ?>
		   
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
<script>
$('.select_search').select2();
</script>	
 			