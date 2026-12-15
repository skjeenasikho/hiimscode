<div class="col-md-4" id="JSHealthCardMonth" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/healthPointTxnSummary',array("class"=>"form-horizontal","name"=>"report_download","method" => 'POST')); ?>
			<h4 class="mb-4 font-weight-bold text-center">JS Health Card Month</h4>
				<div class="row mb-3">
				  <div class="card-min-height">
					<div class="row ">
					    <div class="col-md-12 report-col mb-3">
							  <?php
							    $branchId = getBranch();
							    $userId   = _allSession('id');
                                if( in_array($branchId, [0,7]) || in_array($userId, [202]) ){
								    $this->CI->load->model('Branch_model');
								    $branchArr = $this->CI->Branch_model->get_all_branch();
							    ?>
							        <label for="branch_id" class="control-label font-16">Branch</label>
                                    <select name="branch_id"  id="branch_id"  class="form-control select2ReportBranch">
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
							<label for="uhid" class="control-label font-16">Type</label>
							<select name="type" class="form-control">
								<option value="month">Month</option>
								<option value="day">Day</option>
								<option value="segregation">Segregation</option>
							</select>
						</div>
						<div class="col-md-12 report-col mb-0">
							<div style="display: flex;justify-content: space-between; width: 100%;">
								<label for="uhid" class="control-label font-16" style="width: 100%;">Month/Year</label>
								<select name="month" class="form-control" required style="border-right: none; border-radius: 0;  appearance: none;-webkit-appearance: none;-moz-appearance: none;background: none;">
									<?php 
										for ($m = 1; $m <= 12; $m++) {
											$selected = ($m == date('m') )?'selected': '';
											echo "<option {$selected} value='{$m}'>".date("F", mktime(0, 0, 0, $m, 1))."</option>";
										}
									?>
								</select>
								<select name="year" class="form-control" required style="width: 100px; border-left: none; border-radius: 0; ">
									<?php 
										for ($y = 2023; $y <= date('Y'); $y++) {
											$selected = ($y == date('Y') )?'selected': '';
											echo "<option {$selected} value='{$y}'>".$y."</option>";
										}
									?>
								</select>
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