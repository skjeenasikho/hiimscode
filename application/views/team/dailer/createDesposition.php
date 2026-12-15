<div class="card position-relative">
    <div class="loader-container" style="display: none;"><span class="loader"></span></div>
    <div class="card-body" style="padding: 8px 15px 0px 15px;">
        <div class="d-ruby" style="display: ruby;">
            <a href="<?= urldecode($_GET['back']) ?>" class="btn btn-success border-less badge-info text-light"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
        </div>
        <?php $branchId=$this->session->userdata('login_branch');  ?>
        <?php echo form_open_multipart('team/prebooking/index', array("class" => "form-horizontal", "id" => "preBook")); ?>
            <input type="hidden" name="function" value="submitFollowUp" />
            <div class="row">
                <div class="col-md-3">
                    <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="" name="contact_number" value="" class="form-control" id="pre_booking_contact_number" onkeypress='validate(event)' required>
                        <span id="loadSpinner" style="display: none; position: absolute; top: 3px; right: 5px;"><i class="fa fa-spinner fa-spin"></i></span>
                        <span id="phoneIcon" class="returnCallByAgant cursor-pointer" phone="" style="display: none; position: absolute; top: 3px; right: 1px;"><i class="fa fa-phone fa-lg fa-fw" aria-hidden="true"></i></span>
                        <input type="checkbox" id="sameNumber" class="cursor-pointer" style="position: absolute; top: 6px; right: -20px;">  
                    </div>
                    <span class="error_input" id="phone_error"></span>
                </div>
                <div class="col-md-3">
                    <label for="contact_number" class="control-label">Whatsapp Number <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input onkeypress='validate(event)' name="whatsapp_number" value="" class="form-control" required>
                        <span style="display: none; position: absolute; top: 5px; right: 1px;"><i class="fa fa-spinner fa-spin"></i></span>
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <label for="email_address" class="control-label">Email Address</label>
                    <input type="email" name="email_address" value="" class="form-control" id="email_address">
                </div> -->
                <div class="col-md-6">
                    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
                    <div style="display: flex;">
                        <div style="width: 20%;">
                            <select name="prefix" id="prefix" class="form-control" style="border-right: none;
                                border-radius: .25rem 0 0 .25rem;">
                                <option value="Mr">Mr</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Ms">Ms.</option>
                                <option value="Master">Master</option>
                                <option value="Baby">Baby</option>
                            </select>
                        </div>
                        <input type="text"  name="patient" value="" class="form-control" id="patient" 
                            required="" style="border-left-width: initial; border-left-style: none; border-radius: 0px 0.25rem 0.25rem 0px;">
                    </div>
                </div>
               
                
                <div class="col-md-3">
                    <label for="gender" class="control-label">Gender</label>
                    <select name="gender"  id="gender"  class="form-control">
                        <option value="">--Select--</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="patient_age" class="control-label">Age</label>
                    <input type="text" onkeypress='validate(event)' name="patient_age" value="" class="form-control" id="patient_age">
                </div>
                <div class="col-md-2">
                    <label for="patient_age" class="control-label">Height</label>
                    <input type="text" onkeypress='validate(event)' name="height" value="" class="form-control" id="height">
                </div>
                <div class="col-md-2">
                    <label for="patient_age" class="control-label">Weight</label>
                    <input type="text" onkeypress='validate(event)' name="weight" value="" class="form-control" id="weight" >
                </div>
                <div class="col-md-2">
                    <label for="patient_age" class="control-label">Blood Group</label>
                    <select name="blood_group" id="blood_group" class="form-control">
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
                    <select name="branch_id"  id="branch_dialer"  class="form-control select_dialer_branch" ><option value="">--Select--</option>
                        <?php
                            foreach($branch as $key => $value){
                                $key = ucfirst($key);
                                echo "<optgroup label='{$key}'>";
                                foreach($value as $child => $childValue){
                                    echo "<option value='{$childValue['id']}'>{$childValue['name']}</option>";
                                }
                                echo "</optgroup>";
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                    <input type="text" onkeypress='validate(event)' name="pin_code" value="" class="form-control" id="pin_code" required>
                </div>
                <div class="col-md-3" id="patient_state_section">
                    <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                    <select name="state"  id="patient_state"  class="form-control" required>
                        <option value="">--Select--</option>
                        <?php for($i=0;$i<count($state);$i++) { ?>
                                <option value="<?=$state[$i]['name']?>" data-id="<?=$state[$i]['id']?>"><?=$state[$i]['name']?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                    <select name="city"  id="patient_city"  class="form-control" required>
                    <option value="">--Select--</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control textareaTag" id="address" rows="2" required></textarea>
                </div>
                <div class="col-md-3">
                    <label for="remark" class="control-label">Remark <span class="text-danger">*</span></label>
                    <textarea name="remark" value="" class="form-control textareaTag" id="remark" rows="2" required></textarea>
                </div>
                <div class="col-md-6">
                    <label for="disease" class="control-label">Disease <span class="text-danger">*</span></label>
                    <textarea name="diseases" class="form-control textareaTag" id="remark" rows="2"></textarea>
                </div>
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Disposition Level 1 <span class="text-danger">*</span></label>
                    <select name="disposition_level_1" class="form-control" required>
                        <option value=''>--Select--</option>
                        <?php 
                            foreach(DISPOSITION as $key => $value){
                                if( is_array($value) ){
                                    echo "<option value='{$key}'>{$key}</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Disposition Level 2 <span class="text-danger">*</span></label>
                    <select name="disposition_level_2" class="form-control" required>
                    </select>
                </div>
                <div class="col-md-3" id="appointment_date" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="date_app" class="control-label">Appointment Date <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-12">
                            <input type="text" name="appointment_date"  id="date_app"  value="<?= date('Y-m-d'); ?>" class="form-control-static datepicker" autocomplete="off" readonly>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Time </label>
                    <input type="time" name="appointment_time" value="<?= date('h:i') ?>"  class="form-control" id="time_slot">
                </div>

                <div class="col-md-12">
                        <div class="m-3" style="float: inline-end; display: flex;">
                            <button class="btn btn-danger border-less badge-danger" id="resetPreBook" type="button">Reset</button>
                            <button class="btn btn-success border-less badge-success" id="submitPreBook" type="submit">Save</button>       
                        </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>