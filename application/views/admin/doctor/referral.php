<style>
    #referralForm .ui-datepicker-trigger {
        position: absolute;
        right: 8px;
        top: 13px;
        transform: translateY(-50%);
    }
</style>
<h5 class="font-20 mt-15 mb-1">Doctor Referral</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/doctor/referral', array("class" => "form-horizontal", "id" => "referralForm")); ?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-5">
                <label for="ref_branch_id" class="control-label">Branch <span class="text-danger">*</span></label>
                <select name="r_branch_id" id="ref_branch_id" class="form-control select2">
                    <option value="">--Select--</option>
                    <?php
                    if ($branch) {
                        foreach ($branch as $key => $value) {
                            echo "<option value='{$value->id}'>{$value->name}</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group col-md-5">
                <label for="doctor_id" class="control-label">Doctor <span class="text-danger">*</span></label>
                <select name="doctor_id" id="doctor_id" class="form-control select2">
                    <option value="">--Select--</option>
                </select>
            </div>

            <div class="form-group col-md-8">
                <label for="r_branch_id" class="control-label">Shift To Branch <span class="text-danger">*</span></label>
                <select name="branch_id" id="r_branch_id" class="form-control select2">
                    <option value="">--Select--</option>
                    <?php
                    if ($branch) {
                        foreach ($branch as $key => $value) {
                            echo "<option value='{$value->id}'>{$value->name}</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <!-- Patient Details  -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="patient_contact" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <input name="contact_number" id="patient_contact" class="form-control" placeholder="Enter Patient Contact Number">
                    <span class="text-danger" id="phone_error"></span>
                </div>

                <div class="form-group">
                    <label for="alternate_contact" class="control-label">Alternate Number</label>
                    <input name="alternate_number" id="alternate_contact" class="form-control" placeholder="Enter Patient Alternate Contact Number">
                </div>

                <div class="form-group">
                    <label for="patient_name" class="control-label">Patient Full Name <span class="text-danger">*</span></label>
                    <input name="patient_name" id="patient_name" class="form-control" placeholder="Enter Patient Name">
                </div>

                <div class="row">
                    <div class="form-group col-md-3">
                        <label for="gender" class="control-label">Parent/Guardian</label>
                        <select class="form-control select2" id="parent_prefix" name="parent_prefix">
                            <option value="S/O">S/O</option>
                            <option value="D/O">D/O</option>
                            <option value="W/O">W/O</option>
                            <option value="C/O">C/O</option>
                            <option value="F/O">F/O</option>
                        </select>
                    </div>

                    <div class="form-group col-md-9">
                        <label for="parent_name" class="control-label"></label>
                        <input type="text" name="parent_name" class="form-control mt-2" id="parent_name" placeholder="Parent/Guardian Name">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="gender" class="control-label">Gender <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="gender" name="gender">
                            <option value="">--Select--</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="age" class="control-label">Age</label>
                        <input type="number" max="200" class="form-control" id="age" name="age" placeholder="Enter Age">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="address" class="control-label">Address</label>
                        <textarea type="number" rows="5" class="form-control" id="address" name="address"></textarea>
                    </div>
                </div>

            </div>

            <!-- Appointment Details  -->
            <div class="col-md-6">
                <div class="form-group">
                    <label for="health_card_type" class="control-label">Health Card Type <span class="text-danger">*</span></label>
                    <select class="form-control select2" id="health_card_type" name="health_card_type">
                        <option value="">--Select--</option>
                        <option value="NORMAL">Normal OPD</option>
                        <option value="CGHS">CGHS</option>
                        <option value="CAPF">CAPF</option>
                        <option value="DGHS">DGHS</option>
                        <option value="NDMC">NDMC</option>
                        <option value="RGHS">RGHS</option>
                        <option value="DDA">DDA</option>
                        <option value="CBSE">CBSE</option>
                        <option value="ECHS">ECHS</option>
                        <option value="DJB">DJB</option>
                    </select>
                </div>

                <div class="form-group" id="health_card_subtype" style="display:none">
                    <label for="health_card_subtype" class="control-label">Card Sub Type </label>
                    <select class="form-control select2" id="health_card_subtype" name="health_card_subtype">
                        <option value="IN-Service">In-Service</option>
                        <option value="Pensioner">Pensioner</option>
                        <option value="Autonomous">Autonomous</option>
                    </select>
                </div>

                <div class="form-group" id="health_card_number" style="display:none">
                    <label for="health_card_number" class="control-label">Health Card Number</label>
                    <input type="text" name="health_card_number" class="form-control" autocomplete="off" id="health_card_number">
                </div>

                <div class="form-group">
                    <label for="appointment_date" class="control-label">Approximate Visit Date <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="text" name="appointment_date" class="form-control-static w-100 datepicker" autocomplete="off" id="appointment_date" readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label for="remark" class="control-label">Source of Reference <span class="text-danger">*</span></label>
                    <select class="form-control select2" id="source_of_reference" name="source_of_reference">
                        <option value="">-- Select --</option>
                        <option value="Referred by OPD Clinic">Referred by OPD Clinic</option>
                        <option value="Referred by Camp (Shuddhi-Yatra)">Referred by Camp (Shuddhi-Yatra)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="remark" class="control-label">Description</label>
                    <textarea name="remark" rows="5" class="form-control" id="remark"></textarea>
                </div>

            </div>

            <div class="col-md-12">
                <button type="submit" class="btn btn-success text-light" id="save_btn">Save</button>
            </div>
        </div>
    </div>
    <?php echo form_close(); ?>
    <!--End of Form to save data//-->

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $('#ref_branch_id').on('change', function() {
                $val = $(this).val();

                getBranchDoctors($val);
            });

            $(function() {

                $('#referralForm').submit(function(e) {

                    let isValid = true;
                    let firstInvalidField = null;

                    $('.error-msg').remove();
                    $('.invalid_input').removeClass('invalid_input');

                    // required fields
                    $('#branch_id, #doctor_id, #patient_name, #patient_contact, #gender, #appointment_date, #source_of_reference, #health_card_type').each(function() {

                        let value = $.trim($(this).val());

                        if (value == '') {

                            $(this).addClass('invalid_input');

                            let $error = $('<small class="text-danger error-msg">This field is required</small>');

                            // ✅ if select2
                            if ($(this).hasClass('select2-hidden-accessible')) {

                                $(this)
                                    .next('.select2-container')
                                    .after($error);

                            } else {

                                $(this).after($error);
                            }

                            // store first invalid field
                            if (firstInvalidField === null) {
                                firstInvalidField = $(this);
                            }

                            isValid = false;
                        } else if ($(this).attr('id') == 'patient_contact') {

                            const indianMobileRegex = /^[6-9]\d{9}$/;

                            if (!indianMobileRegex.test(value)) {

                                $(this).addClass('invalid_input');

                                let $error = $('<small class="text-danger error-msg">Enter a valid 10 digit mobile number</small>');

                                $(this).after($error);

                                if (firstInvalidField === null) {
                                    firstInvalidField = $(this);
                                }

                                isValid = false;
                            }
                        }
                    });

                    // Alternate contact validation
                    let alternateContact = $.trim($('#alternate_contact').val());

                    if (alternateContact != '') {

                        const indianMobileRegex = /^[6-9]\d{9}$/;

                        if (!indianMobileRegex.test(alternateContact)) {

                            $('#alternate_contact').addClass('invalid_input');

                            let $error = $('<small class="text-danger error-msg">Enter a valid 10 digit mobile number</small>');

                            $('#alternate_contact').after($error);

                            if (firstInvalidField === null) {
                                firstInvalidField = $('#alternate_contact');
                            }

                            isValid = false;
                        }
                    }

                    // focus first invalid field
                    if (firstInvalidField) {
                        firstInvalidField.focus();
                    }

                    if (!isValid) {
                        e.preventDefault();
                        return false;
                    }

                    $('#save_btn').prop('disabled', true);

                });

                $('#patient_contact, #alternate_contact').on('input change', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);

                    if (this.value.length == 10 && this.id == 'patient_contact') {
                        $('#save_btn').attr('disabled', 'disabled');
                        $.ajax({
                            url: "<?= base_url() ?>doctor/ajaxdata/check_patient_contact_no_exist",
                            type: "get",
                            dataType: "json",
                            data: {
                                contact_number: this.value,
                            },
                            success: function(response) {
                                if (response) {
                                    var currentDate = new Date().toISOString().slice(0, 10); // Get current date in 'YYYY-MM-DD' format
                                    var contactCreatedAt = response['created_at']; //"2023-08-29"; // Assuming the created_at date is stored in an HTML element with ID 'contactNumberData_created_at'
                                    contactCreatedAt = contactCreatedAt.split(' ')[0];
                                    var date1 = new Date(contactCreatedAt);
                                    var date2 = new Date(currentDate);

                                    var diff = date2.getTime() - date1.getTime();
                                    var days = Math.floor(diff / (1000 * 60 * 60 * 24));
                                    // alert(days);
                                    if (days <= 90) {
                                        $(this).css('border', '1px solid red');
                                        $("#phone_error").html("Request is already added with this mobile number! Please try with different number");
                                        $('#save_btn').attr('disabled', 'disabled');
                                    } else {
                                        $('#save_btn').removeAttr('disabled');
                                    }
                                } else {
                                    $('#save_btn').removeAttr('disabled');
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                console.log(textStatus, errorThrown);
                            }
                        });
                        $(this).css('border', '1px solid #dbdbdb');
                        $("#phone_error").html("");
                    }

                });

                // remove error while typing
                $('#referralForm input').on('input change', function() {

                    $(this).removeClass('invalid_input');
                    $(this).next('.error-msg').remove();
                });

                $('#referralForm select').on('change', function() {

                    $(this).removeClass('invalid_input');

                    // remove error message safely
                    $(this).closest('.form-group').find('.error-msg').remove();

                    // if select2, also ensure UI is clean
                    $(this).next('.select2-container').removeClass('invalid_input');
                });

            });

            $('#patient_name, #parent_name').on('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });
        });

        $(".datepicker").datepicker({
            dateFormat: 'dd-mm-yy',
            changeYear: true,
            //changeMonth: true,
            minDate: 0,
            showOn: 'button',
            buttonText: 'Show Date',
            buttonImageOnly: true,
            buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        });

        function getBranchDoctors($branch_id) {
            $.ajax({
                url: "<?= base_url('admin/ajaxdata/getBranchCampDoctors') ?>",
                data: {
                    id: $branch_id
                },
                success: function(html) {
                    $('#doctor_id').html(html).trigger('change');
                }
            });
        }
    </script>