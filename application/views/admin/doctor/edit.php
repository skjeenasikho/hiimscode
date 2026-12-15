<a  href="<?php echo site_url('admin/doctor/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo "Update"; echo " "; echo str_replace('_',' ','Doctor'); ?></h5>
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
       <div class="col-md-6">
          <label for="Name" class="control-label">Name</label>
           <input type="text" name="name" value="<?php echo ($this->input->post('name') ? $this->input->post('name') : $doctor['name']); ?>" class="form-control" id="name" />
       </div>
       <div class="col-md-6">
       <label for="Email" class="control-label">Email/Username</label>
         <input type="text" name="email" value="<?php echo ($this->input->post('email') ? $this->input->post('email') : $doctor['email']); ?>" class="form-control" id="email" />
       </div>
            </div>
            </div>
            <div class="form-group">
     <div class="row">
     <div class="col-md-4">
        <label for="Address" class="control-label">Address</label>
         <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : $doctor['address']); ?>" class="form-control" id="address" />
        </div>
        <div class="col-md-4">
       <label for="city" class="control-label">City</label>
          <input type="text" name="city" value="<?php echo ($this->input->post('city') ? $this->input->post('city') : $doctor['city']); ?>" class="form-control" id="city" />
       </div>
       <div class="col-md-4">
       <label for="city" class="control-label">NABH Registered</label>
            <select name="nabh" id="nabh" class="form-control" required>
              <option value="">--Select--</option>
	          <option value="yes" <?php if($doctor['nabh']=='yes') echo "selected"; ?>>Yes</option>
	          <option value="no" <?php if($doctor['nabh']=='no') echo "selected"; ?>>No</option>
	   	    </select>
       </div>
     </div>
     </div>
     <div class="form-group">
     <div class="row">
     <div class="col-md-4">
        <label for="Phone" class="control-label">Contact</label>
          <input type="text" name="phone" value="<?php echo ($this->input->post('phone') ? $this->input->post('phone') : $doctor['phone']); ?>" class="form-control" id="phone" />
       </div>
       <div class="col-md-4">
        <label for="alt_Phone" class="control-label">Alt Contact</label>
        <input type="text" name="alt_phone" value="<?php echo ($this->input->post('alt_phone') ? $this->input->post('alt_phone') : $doctor['alt_phone']); ?>" class="form-control" id="alt_phone" />
         </div>
         <div class="col-md-4">
        <label for="experience" class="control-label">Year of Experience</label>
        <input type="text" name="experience" value="<?php echo ($this->input->post('experience') ? $this->input->post('experience') : $doctor['experience']); ?>" class="form-control" id="experience" />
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
       <label for="opd_fee" class="col-md-4 control-label">OPD Fee</label>
         <input type="text" name="opd_fee" value="<?php echo ($this->input->post('opd_fee') ? $this->input->post('opd_fee') : $doctor['opd_fee']); ?>" class="form-control" id="opd_fee" required>
       </div>
       <div class="col-md-4">
       <label for="login_type" class="col-md-4 control-label">Login Type</label>
          <select name="login_type" id="login_type" class="form-control">
	        <option value="ip" <?php if($doctor['login_type']=='ip') echo "selected"; ?>>IP</option>
	        <option value="otp" <?php if($doctor['login_type']=='otp') echo "selected"; ?>>OTP</option>
	        <option value="ip-otp" <?php if($doctor['login_type']=='ip-otp') echo "selected"; ?>>IP/OTP</option>
          <option value="no-auth" <?php if($doctor['login_type']=='no-auth') echo "selected"; ?>>No Authentication</option>
		     	</select>
       </div>
     </div>
     </div>

     <div class="form-group">
      <div class="row">
        <div class="col-md-4">
          <label for="login_type" class="col-md-4 control-label">Doctor Type</label>
             <!-- <input type="text" name="is_manager_or_team" id="isManagerOrTeam" class="" value="" /> -->
             <select name="doctor_type" id="doctor_type" class="form-control" required>
               <option value="">--Select--</option>
     	        <option value="manager" <?php if($doctor['manager_id']=='0') echo "selected"; ?>>Manager</option>
     	        <option value="team" <?php if($doctor['manager_id']!='0') echo "selected"; ?>>Team</option>
   		     	</select>
          </div>

          <div class="col-md-4">
                <label for="city" class="control-label">Employee Id</label>
                <input type="text" name="emp_id" value="<?php echo ($this->input->post('emp_id') ? $this->input->post('emp_id') : $doctor['emp_id']); ?>" class="form-control" id="emp_id" required/>
            </div>
          <div class="col-md-4 c-display-n">
            <label for="login_type" class="col-md-4 control-label">Select Team</label>
               <?php
                 $this->CI->load->model('Doctor_model');
                 $doctorArr = $this->CI->Doctor_model->get_all_doctor_for_team();
                 // echo "doctor id: ".$doctor['manager_id'];
                 // print_r($doctorArr);
               ?>
               <select name="set_manager_team" id="setManagerTeam" class="form-control">
                 <option value="">--Select--</option>
                 <?php
                 for($i=0;$i<count($doctorArr);$i++)
                 {
                ?>
                <option value="<?=$doctorArr[$i]['id']?>" <?php if($doctor['manager_id']==$doctorArr[$i]['id']){ echo "selected";} ?>><?=$doctorArr[$i]['name']?></option>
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
             <table id="addeducation22" width="100%">
             <tr class="clonetr">
               <th>Qualification</th>
		       <th>College: </th>
	           <th>Completion Years:</th></tr>
            <?php
              $doctorinfo=unserialize($doctor['education']);
		        foreach($doctorinfo as $drinfo){
                  ?>
				 <tr class="clonetr">
			  	   <td><select name="qualification[]" id="qualification" class="form-control">
			       <option value="">--- Select ----</option>
                   <option value="BAMS"<?php if($drinfo['value1']=='BAMS') echo "selected"; ?>>BAMS</option>
                   <option value="Bachelor of Mrdicine" <?php if($drinfo['value1']=='Bachelor of Mrdicine') echo "selected"; ?>>Bachelor of Medicine</option>
                   <option value="PGDIP" <?php if($drinfo['value1']=='PGDIP') echo "selected"; ?>>PGDIP</option>
                   <option value="Doctor of Medicine By Research"<?php if($drinfo['value1']=='Doctor of Medicine By Research') echo "selected"; ?>>Doctor of Medicine By Research</option>
                   <option value="Doctor of Philosophy"<?php if($drinfo['value1']=='Doctor of Philosophy') echo "selected"; ?>>Doctor of Philosophy</option>
                   <option value="Master of clinical Medicine"<?php if($drinfo['value1']=='Master of clinical Medicine') echo "selected"; ?>>Master of clinical Medicine</option>
                  </select></td>
                  <td>
				  <input type="text" name="college[]" value="<?php echo ($this->input->post('value2') ? $this->input->post('value2') : $drinfo['value2']); ?>" class="form-control" id="college" />
                 </td><td>
                 <input type="text" name="completion_years[]" value="<?php echo ($this->input->post('value3') ? $this->input->post('value3') : $drinfo['value3']); ?>" class="form-control" id="completion_years" />
               </td>
               <td>
             	<i class="deleteButton fa fa-close m-2" style="cursor:pointer; color: #ff0000;" ></i>
               </td></tr>
	       <?php } ?>
			 </table>
		     <table id="addeducation" width="95%" style="display:none;">
              <tr class="clonetr">
                <td> <select name="qualification[]" id="qualification" class="form-control">
                <option value="">--Select--</option>
                  <option value="BAMS">BAMS</option>
                  <option value="Bachelor of Mrdicine">Bachelor of Medicine</option>
                  <option value="Doctor of Medicine By Research">Doctor of Medicine By Research</option>
                  <option value="PGDIP">PGDIP</option>
                  <option value="Doctor of Philosophy">Doctor of Philosophy</option>
                  <option value="Master of clinical Medicine">Master of clinical Medicine</option>
                </select> </td>
	            <td><input type="text" name="college[]" class="form-control" id="college" /></td>
                <td><input type="text" name="completion_years[]" class="form-control" id="completion_years" /></td>
              </td>
            </tr>
		 </table>
		   <input type="button" class="addeducation mt-3 text-info font-weight-bold" id="btn_addeducation" style="border: none; background: none; " value=" + Add Education"/>
		  </div>
		   </div>
        <div id="tab2" class="tab ">
		<div id="specialization">
         <table id="addspecializationss" width="100%">
          <tr class="clonetr1"><th>Add Specialization</th></tr>
			<?php
                 $doctorinfo1=unserialize($doctor['specialization']);
                foreach($doctorinfo1 as $drinfo1){
                  ?>
                  <tr class="clonetr1"><td>
				  <select name="specialization[]" id="specialization" class="form-control">
					<option value="">--- Select ----</option>
					<option value="Ayurvedic" <?php if($drinfo1['value1']=='Ayurvedic') echo "selected"; ?>>Ayurvedic</option>
					<option value="Homeopathy" <?php if($drinfo1['value1']=='Homeopathy') echo "selected"; ?>>Homeopathy</option>
					<option value="Alopathy" <?php if($drinfo1['value1']=='Alopathy') echo "selected"; ?>>Alopathy</option>
					<option value="Physician" <?php if($drinfo1['value1']=='Physician') echo "selected"; ?>>Physician</option>
					<option value="PANCHKARMA" <?php if($drinfo1['value1']=='PANCHKARMA') echo "selected"; ?>>PANCHKARMA</option>
				  </select></td>
                <td>
               <i class="deleteButton fa fa-close m-2" style="cursor:pointer; color: #ff0000;" ></i>
             </td></tr>
                <?php } ?></table>
				 <table id="addspecialization" width="82%" style="display:none;">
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
           <input type="button" class="addspecialization mt-3 text-info font-weight-bold" id="btn_addspecialization" style="border: none; background: none; " value=" + Add Specialization"/>
         </div>
       </div>


       <div id="tab3" class="tab">
       <div id="registeration">
         <table id="addregisteration22" width="100%">
          <tr class="clonetr2"><th> Council Registration Number:</th>
         <th>Council Name:</th>
         <th>Year:</th></tr>
         <?php
                 $doctorinfo2=unserialize($doctor['registeration']);
                foreach($doctorinfo2 as $drinfo2){
                  ?>
				<tr class="clonetr2"><td>
				  <input type="text" name="council_registeration_number[]" value="<?php echo ($this->input->post('value1') ? $this->input->post('value1') : $drinfo2['value1']); ?>" class="form-control" id="council_registeration_number" />
                </td><td>
                 <input type="text" name="council_name[]" value="<?php echo ($this->input->post('value2') ? $this->input->post('value2') : $drinfo2['value2']); ?>" class="form-control" id="council_name" />
               </td><td>
                <input type="text" name="registration_years[]" value="<?php echo ($this->input->post('value3') ? $this->input->post('value3') : $drinfo2['value3']); ?>" class="form-control" id="registration_years" /></td>
               </td>
               <td>
              <i class="deleteButton fa fa-close m-2" style="cursor:pointer; color: #ff0000;" ></i>
             </td></tr>
               <?php } ?>
                </table>
			<table id="addregisteration" width="95%"  style="display:none;">
             <tr class="clonetr2"><td><input type="text" name="council_registeration_number[]" class="form-control" id="council_registeration_number" /></td>
             <td><input type="text" name="council_name[]" class="form-control" id="council_name" /></td>
             <td><input type="text" name="registration_years[]" class="form-control" id="registration_years" /></td>
           </tr>
		   </table>
			<input type="button" class="addregisteration mt-3 text-info font-weight-bold"  id="btn_addregisteration" style="border: none; background: none; " value=" + Add Registeration"/>
         </div>
         </div>

        <div id="tab4" class="tab">
		<div class="form-group">
         <div class="row">
         <div class="field">
         <label for="Attachment" class="control-label">Document Attachment</label>
         <input type="file" name="attachment[]"  id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple>
        <div class="mt-3">
          <?php if($doctor['attachment']){
			         $attachment=unserialize($doctor['attachment']);
				       foreach($attachment as $key => $docAttachment){
						 $extension = pathinfo($docAttachment, PATHINFO_EXTENSION);
						 if($extension=='pdf'){
						 echo '<a href="'.base_url().'public/'.$docAttachment.'" target="_blank" class="picture_50x50 m-1 mt-2" id="document_'. $key.'"><i class="fa fa-file-pdf-o" style="font-size: 61px;color: red;padding-top: 5px;"></i></a><a href="'.base_url().'public/'.$docAttachment.'" id="documentModal_'. $key.'" data-keyid="'.$key.'" data-imgpath="'.$docAttachment.'" m-1"><i class="fa fa-close" id="documentModal1_'. $key.'" style="position: absolute; color: #ff0000;" ></i></a>';

						 }else{
				         echo '<a href="'.base_url().'public/'.$docAttachment.'" target="blank"><img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document " id="document_'. $key.'" style="border:1px solid #000; position:relative;"></a><a href="'.base_url().'public/'.$docAttachment.'" id="documentModal_'. $key.'" data-keyid="'.$key.'" data-imgpath="'.$docAttachment.'" m-1"><i class="fa fa-close" id="documentModal1_'. $key.'" style="position: absolute; color: #ff0000;" ></i></a>';

						}
					 echo "<br>";
            ?>
              <script>
                $('#documentModal_<?php echo $key; ?>').click(function(e) {
					if(!confirm('Are you sure?')){
                    e.preventDefault();
					return false;
                    }else{
					e.preventDefault();
                    getKeyId = $(this).data('keyid');
                    getImagePath = $(this).data('imgpath');
                    getDoctorID = '<?php echo $doctor['id']; ?>';
                    remooveImage(getKeyId, getDoctorID, getImagePath);
                    $(this).remove();
                    $('#document_<?php echo $key; ?>').remove();
					}
                });
              </script>
            <?php
				 }
			    }
			  ?> </div>
		 </div>
      </div>
    </div>
  	 </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
           <label for="Profile" class=" control-label">Status</label>
            <select name="status"  id="status"  class="form-control"/>
            <option value="active" <?php if($doctor['status']=='active'){ echo "selected";} ?>>Active</option>
			      <option value="inactive" <?php if($doctor['status']=='inactive'){ echo "selected";} ?>>Inactive</option>
            </select>
         </div>
       </div>

       <div class="form-group">
       <div class="col-sm-offset-4 col-sm-8">
         <button type="submit" class="btn btn-success"><?php if(empty($doctor['id'])){?>Save<?php }else{?>Update<?php } ?></button>
       </div>
     </div>
          </div>
      <script>
      $('.select_search').select2();
		  var clicks = 0;
		  $('#btn_addeducation').click(function(){
            if (clicks == 0){
		     $('#addeducation').show();
			 setTimeout(function() {
			 $("#addeducation").find("tr:gt(0)").remove();
			  }, 10);
			}
			++clicks;
          });
		   var click2 = 0;
		   $('#btn_addspecialization').click(function(){
            if (click2 == 0){
		     $('#addspecialization').show();
			 setTimeout(function() {
			 $("#addspecialization").find("tr:gt(0)").remove();
			  }, 10);
			}
			++click2;
          });
		   var click3 = 0;
		   $('#btn_addregisteration').click(function(){
            if (click3 == 0){
		     $('#addregisteration').show();
			 setTimeout(function() {
			 $("#addregisteration").find("tr:gt(0)").remove();
			  }, 10);
			}
			++click3;
          });


		  function remooveImage(KeyId, doctorID, getImagePath) {
              console.log(KeyId);
              $.ajax({
                    url: "<?php echo base_url('admin/ajaxdata/remove_doctor_attachment_byid') ?>",
                    type: "get",
			              dataType: "json",
                    data: {key_id:KeyId,doctor_id:doctorID, image_path:getImagePath},
                    success: function(response)
                    {
                        var jsonData = JSON.parse(response);
                        // if (jsonData.success == "1")
                        // {
                        //   alert('Success!');
                        // }
                        // else
                        // {
                        //     alert('Errors');
                        // }
                  }
                });
            }

        $(document).ready(function() {
          var getSelectedDocType = $('#doctor_type :selected').val();
          if(getSelectedDocType == "manager") {
              $('.c-display-n').hide();
              $('#setManagerTeam').hide();
          } else {
              $('.c-display-n').show();
              $('#setManagerTeam').show();
          }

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
