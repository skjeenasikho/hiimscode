<?php $readonly = '';
if ($type == 'view') {
    $readonly = 'readonly';
}
?>
<style>
    #licenses_noc .ui-datepicker-trigger {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
    }

    .invalid_input {
        border-color: #dc3545;
    }
</style>
<h5 class="font-20 mt-15 mb-3"><?= ucfirst($type) ?> License / NOC Details
    <a class="btn btn-info text-light float-right" href="<?= base_url('admin/kra/licenses_noc') ?>"><i class="fa fa-arrow-left"></i> Back </a>
</h5>
<!--Form to save data-->
<?php

$url = current_url();
if (($type == 'edit') || ($type == 'add')) {
    $url = 'admin/kra/licenses_noc_save';
}

$attributes = [
    'class'  => 'form-horizontal',
    'id'     => 'licenses_noc',
    'method' => ($type == 'view') ? 'get' : 'post'
];

echo form_open_multipart($url, $attributes); ?>
<div class="card">
    <div class="card-body">
        <?php if (!getBranch()) { ?>
            <div class="form-group row">
                <div class="col-md-6">
                    <label for="branch">Branch <span class="text-danger">*</span></label>
                    <select class='form-control select2Permission' id="branch" name="branch_id" <?= $readonly ? 'disabled' : '' ?>>
                        <option value=''>--Select--</option>
                        <?php
                        if ($branch) {
                            foreach ($branch as $key => $value) {
                                $selected = "";
                                if (isset($data) && $data->branch_id == $value->id) {
                                    $selected = "selected";
                                }
                                echo "<option {$selected} value='{$value->id}'>{$value->name}</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
        <?php } ?>

        <div class="form-group row">
            <input type="hidden" name="id" value="<?= $data->id ?? 0 ?>">
            <div class="col-md-6">
                <label for="type" class="control-label">License Type <span class="text-danger">*</span></label>
                <?php if ($type == 'view') { ?>
                    <input type="text" name="type" value="<?= $data->type ?? '' ?>" placeholder="Enter License Type" class="form-control" id="type" <?= $readonly ?> />
                <?php } else { ?>
                    <select name="type" id="type" class="form-control select2Permission">
                        <option value="">--Select--</option>
                        <?php if ($l_types) {
                            foreach ($l_types as $val) {
                                $selected = '';
                                if ($val->id == ($data->type ?? '')) {
                                    $selected = 'selected';
                                }
                                echo "<option value='{$val->id}' {$selected}>{$val->title}</option>";
                            }
                        } ?>
                    </select>
                <?php } ?>
            </div>
            <div class="col-md-6">
                <label for="number" class="control-label">License Number <span class="text-danger">*</span></label>
                <input type="text" name="number" value="<?= $data->number ?? '' ?>" placeholder="Enter Number" class="form-control" id="number" <?= $readonly ?> />
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="issued_by" class="control-label">Issued Authority <span class="text-danger">*</span></label>
                <input type="text" name="issued_by" value="<?= $data->issued_by ?? '' ?>" class="form-control" id="issued_by" placeholder="Enter Issued Authority Name" <?= $readonly ?> />
            </div>
            <div class="col-md-6">
                <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                <?php $statuses = [
                    'not_due'   =>    'Not Due',
                    'pending'   =>    'Pending',
                    'applied'   =>    'Applied',
                    'renewed'   =>    'Renewed',
                    'rejected'  =>    'Rejected',
                ];
                if ($type == 'view') { ?>
                    <input type="text" name="status" placeholder="Enter Status" class="form-control" id="status" value="<?= $statuses[$data->status ?? ''] ?? '' ?>" <?= $readonly ?> />
                <?php } else { ?>
                    <select name="status" class="form-control select2Permission" id="status" <?= $readonly ? 'disabled' : '' ?>>
                        <option value="">--Select--</option>
                        <?php foreach ($statuses as $key => $label) { ?>
                            <option value="<?= $key ?>"
                                <?= (($data->status ?? '') == $key) ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php } ?>
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="date" class="control-label">Issue Date <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="text" name="issued_date" value="<?= (isset($data->issued_date) && !empty($data->issued_date)) ? date('Y-m-d', strtotime($data->issued_date)) : date('Y-m-d', strtotime('-1 day')) ?>" class="form-control<?= $readonly ? '' : '-static issued_date' ?> w-100" id="issued_date" readonly />
                </div>
            </div>
            <div class="col-md-6">
                <label for="date" class="control-label">Expiry Date <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="text" name="expiry_date" value="<?= (isset($data->expiry_date) && !empty($data->expiry_date)) ? date('Y-m-d', strtotime($data->expiry_date)) : date('Y-m-d') ?>" class="form-control<?= $readonly ? '' : '-static expiry_date' ?> w-100" id="expiry_date" readonly />
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="remarks" class="control-label">Remarks</label>
            <textarea name="remarks" id="remarks" class="form-control" rows="5" placeholder="Enter remarks" <?= $readonly ?>><?= $data->remarks ?? '' ?></textarea>
        </div>
        <?php if ($type != 'view') { ?>
            <div class="form-group">
                <button type="submit" id="save_btn" class="btn btn-success text-light">Save</button>
            </div>
        <?php } ?>

    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

<!--JQuery-->
<script>
    $(".issued_date").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        onSelect: function(dateText) {

            let expiryDate = $('.expiry_date').val();

            if (expiryDate && new Date(dateText) >= new Date(expiryDate)) {
                alert('Issue Date must be less than Expiry Date');
                $(this).val(moment(expiryDate, 'YYYY-MM-DD')
                        .subtract(1, 'day')
                        .format('YYYY-MM-DD'));
            }
        }
    });

    $(".expiry_date").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
        onSelect: function(dateText) {

            let issuedDate = $('.issued_date').val();

            if (issuedDate && new Date(dateText) <= new Date(issuedDate)) {
                alert('Expiry Date must be greater than Issue Date');
                $(this).val(moment(issuedDate, 'YYYY-MM-DD')
                        .add(1, 'day')
                        .format('YYYY-MM-DD'));
            }
        }
    });

    $(function() {

        $('#licenses_noc').submit(function(e) {

            let isValid = true;
            let firstInvalidField = null;

            $('.error-msg').remove();
            $('.invalid_input').removeClass('invalid_input');

            // required fields
            $('#type, #number, #issued_by, #issued_date, #expiry_date, #branch, #status').each(function() {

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
        $('#licenses_noc input, #licenses_noc textarea').on(
            'input change',
            function() {

                $(this)
                    .removeClass('invalid_input');

                $(this)
                    .next('.error-msg')
                    .remove();
            }
        );

        $('#licenses_noc select').on('change', function() {

            $(this).removeClass('invalid_input');

            // remove error message safely
            $(this).closest('.form-group').find('.error-msg').remove();

            // if select2, also ensure UI is clean
            $(this).next('.select2-container').removeClass('invalid_input');
        });

        $('.select2Permission').select2();

    });
</script>