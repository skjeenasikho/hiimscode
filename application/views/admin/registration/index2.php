<?php
$this->CI =& get_instance();
$opdOldInput = $this->session->flashdata('opd_sp_old_input') ?: [];
?>
<h5 class="font-20 mb-1">Registration</h5>
<div id="opd_single_page_notice" class="alert alert-info" style="display:none;"></div>
<?php
if (isset($_GET['no']) && !empty($_GET['no'])) {
    $putContactNo = $_GET['no']; ?>
    <input type="hidden" name="check_number" id="checkContactNo" value="<?php echo $_GET['no']; ?>">
<?php
} else {
    $putContactNo = $this->input->post('contact_number');
}
?>
<!--Form to save data-->
<?php echo form_open_multipart('admin/registration/save_single_page_opd/', array("class" => "form-horizontal", "id" => 'registrationfrm'));
crsfToken();
?>
<input type="hidden" name="existing_registration_id" id="existing_registration_id" value="">
<div class="card">
    <div class="card-body">
        <div class="form-group">
            <div class="alert alert-info" id="revisit_patient_div" style="display: none;">
                <div class="d-flex justify-content-between">
                    <h6>Revisited Patient</h6>
                    <div>

                        <a class="btn btn-secondary text-light" href="<?= site_url('admin/registration/index') ?>"><i class="fa fa-refresh"></i> Reset</a>
                        <a class="btn btn-info" id="linkAddMember" href=""><i class="fa fa-plus"></i> Add New Member</a>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4 mb-0">
                        <select name="revisit_patient_id" id="revisit_patient" class="form-control">
                            <option value="">-- Select --</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2">
                    <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <input type="text" name="contact_number" value="<?php echo $putContactNo; ?>" class="form-control" id="register_contact_number2" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="12" required>
                    <span class="error_input" id="phone_error"></span>
                </div>
                <div class="col-md-2">
                    <?php healthCardInput($this, 'registration') ?>
                </div>
                <div class="col-md-2">
                    <label for="aadhar_card_no" class="control-label">Aadhar Card No</label>
                    <input type="text" name="aadhar_card_no" value="<?php echo ($this->input->post('aadhar_card_no') ? $this->input->post('aadhar_card_no') : ''); ?>" class="form-control" id="aadhar_card_no" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="12" />
                    <span class="error_input" id="adhar_error"></span>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <?php
                        $branchId = $this->session->userdata('login_branch');
                        if ($branchId == 0) {
                            $colClass = 'col-md-4';
                        } else {
                            $colClass = 'col-md-6';
                        }
                        if ($branchId == 0) {
                        ?>
                            <div class="<?php echo $colClass; ?>">
                                <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
                                <?php
                                $this->CI = &get_instance();
                                $this->CI->load->database();
                                $this->CI->load->model('Branch_model');
                                $dataArr = $this->CI->Branch_model->get_all_branch();
                                ?>
                                <select name="branch_id" id="branch_id" class="form-control" required>
                                    <option value="">--Select--</option>
                                    <?php
                                    for ($i = 0; $i < count($dataArr); $i++) {
                                    ?>
                                        <option value="<?= $dataArr[$i]['id'] ?>" <?php if ($this->input->post('branch_id') == $dataArr[$i]['id']) {
                                                                                        echo "selected";
                                                                                    } ?>><?= $dataArr[$i]['name'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php } else { ?>
                            <input name="branch_id" type="hidden" value="<?php echo $branchId; ?>">
                        <?php } ?>

                        <div class="<?php echo $colClass; ?>">
                            <label for="Doctor" class="control-label">Doctor</label>
                            <?php
                            $this->CI->load->model('Doctor_model');
                            if ($branchId == 0) {
                                $dataArr = $this->CI->Doctor_model->get_active_doctor_list();
                            } else {
                                $dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
                            }
                            ?>
                            <select name="doctor_id" id="doctor_id" class="form-control" required>
                                <option value="">--Select--</option>
                                <?php
                                for ($i = 0; $i < count($dataArr); $i++) {
                                ?>
                                    <option value="<?= $dataArr[$i]['id'] ?>" <?php if ($this->input->post('doctor_id') == $dataArr[$i]['id']) {
                                                                                    echo "selected";
                                                                                } ?>><?= $dataArr[$i]['name'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="<?php echo $colClass; ?>">
                            <label for="consultancy_id" class="control-label">Consultancy Fee</label>
                            <?php
                            $this->CI->load->model('Therapy_model');
                            $constArray = $this->CI->Therapy_model->get_all_consultancy_services();
                            $voucherDetails = _allSession('voucherDetails');

                            ?>
                            <select name="consultancy_id" id="consultancy_id" class="form-control">
                                <?php
                                if (($voucherDetails['type'] ?? '') != 'opd_consultation') {
                                    echo '<option value="">--Select--</option>';
                                }
                                for ($i = 0; $i < count($constArray); $i++) {

                                    if (isset($voucherDetails['type']) && $voucherDetails['type'] == 'opd_consultation') {
                                        if ($constArray[$i]['price'] != 500) {
                                            continue;
                                        }
                                    }
                                ?>
                                    <option value="<?= $constArray[$i]['id'] ?>" <?php if ($this->input->post('consultancy_id') == $constArray[$i]['id']) {
                                                                                        echo "selected";
                                                                                    } ?>><?= $constArray[$i]['name'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
                    <div class="row">
                        <div class="col-md-3">
                            <select name="prefix" id="prefix" class="form-control">
                                <option value="Mr">Mr</option>
                                <option value="Mrs">Mrs</option>
                                <option value="Ms">Ms.</option>
                                <option value="Master">Master</option>
                                <option value="Baby">Baby</option>
                                <option value="">None</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <input type="text" name="patient" value="<?php echo ($this->input->post('patient') ? $this->input->post('patient') : ''); ?>" class="form-control" id="patient" required oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="parent_name" class="control-label">Father's/Husband's Name <span class="text-danger">*</span></label>
                    <input type="text" name="parent_name" value="<?php echo ($this->input->post('parent_name') ? $this->input->post('parent_name') : ''); ?>" class="form-control" id="parent_name" required oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" />
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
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
                    <input type="number" name="patient_age" value="<?php echo ($this->input->post('patient_age') ? $this->input->post('patient_age') : ''); ?>" class="form-control" id="patient_age" min="0" oninput="validity.valid||(value='');" max="120" maxlength="3" required>
                </div>
                <div class="col-md-3">
                    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                    <input type="text" name="pin_code" value="<?php echo ($this->input->post('pin_code') ? $this->input->post('pin_code') : ''); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>
                </div>
                <div class="col-md-3">
                    <label for="country" class="control-label">Country <span class="text-danger">*</span></label>
                    <?php
                    $this->CI->load->model('Registration_model');
                    $countryArr = $this->CI->Registration_model->get_all_country();
                    ?>
                    <select name="country" id="patient_country" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        for ($i = 0; $i < count($countryArr); $i++) {
                        ?>
                            <option value="<?= $countryArr[$i]['country'] ?>" data-id="<?= $countryArr[$i]['id'] ?>" <?php if ($countryArr[$i]['country'] == 'India') {
                                                                                                                            echo "selected";
                                                                                                                        } ?>><?= $countryArr[$i]['country'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-3" id="patient_state_section">
                    <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                    <?php
                    $stateArr = $this->CI->Registration_model->get_all_india_states();
                    ?>
                    <select name="state" id="patient_state" class="form-control" required>
                        <option value="">--Select--</option>
                        <?php
                        for ($i = 0; $i < count($stateArr); $i++) {
                        ?>
                            <option value="<?= $stateArr[$i]['name'] ?>" data-id="<?= $stateArr[$i]['id'] ?>"><?= $stateArr[$i]['name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                    <select name="city" id="patient_city" class="form-control" required>
                        <option value="">--Select--</option>
                    </select>
                </div>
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
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <div class="col-md-3">
                    <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                    <input type="text" name="address" value="<?php echo ($this->input->post('address') ? $this->input->post('address') : ''); ?>" class="form-control" id="address" required maxlength="250" />
                </div>
                <div class="col-md-3">
                    <label for="email_address" class="control-label">Email Address</label>
                    <input type="email" name="email_address" value="<?php echo ($this->input->post('email_address') ? $this->input->post('email_address') : ''); ?>" class="form-control" id="email_address" oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');" maxlength="70" />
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
                <div class="col-md-3">
                    <label for="occupation" class="control-label">Occupation <span class="text-danger">*</span></label>
                    <input type="text" name="occupation" value="<?php echo ($this->input->post('occupation') ? $this->input->post('occupation') : ''); ?>" class="form-control" id="occupation" required oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-3">
                    <label for="whatsapp_no" class="control-label">Whatsapp No</label> <input type="checkbox" id="copyContact2" name="copyContact" value="1"> Same as contact number
                    <input type="text" name="whatsapp_no" value="<?php echo ($this->input->post('whatsapp_no') ? $this->input->post('whatsapp_no') : ''); ?>" class="form-control" id="whatsapp_no" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" />
                </div>
                <div class="col-md-6 mt-3">
                    <div class="form-group">
                        <label for="Remarks" class="control-label">Addiction</label>
                        <div class="form_checkbox">
                            <input name="addiction[]" id="ad_Checkbox1" class="ads_Checkbox" type="checkbox" value="Alcohol" /> Alcohol
                            <input name="addiction[]" id="ad_Checkbox2" class="ads_Checkbox" type="checkbox" value="Smoking" /> Smoking
                            <input name="addiction[]" id="ad_Checkbox3" class="ads_Checkbox" type="checkbox" value="Tobacco" /> Tobacco
                            <input name="addiction[]" id="ad_Checkbox4" class="ads_Checkbox" type="checkbox" value="Drugs" /> Drugs
                            <input name="addiction[]" id="ad_Checkbox5" class="ads_Checkbox" type="checkbox" value="Other" /> Other
                        </div>
                        <div id="other_addiction_box" style="display:none; margin-top: 10px;">
                            <input type="text" name="addiction_other" class="form-control" placeholder="Please specify" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" />
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="Remarks" class="control-label">Religion</label>
                        <div class="form_checkbox">
                            <select name="religion" class="form-control" id="religion">
                                <option value="">--Select--</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Muslim">Muslim</option>
                                <option value="Sikh">Sikh</option>
                                <option value="Buddhists">Buddhists</option>
                                <option value="Jains">Jains </option>
                                <option value="Other">Other </option>
                            </select>
                        </div>
                        <div id="other_religion_box" style="display:none; margin-top:10px;">
                            <input type="text" name="religion_other" class="form-control" placeholder="Please specify religion" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-3" style="display:none;">
                    <div class="form-group">
                        <label for="referral" class="control-label">Referral &nbsp; &nbsp;</label>
                        <input name="referral" id="referral_yes" type="radio" value="yes" /> Yes &nbsp;
                        <input name="referral" id="referral_no" type="radio" value="no" /> No
                    </div>
                </div>
                <div class="col-md-3" id="source_section">
                    <div class="form-group">
                        <label for="referral" class="control-label">Lead Source <span class="text-danger">*</span></label>
                        <select name="source" id="source" class="form-control" required>
                            <option value="">--Select Source--</option>
                            <option value="Direct Visit">Direct Visit</option>
                            <option value="tv">TV</option>
                            <option value="newspaper">Newspaper</option>
                            <option value="Social_Media">Social Media</option>
                            <option value="doctor">Hiims Doctor</option>
                            <option value="patient_referral">Patient Referral (Health Card)</option>
                            <option value="VOPD">VOPD Doctor</option>
                            <option value="Camp Jeena">Camp Jeena</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mt-4" id="tv" style="display:none;">
                    <div class="form-group mt-1">
                        <select name="source_selected1" id="sel_tv" class="form-control">
                            <option value="">--Select tv--</option>
                            <option value="Sahara one">Sahara one</option>
                            <option value="Zee TV">Zee TV</option>
                            <option value="MAN TV">MAN TV</option>
                            <option value="9XM">9XM</option>
                            <option value="9XM">9XM JALWA</option>
                            <option value="9X JHAKAS">9X JHAKAS</option>
                            <option value="9X TASHAN">9X TASHAN</option>
                            <option value="NEWS WORLD INDIA">NEWS WORLD INDIA</option>
                            <option value="JANTA TV">JANTA TV</option>
                            <option value="SHUBH TV">SHUBH TV</option>
                            <option value="INDIA NEWS RAJASTHAN">INDIA NEWS RAJASTHAN</option>
                            <option value="KASHIS NEWS">KASHIS NEWS</option>
                            <option value="LAKSHYA TV">LAKSHYA TV</option>
                            <option value="INDIA NEWS MP">INDIA NEWS MP</option>
                            <option value="INDIA NEWS UP">INDIA NEWS UP</option>
                            <option value="INDIA NEWS HARIYAN">INDIA NEWS HARIYAN</option>
                            <option value="NATION LIVE">NATION LIVE</option>
                            <option value="SHARTHI TV">SHARTHI TV</option>
                            <option value="CHANNEL ONE">CHANNEL ONE</option>
                            <option value="INVENTARY">INVENTARY</option>
                            <option value="ADHYATAM TV">ADHYATAM TV</option>
                            <option value="ALL CABLE">ALL CABLE</option>
                            <option value="CHARDI KALA TIME TV">CHARDI KALA TIME TV</option>
                            <option value="SARV DHARAM TV">SARV DHARAM TV</option>
                            <option value="SADVIDYA TV">SADVIDYA TV</option>
                            <option value="SADHNA TV">SADHNA TV</option>
                            <option value="ISHWAR TV">ISHWAR TV</option>
                            <option value="SADHNA MP">SADHNA MP</option>
                            <option value="SADHNA PLUS">SADHNA PLUS</option>
                            <option value="DARSHAN 24">DARSHAN 24</option>
                            <option value="ANJAN TV">ANJAN TV</option>
                            <option value="CARE WORLD">CARE WORLD</option>
                            <option value="CHIRTPATH MARATHI">CHIRTPATH MARATHI</option>
                            <option value="MANORANJAN TV">MANORANJAN TV</option>
                            <option value="MANORANJAN MOVIE">MANORANJAN MOVIE</option>
                            <option value="RT MOVIES">RT MOVIES</option>
                            <option value="VAA MOVIE">VAA MOVIE</option>
                            <option value="ENTER 10">ENTER 10</option>
                            <option value="B FLIX">B FLIX</option>
                            <option value="DHAMAL TV">DHAMAL TV</option>
                            <option value="HOUSEFULL ACTION">HOUSEFULL ACTION</option>
                            <option value="PTC TV">PTC TV</option>
                            <option value="MULTIPLEX">MULTIPLEX</option>
                            <option value="PUNJAB PLUS">PUNJAB PLUS</option>
                            <option value="DIGI CABLE">DIGI CABLE</option>
                            <option value="INDIA TALKIES">INDIA TALKIES</option>
                            <option value="GARV PUNJAB">GARV PUNJAB</option>
                            <option value="FASTWAY CABLE">FASTWAY CABLE</option>
                            <option value="SANSKRITY TV">SANSKRITY TV</option>
                            <option value="DHISHOOM TV">DHISHOOM TV</option>
                            <option value="ZEE SALAM">ZEE SALAM</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3 mt-4" id="newspaper" style="display:none;">
                    <div class="form-group mt-1">
                        <select name="source_selected2" id="sel_newspaper" class="form-control">
                            <option value="">--Select Newspaper--</option>
                            <option value="Hindustan Times">Hindustan Times</option>
                            <option value="Dainik Jagran">Dainik Jagran</option>
                            <option value="Dainik Bhaskar">Dainik Bhaskar</option>
                            <option value="Malayala Manorama">Malayala Manorama</option>
                            <option value="Daily Thanthi">Daily Thanthi</option>
                            <option value="Rajasthan Patrika">Rajasthan Patrika</option>
                            <option value="Amar Ujala">Amar Ujala</option>
                            <option value="The Times of India">The Times of India</option>
                            <option value="Lokmat Newspaper">Lokmat Newspaper</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3 mt-4" id="social_Media" style="display:none;">
                    <div class="form-group mt-1">
                        <select name="source_selected3" id="sel_social_Media" class="form-control">
                            <option value="">--Select Social Media--</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Youtube">Youtube</option>
                            <option value="Whtsapp">Whtsapp</option>
                            <option value="Twitter">Twitter</option>
                            <option value="Linkedin">Linkedin</option>
                            <option value="India Mart">INDIA MART</option>
                            <option value="Just Dial">JUST DIAL</option>
                            <option value="Website">WEBSITE</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3 mt-4" id="doctor" style="display:none;">
                    <div class="form-group mt-1">
                        <?php
                        $this->CI->load->model('Doctor_model');
                        $drDataArr = $this->CI->Doctor_model->get_all_doctor_list();
                        ?>
                        <select name="referral_doctor_id" id="referral_doctor_id" class="form-control">
                            <option value="">--Select Doctor--</option>
                            <?php
                            for ($i = 0; $i < count($drDataArr); $i++) {
                            ?>
                                <option value="<?= $drDataArr[$i]['id'] ?>"><?= $drDataArr[$i]['name'] ?></option>
                            <?php
                            }
                            ?>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mt-4" id="referral_section_other2" style="display:none;">
                    <input type="text" name="referral_mobile" value="" class="form-control mt-1" id="referral_mobile" placeholder="Referral Mobile" oninput="onlyNumber(this); checkIsPatientLoyal(this)" />
                </div>
                <div class="col-md-3 mt-4" id="referral_section_other" style="display:none;">
                    <select name="referral_name" value="" class="form-control mt-1" id="referral_name">
                        <option>--Referral Name--</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-3">
                        <label for="patient_type" class="control-label">Govt Empanelment <span class="text-danger">*</span></label>
                        <?php
                        $this->CI->load->model('Branch_model');
                        $panelArr = $this->CI->Branch_model->get_all_panel();
                        ?>
                        <select name="patient_type" id="patient_type" class="form-control" required>
                            <option value="">--Select--</option>
                            <?php
                            for ($i = 0; $i < count($panelArr); $i++) {
                            ?><option value="<?= $panelArr[$i]['name'] ?>"><?= $panelArr[$i]['name'] ?></option>
                            <?php }    ?>
                        </select>
                    </div>
                    <div class="col-md-6" id="section_patient_type" style="display:none;">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="patient_sub_type" class="control-label">Patient Sub Type</label>
                                <select name="patient_sub_type" id="patient_sub_type" class="form-control">
                                    <option value="">--Select--</option>
                                    <option value="IN Service">IN Service</option>
                                    <option value="Pensioner">Pensioner</option>
                                    <option value="Autonomous">Autonomous</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="scheme_type" class="control-label">Type<span class="text-danger">*</span></label>
                                <select name="scheme_type" id="scheme_type" class="form-control">
                                    <option value="">--Select--</option>
                                    <!-- <option value="cash">Cash</option>
					<option value="credit">Credit</option> -->
                                    <option value="Reimbursement">Reimbursement</option>
                                    <option value="Cashless">Cashless</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="benificiary_id" class="control-label">Benificiary ID</label>
                                <input type="text" name="benificiary_id" value="" class="form-control" id="benificiary_id" />
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6" id="section_patient_insurance" style="display:none;">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="insurance_company" class="control-label">Insurance Company</label>
                                <input type="text" name="insurance_company" value="" class="form-control" id="insurance_company" />
                            </div>
                            <div class="col-md-4">
                                <label for="scheme_type" class="control-label">Type</label>
                                <select name="scheme_type2" id="scheme_type2" class="form-control">
                                    <option value="">--Select--</option>
                                    <!-- <option value="cash">Cash</option>
						<option value="credit">Credit</option> -->
                                    <option value="Reimbursement">Reimbursement</option>
                                    <option value="Cashless">Cashless</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="ayush_covered" class="control-label">Ayush Covered</label>
                                <select name="ayush_covered" id="ayush_covered" class="form-control">
                                    <option value="">--Select--</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-3" id="attachment_box">
                        <label for="Attachment" class="control-label">Attachment <span class="small">(max size 2mb each file)</span></label>
                        <input type="file" name="attachment[]" id="attachment" value="<?php echo ($this->input->post('attachment') ? $this->input->post('attachment') : ''); ?>" class="form-control-file" multiple>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-3">
                        <label for="patient_diagnosis" class="control-label">Diagnosis <span class="text-danger">*</span></label>

                        <?php
                        $this->CI->load->model('Diagnosis_model');
                        $categoryArr = $this->CI->Diagnosis_model->get_parent_diagnosis_list();
                        // print_r($categoryArr);
                        ?>
                        <select name="diagnosis" id="diagnose_category" class="form-control select_search" required>
                            <option value="">--Select--</option>
                            <?php
                            for ($i = 0; $i < count($categoryArr); $i++) {
                            ?>
                                <option value="<?= $categoryArr[$i]['id'] ?>" <?php if ($this->input->post('diagnosis') == $categoryArr[$i]['id']) {
                                                                                    echo "selected";
                                                                                } ?>><?= $categoryArr[$i]['name'] ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="Category" class="control-label">Sub Diagnosis</label>
                        <!-- <div class="col-md-6"> -->
                        <select name="sub_diagnosis" id="sub_diagnosis" class="form-control select_search">
                            <option value="">--Select--</option>
                        </select>
                        <!-- </div> -->
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-md-3">
                        <label for="Remarks" class="control-label">Remarks</label>
                        <textarea name="remarks" class="form-control" id="remarks" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');"><?php echo ($this->input->post('remarks') ? $this->input->post('remarks') : ''); ?></textarea>
                    </div>
                    <div class="col-md-3">
                        <label for="insurance_company" class="control-label">GST Number</label>
                        <input type="text" name="gst_number" value="" class="form-control" id="gst_number" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$" maxlength="70" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="tabs">
                    <ul class="tabs-list">
                        <li class="active"><a href="#tab1">Medical Details</a></li>
                        <li><a href="#tab2">Family Details</a></li>
                    </ul>
                    <div id="tab1" class="tab active">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="height" class="control-label">Height <span class="text-danger">*</span>(in feet ' inches") Ex: 5'8"</label>
                                    <input type="text" name="height" value="<?php echo ($this->input->post('height') ? $this->input->post('height') : ''); ?>" class="form-control" id="height" required oninput="this.value = this.value.replace(/[^0-9.'&quot;]/g, '');" maxlength="8" />
                                </div>
                                <div class="col-md-4">
                                    <label for="weight" class="control-label">Weight <span class="text-danger">*</span> (in kg)</label>
                                    <input type="text" name="weight" value="<?php echo ($this->input->post('weight') ? $this->input->post('weight') : ''); ?>" class="form-control" id="weight" required oninput="this.value=this.value.replace(/[^0-9.]/g,'');" maxlength="8" />
                                </div>
                                <div class="col-md-4">
                                    <label for="father" class="control-label">Blood Group</label>
                                    <select name="bloodgroup" id="bloodgroup" class="form-control">
                                        <option value="">--- Select ----</option>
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
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="allergies" class="control-label">Allergies <span class="text-danger">*</span> (if any)</label>
                                    <select name="allergies" id="allergies" class="form-control" required>
                                        <option value="">--- Select ----</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="surgeries" class="control-label">Surgeries <span class="text-danger">*</span> (if any)</label>
                                    <select name="surgeries" id="surgeries" class="form-control" required>
                                        <option value="">--- Select ----</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="diet_type" class="control-label">Diet Type <span class="text-danger">*</span></label>
                                    <select name="diet_type" id="diet_type" class="form-control" required>
                                        <option value="">--- Select ----</option>
                                        <option value="Vegetarian">Vegetarian</option>
                                        <option value="Non Vegetarian">Non Vegetarian</option>
                                        <option value="Eggetarian">Eggetarian</option>
                                        <option value="Vegan">Vegan</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <textarea hidden class="form-control" name="day_diet" id="day_diet" cols="42" rows="4" maxlength="120"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="blood_pressure" class="control-label">Blood Pressure <span class="text-danger">*</span></label>
                                    <input type="text" name="blood_pressure" value="<?php echo ($this->input->post('blood_pressure') ? $this->input->post('blood_pressure') : ''); ?>" class="form-control" id="blood_pressure" placeholder="SYS-DIA" required oninput="this.value = this.value.replace(/[^a-zA-Z0-9/.\s]/g, '');" maxlength="10" />
                                </div>
                                <div class="col-md-4">
                                    <label for="sugar_level" class="control-label">Sugar Level <span class="text-danger">*</span></label>
                                    <input type="text" name="sugar_level" value="<?php echo ($this->input->post('sugar_level') ? $this->input->post('sugar_level') : ''); ?>" class="form-control" id="sugar_level" required oninput="this.value = this.value.replace(/[^a-zA-Z0-9/. \s]/g, '');" maxlength="14" />
                                </div>
                                <div class="col-md-4">
                                    <label for="temperature" class="control-label">Temperature <span class="text-danger">*</span></label>
                                    <input type="text" name="temperature" value="<?php echo ($this->input->post('temperature') ? $this->input->post('temperature') : ''); ?>" class="form-control" id="temperature" required oninput="this.value = this.value.replace(/[^a-zA-Z0-9/.\s]/g, '');" maxlength="10" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="pulse" class="control-label">PULSE</label>
                                    <input type="text" name="pulse" value="<?php echo ($this->input->post('pulse') ? $this->input->post('pulse') : ''); ?>" class="form-control" id="pulse" placeholder="pulse" oninput="this.value = this.value.replace(/[^a-zA-Z0-9/.\s]/g, '');" maxlength="10" />
                                </div>
                                <div class="col-md-4">
                                    <label for="spo2" class="control-label">SPO2</label>
                                    <input type="text" name="spo2" value="<?php echo ($this->input->post('spo2') ? $this->input->post('spo2') : ''); ?>" class="form-control" id="spo2" oninput="this.value = this.value.replace(/[^a-zA-Z0-9/.\s]/g, '');" maxlength="10" />
                                </div>
                            </div>
                        </div>

                    </div>
                    <div id="tab2" class="tab">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="guardian_name" class="control-label">Father's/Guardian's Name</label>
                                    <input type="text" name="guardian_name" value="<?php echo ($this->input->post('guardian_name') ? $this->input->post('guardian_name') : ''); ?>" class="form-control" id="guardian_name" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" />
                                </div>
                                <div class="col-md-2">
                                    <label for="guardian_mobile" class="control-label">Father's/Guardian's Mobile</label>
                                    <input type="text" name="guardian_mobile" value="<?php echo ($this->input->post('guardian_mobile') ? $this->input->post('guardian_mobile') : ''); ?>" class="form-control" id="guardian_mobile" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" />
                                </div>
                                <div class="col-md-1">
                                    <label for="guardian_age" class="control-label">Age</label>
                                    <input type="number" name="guardian_age" value="<?php echo ($this->input->post('guardian_age') ? $this->input->post('guardian_age') : ''); ?>" class="form-control" id="guardian_age" oninput="validity.valid||(value='');" min="1" max="120" maxlength="3" />
                                </div>
                                <div class="col-md-2">
                                    <label for="guardian_occupation" class="control-label">Occupation</label>
                                    <input type="text" name="guardian_occupation" value="<?php echo ($this->input->post('guardian_occupation') ? $this->input->post('guardian_occupation') : ''); ?>" class="form-control" id="guardian_occupation" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                                </div>
                                <div class="col-md-4">
                                    <label for="guardian_medical_history" class="control-label">Medical History</label>
                                    <input type="text" name="guardian_medical_history" value="<?php echo ($this->input->post('guardian_medical_history') ? $this->input->post('guardian_medical_history') : ''); ?>" class="form-control" id="guardian_medical_history" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');" maxlength="250" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="guardian_name2" class="control-label">Mother's Name</label>
                                    <input type="text" name="guardian_name2" value="<?php echo ($this->input->post('guardian_name2') ? $this->input->post('guardian_name2') : ''); ?>" class="form-control" id="guardian_name2" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                                </div>
                                <div class="col-md-2">
                                    <label for="guardian_mobile2" class="control-label">Mother's Mobile</label>
                                    <input type="text" name="guardian_mobile2" value="<?php echo ($this->input->post('guardian_mobile2') ? $this->input->post('guardian_mobile2') : ''); ?>" class="form-control" id="guardian_mobile2" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" />
                                </div>
                                <div class="col-md-1">
                                    <label for="guardian_age2" class="control-label">Age</label>
                                    <input type="number" name="guardian_age2" value="<?php echo ($this->input->post('guardian_age2') ? $this->input->post('guardian_age2') : ''); ?>" class="form-control" id="guardian_age2" oninput="validity.valid||(value='');" min="1" max="120" maxlength="3" />
                                </div>
                                <div class="col-md-2">
                                    <label for="guardian_occupation2" class="control-label">Occupation</label>
                                    <input type="text" name="guardian_occupation2" value="<?php echo ($this->input->post('guardian_occupation2') ? $this->input->post('guardian_occupation2') : ''); ?>" class="form-control" id="guardian_occupation2" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                                </div>
                                <div class="col-md-4">
                                    <label for="guardian_medical_history2" class="control-label">Medical History</label>
                                    <input type="text" name="guardian_medical_history2" value="<?php echo ($this->input->post('guardian_medical_history2') ? $this->input->post('guardian_medical_history2') : ''); ?>" class="form-control" id="guardian_medical_history2" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');" maxlength="250" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="spouse_name" class="control-label">Spouse's Name</label>
                                    <input type="text" name="spouse_name" value="<?php echo ($this->input->post('spouse_name') ? $this->input->post('spouse_name') : ''); ?>" class="form-control" id="spouse_name" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="100" />
                                </div>
                                <div class="col-md-2">
                                    <label for="spouse_mobile" class="control-label">Spouse's Mobile</label>
                                    <input type="text" name="spouse_mobile" value="<?php echo ($this->input->post('spouse_mobile') ? $this->input->post('spouse_mobile') : ''); ?>" class="form-control" id="spouse_mobile" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" />
                                </div>
                                <div class="col-md-1">
                                    <label for="spouse_age" class="control-label">Age</label>
                                    <input type="number" name="spouse_age" value="<?php echo ($this->input->post('spouse_age') ? $this->input->post('spouse_age') : ''); ?>" class="form-control" id="spouse_age" oninput="validity.valid||(value='');" min="1" max="120" maxlength="3" />
                                </div>
                                <div class="col-md-2">
                                    <label for="spouse_occupation" class="control-label">Occupation</label>
                                    <input type="text" name="spouse_occupation" value="<?php echo ($this->input->post('spouse_occupation') ? $this->input->post('spouse_occupation') : ''); ?>" class="form-control" id="spouse_occupation" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                                </div>
                                <div class="col-md-4">
                                    <label for="spouse_medical_history" class="control-label">Medical History</label>
                                    <input type="text" name="spouse_medical_history" value="<?php echo ($this->input->post('spouse_medical_history') ? $this->input->post('spouse_medical_history') : ''); ?>" class="form-control" id="spouse_medical_history" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '');" maxlength="255" />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="Patient" class="control-label">Family Address</label> <input type="checkbox" id="copyAddress" name="copyAddress" value="1"> Copy Same Address
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="family_address" class="control-label">Address</label>
                                    <input type="text" name="family_address" value="<?php echo ($this->input->post('family_address') ? $this->input->post('family_address') : ''); ?>" class="form-control" id="family_address" maxlength="250" />
                                </div>
                                <div class="col-md-4">
                                    <label for="family_city" class="control-label">City</label>
                                    <input type="text" name="family_city" value="<?php echo ($this->input->post('family_city') ? $this->input->post('family_city') : ''); ?>" class="form-control" id="family_city" oninput="this.value=this.value.replace(/[^a-zA-Z\s]/g, '');" maxlength="70" />
                                </div>
                                <div class="col-md-4">
                                    <label for="family_state" class="control-label">State</label>
                                    <select name="family_state" id="family_state" class="form-control">
                                        <option value="">---- Select ----</option>
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                                        <option value="Daman and Diu">Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Puducherry">Puducherry</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Odisha">Odisha</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Telangana">Telangana</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="Uttarakhand">Uttarakhand</option>
                                        <option value="West Bengal">West Bengal</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                    </div>

                </div>

            </div>
            <div class="form-group">
                <div class="row" id="registration_type">
                    <div class="col-md-1">
                        <input type="radio" id="type" name="type" value="opd" checked>
                        <label for="opd">OPD</label>
                    </div>
                    <div class="col-md-1 d-none">
                        <input type="radio" id="type" name="type" value="ipd">
                        <label for="ipd">IPD</label>
                    </div>
                    <div class="col-md-2 d-none">
                        <input type="radio" id="type" name="type" value="day_care">
                        <label for="ipd">Day Care</label>
                    </div>
                </div>
            </div>
            <div class="form-group" id="appointmentDateTime">
                <div class="row">
                    <div class="col-md-4">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="date_app" class="control-label">Appointment Date <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-12">
                                <input type="text" name="date_app" id="date_app" value="<?php echo ($this->input->post('date_app') ? $this->input->post('date_app') : date('Y-m-d')); ?>" class="form-control-static datepicker" autocomplete="off" required readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="time_slot" class="control-label">Time Slot <span class="text-danger">*</span></label>
                        <input type="time" name="time_slot" value="<?php echo ($this->input->post('time_slot') ? $this->input->post('time_slot') : date('H:i:s')); ?>" class="form-control" id="time_slot" required>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-offset-4 col-sm-8">
            <button type="submit" id="regSubmit" class="btn btn-success">Save</button>
        </div>
    </div>
    <?php echo form_close(); ?>
    <!--End of Form to save data//-->
    <?php //include('exist_patient_list_confirm_modal.php'); 
    ?>
    <div id="popup">
        <label class="float-center" for="day_diet_type"> Last Day Full Diet detail.</label>
        <textarea class="form-control" name="day_diet_type" id="day_diet_type" cols="42" rows="4" maxlength="120"></textarea>
        <a id="close" href="">close</a>
        <a id="dietSubmit" href="">Confirm</button></a>
    </div>
    <div id="preloader" class="hiims-loader" style="display:none;">
        <div class="spinner-border m-2" role="status"><span class="sr-only">Processing...</span></div>
    </div>
    <style>
        #popup {
            position: fixed;
            width: 350px;
            height: 162px;
            background: #CFCFCF;
            left: calc(50% - 175px);
            top: 50px;
            padding: 5px;
            z-index: 10;
            box-shadow: 0 0 3px rgba(0, 0, 0, 0.8);
            cursor: default;
            display: none;
        }

        #popup h3 {
            border-bottom: 1px solid #999
        }
    </style>
    <!--JQuery-->
    <script>
        $(".datepicker").datepicker({
            dateFormat: "yy-mm-dd",
            changeYear: true,
            changeMonth: true,
            minDate: 0,
            showOn: 'button',
            buttonText: 'Show Date',
            buttonImageOnly: true,
            buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        });
        $(".reg_datepicker").datepicker({
            dateFormat: "yy-mm-dd",
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Show Date',
            buttonImageOnly: true,
            buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
            onSelect: function(registration_date, inst) {
                var appt_date = $(".datepicker").val();
                if (new Date(appt_date) < new Date(registration_date)) {
                    alert("Registration Date must be less or equal then appontment date");
                    $(".reg_datepicker").val('');
                }
            }
        });

        $('#regSubmit').click(function() {
            var contact_number = $('#register_contact_number2').val();
            var consultancy_fee = $('#consultancy_id').val();
            let jshealth_card_no = $('#jshealth_card_no').val();
            let jshealth_card_no_error = $('#jshealth_card_no_error').text();
            let revisit_patient = $('#revisit_patient').val();

            if (contact_number.length != 10) {
                alert('Please enter 10 digit mobile number');
                $('#register_contact_number2').focus();
                return false;
            }

            if(revisit_patient == '') {

                if ((jshealth_card_no || "").length > 0 && jshealth_card_no.length != 12) {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: `Please enter 12 digit card number`,
                    });
                    $('#jshealth_card_no').focus();
                    return false;
                } else if (jshealth_card_no_error != undefined && jshealth_card_no_error != '') {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: `Please enter 12 digit unique card number`,
                    });
                    $('#jshealth_card_no').focus();
                    return false;
                }
            }

            var isValid = true; // Flag to check if all fields are valid

            // Check if all required fields are filled
            /*$('#registrationfrm input[required], #registrationfrm select[required]').not(':disabled').each(function() {
            	if ($(this).val() === '') {
            		isValid = false;
            		console.log('this', $(this));
            		$(this).focus(); // Focus on the first empty required field
            		return false; // Break the loop
            	}
            });*/

            $('#registrationfrm input[required], #registrationfrm select[required]').not(':disabled').each(function() {
                if (String($(this).val() || '').trim() === '') {
                    isValid = false;
                    // Add red border class
                    // $(this).addClass('error-field');
                    // Focus only the first invalid field
                    $(this).focus();
                    return false; // Break loop
                } else {
                    // Remove red border if already added earlier
                    $(this).removeClass('error-field');
                }
            });



            if (consultancy_fee != '' && consultancy_fee != 68 && isValid) {

                var consultancy_fee_text = $("#consultancy_id :selected").text();

                var fee = consultancy_fee_text.match(/\d+/); // This will match the first sequence of digits

                if (fee) {
                    var feeAmount = fee[0]; // Extracted fee amount (500 in this case)
                    var confirmation = confirm('"Have you received Rs. ' + feeAmount + ' from the patient?');
                    if (!confirmation) {
                        //return false;
                        isValid = false;
                        return isValid;
                    }
                }

            }
            if (!isValid) {
                return false; // Stop form submission if not all required fields are filled
            } else {
                $(".hiims-loader").show();
            }
        });

        $('.select_search').select2();
        var popup = $('#popup'),
            select = $('#diet_type');

        $('#popup #close').on('click', function(evt) {
            evt.preventDefault();
            popup.hide();
        });

        select.on('change', function() {
            popup.show();
        });

        $('#dietSubmit').click(function(e) {
            e.preventDefault();
            // alert('dxjfvb');
            var getTextareaVal = $('#day_diet_type').val();
            $('#day_diet').val(getTextareaVal);
            popup.hide();
        });

        $("#doctor_id").change(function() {
            var doc_id = this.value;
            let name = $(this).find('option:selected').text()
            if (doc_id > 0) {
                $("#opd_room_no").attr('required', true);
                var reg_type = $("#registration_type #type:checked").val();
                if (reg_type != 'opd') {
                    $("#opd_room_no").attr('required', false);
                }
                $.ajax({
                    url: `<?= base_url('doctor/PatientInitialForm/checkDoctorInitialForm') ?>`,
                    method: 'POST',
                    data: {
                        docId: doc_id
                    },
                    context: this,
                    error: () => console.danger(error),
                    success: (result) => {
                        result = JSON.parse(result);
                        if (!result.status) {
                            console.log(result);
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: `${name} ${result.message}`
                            });
                            $(this).val('');

                        }
                    }
                })
            }
        });

        $("#registration_type #type").click(function() {
            var regType = this.value;
            if (regType != 'opd') {
                $("#doctor_id").attr('required', true);
                $("#opd_room_no").attr('required', false);
            }
        });

        ////////////////// branch Shifted Lead Code ////////////////////////

        $(document).ready(function() {
            $("body").on("contextmenu", function() {
                return false;
            });
            $('#ad_Checkbox5').change(function() {
                if ($(this).is(':checked')) {
                    $('#other_addiction_box').show();
                } else {
                    $('#other_addiction_box').hide();
                    $('input[name="addiction_other"]').val('');
                }
            });
            $('#religion').change(function() {
                if ($(this).val() === 'Other') {
                    $('#other_religion_box').show();
                } else {
                    $('#other_religion_box').hide();
                    $('input[name="religion_other"]').val('');
                }
            });

            // 	function toggleAttachmentBox() {
                if ($('#existing_registration_id').val()) {
                    $('#jshealth_card_no').prop('readonly', true).prop('required', false).prop('disabled', true);
                    return;
                }
            //     	var selected = $('#patient_type').val().trim().toUpperCase();

            // 		if (selected === 'NORMAL') {
            // 			$('#attachment_box').hide();
            // 		} else {
            // 			$('#attachment_box').show();
            // 		}
            // }

            function toggleAttachmentBox() {
                var selected = $('#patient_type').val().trim().toUpperCase();
                if (selected === 'NORMAL') {
                    if ($('.jsHealthCardNotActive').length == 0) {
                        $('.jsRequired').html('*');
                        $('input[id=jshealth_card_no]').prop('required', true);
                        $('input[id=jshealth_card_no]').prop('readonly', false);
                    }
                    $('#attachment_box').hide();
                } else {
                    if (selected !== '') {
                        if ($('.jsHealthCardNotActive').length == 0) {
                            $('.jsRequired').html('');
                            $('input[id=jshealth_card_no]').prop('required', false);
                            $('input[id=jshealth_card_no]').prop('readonly', true);
                            // $('input[id=jshealth_card_no]').val('');
                            if (!$('#existing_registration_id').val()) {
                                $('#jshealth_card_no').val('');
                            }
                        }
                    }
                    $('#attachment_box').show();
                }
            }

            // Initial check on page load
            toggleAttachmentBox();

            // Trigger on change
            $('#patient_type').change(function() {
                toggleAttachmentBox();
            });
        });

        $(document)
            .off('change.copyContact2', '#copyContact2')
            .on('change.copyContact2', '#copyContact2', function () {
                $('#whatsapp_no').val(
                    this.checked ? $('#register_contact_number2').val() : ''
                );
            });

        $(document)
            .off('input.copyContact2', '#register_contact_number2')
            .on('input.copyContact2', '#register_contact_number2', function () {
                if ($('#copyContact2').is(':checked')) {
                    $('#whatsapp_no').val(this.value);
                }
            });
    </script>
<?php $this->load->view('admin/registration/_single_page_script', ['opdOldInput' => $opdOldInput]); ?>
