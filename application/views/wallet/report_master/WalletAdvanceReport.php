<div class="col-md-4" id="Wallet_Advance_Report" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php 
		//echo form_open_multipart('walletReport/walletAdvanceReport/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); 
		echo form_open_multipart('admin/masterReport/wallet_advance_report_queue/',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); 
		
		?>
			
			<h4 class="mb-4 font-weight-bold text-center">Wallet Advance Report</h4>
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
                                    <select name="branch_id"  id="branch_id"  class="form-control select_search">
                                        <option value=''>--Select--</option>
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
						<div class="col-md-12 report-col mb-3">
							<label for="export_type" class="control-label font-16">Export File </label>
							<select name="export_type" class="form-control">
								<option value="EXCEL">EXCEL</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<label for="report_date" class="control-label font-16">Date</label>
							<select name="date_range" class="form-control" required>
								<option value="today">Today</option>
								<option value="yesterday">Yesterday</option>
								<option value="date_range">Date Range</option>
							</select>
						</div>
                        <div class="col-md-12 report-col report-right d-none dateRangeContainer">
                            <div id="report_date_inputs">
                                <input type="text" name="start_date"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                                <input type="text" name="end_date" value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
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