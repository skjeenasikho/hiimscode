<div class="form_wrapper">
    
    <div class="patient_wraper">
        <h1 class="page_head">IPD Visitor</h1>
        
        <?php echo form_open_multipart('gate/gate/addIPDVisitor/',array("class"=>"form-horizontal", "id"=>"patient_ipd")); ?>
            <div class="container">

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Name<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="visitor_name" value="<?= set_value('visitor_name'); ?>" placeholder="Enter Name" required/>
                        <?= form_error('visitor_name', '<span class="text-danger">', '</span>') ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Name Of Patient<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="patient_name" value="<?= set_value('patient_name'); ?>" placeholder="Enter Name Of Patient" required/>
                        <?= form_error('patient_name', '<span class="text-danger">', '</span>') ?>
                    </div>
                    
                    <div class="form-group col-md-4">
                        <label>Purpose<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="visitor_purpose" value="<?= set_value('visitor_purpose'); ?>" placeholder="Enter Purpose" required/>
                        <?= form_error('visitor_purpose', '<span class="text-danger">', '</span>') ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Mobile Number<span style="color:#FF0606;">*</span></label>
                        <input type="text" name="visitor_contact_number" value="<?= set_value('visitor_contact_number'); ?>" placeholder="Enter Mobile Number" class="form-control" id="register_contact_number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required>
                        <?= form_error('visitor_contact_number', '<span class="text-danger">', '</span>') ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Pin Code<span style="color:#FF0606;">*</span></label>
                        <input type="text" name="visitor_pin_code" value="<?= set_value('visitor_pin_code'); ?>" class="form-control" placeholder="Enter Pin Code" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>
                        <?= form_error('visitor_pin_code', '<span class="text-danger">', '</span>') ?>
                    </div>
                    
                    <div class="form-group col-md-4">
                        <label>Address<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="visitor_address" value="<?= set_value('visitor_address'); ?>" placeholder="Enter Address" required/>
                        <?= form_error('visitor_address', '<span class="text-danger">', '</span>') ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>City<span style="color:#FF0606;">*</span></label>
                        <div class="input-group mb-3">
                            <select name="visitor_city"  id="patient_city"  class="custom-select" required>
                                <option value="">--Select--</option>
                            </select>
                            <?= form_error('visitor_city', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <label id="patient_city-error" class="error" for="patient_city"></label>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Tehsil<span style="color:#FF0606;">*</span></label>
                        <select name="visitor_tehsil"  id="patient_tehsil"  class="custom-select" required>
                            <option value="">--Select--</option>
                        </select>
                        <?= form_error('visitor_tehsil', '<span class="text-danger">', '</span>') ?>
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
                                <select name="visitor_state"  id="patient_state"  class="custom-select" required>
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
                                <?= form_error('visitor_state', '<span class="text-danger">', '</span>') ?>
                        </div>
                        <label id="patient_state-error" class="error" for="patient_state"></label>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Country<span style="color:#FF0606;">*</span></label>
                        <div class="input-group mb-3">
                            <?php
                                $this->CI->load->model('Registration_model');
                                $countryArr = $this->CI->Registration_model->get_all_country();
                                ?>
                                <select name="visitor_country"  id="patient_country"  class="custom-select" required>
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
                                <?= form_error('visitor_country', '<span class="text-danger">', '</span>') ?>
                        </div>
                    </div>

                    <div class="form-group col-md-4">
                        <label>Aadhar Card No</label>
                        <input type="text" name="visitor_aadhar_card_no" value="<?= set_value('visitor_aadhar_card_no'); ?>" class="form-control" id="aadhar_card_no" maxlength="12"/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Search Type</label>
                        <div class="input-group mb-3">
                            <select name="search_type" id="search_type" class="custom-select" onchange="searchwith(this.value)" >
                                <option value="">--Select--</option>
                                <option value="uhid">Uhid</option>
                                <option value="phone">Phone</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12 searchuhid" style="display:none;">
                        <label>Patient UHID.<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="uhid" id="uhid" value="" placeholder="Enter Uhid" required/>
                        <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader loader_uhid" id="loader_uhid" />
                        <?= form_error('uhid', '<span class="text-danger">', '</span>') ?>
                    </div>
                    <div class="form-group col-md-12 searchphone" style="display:none;">
                        <label>Patient Phone No.<span style="color:#FF0606;">*</span></label>
                        <input type="text" class="form-control" name="patient_phone" id="patient_phone" value="" placeholder="Enter Patient Phone Number" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required/>
                        <img src="<?= base_url('public/images/grey128.gif') ?>" class="input-loader loader_uhid" id="loader_uhids" />
                        <?= form_error('patient_phone', '<span class="text-danger">', '</span>') ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label>Building</label>
                        <input type="text" class="form-control" id="p_building" name="building" value="" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Room No.</label>
                        <input type="text" class="form-control" id="p_room" name="room" value="" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Bed No.</label>
                        <input type="text" class="form-control"  id="p_bedno" name="BedNo" value="" readonly/>
                    </div>
                </div>
        
            </div>

            <input type="hidden" name="visitor_type" value="Ipd Patient" id="visitor_type" />
            <button type="submit" class="btn submit-btn btn-block mt-3">Submit</button>
        <?php echo form_close(); ?>
    </div>
</div>
<style>
.input-loader {position: absolute;top: 39px;right: 9px;width: 25px;height: 26px;display: none;}
input.error {border-color: red;}label.error {color: #FF6347;font-weight: bold;}
</style>
<script>
    $(document).ready(function(){
        
        $('#uhid').on('keyup', function(){

            var uhid = $('#uhid').val();
            if (uhid != "") {
                $('#loader_uhid').show();
                $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/get_building_details_by_uhid') ?>",
                    type: "get",
                    dataType: "json",
                    data: {uhid:uhid, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        $('#loader_uhid').hide();
                        console.log(response);
                        $('.np').prop('disabled', false);
                        $('#p_building').val(response.name);
                        $('#p_room').val(response.room_number);
                        $('#p_bedno').val(response.bed_number);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        $('#loader_uhid').hide();
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#uhid").css('border', '1px solid #dbdbdb');
            }

        });

        $('#patient_phone').on('keyup', function(){

            var searhphone = $('#patient_phone').val();
            if (searhphone != "") {
                $('.loader_uhid').show();
                $('.np').prop('disabled', true);

                $.ajax({
                    url: "<?php echo base_url('gate/gate/get_building_details_by_phone') ?>",
                    type: "get",
                    dataType: "json",
                    data: {searhphone:searhphone, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
                    success: function (response) {
                        $('.loader_uhid').hide();
                        console.log(response);
                        $('.np').prop('disabled', false);
                        $('#p_building').val(response.name);
                        $('#p_room').val(response.room_number);
                        $('#p_bedno').val(response.bed_number);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        $('.loader_uhid').hide();
                        console.log(textStatus, errorThrown);
                    }
                });
                $("#patient_phone").css('border', '1px solid #dbdbdb');
            }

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

        $("#patient_ipd").validate({
            rules: {
                visitor_name: {
                    stringpattern: true,
                    noSpaceOnly: true
                },
                patient_name: {
                    stringpattern: true,
                    noSpaceOnly: true
                },
                visitor_purpose: {
                    stringpattern: true,
                    noSpaceOnly: true
                },
                visitor_contact_number: {
                    minlength: 10,
                    maxlength: 10
                },
                visitor_aadhar_card_no:{
                    digits: true,
                    minlength: 12,
                    maxlength: 12
                },
                visitor_pin_code:{
                    digits: true,
                    minlength: 6,
                    maxlength: 6
                },
                visitor_address:{
                    stringNumberpattern: true,
                    noSpaceOnly: true
                },
                aadhar_photo:{
                    required: true,
                    accept: "image/jpeg,image/png"
                },
                patient_phone: {
                    minlength: 10,
                    maxlength: 10
                }
            },
            messages: {
                visitor_name: {
                    stringpattern: "Only letters and spaces are allowed."
                },
                patient_name: {
                    stringpattern: "Only letters and spaces are allowed."
                },
                visitor_purpose: {
                    stringpattern: "Only letters and spaces are allowed."
                },
                visitor_contact_number: {
                    stringpattern: true,
                },
                visitor_aadhar_card_no:{
                    digits: "Please enter numbers only."
                },
                visitor_pin_code:{
                    digits: "Please enter numbers only."
                },
                aadhar_photo: {
                    accept: "Only JPG and PNG images are allowed"
                }
            },
            onkeyup: function(element) {
                this.element(element);
                if (!this.element(element)) {
                    $(element).focus();
                }
            }
        });

        
    
    });

    function searchwith(value) {
        
        if (value === 'uhid') {
            $('.searchuhid').show();
            $('.searchuhid input').attr('required', true);

            $('.searchphone').hide();
            $('.searchphone input').removeAttr('required').val('');
        } else if (value === 'phone') {
            $('.searchphone').show();
            $('.searchphone input').attr('required', true);

            $('.searchuhid').hide();
            $('.searchuhid input').removeAttr('required').val('');
        } else {
            $('.searchuhid, .searchphone').hide();
            $('.searchuhid input, .searchphone input').removeAttr('required').val('');
        }
    }

</script>