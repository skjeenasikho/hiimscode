<?php
$branch_id = getBranch();
?>
<style>
    #report_form .ui-datepicker-trigger {
        position: absolute;
        right: 8px;
        top: 13px;
        transform: translateY(-50%);
    }

    @media print {
        #reportPreview {
            display: none !important;
        }
    }
</style>

<?php if (!in_array(_allSession('group_id'), [ 2]) && _allSession('login_type') != 'doctor'): ?>
    <h5 class="font-20 mt-15 mb-3">Consolidated Reports</h5>

    <form action="<?= base_url('ConsolidatedReport/queue_report') ?>" method="POST" id="report_form">
        <div class="card">
            <div class="card-body">
                <?php if (!$branch_id) { ?>
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="branch">Branch <span class="text-danger">*</span></label>
                            <select class="form-control select2Permission" id="branch_id" name="branch_id">
                                <option value="">--Select--</option>
                                <?php
                                $this->load->model('My_Model');
                                $branch = $this->My_Model->fetchAll('branch', ['branch_status' => 'active'], 'id, name');
                                if ($branch) {
                                    foreach ($branch as $key => $value) {
                                        echo "<option value='{$value->id}'>{$value->name}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                <?php } else { ?>
                    <input type="hidden" name="branch_id" value="<?= $branch_id ?>">
                <?php } ?>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="report">Report <span class="text-danger">*</span></label>
                        <select name="report" id="report" class="form-control select2Permission">
                            <option value="">--Select--</option>
                            <option value="opd_consolidated">OPD Consolidated Report</option>
                            <option value="ipd_daycare_consolidated">IPD/Daycare Consolidated Report</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="report_date" class="control-label">Report Date <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="date" name="report_date" class="form-control-static w-100 datepicker" id="report_date" readonly />
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="managers">Manager (approved by) <span class="text-danger">*</span></label>
                        <select name="manager" id="managers" class="form-control select2Permission">
                            <option value="">--Select--</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="doctors">Doctor (second approved by) <span class="text-danger">*</span></label>
                        <select name="doctor" id="doctors" class="form-control select2Permission">
                            <option value="">--Select--</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-info text-light" id="save_btn">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-title p-2 mb-0">
                <h4>Reports List</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Report ID</th>
                            <th>Report Name</th>
                            <th>Branch</th>
                            <th>Date</th>
                            <th>Created By</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($reports) > 0) {
                            $sr = 1;
                            foreach ($reports as $report) {
                        ?>
                                <tr>
                                    <td><?= $sr ?></td>
                                    <td><?= $report['id']; ?></td>
                                    <td><?= ucfirst(str_replace("_", " ", $report['report_type'])); ?></td>
                                    <td><?= ($report['branch_id'] > 0) ? $report['branch_name'] : 'Head Office Branch'; ?></td>
                                    <td><?= $report['from_date'] . '-' . $report['to_date'] ?></td>
                                    <td><?= $report['user_name'] ?></td>
                                    <td><?= $report['created_at'] ?></td>
                                    <td class="download_<?= $report['id'] ?>">
                                        <?php if ($report['is_download'] == 2 && !empty($report['file_url']) && (_allSession('id') == $report['user_id'])) { ?>
                                            <a style="padding: 4px 6px; border-radius: .3rem;" download href="<?= base_url('public/uploads/report_queue/' . $report['file_url']) ?>" class="btn btn-success"> <i class="fa fa-download"></i> Download</a>
                                        <?php } elseif (($report['first_status'] != 1 || $report['second_status'] != 1) || _allSession('id') != $report['user_id']) {
                                            echo "<a href='javascript:;' class='action-icon reportPreview' data-toggle='modal' data-target='#reportPreview' data-id='{$report['id']}'><i class='zmdi zmdi-eye'></i></a>";
                                        } ?>
                                    </td>
                                </tr>
                        <?php $sr++;
                            }
                        } else {
                            echo "<tr><th colspan='10' class='text-center'>No Reports Found.</th></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="reportPreview">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-body">
                <i class="fa fa-circle-o-notch fa-spin fa-2x"></i>
                <div>Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        <?php if ($branch_id > 0): ?>
            getBranchManagers(<?= $branch_id ?>);
            getBranchDoctors(<?= $branch_id ?>);
        <?php endif; ?>

        $(function() {

            $('#report_form').submit(function(e) {

                let isValid = true;
                let firstInvalidField = null;

                $('.error-msg').remove();
                $('.invalid_input').removeClass('invalid_input');

                // required fields
                $('#branch_id, #report, #report_date, #managers, #doctors').each(function() {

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
            $('#report_form input').on('input change', function() {

                $(this).removeClass('invalid_input');
                $(this).next('.error-msg').remove();
            });

            $('#report_form select').on('change', function() {

                $(this).removeClass('invalid_input');

                // remove error message safely
                $(this).closest('.form-group').find('.error-msg').remove();

                // if select2, also ensure UI is clean
                $(this).next('.select2-container').removeClass('invalid_input');
            });

            $('.select2Permission').select2();

        });

        $('#branch_id').on('change', function() {
            $val = $(this).val();

            getBranchManagers($val);
            getBranchDoctors($val);
        });

        $('.reportPreview').on('click', function() {
            id = $(this).attr('data-id');
            $modal = $('#reportPreview .modal-body');
            $modal.html(`<i class="fa fa-circle-o-notch fa-spin fa-2x"></i>
                <div>Loading...</div>`);

            $.ajax({
                url: "<?= base_url('ConsolidatedReport/report_table') ?>",
                data: {
                    id
                },
                success: function(html) {
                    $modal.html(html);
                }
            });
        })

    });
    $(".datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,

        maxDate: -1, // Today and all past dates allowed

        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif'
    });

    function getBranchManagers($branch_id) {
        $.ajax({
            url: "<?= base_url('ConsolidatedReport/getBranchManagers') ?>",
            data: {
                id: $branch_id
            },
            success: function(html) {
                $('#managers').html(html).trigger('change');
            }
        });
    }

    function getBranchDoctors($branch_id) {
        $.ajax({
            url: "<?= base_url('ConsolidatedReport/getBranchDoctors') ?>",
            data: {
                id: $branch_id
            },
            success: function(html) {
                $('#doctors').html(html).trigger('change');
            }
        });
    }
</script>