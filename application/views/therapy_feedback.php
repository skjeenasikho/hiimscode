<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Master Stylesheet [If you remove this CSS file, your file will be broken undoubtedly.] -->
<title>Feedback</title>
<link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/style.css">
<h5 class="font-20 mb-1">Feedback</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/feedback/therapy/'.$patient_id,array("class"=>"form-horizontal")); ?>
<div class="card w-50">
   <div class="card-body">  
	  <div class="form-group"> 
           <div class="row">	
		   <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label> 
		   <input type="number" name="contact_number" value="<?php echo ($this->input->post('contact_number') ? $this->input->post('contact_number') : ''); ?>" class="form-control" id="register_contact_number" required> 
		   <span class="error_input" id="phone_error"></span>
		   </div>
		</div>
        <div class="form-group"> 		
		  <div class="row">
		    <label for="email_address" class="control-label">Email Address</label> 			
            <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : ''); ?>" class="form-control" id="email_address">        
		   </div>		 
		</div>  		
        <div class="form-group"> 
             <div class="row">	 
			 <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label> 
			   <select name="prefix"  id="prefix"  class="form-control" required> 
				<option value="Mr">Mr</option> 
				<option value="Mrs">Mrs</option> 
				<option value="Ms">Ms.</option> 
				<option value="Master">Master</option> 
				<option value="Baby">Baby</option> 
			  </select> 
			</div>
		</div>
		<div class="form-group"> 
		 <div class="row">	
			<label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label> 			
		    <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age" required>        
		   </div>
        </div>
		<div class="form-group"> 
		   <div class="row">	
			<label for="patient_age" class="control-label">Age <span class="text-danger">*</span></label> 			
		   <input type="text" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age" required>        
		   </div>
	    </div>          
        <div class="form-group"> 
		  <div class="row">			
            <label for="aadhar_card_no" class="control-label">Aadhar Card No</label>       
			 <input type="number" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : ''); ?>" class="form-control" id="aadhar_card_no"/> 
			 <span class="error_input" id="adhar_error"></span>
          </div> 
		</div>
		<div class="form-group"> 
		  <div class="row">	
            <label for="occupation" class="control-label">Occupation <span class="text-danger">*</span></label>       
			<input type="text" name="occupation" value="<?php echo ($this->input->post('occupation') ? $this->input->post('occupation') : ''); ?>" class="form-control" id="occupation" required> 
          </div> 			
        </div>
   </div>
   <div class="form-group">
    <div class="col-sm-offset-4 col-sm-8">
        <button type="submit" class="btn btn-success">Save</button>
    </div>
   </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

  