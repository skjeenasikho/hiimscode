<a  href="<?php echo site_url('clinic/patient/medicine/'.$medicine['patient_id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<h5 class="font-20 mt-15 mb-1">Update Medicine</h5>
<!--Form to save data-->
<?php echo form_open_multipart('clinic/patient/medicine_edit/'.$medicine['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
 <div class="card-body">  
 <div class="row">		
  <div class="col-md-6"> 
          
        <div class="form-group"> 
           <label for="qty" class="col-md-8 control-label">Medicine</label> 
           <div class="col-md-10"> 
            <?php 
			  $branchID=$this->session->userdata('login_branch');
             $this->CI->load->model('Medicine_model'); 
             $dataArr = $this->CI->Medicine_model->get_branch_medicine($branchID); 
	        ?>
	        <select name="medicine_id" id="medicine_id" class="form-control select_search">
	           <option>---Select---</option> 
			    <?php  
				 for($i=0;$i<count($dataArr);$i++) 
				 {  
				?> 
				<option value="<?=$dataArr[$i]['id']?>" <?php if($dataArr[$i]['id']==$medicine['medicine_id']) echo "selected"; ?>><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['remaining_quantity']?>)</option> 
				<?php 
				 } 
				?> 			   
			   </select>
            </div> 
          </div>
		  <div class="form-group"> 
           <label for="qty" class="col-md-8 control-label">QTY</label> 
          <div class="col-md-10"> 
		   <?php 
		   $medicineArr = $this->CI->Medicine_model->get_medicine($medicine['medicine_id']);
		   $totalQty=$medicineArr['remaining_quantity']>10?10:$medicineArr['remaining_quantity'];
		  ?>
          <select name="qty"  id="qty"  class="form-control" required> 
             <?php  
				 for($i=1;$i<=$totalQty;$i++) 
				 {  
				?> 
				<option value="<?=$i?>" <?php if($i==$medicine['qty']) echo "selected"; ?>><?=$i?></option> 
				<?php } ?>           
            
          </select> 
         </div> 
           </div>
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
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($medicine['doctor_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
           </div> 
          </div> 
		  
		    <div class="form-group"> 
           <label for="room_attendant_id" class="col-md-8 control-label">Room Attendant</label> 
          <div class="col-md-10"> 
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
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($medicine['room_attendant_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option> 
				<?php 
				 } 
				?> 
			  </select>
         </div> 
           </div>
       </div>
       <div class="col-md-6 mt-5"> 
	     <div class="form-group mt-18"> 
          <label for="dosage" class="col-md-8 control-label">Dosage</label> 
          <div class="col-md-10"> 
		  <input type="text" name="dosage" class="form-control" id="dosage" placeholder="00 mg" value="<?php echo ($this->input->post('dosage') ? $this->input->post('dosage') : $medicine['dosage']); ?>" required>
          </div> 
           </div>
		    <div class="form-group"> 
           <label for="frequency" class="col-md-8 control-label">Frequency</label> 
          <div class="col-md-10"> 
          <input type="text" name="frequency" class="form-control" id="frequency" placeholder="0-0-0" value="<?php echo ($this->input->post('frequency') ? $this->input->post('frequency') : $medicine['frequency']); ?>" required>
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="days" class="col-md-8 control-label">Days</label> 
          <div class="col-md-10"> 
          <input type="text" name="days" class="form-control" id="for_days" value="<?php echo ($this->input->post('days') ? $this->input->post('days') : $medicine['days']); ?>" required>
         </div> 
           </div>
		    <div class="form-group"> 
           <label for="medicine_type" class="col-md-8 control-label">Type</label> 
          <div class="col-md-10"> 
          <select name="medicine_type"  id="medicine_type"  class="form-control" required> 
				<option value="free" <?php if($medicine['medicine_type']=='free'){ echo "selected";} ?>>Free (included in package)</option> 
				<option value="paid" <?php if($medicine['medicine_type']=='paid'){ echo "selected";} ?>>Paid</option>
          </select>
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
 			