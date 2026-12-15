<h5 class="font-20 mb-1">Registration</h5>
<?php if (isset($_GET['no']) && !empty($_GET['no'])) { $putContactNo = $_GET['no']; ?>
    <input type="hidden" name="check_number" id="checkContactNo" value="<?php echo $_GET['no']; ?>">
<?php } else { $putContactNo = $this->input->post('contact_number'); } ?>
<?php echo form_open_multipart('admin/registration/index/', array("class" => "form-horizontal")); crsfToken(); ?>
<div class="card ">
    <div id="loaderbackground" style="position: absolute; background: #737373; width: 100%; height: 100%; z-index: 1; opacity: 0.4; display: none;"></div>
    <span class="loaderShuddhi" style="display: none;"></span>
    <div class="card-body">
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <div style="display: flex;">
						<div style="width: 15%;">
							<select id="countryCode" name="countryCode" class="form-control" required style="border-right: none;
    							border-radius: .25rem 0 0 .25rem;">
								<option value="ind">IND</option>
								<option value="other">Other</option>
							</select>
						</div>
                        <input type="text" name="contact_number" value="<?php echo $putContactNo; ?>" class="form-control" id="register_contact_number_vopd" oninput="this.value=this.value.replace(/[^0-9]/g,'');" required style="border-left: none;
    							border-radius: 0 .25rem .25rem 0;">
                        <span class="error_input" id="phone_error"></span>
					</div>

                    <!-- <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="text" name="contact_number" value="<?php echo $putContactNo; ?>" class="form-control" id="register_contact_number_vopd" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
                        <span class="error_input" id="phone_error"></span>
                    </div> -->
                </div>
                <div class="col-md-6">
                    <label for="aadhar_card_no" class="control-label">Aadhar Card No</label>
                    <input type="number" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : ''); ?>" class="form-control" id="aadhar_card_no">
                    <span class="error_input" id="adhar_error"></span>
                </div>
                <input name="branch_id" type="hidden" value="<?= getBranch() ?>">
                <input name="doctor_id" type="hidden" value="0">
				<input name="type" type="hidden" value="opd">
				<input name="date_app" type="hidden" value="<?= date('Y-m-d') ?>">
				<input name="time_slot" type="hidden" value="<?= date('h:i') ?>">
				<input name="remarks" type="hidden" value="<?= 'Create from vopd' ?>">

            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
					<div style="display: flex;">
						<div style="width: 20%;">
							<select name="prefix" id="prefix" class="form-control" required style="border-right: none;
    							border-radius: .25rem 0 0 .25rem;">
								<option value="Mr">Mr</option>
								<option value="Mrs">Mrs</option>
								<option value="Ms">Ms.</option>
								<option value="Master">Master</option>
								<option value="Baby">Baby</option>
							</select>
						</div>
						<input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : ''); ?>" class="form-control" id="patient" required style="border-left: none;
    							border-radius: 0 .25rem .25rem 0;">
					</div>
					
                </div>
                <div class="col-md-6">
                    <label for="parent_name" class="control-label">Father's/Husband's Name <span class="text-danger">*</span></label>
                    <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : ''); ?>" class="form-control" id="parent_name" required>
                </div>
            </div>
        </div>
        <div class="form-group">
               <div class="row">
                <div class="col-md-3">
			       <label for="Doctor" class="control-label">Doctor</label>
			         <?php
			         $branchId=$this->session->userdata('login_branch');
        			  $this->CI->load->model('Doctor_model');
        			  $constArray=$this->CI->Doctor_model->get_branch_doctors($branchId)
        			  ?>
        			   <select name="doctor_id"  id="doctor_id"  class="form-control" required>
        				<option value="">--Select--</option>
        				<?php
        				 for($i=0;$i<count($constArray);$i++)
        				 {
        				?>
        				<option value="<?=$constArray[$i]['id']?>" <?php if($this->input->post('doctor_id')==$constArray[$i]['id']){ echo "selected";} ?>><?=$constArray[$i]['name']?></option>
        				<?php
        				 }
        				?>
        			  </select>
			    </div>
			    <div class="col-md-3">
                    <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="">--Select--</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="patient_age" class="control-label">Age (In Years) <span class="text-danger">*</span></label>
                    <input type="number" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age" required>
                </div>
                <div class="col-md-3">
                    <input type='hidden' name='patient_type' value='NORMAL' />
                    <label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label>
                    <?php
                        $this->CI->load->model('Diagnosis_model');
                        $categoryArr = $this->CI->Diagnosis_model->get_parent_diagnosis_list();
                    ?>
                    <select name="diagnosis"  id="diagnose_category"  class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        for($i=0;$i<count($categoryArr);$i++)
                        {
                        ?>
                        <option value="<?=$categoryArr[$i]['id']?>" <?php if($expense['name']==$categoryArr[$i]['id']){ echo "selected";} ?>><?=$categoryArr[$i]['name']?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-3">
                    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                    <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : ''); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>
                </div>
                 <div class="col-md-3">
                    <label for="country" class="control-label">Country <span class="text-danger">*</span></label>
                    <?php $this->CI->load->model('Registration_model'); $countryArr = $this->CI->Registration_model->get_all_country(); ?>
                    <select name="country" id="patient_country" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php for($i = 0; $i < count($countryArr); $i++) { ?>
                            <option value="<?=$countryArr[$i]['country']?>" data-id="<?=$countryArr[$i]['id']?>" <?php if($countryArr[$i]['country'] == 'India'){ echo "selected";} ?>><?=$countryArr[$i]['country']?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3" id="patient_state_section">
                    <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                    <?php $stateArr = $this->CI->Registration_model->get_all_india_states(); ?>
                    <select name="state" id="patient_state" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php for($i = 0; $i < count($stateArr); $i++) { ?>
                            <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>"><?=$stateArr[$i]['name']?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                    <select name="city" id="patient_city" class="form-control" required>
                        <option value="">--Select--</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">   
                <div class="col-md-3">
                    <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
                    <select name="tehsil" id="patient_tehsil" class="form-control" required>
                        <option value="">--Select--</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="area" class="control-label">Area <span class="text-danger">*</span></label>
                    <select name="area" id="patient_area" class="form-control" required>
                        <option value="">--Select--</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="email_address" class="control-label">Email Address</label>
                    <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : ''); ?>" class="form-control" id="email_address">
                </div>
                <div class="col-md-3">
                    <label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
                    <select name="marital_status" id="marital_status" class="form-control" required>
                        <option value="">--Select--</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
        </div>
         <div class="form-group">
            <div class="row">
              <div class="col-md-6">
                 <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                 <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : ''); ?>" class="form-control" id="address" required>
                </div>
           </div>
         </div>
    </div>
    <div class="form-group">
        <div class="col-sm-offset-4 col-sm-8">
            <button type="submit" id="regSubmit" class="btn btn-success">Save</button>
        </div>
    </div>
</div>
<?php echo form_close(); ?>
<?php include('exist_patient_list_confirm_modal.php'); ?>
<!-- JQuery -->
<script>
    $('#regSubmit').click(function() {
        var contact_number = $('#register_contact_number_vopd').val();
        if (contact_number.length != 10) {
            alert('Please enter a 10 digit mobile number');
            $('#register_contact_number_vopd').focus();
            return false;
        }
    });

    $(document).on('keyup', '#register_contact_number_vopd', function(){
        
        var checkContactNo = $(this).val();
        if (checkContactNo != "") {
            var contactValue = $(this).val();
            let country = $("#countryCode").val();
            let [min, max] = country === 'ind' ? [9, 11] : [7, 21];
            if (contactValue.length > min && contactValue.length < max ) {
                $.ajax({
                    url: "<?php echo base_url('wallet/patientExist') ?>",
                    type: "get",
                    dataType: "json",
                    data: {
                        contact_number: contactValue,
                        "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                    },
                    beforeSend: function(){
                        $('#loaderbackground').show();
                        $('.loaderShuddhi').show();
                    },
                    success: function(response) {
                        $('.patientVisitList').remove();
                        console.log(response);
                        if (response != null && response != '' ) {
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            var add_member_url = '<?php echo base_url(); ?>admin/registration/add_member/';
                            var arraylen = response.length;
                            var groupId = `<?= _allSession()['group_id'] ?>`;
                            var branchId = `<?= getBranch() ?>`;
                            var vopdGroup  = `<?= VOPDGROUPID ?>`;
                            var site_url = '<?php echo base_url();?>';

                            var pid = response.pid;
                            var uhid = response.uhid;
                            var name = response.patient;
                            var branch_name = response.branch_name;
                            var created_at = response.created_at;
                            let list = "<tr class='patientVisitList'><td>" + uhid + "</td><td>" + name + "</td><td>" + branch_name + "</td>";

                            if( branchId == response.branchId ){
                                let back = `${site_url}`;
                                list += `<td><a href='${site_url}wallet/?uid=${response.uhid}&back=${encodeURIComponent(back)}'>Wallet</a></td></tr>`;
                            }else{
                                list += "<td><a href='" + site_url + "wallet/revisitByVopd?uhid="+ btoa(response.uhid)+"'>Add Revisit</a></td></tr>";
                            }

                            $("#existRegistration table").append(list);
                            $('#existPatientConfirmModal').modal('show');
                            $('#regSubmit').attr('disabled', 'disabled');
                        }
                    },
                    complete: function(){
                        $('#loaderbackground').hide();
                        $('.loaderShuddhi').hide();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#register_contact_number_vopd").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
            }
        }
    })


	$(document).on('focus', '#prefix', function(){
    	$('#patient').css('border-color', '#ff4081');
	});

	$(document).on('focusout', '#prefix', function(){
    	$('#patient').css('border-color', ''); 
	});

	$(document).on('focus', '#patient', function(){
    	$('#prefix').css('border-color', '#ff4081');
	});

	$(document).on('focusout', '#patient', function(){
    	$('#prefix').css('border-color', ''); 
	});

</script>

