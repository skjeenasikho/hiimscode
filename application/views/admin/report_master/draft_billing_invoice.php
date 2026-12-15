<div class="col-md-4" id="draft_billing" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/draft_billing_queue/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<input type="hidden" name="reportName[]" value="advance" />
			<h4 class="mb-4 font-weight-bold text-center">Draft Billing Invoices</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					    <div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId=$this->session->userdata('login_branch');
							    $userId=$this->session->userdata('id');
                                if( in_array($branchId, [0,7]) || in_array($userId, [202]) ){
                                 $this->CI->load->model('Branch_model');
								 $branchArr = $this->CI->Branch_model->get_all_branch();
							    ?>
							        <label for="branch_id" class="control-label font-16">Branch</label>
                                    <select name="branch_id"  id="branch_id"  class="form-control selecttool globalSelect2">
                                        <option value="0">All</option>
                                        <?php
                                            for($i=0;$i<count($branchArr);$i++)
                                            { 
                                                if($branchArr[$i]['status'] == "active"){ ?>
                                                    <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                                        <?php
                                                } 
                                            }
                                        ?>
                                    </select>
                            <?php
								}else{
								    echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
								}
                             ?>
						</div>
					 	<div class="col-md-12 report-col mb-3">
							<label for="uhid" class="control-label font-16">Patient</label>
							<select class="form-control mb-3 selectPatient" name="type">
								<option value="all">All</option>
								<option value="uhid">UHID</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-3 d-none patientUhid" id="patient_uhid">
							<label for="uhid" class="control-label font-16">UHID</label>
							<input type="text" class="form-control mb-3" name="uhid" id="uhid">
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Month</label>
							<select name="date_range" class="form-control" required>
                                <?php 
                                //, strtotime('-1 month')
                                    for ($m = 1; $m <= 12; $m++) {
                                        $selected = ($m == date('m') )?'selected': '';
                                        echo "<option {$selected} value='{$m}'>".date("F", mktime(0, 0, 0, $m, 1))."</option>";
                                    }
                                ?>
							</select>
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