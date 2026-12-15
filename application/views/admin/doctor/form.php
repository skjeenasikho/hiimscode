<a  href="<?php echo site_url('admin/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo "Save"; echo " "; echo str_replace('_',' ','Doctor'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/doctor/save/'.$doctor['id'],array("class"=>"form-horizontal")); ?>
<div class="card">
   <div class="card-body">
     <div class="form-group">
		    <?php
			  $branchId=$this->session->userdata('login_branch');
		  	if($branchId==0){
		    ?>
           <label for="Branch" class="col-md-4 control-label">Branch</label>
           <div class="col-md-8">
           <?php
             $this->CI->load->model('Branch_model');
             $dataArr = $this->CI->Branch_model->get_all_branch();
           ?>
           <select name="branch_id"  id="branch_id"  class="form-control select_search"/>
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($dataArr);$i++)
             {
            ?>
            <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
            <?php
             }
            ?>
          </select>
		    <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	       <?php } ?>
     </div>
     <div class="form-group">
       <div class="row">
         <?php
			   if(is_file(APPPATH.'../public/'.$doctor['img_url']) && file_exists(APPPATH.'../public/'.$doctor['img_url']))
			   {
		    	?>
			   <div class="col-md-1 ml-3">
			     <img src="<?php echo base_url().'public/'.$doctor['img_url']?>" class="picture_50x50">
			   </div>
		      	<?php } ?>
          <div class="col-md-8 ml-3">
		       <label for="Img Url" class="control-label">Profile Photo</label>
		       <input type="file" name="img_url"  id="img_url" value="<?php echo ($this->input->post('img_url') ? $this->input->post('img_url') : $doctor['img_url']); ?>" class="form-control-file"/>
         </div>
       </div>
  	 </div>
     <div class="form-group">
       <div class="row">
       <div class="col-md-4">
          <label for="Name" class="control-label">Name <span class="text-danger">*</span></label>
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $doctor['name']); ?>" class="form-control" id="name" required />
       </div>
     <div class="col-md-4">
       <label for="Email" class="control-label">Email/Username <span class="text-danger">*</span></label>
         <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $doctor['email']); ?>" class="form-control" id="email"  required/>
       </div>
	   <?php if(empty($doctor['id'])){ ?>
      <div class="col-md-4">
       <label for="password" class="control-label">Password</label>
       <input type="password" name="password" class="form-control" id="password" autocomplete="off" required>
		        </div>
     </div>
     </div>
		 <?php } ?>
     <div class="form-group">
     <div class="row">
     <div class="col-md-4">
        <label for="Address" class="control-label">Address <span class="text-danger">*</span></label>
         <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $doctor['address']); ?>" class="form-control" id="address" required/>
        </div>
     <div class="col-md-4">
       <label for="city" class="control-label">City</label>
          <input type="text" name="city" value="<?php echo ($this->input->post('city') ? $this->input->post('city') : $doctor['city']); ?>" class="form-control" id="city" required/>
       </div>
         <div class="col-md-4">
       <label for="city" class="control-label">NABH Registered <span class="text-danger">*</span></label>
            <select name="nabh" id="nabh" class="form-control" required>
              <option value="">--Select--</option>
	          <option value="yes">Yes</option>
	          <option value="no">No</option>
	   	    </select>
       </div>
     </div>
     </div>
     <div class="form-group">
     <div class="row">
     <div class="col-md-4">
        <label for="Phone" class="control-label">Contact <span class="text-danger">*</span></label>
          <input type="text" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $doctor['phone']); ?>" class="form-control" id="phone" required/>
       </div>
       <div class="col-md-4">
        <label for="alt_Phone" class="control-label">Alt Contact</label>
          <input type="text" name="alt_phone" value="<?php echo ($this->input->post('alt_Phone') ? $this->input->post('alt_Phone') : $doctor['alt_Phone']); ?>" class="form-control" id="alt_Phone" />
        </div>
        <div class="col-md-4">
        <label for="experience" class="control-label">Year of Experience</label>
          <input type="text" name="experience" class="form-control" id="experience" />
        </div>
     </div>
     </div>
     <div class="form-group">
     <div class="row">
     <div class="col-md-4">
        <label for="Department" class="col-md-4 control-label">Department</label>
           <?php
		       $this->CI->load->model('Department_model');
            $dataArr = $this->CI->Department_model->get_all_department();
            ?>
           <select name="department"  id="department"  class="form-control"/>
            <option value="">--Select--</option>
            <?php
             for($i=0;$i<count($dataArr);$i++)
             {
            ?>
            <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor['department']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
            <?php
             }
            ?>
           </select>
       </div>
       <div class="col-md-4">
       <label for="opd_fee" class="col-md-4 control-label">OPD Fee <span class="text-danger">*</span></label>
         <input type="text" name="opd_fee" value="<?php echo ($this->input->post('opd_fee') ? $this->input->post('opd_fee') : $doctor['opd_fee']); ?>" class="form-control" id="opd_fee" required>
       </div>
	   <div class="col-md-4">
       <label for="login_type" class="col-md-4 control-label">Login Type</label>
          <select name="login_type" id="login_type" class="form-control">
          <option value="">--Select--</option>
	        <option value="ip">IP</option>
	        <option value="otp">OTP</option>
	        <option value="ip-otp">IP/OTP</option>
          <option value="no-auth">No Authentication</option>
		     	</select>
       </div>
     </div>
   </div>

   <div class="form-group">
     <div class="row">
       <div class="col-md-4">
         <label for="login_type" class="col-md-4 control-label">Doctor Type <span class="text-danger">*</span></label>
            <!-- <input type="text" name="is_manager_or_team" id="isManagerOrTeam" class="" value="" /> -->
            <select name="doctor_type" id="doctor_type" class="form-control" required>
              <option value="">--Select--</option>
    	        <option value="manager">Manager</option>
    	        <option value="team">Team</option>
  		     	</select>
         </div>

         <div class="col-md-4">
        <label for="city" class="control-label">Employee Id <span class="text-danger">*</span></label>
          <input type="text" name="emp_id" value="<?php echo ($this->input->post('emp_id') ? $this->input->post('emp_id') : $doctor['emp_id']); ?>" class="form-control" id="emp_id" required/>
        </div>
         <div class="col-md-4 c-display-n">
           <label for="login_type" class="col-md-4 control-label">Select Team</label>
              <?php
                $this->CI->load->model('Doctor_model');
                $doctorArr = $this->CI->Doctor_model->get_all_doctor_for_team();
              ?>
              <select name="set_manager_team" id="setManagerTeam" class="form-control">
                <option value="">--Select--</option>
                <?php
                for($i=0;$i<count($doctorArr);$i++)
                {
               ?>
               <option value="<?=$doctorArr[$i]['id']?>" <?php //if($doctor['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$doctorArr[$i]['name']?></option>
               <?php
                }
               ?>
    		     	</select>
           </div>
     </div>
   </div>
   
     <div class="form-group">
     <div class="row">
       <div class="col-md-4">
         <label for="login_type" class="col-md-6 control-label">Bank Name</label>
             <input type="text" name="bank_name" id="bank_name" class="form-control" value="<?php echo ($this->input->post('bank_name') ? $this->input->post('bank_name') : $doctor['bank_name']); ?>" /> 
         </div>

        <div class="col-md-4">
         <label for="login_type" class="col-md-6 control-label">Account Number</label>
             <input type="text" name="account_number" id="account_number" class="form-control" value="<?php echo ($this->input->post('account_number') ? $this->input->post('account_number') : $doctor['account_number']); ?>" /> 
         </div>
         <div class="col-md-4">
         <label for="login_type" class="col-md-6 control-label">IFSC Code</label>
             <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" value="<?php echo ($this->input->post('ifsc_code') ? $this->input->post('ifsc_code') : $doctor['ifsc_code']); ?>" /> 
         </div>
         
     </div>
   </div>
   
   
     <div class="form-group">
		    <div class="tabs">
		  	  <ul class="tabs-list">
				 <li class="active"><a href="#tab1">Education</a></li>
				 <li ><a href="#tab2">Specialization</a></li>
         <li ><a href="#tab3">Registration Detail</a></li>
         <li ><a href="#tab4">Documents & Certificate</a></li>
			   </ul>



         <div id="tab1" class="tab active">
         <div id="education">
         <table id="addeducation" width="100%">
          <tr class="clonetr">
          <th>Qualification</th>
		         <th>College: </th>
	           	<th>Completion Years:</th></tr>
               <tr class="clonetr">
                <td> <select name="qualification[]" id="qualification" class="form-control">
                <option value="">--Select--</option>
                  <option value="BAMS">BAMS</option>
                  <option value="Bachelor of Mrdicine">Bachelor of Medicine</option>
                  <option value="PGDIP">PGDIP</option>
                  <option value="Doctor of Medicine By Research">Doctor of Medicine By Research</option>
                  <option value="Doctor of Philosophy">Doctor of Philosophy</option>
                  <option value="Master of clinical Medicine">Master of clinical Medicine</option>
                </select> </td>
	            <td><input type="text" name="college[]" class="form-control" id="college" /></td>
                <td><input type="text" name="completion_years[]" class="form-control" id="completion_years" /></td>
              </td>
            </tr>
         </table>
         <input type="button" class="addeducation mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add Education"/>
            </div>
         </div>


         <div id="tab2" class="tab ">
         <div id="specialization">
         <table id="addspecialization" width="100%">
          <tr class="clonetr1"><th>Add Specialization</th></tr>
         <tr class="clonetr1"><td>
         <select name="specialization[]" id="specialization" class="form-control">
         <option value="">--Select--</option>
         <option value="Ayurvedic">Ayurvedic</option>
         <option value="Homeopathy">Homeopathy</option>
         <option value="Alopathy">Alopathy</option>
         <option value="Physician">Physician</option>
         <option value="PANCHKARMA">PANCHKARMA</option>
         </td></tr>
             </table>
             <input type="button" class="addspecialization mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add Specialization"/>
            </div>
            </div>



       <div id="tab3" class="tab">
         <div id="registeration">
         <table id="addregisteration" width="100%">
          <tr class="clonetr2"><th> Council Registration Number:</th>
         <th>Council Name:</th>
         <th>Year:</th></tr>
        <tr class="clonetr2"><td><input type="text" name="council_registeration_number[]" class="form-control" id="council_registeration_number" /></td>
             <td><input type="text" name="council_name[]" class="form-control" id="council_name" /></td>
          <td><input type="text" name="registration_years[]" class="form-control" id="registration_years" /></td>
         </tr></table>
         <input type="button" class="addregisteration mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add Registration"/>
            </div>
       </div>


       <div id="tab4" class="tab">
        <div class="field">
     <label for="Attachment" class="control-label">Upload Document</label>
     <input type="file" name="attachment[]"  id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple>
     </div>
     </div>
     </div>
     <div class="form-group">
       <div class="col-sm-offset-4 col-sm-8">
         <button type="submit" class="btn btn-success"><?php if(empty($doctor['id'])){?>Save<?php }else{?>Update<?php } ?></button>
   </div>
 </div>
<?php echo form_close(); ?>
<script>
$('.select_search').select2();

$(document).ready(function() {
  $('#setManagerTeam').hide();
  $('.c-display-n').hide();
  $('#doctor_type').change(function() {
    var $this = $(this);
    var getVal = $this.val();
    if(getVal == 'manager') {
      $('.c-display-n').hide();
      $('#setManagerTeam').hide();
    } else {
      // var empty = "";
      $('.c-display-n').show();
      $('#setManagerTeam').show();
    }
  });
});
</script>
 <!--End of Form to save data//-->
