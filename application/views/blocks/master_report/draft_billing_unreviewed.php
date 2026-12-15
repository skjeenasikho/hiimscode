<div class="col-md-4" id="draft_billing_unreviewed" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/draft_billing_unreviewed_queue/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
		    <input type="hidden" name="branch_id" id="report_11_branch">
			<h4 class="mb-4 font-weight-bold text-center">Draft Unbilled</h4>
				<div class="row mb-3">
				    <div class="card-min-height">
                        <div class="row">
                            <div class="col-md-12 report-col mb-3">
                                <?php
                                    $branchId = $this->session->userdata('login_branch');
                                    if($branchId==0){?>
                                        <label for="branch_id" class="control-label font-16">Branch</label>
                                        <select name="branch_id"  id="branch_id"  class="form-control select_search">
                                            <option value="">--Select Branch--</option>
                                            <?php
                                                for($i=0;$i<count($branchArr);$i++){ 
                                                    if($branchArr[$i]['status'] == "active"){ ?>
                                                        <option value="<?=$branchArr[$i]['id']?>"><?=$branchArr[$i]['name']?></option>
                                            <?php } 
                                                }
                                            ?>
                                        </select>
                                <?php
                                    }else{
                                        echo '<input name="branch_id" id="branch_id" type="hidden" value="'.$branchId.'">';
                                    }
                                ?>
                            </div>
                            <div class="col-md-12 report-col mb-0">
                                <label for="report_date" class="control-label font-16">Date</label>
                                <div id="report_date_inputs">
                                    <input type="text" name="start_date"  value="" class="form-control-static datepicker mb-3 w-70 p-1" autocomplete="off" placeholder="Start Date">
                                    <input type="text" name="end_date" value="" class="form-control-static to_datepicker w-70 p-1" autocomplete="off" placeholder="End Date">
                                </div>
                            </div>
                        </div>
					</div>
					<div class="col-md-12">
						<button type="submit" class="btn btn-success mx-auto text-center d-block cst-button text-light">Download</button>
					</div>
				</div>
			<?php echo form_close(); ?>
		</div>
    </div>
 </div>