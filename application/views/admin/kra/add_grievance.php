<?php $readonly = ''; 
    if($type == 'resolve' || $type == 'view') {
        $readonly = 'readonly';
    }
    $completed = false;
    if(!empty($data->remarks ?? '')) {
        $completed = true;
    }
?>
<style>
    .invalid_input {
        border-color: #dc3545;
    }
</style>
<h5 class="font-20 mt-15 mb-3">
    <?php if($type == 'resolve') {
            echo "Resolve Grievance";
        } else if($type == 'view') {
            echo "View Grievance";
        } else if($type == 'edit') {
            echo "Edit Grievance";
        } else {
            echo "Add Grievance Details";
        }
    ?>
    <a class="btn btn-info text-light float-right" href="<?= base_url('admin/kra/grievance') ?>"><i class="fa fa-arrow-left"></i> Back </a>
</h5>
<!--Form to save data-->
<?php 
$url = (($completed && ($type != 'edit')) || ($type == 'view')) ? current_url() : 'admin/kra/' . $type . '_grievance_save';

$attributes = [
    'class'  => 'form-horizontal',
    'id'     => 'grievanceForm',
    'method' => ($completed  && ($type != 'edit') || ($type == 'view')) ? 'get' : 'post'
];

echo form_open_multipart($url, $attributes); ?>
<div class="card">
    <div class="card-body">
        <div class="form-group row">
            <?php if($completed) { 
                $start = strtotime($data->complaint_datetime);
                $end   = strtotime($data->resolution_datetime);

                $diff = $end - $start;

                $days    = floor($diff / 86400);
                $hours   = floor(($diff % 86400) / 3600);
                $minutes = floor(($diff % 3600) / 60);

                $tat = '';

                if ($days > 0) {
                    $tat .= $days . ' Day ';
                }

                if ($hours > 0) {
                    $tat .= $hours . ' Hour ';
                }

                if ($minutes > 0) {
                    $tat .= $minutes . ' Min';
                }

                $tat = trim($tat);
            ?>
                <div class="col-md-12 mb-4"
                    style="background:#fff3cd;border-left:4px solid #ffc107;padding:12px 15px;border-radius:4px;">
                    <div style="display:flex;align-items:flex-start;color:#000;">
                        <i class="fa fa-clock-o text-warning mr-2 mt-1"></i>
                        <div>
                            <strong class="d-block">Resolution TAT</strong>
                            <small>
                                Complaint resolved in
                                <strong><?= $tat ?></strong>
                            </small>
                        </div>
                    </div>
                </div>
            <?php } if($branch) { ?>
                <div class="col-md-12 mb-3">
                    <label for="branch">Branch <span class="text-danger">*</span></label>
                    <select class='form-control select2Permission' id="branch" name="branch_id" onchange="get_branch_users()" <?= $readonly ? 'disabled' : '' ?>>
                        <option value=''>--Select--</option>
                        <?php 
                            foreach($branch as $key => $value) {
                                $selected = "";
                                if(isset($data) && $data->branch_id == $value->id ) {
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value->id}'>{$value->name}</option>";
                            }
                        ?>
                    </select>
                </div>
            <?php } ?>

            <input type="hidden" name="id" value="<?= $data->id ?? 0 ?>">
            <div class="col-md-6">
                <label for="uhid" class="control-label">Patient UHID/Employee ID <span class="text-danger">*</span></label>
                <input type="text" name="uhid" placeholder="Enter patient UHID or Employee JSID" class="form-control" id="uhid" value="<?= $data->uhid ?? '' ?>" <?= $readonly ?> />
            </div>
            <div class="col-md-6">
                <label for="name" class="control-label">Patient/Employee Name <span class="text-danger">*</span></label>
                <input type="text" name="name" placeholder="Enter Patient/Employee Name" class="form-control" id="name" value="<?= $data->name ?? '' ?>" <?= $readonly ?> />
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="concerned_person" class="control-label">Concerned Person <span class="text-danger">*</span></label>
                <?php if($type == 'view') { ?>
                    <input type="text" name="concerned_person" placeholder="Enter Concerned Person Name" class="form-control" id="concerned_person" value="<?= $data->concerned_person ?? '' ?>" <?= $readonly ?> />
                <?php } else { ?>
                    <select class='form-control select2Permission' id="concerned_person" name="concerned_person" <?= $readonly ? 'disabled' : '' ?>>
                        <option value=''>--Select--</option>
                        <?php 
                        if($users) {
                            foreach($users as $key => $value) {
                                $selected = "";
                                if(isset($data) && $data->concerned_person == $value->id ) {
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value->id}'>{$value->name}</option>";
                            }
                        }
                        ?>
                    </select>
                <?php } ?>
            </div>
            <div class="col-md-6">
                <label for="concerned_department" class="control-label">Concerned Department <span class="text-danger">*</span></label>
                <?php $departments = [
                        'billing'           => 'Billing',
                        'insurance'         => 'Insurance',
                        'nursing_care'      => 'Nursing Care',
                        'therapy_related'   => 'Therapy Related',
                        'housekeeping'      => 'Housekeeping',
                        'clinical_care'     => 'Clinical Care',
                        'staff_behavior'    => 'Staff Behavior',
                        'human_resources'   => 'Human Resources',
                        'administrative'    => 'Administrative',
                        'support_services'  => 'Support Services (Lab, Pharmacy, Diet)',
                        'miscellaneous'     => 'Miscellaneous'
                    ]; if($type == 'view') { ?>
                    <input type="text" name="concerned_department" placeholder="Enter Concerned Department Name" class="form-control" id="concerned_department" value="<?= $departments[$data->concerned_department ?? ''] ?? '' ?>" <?= $readonly ?> />
                <?php } else { ?> 
                    <select name="concerned_department" class="form-control select2Permission" id="concerned_department" <?= $readonly ? 'disabled' : '' ?>>
                        <option value="">--Select--</option>
                        <?php foreach ($departments as $key => $label) { ?>
                            <option value="<?= $key ?>"
                                <?= (($data->concerned_department ?? '') == $key) ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php } ?>
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="date" class="control-label">Complaint Date <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="date" name="date" value="<?= (isset($data->complaint_datetime) && !empty($data->complaint_datetime)) ? date('Y-m-d', strtotime($data->complaint_datetime)) : date('Y-m-d') ?>" class="form-control" id="date" readonly />
                </div>
            </div>
            <div class="col-md-6">
                <label for="time" class="control-label">Complaint Time <span class="text-danger">*</span></label>
                <input type="time" name="time" value="<?= (isset($data->complaint_datetime) && !empty($data->complaint_datetime)) ? date('H:i:s', strtotime($data->complaint_datetime)) : date('H:i:s') ?>" class="form-control" id="time" readonly />
            </div>
        </div>
        <div class="form-group">
            <label for="complaint" class="control-label">Complaint <span class="text-danger">*</span></label>
            <textarea name="complaint" id="complaint" class="form-control" rows="5" placeholder="Enter Complaint" <?= $readonly ?>><?= $data->complaint ?? '' ?></textarea>
        </div>

        <?php if($type == 'resolve' || (($type == 'edit') && $completed)) { ?>
            <div class="form-group row">
                <div class="col-md-6">
                    <label for="date" class="control-label">Resolution Date <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="date" name="res_date" value="<?= (isset($data->resolution_datetime) && !empty($data->resolution_datetime)) ? date('Y-m-d', strtotime($data->resolution_datetime)) : date('Y-m-d') ?>" class="form-control" id="res_date" readonly />
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="time" class="control-label">Resolution Time <span class="text-danger">*</span></label>
                    <input type="time" name="res_time" value="<?= (isset($data->resolution_datetime) && !empty($data->resolution_datetime)) ? date('H:i:s', strtotime($data->resolution_datetime)) : date('H:i:s') ?>" class="form-control" id="res_time" readonly />
                </div>
            </div>
            <div class="form-group">
                <label for="remarks" class="control-label">Resolution Remarks <span class="text-danger">*</span></label>
                <textarea name="remarks" id="remarks" class="form-control" rows="5" placeholder="Enter Remarks" <?= $completed ? $readonly : '' ?>><?= $data->remarks ?? '' ?></textarea>
            </div>

        <?php } if((!$completed && ($type != 'view')) || ($type == 'edit')) { ?>

            <div class="form-group">
                <button type="submit" id="save_btn" class="btn btn-success">Save</button>
            </div>

        <?php } ?>

    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

<!--JQuery-->
<script>

    $('#name, #concerned_person').on('input', function() {

        let value = $(this).val();

        // allow letters, spaces and dots
        value = value.replace(/[^a-zA-Z.\s]/g, '');

        // prevent multiple consecutive dots
        value = value.replace(/\.{2,}/g, '.');

        // prevent multiple spaces
        value = value.replace(/\s+/g, ' ');

        $(this).val(value);
    });

    $(function() {

        $('#grievanceForm').submit(function(e) {

            let isValid = true;
            let firstInvalidField = null;

            $('.error-msg').remove();
            $('.invalid_input').removeClass('invalid_input');

            // required fields
            $('#branch, #uhid, #name, #concerned_person, #concerned_department, #date, #time, #complaint, #res_date, #res_time, #remarks').each(function() {

                if ($.trim($(this).val()) == '') {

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
                    if(firstInvalidField === null){
                        firstInvalidField = $(this);
                    }

                    isValid = false;
                }
            });

            // focus first invalid field
            if(firstInvalidField){
                firstInvalidField.focus();
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            $('#save_btn').prop('disabled', true);

        });

        // remove error while typing
        $('#grievanceForm input, #grievanceForm textarea').on(
            'input change',
            function() {

                $(this)
                    .removeClass('invalid_input');

                $(this)
                    .next('.error-msg')
                    .remove();
            }
        );

        $('.select2Permission').select2();

    });

    // reload page after 10 minutes of inactivity
    let inactivityTime = function () {

        let time;
        window.onload = resetTimer;
        document.onclick = resetTimer;
        document.onkeypress = resetTimer;

        function reload() {
            window.location.reload();
        }

        function resetTimer() {
            clearTimeout(time);
            time = setTimeout(reload, 600000); // 10 minutes
        }
    };
    inactivityTime();

    function get_branch_users(branch_id = 0, selected_id = 0)
    {
        if(branch_id <= 0) {
            branch_id = $('#branch').val();
        }

        $('#concerned_person').html('<option value="">Loading...</option>');

        $.ajax({
            url: '<?= base_url("admin/kra/get_branch_users") ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                branch_id: branch_id
            },
            success: function(response) {

                let options = '<option value="">Select Concerned Person</option>';

                if (response.status && response.data.length > 0) {

                    $.each(response.data, function(index, user) {
                        selected = (user.id == selected_id) ? 'selected' : '';
                        options += `<option value="${user.id}" ${selected}>${user.name}</option>`;
                    });
                }

                $('#concerned_person')
                    .html(options)
                    .trigger('change');
            },
            error: function() {

                $('#concerned_person')
                    .html('<option value="">Select Concerned Person</option>')
                    .trigger('change');
            }
        });
    }

    <?php if(isset($data) && !getBranch() && ($type != 'view')) { ?>
    get_branch_users(<?= ($data->branch_id ?? 0) ?>, <?= $data->concerned_person_id ?? $data->concerned_person ?? 0 ?>);
    <?php } ?>
</script>