<a href="<?php echo site_url('admin/expense/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">
    <?php if ($id < 0) {
        echo "Add";
    } else {
        echo "Update";
    }
    echo " ";
    echo str_replace('_', ' ', 'Expense'); ?></h5>
<!--Form to save data-->
<?php echo form_open_multipart('admin/expense/save/' . $expense['id'], array("class" => "form-horizontal", "id" => "expenseForm")); ?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-8">
                <?php
                $branchId = getBranch();
                if ($branchId == 0) {
                ?>
                    <label for="Branch" class="control-label">Branch</label>
                    <?php
                    $this->CI->load->model('Branch_model');
                    $dataArr = $this->CI->Branch_model->get_all_branch();
                    ?>
                    <select name="branch_id" id="branch_id" class="form-control selectPicker">
                        <option value="">--Select--</option>
                        <?php for ($i = 0; $i < count($dataArr); $i++) { ?>
                            <option value="<?= $dataArr[$i]['id'] ?>"
                                <?php if ($expense['branch_id'] == $dataArr[$i]['id']) {
                                    echo "selected";
                                } ?>><?= $dataArr[$i]['name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                <?php } else { ?>
                    <input name="branch_id" type="hidden" value="<?php echo $branchId; ?>">
                <?php } ?>
            </div>
        </div>
        <?php /*
        <div class="form-group">
            <label for="Category" class="col-md-4 control-label">Category</label>
            <div class="col-md-8">
                <?php
                $this->CI->load->model('Expense_category_model');
                $categoryArr = $this->CI->Expense_category_model->get_parent_category_list();
                //print_r($categoryArr);
                ?>
                <select name="category" id="expense_category" class="form-control" required>
                    <option value="">--Select--</option>
                    <?php
                    for ($i = 0; $i < count($categoryArr); $i++) {
                    ?>
                        <option value="<?= $categoryArr[$i]['id'] ?>" <?php if ($expense['category'] == $categoryArr[$i]['id']) {
                                                                            echo "selected";
                                                                        } ?>><?= $categoryArr[$i]['category'] ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="Category" class="col-md-4 control-label">Sub Category</label>
            <div class="col-md-8">
                <select name="sub_category" id="expense_sub_category" class="form-control">
                    <option value="">--Select--</option>
                </select>
            </div>
        </div> */ ?>
        <div class="row <?= (!isset($expense) || empty($expense)) ? 'align-items-center' : '' ?> addRow">
            <div class="form-group col-md-3">
                <label for="title" class="control-label">Expense Type <span class="text-danger">*</span></label>
                <?php /*<input type="text" name="expense[0][title]" value="<?php echo (isset($expense['title']) ? $expense['title'] : ''); ?>" placeholder="Enter Expense Type" class="form-control" id="title">*/ ?>
                <select name="expense[0][title]" class="form-control">
                    <?php $selectedTitle = html_entity_decode($expense['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    <option value="">-- Select -- <?= $expense['title'] ?? '' ?></option>
                    <option value="Groceries" <?= ($selectedTitle == "Groceries" ? 'selected' : '') ?>>Groceries</option>
                    <option value="Pantry/Refreshments" <?= ($selectedTitle == "Pantry/Refreshments" ? 'selected' : '') ?>>Pantry/Refreshments</option>
                    <option value="Stationary & Supplies" <?= ($selectedTitle == "Stationary & Supplies" ? 'selected' : '') ?>>Stationary & Supplies</option>
                    <option value="Fuel for Vehicle/Conveyance" <?= ($selectedTitle == "Fuel for Vehicle/Conveyance" ? 'selected' : '') ?>>Fuel for Vehicle/Conveyance</option>
                    <option value="Office Supplies" <?= ($selectedTitle == "Office Supplies" ? 'selected' : '') ?>>Office Supplies</option>
                    <option value="Housekeeping & Sanitation" <?= ($selectedTitle == "Housekeeping & Sanitation" ? 'selected' : '') ?>>Housekeeping & Sanitation</option>
                    <option value="Fuel & Generator Maintenance" <?= ($selectedTitle == "Fuel & Generator Maintenance" ? 'selected' : '') ?>>Fuel & Generator Maintenance</option>
                    <option value="Utility & Minor Repairs" <?= ($selectedTitle == "Utility & Minor Repairs" ? 'selected' : '') ?>>Utility & Minor Repairs</option>
                    <option value="Miscellaneous" <?= ($selectedTitle == "Miscellaneous" ? 'selected' : '') ?>>Miscellaneous</option>
                </select>
            </div>
            
            <div class="form-group col-md-3">
                <label for="bill_number" class="control-label">Expense Category <span class="text-danger">*</span></label>
                <select name="expense[0][category]" class="form-control">
                    <option value="">-- Select --</option>
                    <option value="IPD/Daycare Patient" <?= (($expense['category'] ?? '') == "IPD/Daycare Patient" ? 'selected' : '') ?>>IPD/Daycare Patient</option>
                    <option value="Office/Hospital" <?= (($expense['category'] ?? '') == "Office/Hospital" ? 'selected' : '') ?>>Office/Hospital</option>
                    <option value="Staff" <?= (($expense['category'] ?? '') == "Staff" ? 'selected' : '') ?>>Staff</option>
                    <option value="Others" <?= (($expense['category'] ?? '') == "Others" ? 'selected' : '') ?>>Others</option>
                </select>
            </div>

            <div class="form-group col-md-3">
                <label for="Amount" class="control-label">Amount <span class="text-danger">*</span></label>
                <input type="text" name="expense[0][amount]" value="<?php echo (isset($expense['amount']) ? $expense['amount'] : ''); ?>" placeholder="Enter Amount" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
            </div>

            <?php /*<div class="form-group col-md-2">
                <label for="bill_number" class="control-label">Bill Number <span class="text-danger">*</span></label>
                <input type="text" name="expense[0][bill_number]" value="<?php echo (isset($expense['bill_number']) ? $expense['bill_number'] : ''); ?>" placeholder="Enter Bill Number" class="form-control" id="bill_number">
            </div> */ ?>

            <div class="form-group col-md-3">
                <label for="bill_date" class="control-label">Bill Date <span class="text-danger">*</span></label>
                <div class="position-relative">
                    <input type="date" name="expense[0][bill_date]" value="<?php echo (isset($expense['bill_date']) ? $expense['bill_date'] : date('Y-m-d')); ?>" class="form-control">
                </div>
            </div>

            <?php /*
            <div class="form-group col-md-5">
                <label for="document" class="control-label">Upload Document</label>
                <input type="file" name="expense[0][document]" value="" class="form-control-file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" />
                <?php if(isset($expense['file']['file_name']) && !empty($expense['file']['file_name'])) { ?> 
                    <?php if($expense['file']['is_aws']=='yes') { ?>
	                    <img src="<?php  echo awsBucketUrl . 'expense/' . $expense['file']['file_name']; ?>" alt="<?= $expense['file']['file_name'] ?>" style="width:100px; margin-top: 4px;">
	                <?php } else { ?>
		                <img src="<?= base_url("public/uploads/expense/") . $expense['file']['file_name'] ?>" alt="<?= $expense['file']['file_name'] ?>" style="width:100px; margin-top: 4px;">
		            <?php } ?>
                <?php } ?>
            </div> */ ?>

            <div class="form-group col-md-5">
                <label for="document" class="control-label">Upload Document</label>

                <input
                    type="file"
                    name="expense[0][document]"
                    class="form-control-file"
                    accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx"
                />

                <?php
                if (!empty($expense['file']['file_name'])) {

                    $fileName = $expense['file']['file_name'];
                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                    $fileUrl = ($expense['file']['is_aws'] ?? 'no') === 'yes'
                        ? awsBucketUrl . 'expense/' . $fileName
                        : base_url('public/uploads/expense/') . $fileName;

                    $fileUrl = html_escape($fileUrl);
                    $safeFileName = html_escape($fileName);

                    $noImage = html_escape(base_url('public/uploads/no_image.jpg'));

                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                ?>

                    <div class="mt-2">

                        <?php if (in_array($extension, $imageExtensions, true)) { ?>

                            <!-- Image Preview -->
                            <a href="<?= $fileUrl ?>" target="_blank" rel="noopener noreferrer">
                                <img
                                    src="<?= $fileUrl ?>"
                                    alt="<?= $safeFileName ?>"
                                    style="width:100px; max-height:100px; object-fit:contain; border:1px solid #ddd; border-radius:5px; padding:4px;"
                                    onerror="this.onerror=null;this.src='<?= $noImage ?>';"
                                >
                            </a>

                        <?php } elseif ($extension === 'pdf') { ?>

                            <!-- PDF Preview -->
                            <a href="<?= $fileUrl ?>" target="_blank" rel="noopener noreferrer"
                            class="d-inline-flex align-items-center text-danger">

                                <i class="fa fa-file-pdf-o fa-2x mr-2"></i>
                                <span>View PDF</span>

                            </a>

                        <?php } elseif (in_array($extension, ['doc', 'docx'], true)) { ?>

                            <!-- Word Document Preview -->
                            <a href="<?= $fileUrl ?>" target="_blank" rel="noopener noreferrer"
                            class="d-inline-flex align-items-center text-primary">

                                <i class="fa fa-file-word-o fa-2x mr-2"></i>
                                <span>View Document</span>

                            </a>

                        <?php } else { ?>

                            <!-- Other File -->
                            <a href="<?= $fileUrl ?>" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-file-o fa-2x"></i>
                                View File
                            </a>

                        <?php } ?>

                    </div>

                <?php } ?>
            </div>

            <div class="form-group col-md-5">
                <label for="remark" class="control-label">Remark</label>
                <input type="text" name="expense[0][remark]" value="<?php echo (isset($expense['remark']) ? $expense['remark'] : ''); ?>" placeholder="Enter Remarks" class="form-control" />
            </div>

            <?php if (!isset($expense) && empty($expense)) { ?>
                <div class="col-md-2" style="margin-top: 10px;">
                    <button type="button" class="btn btn-success text-light w-100" style="padding: 3px 8px;" id="add_more"><i class="fa fa-plus"></i> Add More </button>
                </div>
            <?php } ?>
        </div>

        <div class="form-group">
            <button type="submit" id="save_btn" class="btn btn-success text-light"><?php if (empty($expense['id'])) { ?>Save<?php } else { ?>Update<?php } ?></button>
        </div>
    </div>
</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->
<!--JQuery-->
<script>
    let rowCount = 0;
    $('#add_more').on('click', function() {

        rowCount++;

        let $row = $('.addRow:first').clone();

        // Clear errors labels
        $row.find('.error-msg').remove();

        // Clear input values (except bill date)
        $row.find('input, select').each(function() {

            if ($(this).attr('type') !== 'date') {
                $(this).val('');
            }

            // Update name: expense[0][field] -> expense[rowCount][field]
            let name = $(this).attr('name');
            if (name) {
                name = name.replace(/expense\[\d+\]/, 'expense[' + rowCount + ']');
                $(this).attr('name', name);
            }
        });

        // Give unique IDs & label for
        $row.find(':input').each(function() {
            let id = $(this).attr('id');
            if (id) {
                let newId = id + '_' + rowCount;
                $(this).attr('id', newId);
                $row.find('label[for="' + id + '"]').attr('for', newId);
            }
        });

        // Set wrapper ID
        $row.attr('id', 'expenseRow_' + rowCount);

        // Replace Add button with Delete button
        $row.find('.col-md-2:last').html(`
            <button
                type="button"
                class="btn btn-danger text-light w-100"
                style="padding:3px 8px;"
                onclick="removeDiv('expenseRow_${rowCount}')">
                <i class="fa fa-trash"></i> Delete
            </button>
        `);

        $('.addRow:last').after($row);

    });

    function removeDiv(id) {
        $('#' + id).remove();
    }

    $('.selectPicker').select2();

    // Remove validation on typing
    $(document).on('keyup input', '.invalid_input', function() {
        if ($(this).val() === '') {
            return;
        }
        $(this)
            .removeClass('invalid_input')
            .next('.error-msg')
            .remove();
    });

    // Remove validation on select change
    $(document).on('change', 'select.select2-hidden-accessible', function() {

        $(this).removeClass('invalid_input');

        $(this).parent().find('.error-msg').remove();

    });

    $(function() {

        $('#expenseForm').submit(function(e) {

            let isValid = true;
            let firstInvalidField = null;

            $('.error-msg').remove();
            $('.invalid_input').removeClass('invalid_input');

            // Branch (if visible)
            if ($('#branch_id').length && $.trim($('#branch_id').val()) === '') {

                $('#branch_id').addClass('invalid_input');

                $('#branch_id').parent().append(
                    '<small class="text-danger error-msg">Branch is required</small>'
                );

                firstInvalidField = $('#branch_id');
                isValid = false;
            }

            // Validate every expense row (old + dynamically added)
            $('.addRow').each(function() {

                $(this).find(
                    'input[name$="[title]"], ' +
                    'input[name$="[amount]"], ' +
                    'input[name$="[bill_number]"], ' +
                    'input[name$="[bill_date]"]'
                ).each(function() {

                    if ($.trim($(this).val()) === '') {

                        $(this)
                            .addClass('invalid_input')
                            .after('<small class="text-danger error-msg">This field is required</small>');

                        if (firstInvalidField === null) {
                            firstInvalidField = $(this);
                        }

                        isValid = false;
                    }

                });

            });

            // Document validation - Allowed types and maximum 2 MB
            $(this).find('input[type="file"][name$="[document]"]').each(function () {

                const file = this.files[0];

                if (!file) return; // Optional document

                const maxSize = 2 * 1024 * 1024; // 2 MB

                const allowedExtensions = [
                    'jpg', 'jpeg', 'png', 'gif',
                    'webp', 'pdf', 'doc', 'docx'
                ];

                const extension = file.name.split('.').pop().toLowerCase();

                let errorMessage = '';

                // Validate file extension
                if (!allowedExtensions.includes(extension)) {
                    errorMessage = 'Only JPG, JPEG, PNG, GIF, WEBP, PDF, DOC and DOCX files are allowed.';
                }

                // Validate file size
                else if (file.size > maxSize) {
                    errorMessage = 'Document size must not exceed 2 MB.';
                }

                if (errorMessage) {

                    $(this)
                        .addClass('invalid_input')
                        .after(
                            $('<small class="text-danger error-msg"></small>')
                                .text(errorMessage)
                        );

                    if (firstInvalidField === null) {
                        firstInvalidField = $(this);
                    }

                    isValid = false;
                }

            });

            if (firstInvalidField) {
                firstInvalidField.focus();
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            $('#save_btn').prop('disabled', true);

        });

    });
</script>