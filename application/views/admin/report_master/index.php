<!--Report selection option -->
<style>.table td, .table th { padding: 8px 3px !important; font-size: 12px !important;}</style>
<?php  
  $branchId=$this->session->userdata('login_branch');
  $report=$this->session->userdata('report');
  $branch_id=$this->session->userdata('branch_id');
  $loginUserID=$this->session->userdata('id');
  $userGroupID=$this->session->userdata('group_id');
?>
<div class="row  mb-5">
<div class="col-md-2"><h5 class="font-20">Report</h5></div>
<?php if($branchId==0){ ?>
<!-- <div class="col-md-3">
   <?php
	   //$this->CI->load->model('Branch_model');
	   //$dataArrBracnh = $this->CI->Branch_model->get_all_branch();

	?>
	 <select name="branch_id"  id="report_branch_id"  class="form-control">
		<option value="">--Select Branch--</option>
		<?php
		
		 for($i=0;$i<count($dataArrBracnh);$i++)
		 {
		?>
		<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($dataArrBracnh[$i]['id']==$branch_id) echo "selected";?>><?=$dataArrBracnh[$i]['name']?></option>
		<?php }	?>
	 </select>
</div> -->
<?php } 

$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
if($configArr['report']=='on'){
//|| $userGroupID==17  
$report_time=explode('-',$configArr['report_time']);
$curTime=date('H:i');

if($curTime < $report_time[0] || $curTime > $report_time[1] || $this->session->userdata('group_id')==17){  
?>
<div class="col-md-3">
       <input type="hidden" name="userID" id="userID" value="<?=$loginUserID?>">
       <select name="select_report" id="select_report" class="form-control selecttool">
		    <option value="">---- Select Report ----</option>
			<?php if($this->session->userdata('group_id')==17 || $this->session->userdata('group_id')==1 || $this->session->userdata('group_id')==32){ ?>
				
				<option value="report_11" <?php if($report=='report_11') echo "selected";?>>Retail Sales Order Report</option>
				<option value="report_12" <?php if($report=='report_12') echo "selected";?>>Retail Sales Report</option>
				<option value="report_16" <?php if($report=='report_16') echo "selected";?>>Retails sales Service Report</option>
				<option value="report_14" <?php if($report=='report_14') echo "selected";?>>Refund Orders Report</option>
				<option value="report_13" <?php if($report=='report_13') echo "selected";?>>Refund Products Report</option>
				<option value="report_18" <?php if($report=='report_18') echo "selected";?>>Patient Register Report</option>
				<option value="report_19" <?php if($report=='report_19') echo "selected";?>>COD/Prepaid/Advance/Orders Sales</option>
				<option value="report_20" <?php if($report=='report_20') echo "selected";?>>Old-New Patient Register Report</option>
				<option value="Shuddhi_Sankalp_Report" <?php if($report=='Shuddhi_Sankalp_Report') echo "selected";?>>Shuddhi Sankalp Report</option>
				<option value="Shuddhi_Sankalp_Ledger_Report" <?php if($report=='Shuddhi_Sankalp_Ledger_Report') echo "selected";?>>Shuddhi Sankalp Ledger Report</option>
				<option value="Madhumeh_Mukt_Bharat_Program_Report" <?php if($report=='Madhumeh_Mukt_Bharat_Program_Report') echo "selected";?>>Madhumeh Mukt Bharat Program Report</option>
				<option value="report_30" <?php if($report=='report_30') echo "selected";?>>IPD Shuddhi Sankalp Report</option>
				<option value="report_29" <?php if($report=='report_29') echo "selected";?>>Advanced Amount Report</option>
				<option value="report_33" <?php if($report=='report_33') echo "selected";?>>Patient Visit Detail Report</option>
				<option value="report_9" <?php if($report=='report_9') echo "selected";?>>Patient Referral Report</option>
				<option value="report_35" <?php if($report=='report_35') echo "selected";?>>All in One Patient Report</option>
				<option value="report_36" <?php if($report=='report_36') echo "selected";?>>Occupied Bed Report</option>
      		     <option value="report_37" <?php if($report=='report_37') echo "selected";?>>Occupied Bed Past Report</option>
				 <option value="report_27" <?php if($report=='report_27') echo "selected";?>>Branch Consultancy Report</option>
		    <?php }elseif($this->session->userdata('group_id')==5 || $this->session->userdata('group_id')==7 ) {  ?>
		    	<option value="report_29" <?php if($report=='report_29') echo "selected";?>>Advanced Amount Report</option>
				<option value="report_11" <?php if($report=='report_11') echo "selected";?>>Retail Sales Order Report</option>
				<option value="report_12" <?php if($report=='report_12') echo "selected";?>>Retail Sales Report</option>
				<option value="report_13" <?php if($report=='report_13') echo "selected";?>>Refund Products Report</option>
				<option value="report_15" <?php if($report=='report_15') echo "selected";?>>Patient Free Medicine Report</option>
				<option value="report_19" <?php if($report=='report_19') echo "selected";?>>COD/Prepaid/Advance/Orders Sales</option>
				<option value="report_20" <?php if($report=='report_20') echo "selected";?>>Old-New Patient Register Report</option>
				<option value="report_22" <?php if($report=='report_22') echo "selected";?>>Patient Registration Report</option>
				<option value="detail_registration" <?php if($report=='detail_registration') echo "selected";?>>Patient Detail Registration Report</option>
				<option value="report_1" <?php if($report=='report_1') echo "selected";?>>Patient Round Sheet</option>
				<option value="Shuddhi_Sankalp_Report" <?php if($report=='Shuddhi_Sankalp_Report') echo "selected";?>>Shuddhi Sankalp Report</option>
				<option value="Madhumeh_Mukt_Bharat_Program_Report" <?php if($report=='Madhumeh_Mukt_Bharat_Program_Report') echo "selected";?>>Madhumeh Mukt Bharat Program Report</option>
				
				<option value="report_31" <?php if($report=='report_31') echo "selected";?>>Doctor Visit Report</option>
				<option value="Shuddhi_Sankalp_Ledger_Report" <?php if($report=='Shuddhi_Sankalp_Ledger_Report') echo "selected";?>>Shuddhi Sankalp Ledger Report</option>
				<option value="report_33" <?php if($report=='report_33') echo "selected";?>>Patient Visit Detail Report</option>
				<option value="report_30" <?php if($report=='report_30') echo "selected";?>>IPD Shuddhi Sankalp Report</option>
				<option value="report_34" <?php if($report=='report_34') echo "selected";?>>Patient Package Advance Amount Report</option>
                <option value="report_26" <?php if($report=='report_26') echo "selected";?>>Patient Order Sale Report</option>
				
				<?php 

				if($loginUserID==202){ ?>
				<option value="report_30" <?php if($report=='report_30') echo "selected";?>>IPD Shuddhi Sankalp Report</option>
				<?php } ?>
        <!-- <option value="report_23" <?php //if($report=='report_23') echo "selected";?>>Patient Diet Report</option> -->
		    <?php  }elseif($this->session->userdata('group_id')==0){ ?>
				<option value="report_20" <?php if($report=='report_20') echo "selected";?>>Old-New Patient Register Report</option>
			<?php }elseif($this->session->userdata('group_id')==8){ ?>
		    <option value="report_27" <?php if($report=='report_27') echo "selected";?>>Branch Consultancy Report</option>
		    <?php }elseif($this->session->userdata('group_id')==24){ ?>
		     <!--option value="report_28" <?php if($report=='report_28') echo "selected";?>>Clinic Summary</option-->
		     <option value="Shuddhi_Sankalp_Report" <?php if($report=='Shuddhi_Sankalp_Report') echo "selected";?>>Shuddhi Sankalp Report</option>
		     <option value="Madhumeh_Mukt_Bharat_Program_Report" <?php if($report=='Madhumeh_Mukt_Bharat_Program_Report') echo "selected";?>>Madhumeh Mukt Bharat Program Report</option>
		     <option value="report_11" <?php if($report=='report_11') echo "selected";?>>Retail Sales Order Report</option>
			 <option value="report_12" <?php if($report=='report_12') echo "selected";?>>Retail Sales Report</option>
		     <option value="report_22" <?php if($report=='report_22') echo "selected";?>>Patient Registration Report</option>
		     <option value="detail_registration" <?php if($report=='detail_registration') echo "selected";?>>Patient Detail Registration Report</option>
			 <option value="report_27" <?php if($report=='report_27') echo "selected";?>>Branch Consultancy Report</option>
		     	  <option value="report_31" <?php if($report=='report_31') echo "selected";?>>Doctor Visit Report</option>
		    <?php  }elseif($this->session->userdata('group_id')==22){ ?>
		    <option value="report_23" <?php if($report=='report_23') echo "selected";?>>Patient Diet Report</option>
			<?php } else{ ?>
			<option value="report_1" <?php if($report=='report_1') echo "selected";?>>Patient Round Sheet</option>
			<!-- <option value="report_2" <?php if($report=='report_2') echo "selected";?>>Patient Diagnosis Report</option> -->
			<option value="report_3" <?php if($report=='report_3') echo "selected";?>>Naturopathy Staff Sheet</option>
			<option value="report_4" <?php if($report=='report_4') echo "selected";?>>Bed Status Report</option>
			<option value="report_5" <?php if($report=='report_5') echo "selected";?>>Room Availability Report</option>
			<option value="report_6" <?php if($report=='report_6') echo "selected";?>>Financial Report</option>
			<option value="report_7" <?php if($report=='report_7') echo "selected";?>>Discount & Approval Financial Report</option>
			<option value="report_8" <?php if($report=='report_8') echo "selected";?>>Patient Diagnosis Report</option>
			<option value="report_9" <?php if($report=='report_9') echo "selected";?>>Patient Referral Report</option>
			<option value="report_10" <?php if($report=='report_10') echo "selected";?>>Branch Expense Report</option>
			<option value="report_11" <?php if($report=='report_11') echo "selected";?>>Retail Sales Order Report</option>
			<option value="report_12" <?php if($report=='report_12') echo "selected";?>>Retail Sales Report</option>
			<option value="report_13" <?php if($report=='report_13') echo "selected";?>>Refund Products Report</option>
			<option value="report_14" <?php if($report=='report_14') echo "selected";?>>Refund Orders Report</option>
			<option value="report_15" <?php if($report=='report_15') echo "selected";?>>Patient Free Medicine Report</option>
			<option value="report_16" <?php if($report=='report_16') echo "selected";?>>Retails sales Service Report</option>
			<option value="report_17" <?php if($report=='report_17') echo "selected";?>>Patient Wise Sales Summaries Report</option>
			<option value="report_19" <?php if($report=='report_19') echo "selected";?>>COD/Prepaid/Advance/Orders Sales</option>
			<option value="report_20" <?php if($report=='report_20') echo "selected";?>>Old-New Patient Register Report</option>
			<option value="report_22" <?php if($report=='report_22') echo "selected";?>>Patient Registration Report</option>
			<option value="detail_registration" <?php if($report=='detail_registration') echo "selected";?>>Patient Detail Registration Report</option>
      		<option value="report_23" <?php if($report=='report_23') echo "selected";?>>Patient Diet Report</option>
			<option value="report_24" <?php if($report=='report_24') echo "selected";?>>Patient Entry Report</option>
      		<option value="report_25" <?php if($report=='report_25') echo "selected";?>>OPD SLA Report</option>
      		<option value="report_36" <?php if($report=='report_36') echo "selected";?>>Occupied Bed Report</option>
      		<option value="report_37" <?php if($report=='report_37') echo "selected";?>>Occupied Bed Past Report</option>
      		<option value="Shuddhi_Sankalp_Report" <?php if($report=='Shuddhi_Sankalp_Report') echo "selected";?>>Shuddhi Sankalp Report</option>
      		<option value="Madhumeh_Mukt_Bharat_Program_Report" <?php if($report=='Madhumeh_Mukt_Bharat_Program_Report') echo "selected";?>>Madhumeh Mukt Bharat Program Report</option>
			<option value="report_31" <?php if($report=='report_31') echo "selected";?>>Doctor Visit Report</option>
			<option value="report_35" <?php if($report=='report_35') echo "selected";?>>All in One Patient Report</option>
      		<?php if($this->session->userdata('group_id')==1 || $this->session->userdata('group_id')==2){ ?>
      		<option value="report_34" <?php if($report=='report_34') echo "selected";?>>Patient Package Advance Amount Report</option>
			<option value="report_26" <?php if($report=='report_26') echo "selected";?>>Patient Order Sale Report</option>
            <option value="report_27" <?php if($report=='report_27') echo "selected";?>>Branch Consultancy Report</option>

            <!--option value="report_28" <?php if($report=='report_28') echo "selected";?>>Clinic Summary</option-->
            <!-- <option value="report_21" <?php if($report=='report_21') echo "selected";?>>Shuddhi Sankalp Report</option> -->
			<option value="Shuddhi_Sankalp_Ledger_Report" <?php if($report=='Shuddhi_Sankalp_Ledger_Report') echo "selected";?>>Shuddhi Sankalp Ledger Report</option>
            <option value="report_30" <?php if($report=='report_30') echo "selected";?>>IPD Shuddhi Sankalp Report</option>
            <option value="report_29" <?php if($report=='report_29') echo "selected";?>>Advanced Amount Report</option>
            <option value="report_31" <?php if($report=='report_31') echo "selected";?>>Doctor Visit Report</option>
            <option value="report_33" <?php if($report=='report_33') echo "selected";?>>Patient Visit Detail Report</option>
            <option value="report_35" <?php if($report=='report_35') echo "selected";?>>All in One Patient Report</option>
			<?php } ?>
		<?php } 
		
		$isFranchise = [];
			if($franchiseBranch){
				foreach($franchiseBranch as $key => $value){
					$isFranchise[] = $value['branch_id'];
				}
			}


			if((@is_array($this->session->userdata('login_branch'),$isFranchise) || $this->session->userdata('group_id')==7 || $this->session->userdata('branch_id')==0)){ ?>				<option value="Franchise_Sales_Order_Report" <?php if($report=='Franchise_Sales_Order_Report') echo "selected";?>>Franchise Sales Order Report</option>
			<?php } ?>
				<option value="Patient_Discharge" <?php if($report=='Patient_Discharge') echo "selected";?>>Patient Discharge</option>
				<option value="Patient_Discharge_Summary" <?php if($report=='Patient_Discharge_Summary_(By_Date)_report') echo "selected";?>>Patient Discharge Summary (By Date)</option>
			<?php $ssIPDdiAccess = [111, 509, 703];  if( in_array(_allSession('id'), $ssIPDdiAccess)){
					$selected = ($report=='Shuddhi_Sankalp_IPD_Doctors_Incentives')?'selected':'';
					$selectedClose = ($report=='Shuddhi_Sankalp_closing')?'selected':'';
					echo "<option value='Shuddhi_Sankalp_IPD_Doctors_Incentives' {$selected} >Shuddhi Sankalp IPD Doctors' Incentives</option>";
					echo "<option value='Shuddhi_Sankalp_closing' {$selectedClose} >Packages Closed IPD</option>";
			} 

			$accessReport = [0, 1, 17, 5, 7, 24];

			if( in_array(_allSession('group_id'), $accessReport) ){
				$selected = ($report=='Jeena_Sikho_Wallet')?'selected':'';
				$selectedLedger = ($report=='Jeena_Sikho_Ledger_Wallet')?'selected':'';
				$selectedLedger = ($report=='Jeena_Sikho_Ledger_Wallet_Updated')?'selected':'';
				$selectedDepo = ($report=='Wallet_Payment_Deposit')?'selected':'';
				$selectedAdv = ($report=='Wallet_Advance_Report')?'selected':'';
				$selectedAdv = ($report=='Patient_Wise_Payment_Detail_Report')?'selected':'';

				echo "<option value='Jeena_Sikho_Wallet' {$selected} >Jeena Sikho Wallet</option>";
				echo "<option value='Jeena_Sikho_Wallet_Updated' {$selected} >Jeena Sikho Wallet Updated</option>";
				echo "<option value='Jeena_Sikho_Ledger_Wallet' {$selectedLedger} >Jeena Sikho Ledger Wallet</option>";
				echo "<option value='Wallet_Payment_Deposit' {$selectedDepo}>Wallet Payment Deposit</option>";
				echo "<option value='Wallet_Advance_Report' {$selectedAdv}>Wallet Advance Report</option>";
				echo "<option value='Patient_Wise_Payment_Detail_Report' {$selectedAdv}>Patient Wise Payment Detail</option>";
			}

			$ssdiAccess = [203, 111, 509];  
			if( in_array(_allSession('id'), $ssdiAccess) || _allSession('branch_id') == 0 ){
				$selected = ($report=='Shuddhi_Sankalp_Doctors_Incentives')?'selected':'';
				$selectedClose = ($report=='Shuddhi_Sankalp_closing')?'selected':'';
				echo "<option value='Shuddhi_Sankalp_Doctors_Incentives' {$selected} >Shuddhi Sankalp Doctors' Incentives</option>";
				echo "<option value='Shuddhi_Sankalp_closing' {$selectedClose} >Packages Closed</option>";
			}

			if(in_array(_allSession('group_id'), [32, 8, 7])){
				$slc = ($report == 'report_35')?'selected': '';
				echo "<option value='report_35' {$slc} >All in One Patient Report</option>";
			}
			if(in_array(_allSession('group_id'), [17, 0]) || in_array(_allSession('id'), [509]) ){
				$slc = ($report == 'draft_billing')?'selected': '';
				echo "<option value='draft_billing' {$slc} >Draft Billing Invoices</option>";
			}

			$accessReport = [0, 1, 17, 5, 7, 24];
			if( in_array(_allSession('group_id'), $accessReport) ){
				$selected = ($report=='draft_billing_unreviewed')?'selected':'';
				echo "<option value='draft_billing_unreviewed' {$selected} >Draft Unbilled</option>";
			}
			if( in_array(_allSession('group_id'), $accessReport) ){
				$selected = ($report=='draft_billing_master')?'selected':'';
				echo "<option value='draft_billing_master' {$selected} >Draft Billing</option>";
			}
			$accessReport = [0, 1];
			if( in_array(_allSession('group_id'), $accessReport)){
				$selected = ($report=='doctor_refferal_report')?'selected':'';
				echo "<option value='doctor_refferal_report' {$selected} >Doctor Refferal Report</option>";
			}

			$accessReport = [1, 2, 5, 7, 8, 32];
			if( in_array(_allSession('group_id'), $accessReport)){
				echo "<option value='daily_cash_report'>Daily Cash Deposit Report</option>";
				echo '<option value="report_10">Branch Expense Report</option>';
			}

			$ssdiAccess = [203, 111, 509];
			if( in_array(_allSession('id'), $ssdiAccess) || _allSession('branch_id') == 0 ){
				$selected = ($report=='patient_package_report')?'selected':'';
				echo "<option value='patient_package_report' {$selected}>Patient Package Report</option>";
			}

			$ssdiAccess = [509,111,2455];
			$grpaccessReport=[35];
			if( in_array(_allSession('id'), $ssdiAccess) || in_array(_allSession('group_id'), $grpaccessReport)){
				$selected = ($report=='discount_approval_report')?'selected':'';
				echo "<option value='discount_approval_report' {$selected}>Discount Approval Report</option>";
			}

			$ssdiAccess = [509];
			if( in_array(_allSession('id'), $ssdiAccess)){
				$selected = ($report=='detailed_services_report')?'selected':'';
				echo "<option value='detailed_services_report' {$selected}>Detailed Services Report</option>";
			}

			include_once APPPATH. "views/ReportOptions.php";
			echo ReportOptions::dropDowns(_allSession('id'), _allSession('group_id'));

			?>
		</select>
</div>
	<?php
        }else{
          $startime = date('g:i a', strtotime($report_time['0'].':00')); 
          $endTime = date('g:i a', strtotime($report_time['1'].':00')); 
          echo "<div class='col-md-9'><h5 class='font-20 text-danger'>Report closed $startime to $endTime</h5></div>";
         }
        }else{
		  echo '<div class="col-md-9"><h5 class="font-20 text-danger">Currently Report off from Admin</h5></div>';
        }
     ?>
</div>

<?php 

include(APPPATH.'/views/admin/report_master/allReports.php');

include(APPPATH.'/views/admin/report_master/doctor_refferal_report.php');

include(APPPATH.'/views/admin/report_master/daily_cash_report.php');
include(APPPATH.'/views/admin/report_master/patient_package_report.php');

include_once APPPATH . "views/admin/report_master/draft_billing_invoice.php";

include(APPPATH.'/views/wallet/report_master/ledger.php');
include(APPPATH.'/views/wallet/report_master/JeenaSikhoLedger.php');
include(APPPATH.'/views/wallet/report_master/JeenaSikhoPaymentDeposit.php');

include(APPPATH.'/views/wallet/report_master/shudhisanklp.php');
include(APPPATH.'/views/wallet/report_master/jeenaSikhoWallet.php');
include(APPPATH.'/views/wallet/report_master/jeenaSikhoWalletUpdated.php');
include(APPPATH.'/views/wallet/report_master/JeenaSikhoPaymentDeposit.php');


include(APPPATH.'/views/blocks/master_report/franchiseSaleOrderReport.php'); 

include(APPPATH.'/views/wallet/report_master/madhumehMuktBharat.php');
include(APPPATH.'/views/wallet/report_master/SankalpIncentiveDoctor.php');
include(APPPATH.'/views/wallet/report_master/SankalpIPDIncentiveDoctor.php');
include(APPPATH.'/views/wallet/report_master/SankalpClosing.php');

include(APPPATH.'/views/blocks/master_report/patientDischargeReport.php'); 
include(APPPATH.'/views/wallet/report_master/WalletAdvanceReport.php');
include(APPPATH.'/views/blocks/master_report/patientTodayDischargeReport.php');
include(APPPATH.'/views/blocks/master_report/draft_billing_unreviewed.php');

include_once APPPATH . "views/admin/report_master/draft_billing_master.php";
include(APPPATH.'/views/admin/report_master/patient_wise_payment_detail.php'); 
include(APPPATH.'/views/admin/report_master/discount_approval.php'); 

if($template = ReportOptions::template()){
	foreach($template as $value){
		include $value;
	}
}


?>


<?php if(count($reports) > 0){
	?>
		<div class="row p-3">
			<div class="col-md-12">
				<div class="card">
					<div class="card-title p-2">
						<h4>Report Queue List</h4>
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
									<th>Report No</th>
									<th>Download</th>
								</tr>
							</thead>
							<tbody>
								<?php
								    $sr=1;
									$number = array_column($reportNumber, 'number', 'id');
									foreach ($reports as $report) {
										$report['report_type'] = ($report['report_type'] == 'draft_billing_unreviewed')?'Draft Unbilled':$report['report_type']; 
										?>
											<tr>
											    <td><?= $sr ?></td>
											    <td><?= $report['id']; ?></td>
												<td><?= ucfirst(str_replace("_", " ", $report['report_type'])); ?></td>
												<td><?= ($report['branch_id'] > 0) ? $report['branch_name'] : 'Head Office Branch'; ?></td>
												<td><?= $report['report_date']!='date_range' ? ucfirst($report['report_date']) : $report['from_date'].'-'.$report['to_date'] ?></td>
												<td><?= $report['user_name'] ?></td>
												<td><?= $report['create_at'] ?></td>
												<td class="status_<?= $report['id'] ?> text-center">
												  <?php $reportFailed = false;
												  		if ($report['is_download'] == 3 && empty($report['file_url'])) { echo "Failed"; }
												        elseif($report['is_download'] == 2 && !empty($report['file_url'])){ echo '<i class="text-success fa fa-check" aria-hidden="true"></i>'; }  
												         else { 
															if( !isset($number[$report['id']])){
																$startTime = strtotime($report['queue_start_time']);
																$currentTime = time();
																$diffInMinutes = ($currentTime - $startTime) / 60;
																
																if($diffInMinutes > 15 && !empty($report['queue_start_time'])) {
																	$reportFailed = true;
																	echo '<i class="fa fa-times text-danger" aria-hidden="true"></i>';
																}else{
																	echo '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>';
																}
															}else{
																echo ($number[$report['id']] == 1)?  
																		'<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>': 
																		$number[$report['id']];
															}	
															//echo "Queue"; 
														} ?>  													
												 </td>
												<td class="download_<?= $report['id'] ?>">
													<?php if ($report['is_download'] == 2 && !empty($report['file_url'])) { ?>
														<a style="padding: 4px 6px; border-radius: .3rem;" download href="<?= base_url('public/uploads/report_queue/' . $report['file_url']) ?>" class="btn btn-success"> <i class="fa fa-download"></i> Download</a>
													<?php }elseif($reportFailed){
														echo "<a style='padding: 4px 6px; border-radius: .3rem;' href='javascript:;' class='btn btn-danger reportFailed' data-id='{$report['id']}'> <i class='fa fa-trash'></i> Failed</a>";
														 } ?>
												</td>
											</tr>
										<?php $sr++;
										}
									?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	<?php
	}
?>

 <script>
	$('.selecttool').select2();
	 $('.selBranch').select2();
	$(document).on('change', '#select_report', function(){
	    var userid=$("#userID").val();
		$.ajax({
			url: "<?php echo base_url('admin/ajaxdata/get_user_last_queue_report') ?>",
			type: "GET",
			dataType: "json",
			data: {user_id:userid, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			success: function (response) { 
					if(response){
						if(response['queue_end_time']){
							return true;
						}else{
							//alert("Your report already in Queue, please refresh the page to download");
							//$('.col-md-4').hide()
							//return false;
						}
						
					}else{
						return true;
					}

			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(textStatus, errorThrown);
			}
		});
		
		$('.col-md-4').hide()
		$('.col-md-12.report').hide()
		let selectedValue = $(this).val()
		$(`#${selectedValue}`).show();
		$(`#${selectedValue}`).parent().addClass('p-2');
	});
	
	
	function checkReportStatus() { 
    var userid = $("#userID").val();
    $.ajax({
        url: "<?php echo base_url('admin/ajaxdata/get_queue_report_status') ?>",
        type: "GET",
        dataType: "json",
        data: {
            user_id: userid, 
            "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
        },
        success: function (response) { 
            if (response && response['file_url']) {
                // Build the selector properly
				var statusSelector = ".status_" + response['id'];
                var downloadSelector = ".download_" + response['id'];
                // Prevent duplicate links
                if ($(downloadSelector + " a").length === 0) {
					$(statusSelector).html('<i class="text-success fa fa-check" aria-hidden="true"></i>');
					$(downloadSelector).append(
						'<a style="style="padding: 4px 6px; border-radius: .3rem;" href="<?php echo base_url('public/uploads/report_queue/'); ?>' + response['file_url'] + '" target="_blank" class="btn btn-success"><i class="fa fa-download"></i> Download</a>'
					);
                }
            }
        },
        complete: function () { 
            // Schedule the next check after 50 seconds
            setTimeout(checkReportStatus, 50000); 
        }
    }); 
 }

 $(document).ready(function () { 
    setTimeout(checkReportStatus, 50000); 
 });

	$(document).on('change', '.selectPatient', function(){
		$('.patientUhid').addClass('d-none');
		if( $(this).children('option:selected').val() == 'uhid' ){
			$(this).parent().siblings('.patientUhid').removeClass('d-none');
		}
	});

	$(document).on('change', 'select[name=date_range]', function(){
		let selectedVal = $(this).children('option:selected').val()
		$('.dateRangeContainer').addClass('d-none');
		let dateRangeContainer = $(this).parent().siblings('.dateRangeContainer');
		if( selectedVal == 'date_range'){
			dateRangeContainer.removeClass('d-none');
			dateRangeContainer.find('input').prop('required', true);
		}else{
			dateRangeContainer.find('input').prop('required', false);
		}
	});

/* ========================= start report 35 ================================ */
$("#report_start_date35").datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(startDate, inst)
 {
  $("#report_end_date35").val('');
  var endDate=$("#report_end_date35").val();

  if(new Date(startDate) > new Date(endDate))
  {
      alert("Start Date must be less then end date");
    $(this).val('');
   }
  }
});

$("#report_end_date35").datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(endDate, inst)
{
var startDate=$("#report_start_date35").val();
if(new Date(endDate) < new Date(startDate))
{
   alert("End Date must be greater then start date");
 $('#report_end_date35').val('');
}
var dtrange=new Date(startDate);
 dtrange.setMonth(dtrange.getMonth() + 1);
 //dtrange.setDate(dtrange.getDate() + 9);
if(new Date(dtrange) < new Date(endDate))
{
   alert("You can select maximum 1 month date range");
 $('#report_end_date35').val('');
}
}
});
/* ========================= End report 35 ================================ */
 /* ========================= start report 21 ================================ */
$( "#report_start_date21" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date13").val('');
		  var endDate=$("#report_end_date13").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   
	    }
	});

	$( "#report_end_date21" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date21").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date21').val('');
		}
	 var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date21').val('');
		}
	 }
});

/* ========================= start report 29 ================================ */
$( "#report_start_date29" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
maxDate: 0,
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(startDate, inst)
 {
  $("#report_end_date29").val('');
  var endDate=$("#report_end_date29").val();

  if(new Date(startDate) > new Date(endDate))
  {
      alert("Start Date must be less then end date");
    $(this).val('');
   }
  }
});

$( "#report_end_date29" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
maxDate: 0,
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
    {
    var startDate=$("#report_start_date29").val();
    if(new Date(endDate) < new Date(startDate))
    {
       alert("End Date must be greater then start date");
     $('#report_end_date29').val('');
    }
var dtrange=new Date(startDate);
 dtrange.setMonth(dtrange.getMonth() + 1);
 //dtrange.setDate(dtrange.getDate() + 9);
 if(new Date(dtrange) < new Date(endDate))
  {
   alert("You can select maximum 1 month date range");
   $('#report_end_date29').val('');
  }
 }
});
/* ========================= End report 29 ================================ */

$( "#report_start_date33" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date33").val('');
		  var endDate=$("#report_end_date33").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   
	    }
	});

	$( "#report_end_date33" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date33").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date33').val('');
		}
	 var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date33').val('');
		}
	 }
});



let patientTypeSelector = document.getElementById('patient_wallet_type');

if( patientTypeSelector ){
    patientTypeSelector.addEventListener('change', function() {
    	let patientWalletUhid = document.getElementById('patient_wallet_uhid');
        if( this.value == 'uhid' ){
    		patientWalletUhid.classList.remove('d-none');
    	}else{
    		patientWalletUhid.classList.add('d-none');
    	}
    });
}


 $('.select_search').select2();

/* ========================= start report 30 ================================ */
$( "#report_start_date30" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date30").val('');
		  var endDate=$("#report_end_date30").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date30" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date30").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date30').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date30').val('');
		}
	 }
});

let ipdPatientTypeSelector = document.getElementById('ipd_patient_wallet_type');
if( ipdPatientTypeSelector ){
    ipdPatientTypeSelector.addEventListener('change', function() {
    	let ipdPatientWalletUhid = document.getElementById('ipd_patient_wallet_uhid');
        if( this.value == 'uhid' ){
    		ipdPatientWalletUhid.classList.remove('d-none');
    	}else{
    		ipdPatientWalletUhid.classList.add('d-none');
    	}
    });    
} 

/* ========================= start report 12 ================================ */
$( "#report_start_date19" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date19").val('');
		  var endDate=$("#report_end_date19").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date19" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date19").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date19').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date19').val('');
		}
	 }
});
			/* ========================= start report 12 ================================ */
$( "#report_start_date13" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date13").val('');
		  var endDate=$("#report_end_date13").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date13" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date13").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date13').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date13').val('');
		}
	 }
});

/* ========================= END  report 12================================ */
		/* ========================= start report 12 ================================ */
$( "#report_start_date12" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date12").val('');
		  var endDate=$("#report_end_date12").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date12" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date12").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date12').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date12').val('');
		}
	 }
});

/* ========================= END  report 12================================ */
	/* ========================= start report 11 ================================ */
$( "#report_start_date11" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date11").val('');
		  var endDate=$("#report_end_date11").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date11" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date11").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date11').val('');
		}
	 var dtrange=new Date(startDate);
 	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 10 day date range");
		 $('#report_end_date11').val('');
		}
	 }
});

/* ========================= END  report 11================================ */
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});

	$(".to_datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	    onSelect: function(endDate, inst){
			let datePicker = $(this).closest('#report_date_range5');
			if (!datePicker.length) {
				datePicker = $(this).closest('.report_date_range_div');
			}
			
			var startDate=$(".datepicker").val();
			if(typeof datePicker != 'undefined' || datePicker != null  ){
				startDate = datePicker.find('.datepicker').val();
			}
			if(new Date(endDate) < new Date(startDate)){
				alert("End Date must be greater then start date");
				$(this).val('');
			}
			var dtrange=new Date(startDate);
			dtrange.setMonth(dtrange.getMonth() + 1);
			if(new Date(dtrange) < new Date(endDate)){
				alert("You can select maximum 30 day date range");
				$(this).val('');
			}
		 }
	});

	$("form").submit(function(){
	 	var branch_id=$("#report_branch_id option:selected").val();
		var select_report=$("#select_report option:selected").val();
		if(branch_id == '' || select_report == '')
		{
			alert('Branch and Report type must be selected');
			return false;
		}else{
			return true;
		}
	});
  /* ========================= start report 22 ================================ */
  $('#report_date22').change(function() {
  	getVal = $(this).val();
  	if(getVal == "date_range") {
  		$("#report_date_range22").show();
  	} else {
  				$("#report_date_range22").hide();
  	}
  });

  $( "#report_start_date22" ).datepicker({
  		dateFormat: "yy-mm-dd",
  		changeYear: true,
  		changeMonth: true,
  		showOn: 'button',
  		buttonText: 'Show Date',
  		buttonImageOnly: true,
  		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
  		onSelect: function(startDate, inst)
  		 {
  			$("#report_end_date22").val('');
  		  var endDate=$("#report_end_date22").val();

  		  if(new Date(startDate) > new Date(endDate))
  			{
  	        alert("Start Date must be less then end date");
  		    $(this).val('');
  		   }
  	    }
  	});

  	$( "#report_end_date22" ).datepicker({
  	dateFormat: "yy-mm-dd",
  	changeYear: true,
  	changeMonth: true,
  	showOn: 'button',
  	buttonText: 'Show Date',
  	buttonImageOnly: true,
  	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
      onSelect: function(endDate, inst)
  	 {
  	 var startDate=$("#report_start_date22").val();
  	  if(new Date(endDate) < new Date(startDate))
  		{
  	     alert("End Date must be greater then start date");
  		 $('#report_end_date22').val('');
  		}
  	 var dtrange=new Date(startDate);
  	  dtrange.setMonth(dtrange.getMonth() + 1);
  	  //dtrange.setDate(dtrange.getDate() + 9);
  	  if(new Date(dtrange) < new Date(endDate))
  		{
  	     alert("You can select maximum 1 month date range");
  		 $('#report_end_date22').val('');
  		}
  	 }
  });

  /* ========================= END  report 22================================ */

  	/* ========================= start report 24 ================================ */
$('#report_date24').change(function() {
	getVal = $(this).val();
	if(getVal == "date_range") {
		$("#report_date_range24").show();
	} else {
				$("#report_date_range24").hide();
	}
});

$( "#report_start_date24" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date24").val('');
		  var endDate=$("#report_end_date24").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date24" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date24").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date24').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date24').val('');
		}
	 }
});
  	/* ========================= start report 26 ================================ */
$('#report_date26').change(function() {
	getVal = $(this).val();
	if(getVal == "date_range") {
		$("#report_date_range26").show();
	} else {
		$("#report_date_range26").hide();
	}
});

$( "#report_start_date26" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date26").val('');
		  var endDate=$("#report_end_date26").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
	    }
	});

	$( "#report_end_date26" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date26").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date26').val('');
		}
	 var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date26').val('');
		}
	 }
});

/* ========================= start report 26 ================================ */
$('#report_date27').change(function() {
 getVal = $(this).val();
 if(getVal == "date_range") {
   $("#report_date_range27").show();
 } else {
  $("#report_date_range27").hide();
 }
});

$( "#report_start_date27" ).datepicker({
   dateFormat: "yy-mm-dd",
   changeYear: true,
   changeMonth: true,
   showOn: 'button',
   buttonText: 'Show Date',
   buttonImageOnly: true,
   buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(startDate, inst)
    {
     $("#report_end_date27").val('');
     var endDate=$("#report_end_date27").val();

     if(new Date(startDate) > new Date(endDate))
     {
         alert("Start Date must be less then end date");
       $(this).val('');
      }
     }
 });

 $( "#report_end_date27" ).datepicker({
 dateFormat: "yy-mm-dd",
 changeYear: true,
 changeMonth: true,
 showOn: 'button',
 buttonText: 'Show Date',
 buttonImageOnly: true,
 buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
   onSelect: function(endDate, inst)
  {
  var startDate=$("#report_start_date27").val();
   if(new Date(endDate) < new Date(startDate))
   {
      alert("End Date must be greater then start date");
    $('#report_end_date27').val('');
   }
  var dtrange=new Date(startDate);
   //dtrange.setMonth(dtrange.getMonth() + 1);
   dtrange.setDate(dtrange.getDate() + 14);
   if(new Date(dtrange) < new Date(endDate))
   {
      alert("You can select maximum 15 days date range");
    $('#report_end_date27').val('');
   }
  }
});

/* ========================= start report 31 ================================ */
$( "#report_start_date31" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(startDate, inst)
 {
  $("#report_end_date31").val('');
  var endDate=$("#report_end_date31").val();

  if(new Date(startDate) > new Date(endDate))
  {
      alert("Start Date must be less then end date");
    $(this).val('');
   }
  }
});

$( "#report_end_date31" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(endDate, inst)
{
var startDate=$("#report_start_date31").val();
if(new Date(endDate) < new Date(startDate))
{
   alert("End Date must be greater then start date");
 $('#report_end_date31').val('');
}
var dtrange=new Date(startDate);
//dtrange.setMonth(dtrange.getMonth() + 2);
 dtrange.setDate(dtrange.getDate() + 9);
if(new Date(dtrange) < new Date(endDate))
{
   alert("You can select maximum 10 days date range");
 $('#report_end_date31').val('');
}
}
});
/* ========================= End report 31 ================================ */

/* ========================= start report 33 ================================ */
$( "#report_start_date33" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(startDate, inst)
 {
  $("#report_end_date33").val('');
  var endDate=$("#report_end_date33").val();

  if(new Date(startDate) > new Date(endDate))
  {
      alert("Start Date must be less then end date");
    $(this).val('');
   }
  }
});

$( "#report_end_date33" ).datepicker({
dateFormat: "yy-mm-dd",
changeYear: true,
changeMonth: true,
showOn: 'button',
buttonText: 'Show Date',
buttonImageOnly: true,
buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
onSelect: function(endDate, inst)
{
var startDate=$("#report_start_date33").val();
if(new Date(endDate) < new Date(startDate))
{
   alert("End Date must be greater then start date");
 $('#report_end_date33').val('');
}
var dtrange=new Date(startDate);
// dtrange.setMonth(dtrange.getMonth() + 2);
 dtrange.setDate(dtrange.getDate() + 9);
if(new Date(dtrange) < new Date(endDate))
{
   alert("You can select maximum 10 days date range");
 $('#report_end_date33').val('');
}
}
});
/* ========================= End report 33 ================================ */

$(document).ready(function() {
	$(".doctorVisitBranch").change(function(){
			var valueSelected = $(this).val();
			 $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/get_branch_doctors') ?>",
				type: "get",
				dataType: "json",
				data: {branch_id:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					// alert(response);
					  if(response){
					      $("#doctoyVisitdoctor").html("<option value=''>--Select--</option>");
					      var arraylen = response.length;

						  for( var i = 0; i<arraylen; i++){
						   var id = response[i]['id'];
						   var name = response[i]['name'];
						   // alert("total: "+arraylen+" id: "+id+" name: "+name);
						   $("#doctoyVisitdoctor").append("<option value='"+id+"'>"+name+"</option>");
						 }
					  }else{
					   $("#doctoyVisitdoctor").html("<option value=''>--Select--</option>");
					  }

				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
	});
});

 /* ========================= start report 36 ================================ */
$( "#report_start_date36" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst)
		 {
			$("#report_end_date36").val('');
		  var endDate=$("#report_end_date36").val();

		  if(new Date(startDate) > new Date(endDate))
			{
	        alert("Start Date must be less then end date");
		    $(this).val('');
		   }
		   
	    }
	});

	$( "#report_end_date36" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    onSelect: function(endDate, inst)
	 {
	 var startDate=$("#report_start_date36").val();
	  if(new Date(endDate) < new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $('#report_end_date36').val('');
		}
	 var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  //dtrange.setDate(dtrange.getDate() + 9);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximum 1 month date range");
		 $('#report_end_date36').val('');
		}
	 }
});

$(document).on('click', '.reportFailed', function(){
	let {id} = $(this).data();
	Swal.fire({
		title: "Do you want to delete this failed report?",
		showCancelButton: true,
		confirmButtonText: "Ok",
		denyButtonText: `Cancel`
	}).then((result) => {
		if (result.isConfirmed){
			window.location.href = `<?= base_url("admin/masterReport/deleteFailedReport?report=") ?>${id}`;
		} 
	});

});


</script>
