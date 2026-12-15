<style>
    #dailyCash .picture {
        width: 310px;
        aspect-ratio: 23 / 7;
        background: #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aaa;
        border: 2px dashed currentcolor;
        cursor: pointer;
        font-family: sans-serif;
        transition: color 300ms ease-in-out, background 300ms ease-in-out;
        outline: none;
        overflow: hidden;
    }

    #dailyCash .ui-datepicker-trigger {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
    }

    #picture__input {
        display: none;
    }

    .invalid_input {
        border-color: #dc3545;
    }
</style>
<h5 class="font-20 mt-15 mb-3"><?= $type ?> Daily Cash Deposit Details
    <a class="btn btn-info text-light float-right" href="<?= base_url('admin/kra/daily_cash_list') ?>"><i class="fa fa-arrow-left"></i> Back </a>
</h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/kra/daily_cash_save', array("class" => "form-horizontal", "id" => "dailyCash")); ?>
<div class="card">
    <div class="card-body">
        <?php if(!getBranch()) { ?>
            <div class="form-group row">
                <div class="col-md-6">
                    <label for="branch">Branch <span class="text-danger">*</span></label>
                    <select class='form-control select2Permission' id="branch" name="branch_id">
                        <option value=''>--Select--</option>
                        <?php 
                            if($branch) {
                                foreach($branch as $key => $value) {
                                    $selected = "";
                                    if(isset($kra_data) && $kra_data->branch_id == $value->id ) {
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
            <input type="hidden" name="id" value="<?= $kra_data->id ?? 0 ?>">
            <div class="col-md-6">
                <label for="collection" class="control-label">Collected Cash <span class="text-danger">*</span></label>
                <input type="text" name="collection" value="<?= $kra_data->collection ?? '' ?>" placeholder="Enter Collection" class="form-control" id="collection" />
            </div>
            <div class="col-md-6">
                <label for="deposit" class="control-label">Deposited Cash <span class="text-danger">*</span></label>
                <input type="text" name="deposit" value="<?= $kra_data->deposit ?? '' ?>" placeholder="Enter Deposit" class="form-control" id="deposit" />
            </div>
        </div>
        <div class="form-group">
            <label for="bank" class="control-label">Bank <span class="text-danger">*</span></label>
            <input type="text" name="bank" value="<?= $kra_data->bank ?? '' ?>" class="form-control" id="bank" placeholder="Enter Bank Name" />
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="date" class="control-label">Date <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="text" name="date" value="<?= (isset($kra_data->deposit_datetime) && !empty($kra_data->deposit_datetime)) ? date('Y-m-d', strtotime($kra_data->deposit_datetime)) : date('Y-m-d') ?>" class="form-control-static w-100 datepicker" id="date" readonly />
                </div>
            </div>
            <div class="col-md-6">
                <label for="time" class="control-label">Time <span class="text-danger">*</span></label>
                <input type="time" name="time" value="<?= (isset($kra_data->deposit_datetime) && !empty($kra_data->deposit_datetime)) ? date('H:i:s', strtotime($kra_data->deposit_datetime)) : date('H:i:s') ?>" class="form-control" id="time" />
            </div>
        </div>
        <div class="form-group">
            <label for="delay_reason" class="control-label">Delay Reason</label>
            <textarea name="delay_reason" id="delay_reason" class="form-control" rows="5" placeholder="Enter Delay Reason"><?= $kra_data->delay_reason ?? '' ?></textarea>
        </div>
        <?php //if(!isset($kra_data)) { ?>
            <div class="form-group">
                <label for="price" class="control-label">Challan No / Deposit Slip <?php if(!isset($kra_data)) { ?> <span class="text-danger">*</span><?php } ?></label>
                <label class="picture control-label" for="picture__input" tabindex="0">
                    <span class="picture__image">Select File</span>
                </label>
                <input type="file" name="payment_image" accept="image/*" id="picture__input">
            </div>
            <?php if(!empty($kra_data->deposit_slip)) {
                if($kra_data->is_aws == 'yes') {
                    $image = awsBucketUrl . 'images/daily_cash/';
                } else {
                    $image = base_url('public/uploads/images/daily_cash/');
                } ?>
                <img src="<?= $image . $kra_data->deposit_slip ?>" style="max-width: 200px;max-height: 300px;margin-bottom: 10px;"  onerror="this.onerror=null;this.src='<?= base_url('public/uploads/no_image.jpg') ?>'">
            <?php } ?>
        <?php //} ?>
        <div class="form-group">
            <button type="submit" id="save_btn" class="btn btn-success">Save</button>
        </div>

    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

<!--JQuery-->
<script>
    $(".datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    });

    $('#picture__input').change(function() {

        let file =
            this.files[0]?.name || 'Select File';

        if (file.length > 30) {
            file =
                file.slice(0, 20) +
                '...' +
                file.split('.').pop();
        }

        $('.picture__image').text(file);

        $(this).removeClass('invalid_input');

        $(this).parent()
            .find('.error-msg')
            .remove();
    });

    $('#collection, #deposit').on('input', function() {

        let value = $(this).val();

        // allow only numbers + decimal
        value = value.replace(/[^0-9.]/g, '');

        // allow only one decimal point
        value = value.replace(
            /^(\d*\.\d*).*$/,
            '$1'
        );

        $(this).val(value);
    });

    $(function() {

        $('#dailyCash').submit(function(e) {

            let isValid = true;
            let firstInvalidField = null;

            $('.error-msg').remove();
            $('.invalid_input').removeClass('invalid_input');

            // required fields
            $('#collection, #deposit, #bank, #date, #time, #branch').each(function() {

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

            if(Number($('#collection').val()) < Number($('#deposit').val())) {
                $('#deposit').addClass('invalid_input').after('<small class="text-danger error-msg">Deposit amount cannot be greater than Collection amount</small>');
                return false;
            }

            // image validation
            let isEdit = Number($('input[name="id"]').val()) > 0;

            let image = $('#picture__input')[0].files;

            if (!isEdit) {

                // ❌ CREATE MODE: image required
                if (image.length == 0) {

                    $('#picture__input').addClass('invalid_input');

                    $('.picture').after(
                        '<small class="text-danger error-msg">This field is required</small>'
                    );

                    isValid = false;
                }

            } else {

                // ✅ EDIT MODE: image optional, only validate if selected
                if (image.length > 0) {

                    let file = image[0];
                    let allowed = ['image/jpeg', 'image/png', 'image/jpg'];

                    if (!allowed.includes(file.type)) {

                        $('#picture__input').addClass('invalid_input');

                        $('.picture').after(
                            '<small class="text-danger error-msg">Only JPG / PNG allowed</small>'
                        );

                        isValid = false;
                    }
                }
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            $('#save_btn').prop('disabled', true);

        });

        // remove error while typing
        $('#dailyCash input, #dailyCash textarea').on(
            'input change',
            function() {

                $(this)
                    .removeClass('invalid_input');

                $(this)
                    .next('.error-msg')
                    .remove();
            }
        );

        $('#dailyCash select').on('change', function () {

            $(this).removeClass('invalid_input');

            // remove error message safely
            $(this).closest('.form-group').find('.error-msg').remove();

            // if select2, also ensure UI is clean
            $(this).next('.select2-container').removeClass('invalid_input');
        });

        $('.select2Permission').select2();

    });
</script>