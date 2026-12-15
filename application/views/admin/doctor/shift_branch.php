<style>
    #referralForm .ui-datepicker-trigger {
        position: absolute;
        right: 8px;
        top: 13px;
        transform: translateY(-50%);
    }
</style>
<h5 class="font-20 mt-15 mb-1">Doctor Referral ( Shift Branch )</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/doctor/shift_branch', array("class" => "form-horizontal", "id" => "referralForm")); ?>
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

            <div class="form-group col-md-5">
                <label for="Uhid" class="control-label">Patient UHID <span class="text-danger">*</span></label>
                <input name="uhid" id="Uhid" class="form-control" placeholder="Enter Patient UHID">
                <span class="text-danger" id="uhid_error"></span>
            </div>
            
            <div class="form-group col-md-5">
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

            <div class="form-group col-md-6">
                <label for="shifted_remark" class="control-label">Enter Remark</label>
                <textarea name="shifted_remark" rows="5" class="form-control" id="shifted_remark"></textarea>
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
                    $('#r_branch_id, #doctor_id, #Uhid').each(function() {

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
                        }
                    });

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