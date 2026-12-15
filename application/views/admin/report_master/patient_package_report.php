<!--Patient Package report start-->
<div class="col-md-4" id="patient_package_report" style="display: none;">
    <div class="card px-3 card-min-height" id="patient_package_report-card-box">
        <div class="card-body">
            <?php echo form_open_multipart('admin/masterReport/patient_package_report_export_queue/', array("class" => "form-horizontal", "name" => "report_download")); ?>
            <?php /* <input type="hidden" name="branch_id" id="patient_package_report_branch"> */ ?>
            <h4 class="mb-4 font-weight-bold text-center">Patient Package Report</h4>
            <div class="row mb-3">
                <div class="card-min-height">
                    <div class="row ">
                        <div class="col-md-12 report-col mb-3">
                            <?php
                            $branchId = getBranch();
                            if ($branchId == 0) {
                                $this->CI->load->model('Branch_model');
                                $branchArr = $this->CI->Branch_model->get_all_branch();

                            ?>
                                <label for="patient_package_report_132" class="control-label font-16">Branch</label>
                                <select name="branch_id" id="patient_package_report_132" class="form-control selBranch">
                                    <option value="">--Select Branch--</option>
                                    <?php
                                    for ($i = 0; $i < count($branchArr); $i++) {
                                        if ($branchArr[$i]['status'] == "active") {
                                    ?>
                                            <option value="<?= $branchArr[$i]['id'] ?>"><?= $branchArr[$i]['name'] ?></option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            <?php
                            } else {
                                echo '<input name="branch_id" id="patient_package_report_132" type="hidden" value="' . $branchId . '">';
                            }
                            ?>
                        </div>
                        <div class="col-md-12 report-col mb-3">
                            <label for="export_type" class="control-label font-16">Export File </label>
                            <select name="export_type" class="form-control">
                                <option value="EXCEL">EXCEL</option>
                            </select>
                        </div>
                        <div class="col-md-12 report-col mb-0">
                            <label for="report_date" class="control-label font-16">Date</label>
                            <select name="report_date" id="patient_package_report_report_date11" onchange="patientReportExportDateChange('patient_package_report_report_date11',132)" class="form-control w-100" required>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="date_range">Date Range</option>
                            </select>
                        </div>
                        <div class="col-md-12 report-col report-right">
                            <div id="report_date_range132" class="report_date_range_div" style="display:none">
                                <input type="text" name="start_date" id="report_start_date132" value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                                <input type="text" name="end_date" id="report_end_date132" value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success mx-auto text-center d-block cst-button">Download</button>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<!--Patient Package report end-->