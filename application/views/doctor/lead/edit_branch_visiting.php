<h5 class="font-20 mb-1"> Edit Doctor Visit Request</h5>

<!-- Form to update data -->
<?php echo form_open_multipart('doctor/lead/edit_branch_visiting/' . $visit['id'], array("class" => "form-horizontal")); ?>

<div class="main-content">
    <div class="col-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="rating-header">
                    <h5>Doctor Visit Details</h5>
                </div>
                <div class="row">
                    <div class="col-md-6 mt-3">
                        <label for="branch_id" class="control-label">Visit Branch <span class="text-danger">*</span></label>
                        <?php
                        $this->CI->load->model('Branch_model');
                        $visitingBranchArr = $this->CI->Branch_model->get_all_branch();
                        ?>
                        <select name="branch_id" id="visiting_branch_id" class="form-control select_search" required>
                            <option value="">--Select--</option>
                            <?php foreach ($visitingBranchArr as $branch): ?>
                                <?php if(($branch['id'] != $visit['branch_id'])){ ?>
                                <option value="<?= $branch['id'] ?>" <?= ($branch['id'] == $visit['visit_branch_id']) ? 'selected' : '' ?>>
                                    <?= $branch['name'] ?>
                                </option>
                                <?php } ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mt-3">
                        <label for="visit_date" class="control-label">Visit Date <span class="text-danger">*</span></label>
                        <input type="text" name="visit_date"
                               value="<?= date('d-m-Y', strtotime($visit['visit_date'])) ?>"
                               class="form-control-static datepicker" autocomplete="off"
                               id="visit_date" readonly required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6 mt-3">
                        <label for="remarks" class="control-label">Purpose</label>
                        <textarea name="remarks" rows="4" cols="40" class="form-control" id="remarks"><?= html_escape($visit['remarks']) ?></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group mt-5">
                        <div class="col-sm-offset-4 col-sm-8">
                            <button type="submit" id="leadSubmit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php echo form_close(); ?>
<script>
$('.select_search').select2();

$(".datepicker" ).datepicker({
	dateFormat: 'dd-mm-yy',
	changeYear: true,
	//changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});
</script>