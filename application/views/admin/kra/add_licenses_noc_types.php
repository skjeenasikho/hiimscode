<style>
    .invalid_input {
        border-color: #dc3545;
    }
</style>
<h5 class="font-20 mt-15 mb-3">
    <?= ucfirst($type) ?> Licenses / NOC Type
    <a class="btn btn-info text-light float-right" href="<?= base_url('admin/kra/licenses_noc_types') ?>"><i class="fa fa-arrow-left"></i> Back </a>
</h5>
<!--Form to save data-->
<?php
$url = 'admin/kra/licenses_noc_types_save';

$attributes = [
    'class'  => 'form-horizontal',
    'id'     => 'license_NOCForm',
    'method' => 'post'
];

echo form_open_multipart($url, $attributes); ?>
<div class="card">
    <div class="card-body">
        <div class="form-group row">

            <input type="hidden" name="id" value="<?= $data->id ?? 0 ?>">
            <div class="col-md-6">
                <label for="title" class="control-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" placeholder="Enter title" class="form-control" id="title" value="<?= $data->title ?? '' ?>" />
            </div>
        </div>
        <div class="form-group row">
            <div class="col-md-6">
                <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                <select class='form-control select2Permission' id="status" name="status">
                    <option value='1'>Active</option>
                    <option value='0' <?= (($data->status ?? '1') == 0) ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" id="save_btn" class="btn btn-success">Save</button>
        </div>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->

<!--JQuery-->
<script>
    $(function() {

        $('#license_NOCForm').submit(function(e) {

            let isValid = true;
            let firstInvalidField = null;

            $('.error-msg').remove();
            $('.invalid_input').removeClass('invalid_input');

            // required fields
            $('#title').each(function() {

                if ($.trim($(this).val()) == '') {

                    $(this).addClass('invalid_input');

                    let $error = $('<small class="text-danger error-msg">This field is required</small>');

                    $(this).after($error);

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
        $('#license_NOCForm input, #license_NOCForm textarea').on(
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

</script>