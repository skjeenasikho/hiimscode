    <div class="patient_wraper">
        <h1 class="page_head">New Patient</h1>

            <?php echo form_open_multipart('gate/gate/addRegistrationDataFromGate/',array("class"=>"form-horizontal", "id"=>"patient_form")); ?>
                <div class="container">

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Name<span style="color:#FF0606;">*</span></label>
                            <input type="text" name="patient_name" value="<?= set_value('patient_name'); ?>" class="form-control" id="patient_name"  required>
                            <?= form_error('patient_name', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Contact Number<span style="color:#FF0606;">*</span></label>
                            <input type="text" name="contact_number" value="<?= set_value('contact_number'); ?>" class="form-control" id="register_contact_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
                            <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader" id="loader" />
                            <?= form_error('contact_number', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Indian/Foreigner/Nepal<span style="color:#FF0606;">*</span></label>
                            <div class="input-group mb-3">
                                <select name="nationality" id="patient_nationality" class="custom-select" required>
                                    <option value="" disabled >Select Nationality</option>
                                    <option value="indian" selected>Indian</option>
                                    <option value="foreigner">Foreigner</option>
                                    <option value="nepal">Nepal</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">

                        <div class="form-group col-md-4 ind">
                            <label>Aadhar Number <span style="color:#FF0606;">*</span></label>
                            <input type="text" name="aadhar_card_no" value="<?= set_value('aadhar_card_no'); ?>" class="form-control" id="aadhar_card_no" maxlength="12" required/>
                            <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader" id="loader_aadhar" />
                            <?= form_error('aadhar_card_no', '<span class="text-danger">', '</span>') ?>
                            <span class="text-danger error-aadharcard"></span>
                        </div>
                        <div class="form-group col-md-4 pn d-none">
                            <label>Passport Number <span style="color:#FF0606;">*</span></label>
                            <input type="text" name="passport_number" value="<?= set_value('passport_number'); ?>" class="form-control" id="passport_number" maxlength="20"/>
                            <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader" id="loader_aadhar" />
                            <?= form_error('passport_number', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4 nid d-none">
                            <label>National Id <span style="color:#FF0606;">*</span></label>
                            <input type="text" name="national_id" value="<?= set_value('national_id'); ?>" class="form-control" id="national_id" maxlength="20"/>
                            <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader" id="loader_aadhar" />
                            <?= form_error('national_id', '<span class="text-danger">', '</span>') ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>Age<span style="color:#FF0606;">*</span></label>
                            <input type="number" name="patient_age" value="<?= set_value('patient_age'); ?>" class="form-control" id="patient_age" min="1" oninput="validity.valid||(value='');" max="120" required>
                            <?= form_error('patient_age', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Pin Code<span style="color:#FF0606;">*</span></label>
                            <input type="text" name="pin_code" value="<?= set_value('pin_code'); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>
                            <?= form_error('pin_code', '<span class="text-danger">', '</span>') ?>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label>Address<span style="color:#FF0606;">*</span></label>
                            <input type="text" name="address" value="<?= set_value('address'); ?>" class="form-control" id="address" required>
                            <?= form_error('address', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>City<span style="color:#FF0606;">*</span></label>
                            <div class="input-group mb-3">
                                <select name="city"  id="patient_city"  class="custom-select" required>
                                    <option value="">--Select--</option>
                                </select>
                                <?= form_error('city', '<span class="text-danger">', '</span>') ?>
                            </div>
                            <label id="patient_city-error" class="error" for="patient_city"></label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Tehsil<span style="color:#FF0606;">*</span></label>
                            <select name="tehsil"  id="patient_tehsil"  class="custom-select" required>
                                <option value="">--Select--</option>
                            </select>
                            <?= form_error('tehsil', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>State<span style="color:#FF0606;">*</span></label>
                            <div class="input-group mb-3">
                                <?php 
                                if (!isset($this->CI)) {
                                    $this->CI =& get_instance();
                                }
                                $this->CI->load->model('Registration_model');
                                $stateArr = $this->CI->Registration_model->get_all_india_states();
                                ?>
                                <select name="state"  id="patient_state"  class="custom-select" required>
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
                                <?= form_error('state', '<span class="text-danger">', '</span>') ?>
                            </div>
                            <label id="patient_state-error" class="error" for="patient_state"></label>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Country<span style="color:#FF0606;">*</span></label>
                            <div class="input-group mb-3">
                                <?php
                                    $this->CI->load->model('Registration_model');
                                    $countryArr = $this->CI->Registration_model->get_all_country();
                                    ?>
                                    <select name="country"  id="patient_country"  class="custom-select" required>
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
                                    <?= form_error('country', '<span class="text-danger">', '</span>') ?>
                            </div>
                            <label id="patient_country-error" class="error" for="patient_country"></label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Area</label>
                            <select name="area"  id="patient_area"  class="custom-select" required>
                                <option value="">--Select--</option>
                            </select>
                            <?= form_error('patient', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Email</label>
                            <input type="text" name="email_address" value="<?= set_value('email_address'); ?>" class="form-control" id="email_address">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Marital Status</label>
                            <div class="input-group mb-3">
                                <select name="marital_status" id="marital_status" class="custom-select">
                                    <option value="">--Select--</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>Occupation</label>
                            <input type="text" name="occupation" value="<?= set_value('occupation'); ?>" class="form-control" id="occupation">
                            <span class="text-danger error-occupation"></span>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Patient Type</label>
                            <div class="input-group mb-3">
                                <?php
                                $this->CI->load->model('Branch_model');
                                $panelArr = $this->CI->Branch_model->get_all_panel();
                                ?>
                                <select name="patient_type"  id="patient_type"  class="custom-select">
                                    <option value="">--Select--</option>
                                <?php
                                for($i=0;$i<count($panelArr);$i++){
                                    ?><option value="<?=$panelArr[$i]['name']?>"><?=$panelArr[$i]['name']?></option>
                                    <?php }	?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Visitors</label>
                            <div class="input-group mb-3">
                                <select name="visitors" id="visitors" class="custom-select" onchange="noofvisitor(this.value)" >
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

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="vehicle_photo" class="photo-box">
                            <span>Take Photo Vehicle Number</span>
                            <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="vehicle_photo" name="vehicle_photo" accept="image/jpeg,image/png" capture="environment" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="aadhar_photo" class="photo-box">
                            <span>Take Photo Aadhar Card</span>
                            <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="aadhar_photo" name="aadhar_photo" accept="image/jpeg,image/png" capture="environment" />
                        </div>
                    </div>

                </div>                

                <input type="hidden" name="booking_id" value="" id="booking_id" />
                <input type="hidden" name="uhid" value="" id="uhid" />
                <input type="hidden" name="pid" value="" id="pid" />
                <input type="hidden" name="formType" value="" id="formtype" />
                <button type="submit" class="btn submit-btn btn-block mt-3 np">Submit</button>

            <?php echo form_close(); ?>

        
    </div>

<?php include('exist_patient_modal.php'); ?>
<style>.input-loader {position: absolute;top: 39px;right: 9px;width: 25px;height: 26px;display: none;}
input.error {border-color: red;}label.error {color: #FF6347;font-weight: bold;}</style>
<script>
$(document).ready(function() {
    
    var prefilledContact = "<?php echo isset($contact_number) ? $contact_number : ''; ?>";
    var prefilledAadharcardno = "<?php echo isset($aadhar_card_no) ? $aadhar_card_no : ''; ?>";
    var uhid = "<?php echo isset($uhid) ? $uhid : ''; ?>";
    var booking_id = "<?php echo isset($booking_id) ? $booking_id : ''; ?>";
    var referral_id = "<?php echo isset($referral_id) ? $referral_id : ''; ?>";

    $("#register_contact_number").on('keyup', function() {
        var contactValue = $(this).val();
        if (contactValue.length > 9 && contactValue.length < 11) {
            triggerContactSearch(contactValue);
        }
    });

    if (prefilledContact !== '') {
        $('#register_contact_number').val(prefilledContact);
        triggerContactSearch(prefilledContact);
    }

    if (prefilledAadharcardno !== '') {
        $('#aadhar_card_no').val(prefilledAadharcardno);
        triggerAadharSearch(prefilledAadharcardno);
    }

    if (uhid !== '') {
        $('#uhid').val(uhid);
        triggerUhidSearch(uhid);
    }

    if (booking_id !== '') {
        $('#booking_id').val(booking_id);
        triggerBookingIdSearch(booking_id);
    }

    if (referral_id !== '') {
        $('#booking_id').val(referral_id);
        triggerReferralIdSearch(referral_id);
    }

    $(document).on('click', '.revisit-btn', function(e) {
        e.preventDefault();        
        var patientData = $(this).data('patient');
        var patientVisitType = $(this).data('pat');

        $('#patient_name').val(patientData.patient);
        $('#register_contact_number').val(patientData.contact_number);
        $('#aadhar_card_no').val(patientData.aadhar_card_no);
        $('#patient_age').val(patientData.age);
        $('#pin_code').val(patientData.pin_code);
        $('#address').val(patientData.address);
        $('#patient_state').val(patientData.state);
        $('#patient_country').val(patientData.country);
        $('#email_address').val(patientData.email_address);
        $('#marital_status').val(patientData.marital_status);
        $('#occupation').val(patientData.occupation);
        $('#patient_type').val(patientData.patient_type);
        
        $('#patient_city').append($('<option>', {
            value: patientData.city,
            text: patientData.city,
            selected: true
        }));
        $('#patient_tehsil').append($('<option>', {
            value: patientData.tehsil,
            text: patientData.tehsil,
            selected: true
        }));
        $('#patient_area').append($('<option>', {
            value: patientData.area,
            text: patientData.area,
            selected: true
        }));

        $('#formtype').val(patientVisitType);
        $('#pid').val(patientData.pid);
        
        $('#existPatientModal').modal('hide');
    });

    $("#pin_code").on('keyup', function() {
        var pinCode = $("#pin_code").val();
        
        if (pinCode.length == 6) {
            $.ajax({
                url: "<?php echo base_url('admin/ajaxdata/get_detail_by_pincode') ?>",
                type: "get",
                dataType: "json",
                data: {
                    pinCode: pinCode,
                    "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
                },
                success: function(response) {
                    console.log(response);
                    if (response) {
                      var state = response['area'][0]['state_name'];
                      var district_name = response['area'][0]['districts_name'];
                      var tehsil_name = response['area'][0]['tehsil_name'];
                      $('#patient_state').val(state).prop('selected', true);
                      $('#patient_state-error').hide();

                      $("#patient_city").html("<option value=''>--Select--</option>");
                      var arraylen = response['districts'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var city_name = response['districts'][i]['name'];
                        var city_id = response['districts'][i]['id'];
                        $("#patient_city").append("<option value='" + city_name + "' data-id='" + city_id + "'>" + city_name + "</option>");
                        $('#patient_city-error').hide();
                      }
                      $('#patient_city').val(district_name).prop('selected', true);

                      $("#patient_tehsil").html("<option value=''>--Select--</option>");
                      var arraylen = response['tehsil'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var tehName = response['tehsil'][i]['name'];
                        var tehId = response['tehsil'][i]['id'];
                        $("#patient_tehsil").append("<option value='" + tehName + "' data-id='" + tehId + "'>" + tehName + "</option>");
                        $('#patient_tehsil-error').hide();
                      }
                      $('#patient_tehsil').val(tehsil_name).prop('selected', true);

                      $("#patient_area").html("<option value=''>--Select--</option>");
                      var arraylen = response['area'].length;
                      for (var i = 0; i < arraylen; i++) {
                        var areaName = response['area'][i]['name'];
                        var areaId = response['area'][i]['id'];
                        $("#patient_area").append("<option value='" + areaId + "' data-id='" + areaName + "'>" + areaName + "</option>");
                        $('#patient_area-error').hide();
                      }
                    } else {
                      $('#patient_state').val();
                    }
                  },
                  error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                  }
            });
        }

    });

    $('#patient_nationality').change(function() {
        $('.ind, .pn, .nid').removeClass('d-block').addClass('d-none');

        if (this.value === 'indian') {
            $('#pin_code').attr('required', true);
            $('#patient_city').attr('required', true);
            $('#patient_tehsil').attr('required', true);
            $('#patient_state').attr('required', true);
            $('#patient_area').attr('required', true);
            $('.ind').removeClass('d-none').addClass('d-block');
            $('#patient_country').val('India');
            $('#national_id').val('');
            $('#passport_number').val('');
        } else if (this.value === 'foreigner') {
            $('#pin_code').removeAttr('required');
            $('#patient_city').removeAttr('required');
            $('#patient_tehsil').removeAttr('required');
            $('#patient_state').removeAttr('required');
            $('#patient_area').removeAttr('required');
            $('.pn').removeClass('d-none').addClass('d-block');
            $('#patient_country').val('Out of India');
            $('#aadhar_card_no').val('');
            $('#national_id').val('');
        } else if (this.value === 'nepal') {
            $('#pin_code').removeAttr('required');
            $('#patient_city').removeAttr('required');
            $('#patient_tehsil').removeAttr('required');
            $('#patient_state').removeAttr('required');
            $('#patient_area').removeAttr('required');
            $('.nid').removeClass('d-none').addClass('d-block');
            $('#patient_country').val('Nepal');
            $('#aadhar_card_no').val('');
            $('#passport_number').val('');
        }
    });


    $.validator.addMethod("stringpattern", function(value, element) {
        var pattern = /^[A-Za-z\s]+$/;
        return this.optional(element) || pattern.test(value);
    });

    $.validator.addMethod("stringNumberpattern", function(value, element) {
        var pattern = /^[a-zA-Z0-9\s\/,#-]+$/;
        //var pattern = /^[a-zA-Z0-9\s]+$/;
        return this.optional(element) || pattern.test(value);
    }, "Only letters and numbers are allowed.");

    $.validator.addMethod("noSpaceOnly", function(value, element) {
        return this.optional(element) || $.trim(value).length > 0;
    }, "This field cannot contain only spaces.");
   
    $("#patient_form").validate({
        rules: {
            patient_name: {
                stringpattern: true,
                noSpaceOnly: true
            },
            contact_number: {
                minlength: 10,
                maxlength: 10
            },
            aadhar_card_no:{
                digits: true,
                minlength: 12,
                maxlength: 12
            },
            pin_code:{
                digits: true,
                minlength: 6,
                maxlength: 6
            },
            address:{
                stringNumberpattern: true,
                noSpaceOnly: true
            },
            email_address:{
                email: true,
                noSpaceOnly: true
            },
            occupation:{
                stringpattern: true,
                noSpaceOnly: true
            },
            "visitor_name[]":{
                stringpattern: true,
                noSpaceOnly: true
            },
            "visitor_aadharcard_no[]":{
                digits: true,
                minlength: 12,
                maxlength: 12
            },
            vehicle_photo:{
                extension: "jpg|png|gif"
            },
            aadhar_photo:{
                required: true,
                accept: "image/jpeg,image/png"
            }
        },
        messages: {
            patient_name: {
                stringpattern: "Only letters and spaces are allowed."
            },
            contact_number: {
                stringpattern: true,
            },
            aadhar_card_no:{
                digits: "Please enter numbers only."
            },
            pin_code:{
                digits: "Please enter numbers only."
            },
            "visitor_name[]":{
                stringpattern: "Only letters and spaces are allowed."
            },
            "visitor_aadharcard_no[]":{
                digits: "Please enter numbers only."
            },
            aadhar_photo: {
                accept: "Only JPG and PNG images are allowed"
            },
			occupation:{
				stringpattern: "Only letters and spaces are allowed."
            }
        },
        onkeyup: function(element) {
            this.element(element);
            if (!this.element(element)) {
                $(element).focus();
            }
        }
    });



    $(document).on('change', 'select[name="visitor_type[]"]', function () {
        const selectedType = $(this).val();
        const selectId = $(this).attr('id');
        const index = selectId.split('_')[2];

        $(`.ind_${index}, .forgn_${index}, .nep_${index}`).addClass('d-none');

        if (selectedType === 'indian') {
            $(`.ind_${index}`).removeClass('d-none');
            $(`#visitor_national_id_${index}`).val('');
            $(`#visitor_passport_no_${index}`).val('');
        } else if (selectedType === 'foreigner') {
            $(`.forgn_${index}`).removeClass('d-none');
            $(`#visitor_aadharcard_no_${index}`).val('');
            $(`#visitor_national_id_${index}`).val('');
        } else if (selectedType === 'nepal') {
            $(`.nep_${index}`).removeClass('d-none');
            $(`#visitor_aadharcard_no_${index}`).val('');
            $(`#visitor_passport_no_${index}`).val('');
        }
    });


});    

    function triggerContactSearch(contactValue) {

        var checkContactNo = $('#checkContactNo').val();
        if (checkContactNo != "") {
            $('#loader').show();
            $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/check_register_patient_exists') ?>",
                    type: "get",
                    dataType: "json",
                    data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        
                        $('#loader').hide();
                        $('.np').prop('disabled', false);
                        if(response){
                            /*== For Prebooking ==*/
                            if (typeof response === 'object' && response && response.pre_booking_id != null) {
                                $("#existRegistration table tr:nth-child(2)").remove();

                                var name = response['patient']?response['patient']:'';
                                var branch_name = response['branch_name']?response['branch_name']:'';
                                var uhid = response['uhid'] ? response['uhid']: '';

                                $("#existRegistration table").append(
                                    "<tr><td>"+uhid+"</td><td class='word-wrap'>" + name + "</td><td>"+branch_name+"</td>" +
                                    "<td><a href='#' class='revisit-btn' data-pat='prebooking' data-patient='" + JSON.stringify(response) + "'>Pre Booking</a></td></tr>"
                                );

                                $('#existPatientModal').modal('show');
                                $('#regSubmit').attr('disabled', 'disabled');
                            }else if (typeof response === 'object' && response && response.user_lead_id != null) {
                                $("#existRegistration table tr:nth-child(2)").remove();

                                var name = response['patient']?response['patient']:'';
                                var branch_name = response['branch_name']?response['branch_name']:'';
                                var uhid = response['uhid'] ? response['uhid']: '';

                                $("#existRegistration table").append(
                                    "<tr><td>"+uhid+"</td><td class='word-wrap'>" + name + "</td><td>"+branch_name+"</td>" +
                                    "<td><a href='#' class='revisit-btn' data-pat='referral' data-patient='" + JSON.stringify(response) + "'>Referral Patient</a></td></tr>"
                                );

                                $('#existPatientModal').modal('show');
                                $('#regSubmit').attr('disabled', 'disabled');
                            }else{
                                
                                var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                                $("#existRegistration table tr:nth-child(2)").remove();
                                var arraylen = response.length;
                                    for( var i = 0; i<arraylen; i++ ){
                                        var pid = response[i]['pid'];
                                        var uhid = response[i]['uhid'];
                                        var name = response[i]['patient'];
                                        var branch_name = response[i]['branch_name'];
                                        var created_at = response[i]['created_at'];
                                        $("#existRegistration table").append("<tr><td>"+uhid+"</td><td class='word-wrap'>"+name+"</td><td>"+branch_name+"</td><td><a href='' class='revisit-btn' data-pat='revisit' data-patient='" + JSON.stringify(response[i]) + "'>revisit</a></td></tr>");
                                    }
                                $('#existPatientModal').modal('show');
                                $('#regSubmit').attr('disabled','disabled');
                            }
                        }
                        if(response['id']>0){
                            var base_url = '<?php echo base_url();?>';
                            //location.href = base_url+'admin/lead/registration/'+response['id'];
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        $('#loader').hide();
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#register_contact_number").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
                
        }
    }

    function triggerAadharSearch(aadharcardValue) {

        var aadhar_card_no = $('#aadhar_card_no').val();
        if (aadhar_card_no != "") {
            $('#loader_aadhar').show();
            $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/check_register_patient_exists_aadhar') ?>",
                    type: "get",
                    dataType: "json",
                    data: {aadhar_card_no:aadharcardValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        console.log(response);
                        $('#loader_aadhar').hide();
                        $('.np').prop('disabled', false);
                        if(response.length>0){
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            $("#existRegistration table tr:nth-child(2)").remove();
                            var arraylen = response.length;
                                for( var i = 0; i<arraylen; i++ ){
                                    var pid = response[i]['pid'];
                                    var uhid = response[i]['uhid'];
                                    var name = response[i]['patient'];
                                    var branch_name = response[i]['branch_name'];
                                    var created_at = response[i]['created_at'];
                                    $("#existRegistration table").append("<tr><td>"+uhid+"</td><td class='word-wrap'>"+name+"</td><td>"+branch_name+"</td><td><a href='' class='revisit-btn' data-patient='" + JSON.stringify(response[i]) + "'>revisit</a></td></tr>");
                                }
                            $('#existPatientModal').modal('show');
                            $('#regSubmit').attr('disabled','disabled');
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        $('#loader_aadhar').hide();
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#aadhar_card_no").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
            
        }
    }

    function triggerUhidSearch(uhidValue) {

        var uhid = $('#uhid').val();
        if (uhid != "") {
            $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/check_register_patient_exists_uhid') ?>",
                    type: "get",
                    dataType: "json",
                    data: {uhid:uhidValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        console.log(response);
                        $('.np').prop('disabled', false);
                        if(response.length>0){
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            $("#existRegistration table tr:nth-child(2)").remove();
                            var arraylen = response.length;
                                for( var i = 0; i<arraylen; i++ ){
                                    var pid = response[i]['pid'];
                                    var uhid = response[i]['uhid'];
                                    var name = response[i]['patient'];
                                    var branch_name = response[i]['branch_name'];
                                    var created_at = response[i]['created_at'];
                                    $("#existRegistration table").append("<tr><td>"+uhid+"</td><td class='word-wrap'>"+name+"</td><td>"+branch_name+"</td><td><a href='' class='revisit-btn' data-patient='" + JSON.stringify(response[i]) + "'>revisit</a></td></tr>");
                                }
                            $('#existPatientModal').modal('show');
                            $('#regSubmit').attr('disabled','disabled');
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#aadhar_card_no").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
            
        }
    }

    function triggerBookingIdSearch(bookingIdValue) {

        var booking_id = $('#booking_id').val();
        if (booking_id != "") {
            $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/check_register_patient_exists_bookingID') ?>",
                    type: "get",
                    dataType: "json",
                    data: {booking_id:bookingIdValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        console.log(response);
                        $('.np').prop('disabled', false);
                        if(response.length>0){
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            $("#existRegistration table tr:nth-child(2)").remove();
                            var arraylen = response.length;
                                for( var i = 0; i<arraylen; i++ ){
                                    var pid = response[i]['pre_booking_id'];
                                    var uhid = response[i]['uhid'];
                                    var name = response[i]['patient'];
                                    var branch_name = response[i]['branch_name'];
                                    var created_at = response[i]['created_at'];
                                    $("#existRegistration table").append("<tr><td>"+uhid+"</td><td class='word-wrap'>"+name+"</td><td>"+branch_name+"</td><td><a href='' class='revisit-btn' data-pat='prebooking' data-patient='" + JSON.stringify(response[i]) + "'>revisit</a></td></tr>");
                                }
                            $('#existPatientModal').modal('show');
                            $('#regSubmit').attr('disabled','disabled');
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#aadhar_card_no").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
            
        }
    }
    
    function triggerReferralIdSearch(referralIdValue) {

        var referral_id = $('#referral_id').val();
        if (referral_id != "") {
            $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/check_register_patient_exists_referralID') ?>",
                    type: "get",
                    dataType: "json",
                    data: {referral_id:referralIdValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        console.log(response);
                        $('.np').prop('disabled', false);
                        if(response.length>0){
                            var set_base_url = '<?php echo base_url(); ?>admin/registration/patient/';
                            $("#existRegistration table tr:nth-child(2)").remove();
                            var arraylen = response.length;
                                for( var i = 0; i<arraylen; i++ ){
                                    var pid = response[i]['pre_booking_id'];
                                    var uhid = response[i]['uhid'];
                                    var name = response[i]['patient'];
                                    var branch_name = response[i]['branch_name'];
                                    var created_at = response[i]['created_at'];
                                    $("#existRegistration table").append("<tr><td>"+uhid+"</td><td class='word-wrap'>"+name+"</td><td>"+branch_name+"</td><td><a href='' class='revisit-btn' data-pat='referral' data-patient='" + JSON.stringify(response[i]) + "'>revisit</a></td></tr>");
                                }
                            $('#existPatientModal').modal('show');
                            $('#regSubmit').attr('disabled','disabled');
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#aadhar_card_no").css('border', '1px solid #dbdbdb');
                $("#phone_error").html("");
            
        }
    }

    function noofvisitor(count) {
        const container = document.getElementById('visitor-fields-container');
        container.innerHTML = '';

        if(count != 0){

            for (let i = 1; i <= count; i++) {
                const fieldHTML = `
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="visitor_name_${i}" class="control-label">Visitor Name ${i} <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_name[]" id="visitor_name_${i}" class="form-control" required>
                            <span class="text-danger error-visitor_name"></span>
                        </div>
                        <div class="col-md-4">
                            <label for="visitor_name_${i}" class="control-label">Visitor Nationality ${i} <span class="text-danger">*</span></label>
                                <select name="visitor_type[]" id="visitor_type_${i}" class="custom-select" required>
                                    <option value="" disabled >Select Nationality</option>
                                    <option value="indian" selected>Indian</option>
                                    <option value="foreigner">Foreigner</option>
                                    <option value="nepal">Nepal</option>
                                </select>
                            <span class="text-danger error-visitor_type"></span>
                        </div>
                        <div class="col-md-4 ind_${i}">
                            <label for="visitor_name_${i}" class="control-label">Visitor Aadhar Card No. ${i} <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_aadharcard_no[]" maxlength="12" id="visitor_aadharcard_no_${i}" class="form-control" required>
                            <span class="text-danger error-aadharcard_no"></span>
                        </div>
                        <div class="col-md-4 forgn_${i} d-none">
                            <label for="visitor_name_${i}" class="control-label">Visitor Passport No. ${i} <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_passport_no[]" maxlength="12" id="visitor_passport_no_${i}" class="form-control">
                            <span class="text-danger error-passport_no"></span>
                        </div>
                        <div class="col-md-4 nep_${i} d-none">
                            <label for="visitor_name_${i}" class="control-label">Visitor National Id. ${i} <span class="text-danger">*</span></label>
                            <input type="text" name="visitor_national_id[]" maxlength="12" id="visitor_national_id_${i}" class="form-control">
                            <span class="text-danger error-national_id"></span>
                        </div>
                    </div>
                </div>`;
                
                container.insertAdjacentHTML('beforeend', fieldHTML);
            }

        }

    }
</script>

