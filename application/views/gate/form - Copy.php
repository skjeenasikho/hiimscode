<!--========== Patient Model =============-->

    <div class="modal fade" id="patient" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Patient</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
	                            <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
	                            <input type="text" name="patient" value="" class="form-control" id="patient" required>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="text" name="contact_number" value="" class="form-control" id="register_contact_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
                                <span class="error_input" id="phone_error"></span>
		                    </div>
                            <div class="col-md-4">
		                        <label for="parent_name" class="control-label"> Indian/Foreigner/Nepali <span class="text-danger">*</span></label>
		                        <select name="nationality" id="patient_nationality" class="form-control" required>
                                    <option value="" disabled selected>Select Nationality</option>
                                    <option value="indian">Indian</option>
                                    <option value="foreigner">Foreigner</option>
                                    <option value="nepali">Nepali</option>
                                </select>
		                    </div>
		                </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
		                        <label for="aadhar_card_no" class="control-label">Aadhar No./Passport/National Id <span class="text-danger">*</span></label>
			                    <input type="text" name="aadhar_card_no" value="" class="form-control" id="aadhar_card_no" required>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="patient_age" class="control-label">Age (In Years) <span class="text-danger">*</span></label>
                                <input type="number" name="patient_age" value="" class="form-control" id="patient_age" min="0" oninput="validity.valid||(value='');" max="120" required>
		                    </div>
                            <div class="col-md-4">
		                        <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender"  id="gender"  class="form-control" required>
                                    <option value="" disabled selected>--Select--</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
		                    </div>
		                </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
		                        <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                                <input type="text" name="pin_code" value="" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" value="" class="form-control" id="address" required>
		                    </div>
                            <div class="col-md-4">
		                        <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                                <select name="city"  id="patient_city"  class="form-control" required>
                                    <option value="">--Select--</option>
                                </select>
		                    </div>
		                </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
		                        <label for="country" class="control-label">Country <span class="text-danger">*</span></label>
                                <?php
                                $this->CI->load->model('Registration_model');
                                $countryArr = $this->CI->Registration_model->get_all_country();
                                ?>
                                <select name="country"  id="patient_country"  class="form-control" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    for($i=0;$i<count($countryArr);$i++)
                                    {
                                    ?>
                                    <option value="<?=$countryArr[$i]['country']?>" data-id="<?=$countryArr[$i]['id']?>" <?php if($countryArr[$i]['country']=='India'){ echo "selected";} ?>><?=$countryArr[$i]['country']?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                                <?php
                                $stateArr = $this->CI->Registration_model->get_all_india_states();
                                ?>
                                <select name="state"  id="patient_state"  class="form-control" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    for($i=0;$i<count($stateArr);$i++)
                                    {
                                    ?>
                                    <option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>"><?=$stateArr[$i]['name']?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
		                    </div>
                            <div class="col-md-4">
                                <label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label>
		                        <select name="tehsil"  id="patient_tehsil"  class="form-control" required>
                                    <option value="">--Select--</option>
                                </select>
		                    </div>
		                </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
		                        <label for="area" class="control-label">Area <span class="text-danger">*</span></label>
                                <select name="area"  id="patient_area"  class="form-control" required>
                                    <option value="">--Select--</option>
                                </select>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="email_address" class="control-label">Email Address</label>
                                <input type="email" name="email_address" value="" class="form-control" id="email_address">
		                    </div>
                            <div class="col-md-4">
		                        <label for="marital_status" class="control-label">Marital Status <span class="text-danger">*</span></label>
                                <select name="marital_status"  id="marital_status"  class="form-control" required>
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
                            <div class="col-md-4">
		                        <label for="occupation" class="control-label">Occupation <span class="text-danger">*</span></label>
			                    <input type="text" name="occupation" value="" class="form-control" id="occupation" required>
		                    </div>
		                    <div class="col-md-4">
		                        <label for="patient_type" class="control-label">Govt Empanelment <span class="text-danger">*</span></label>
                                <?php
                                $this->CI->load->model('Branch_model');
                                $panelArr = $this->CI->Branch_model->get_all_panel();
                                ?>
                                <select name="patient_type"  id="patient_type"  class="form-control" required>
                                    <option value="">--Select--</option>
                                <?php
                                for($i=0;$i<count($panelArr);$i++){
                                    ?><option value="<?=$panelArr[$i]['name']?>"><?=$panelArr[$i]['name']?></option>
                                    <?php }	?>
                                </select>
		                    </div>
                            <div class="col-md-4">
		                        <label for="visitors" class="control-label">Visitors <span class="text-danger">*</span></label>
                                <select name="visitors" id="visitors" class="form-control" onchange="noofvisitor(this.value)" required>
                                    <option value="">--Select--</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
		                    </div>
		                </div>
                    </div>

                    <div id="visitor-fields-container"></div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        Submit
                    </button>
                </div>
                
            </div>
        </div>
    </div>

            <!--========== Patient Model End =============-->