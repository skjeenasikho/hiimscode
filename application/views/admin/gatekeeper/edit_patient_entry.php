<h5 class="font-20 mb-1">Patient Entry</h5>
<?php
    
?>
<!--Form to save data-->
<?php echo form_open_multipart('admin/patiententry/update_patient_details/'.$alldetails['id'],array("class"=>"form-horizontal")); ?>
    <input type="hidden" value="<?php echo  $alldetails['id']; ?>" name="id" >
<div class="card">
<div class="card-body">
   <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
            <label for="name" class="control-label">Patient Name <span class="text-danger">*</span></label> 
            <input type="text" name="name" value="<?php echo ($alldetails['name'] ? $alldetails['name'] : ''); ?>" class="form-control" required> 
            
         </div>
         <div class="col-md-6"> 
            <label for="age" class="control-label">Age</label>       
            <input type="text" name="age" value="<?php echo ($alldetails['age'] ? $alldetails['age'] : ''); ?>" class="form-control" /> 
            <span class="error_input" id="age_error"></span>
         </div>
         <div class="col-md-6">
            <div class="row">
               <?php
                  $branchId=$this->session->userdata('login_branch');
                   if($branchId==0){ $colClass='col-md-4'; }else{ $colClass='col-md-6'; }  			
                   if($branchId==0){
                ?>
               <div class="<?php echo $colClass; ?>">
                  <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label> 
                    <?php 
                       $this->CI =& get_instance(); 
                       $this->CI->load->database();  
                       $this->CI->load->model('Branch_model'); 
                       $dataArr = $this->CI->Branch_model->get_all_branch(); 
                    ?> 
                  <select name="branch_id"  id="branch_id"  class="form-control" required>
                     <option value="">--Select--</option>
                     <?php 
                        for($i=0;$i<count($dataArr);$i++) 
                        {  
                     ?> 
                     <option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('branch_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
                    <?php 
                        } 
                    ?> 
                  </select>
               </div>
               <?php }else{ ?>
               <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
               <?php } ?>
            </div>
         </div>
      </div>
   </div>

   <div class="form-group">
      <div class="row">
         <div class="col-md-6">
            <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 			
            <select name="gender"  id="gender"  class="form-control" required>
               <option value="">--Select--</option>
               <option <?= $alldetails['gender'] == 'Male' ? ' selected="selected"' : ''; ?> value="Male" >Male</option>
               <option <?= $alldetails['gender'] == 'Female' ? ' selected="selected"' : '';?> value="Female">Female</option>
               <option <?= $alldetails['gender'] == 'other' ? ' selected="selected"' : '';?> value="other">other</option>
            </select>
         </div>
        
         <div class="col-md-6"> 
		   <label for="contact_no" class="control-label">Contact Number <span class="text-danger">*</span></label> 
		   <input type="text" name="contact_no" value="<?php echo ($alldetails['contact_no'] ? $alldetails['contact_no'] : ''); ?>" class="form-control" id="register_contact_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required> 
		   <span class="error_input" id="phone_error"></span>
		 </div>
        
      </div>
   </div>
  
   <div class="form-group">
      <div class="row">
         <div class="col-md-6"> 
            <label for="problems" class="control-label">Description  <span class="text-danger">*</span></label> 			
            <input type="text" name="problems" value="<?php echo ($alldetails['patient_problem'] ? $alldetails['patient_problem'] : ''); ?>" class="form-control" id="address" required>        
         </div>
        
        <div class="col-md-6"> 
            <label for="gatekeeper_name" class="control-label">GateKeeper Name <span class="text-danger">*</span></label> 			
            <input type="text" name="gatekeeper_name" value="<?php echo ($alldetails['gatekeeper_name'] ? $alldetails['gatekeeper_name'] : ''); ?>" class="form-control"   required>        
        
        </div>
      </div>
   </div>
    <div class="form-group">
      <div class="row">
         <div class="col-md-12"> 
            <label for="address" class="control-label">Upload your personal photo: <span class="small">(max size 2mb each file)</span></label> 			
            <input type='file'  name="images"  class="form-control"   />
            <img id="blah" src="<?php echo base_url().'public/'.$alldetails['profile_pic']; ?>" alt="your image" width="100px"/>        
         </div>
        
        
      </div>
   </div>

</div>
<div class="form-group">
   <div class="col-sm-offset-4 col-sm-8">
      <input type="submit" name="submit" value="submit">
   </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
<?php include('exist_patient_list_confirm_modal.php'); ?>
<!--JQuery-->
<script>
   $( ".datepicker" ).datepicker({
   dateFormat: "yy-mm-dd", 
   changeYear: true,
   changeMonth: true,
   minDate: 0,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   });
   $( ".reg_datepicker" ).datepicker({
   dateFormat: "yy-mm-dd", 
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(registration_date, inst) 
    { 
     var appt_date=$(".datepicker").val();
     if(new Date(appt_date) < new Date(registration_date))
   	{ 
          alert("Registration Date must be less or equal then appontment date"); 
       $(".reg_datepicker").val('');
      }
      }
   });
   
   $('#regSubmit').click(function() {
       var contact_number=$('#register_contact_number').val();
     if(contact_number.length!=10){
      alert('Please enter 10 digit mobile number');
      $('#register_contact_number').focus();
      return false;
      
     }
   });
   
   $('.select_search').select2();
   
  
</script>