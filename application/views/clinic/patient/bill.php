<?php
$dischargeArr = $this->CI->Patient_model->get_discharge_patient_details($patient['id']);
$patient['discharge']=$dischargeArr;
if(empty($dischargeArr)){
?>
<a  href="<?php echo site_url('clinic/patient/details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php 
}else{ ?>
<a  href="<?php echo site_url('clinic/patient/discharge_details/'.$patient['id']); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a>
<?php } ?>
<div class="padding_10 float_right">
    <!-- <button type="button" class="btn btn-info" id="show_hidden_form">Deposit Amount</button> -->
    <a href="<?php echo site_url('clinic/patient/lama/' . $patient['id']); ?>" class="btn btn-warning">LAMA</a>
</div>
<div class="clearfix"></div>
<div class="padding_10">
    <?php
	$this->CI->load->model('Registration_model');
	$patientAgDetails = $patientArr = $this->CI->Registration_model->get_patient_registration($patient['patient_id']);
	//echo $patientArr['branch_id'];
	
	$this->CI->load->model('Configuration_model');
	$configArr = $this->CI->Configuration_model->get_configuration();
	$userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
	?>
    <span><b>Patient:</b> <?php echo $patientArr['patient'] . '(' . $patientArr['uhid'] . ')'; ?> <b>Registration
            Date:</b>
        <?php echo date("d-m-Y h:i A", strtotime($patient['created_at'])); ?></span>
    <?php
$CI =& get_instance();
$CI->load->model('Branch_model');

$branchName = '';
if (!empty($patient['branch_id'])) {
    $branch = $CI->Branch_model->get_branch($patient['branch_id']);
    if (!empty($branch)) {
        $branchName = $branch['name'];
    }
}

$group_id = $CI->session->userdata('group_id');
$paymentTypeMap = [
    5 => 'medicine_order_fee',
    7 => 'service_order_fee',
    8 => 'consultancy_fee',
];
$paymentType = isset($paymentTypeMap[$group_id]) ? $paymentTypeMap[$group_id] : '';

?>
<input type="hidden" name="medBranchId" id="medBranchId" value="<?=$branch['branch_user'] ?? ''?>">
<script>
    var UHID          = "<?php echo $patientArr['uhid']; ?>";
    var patientName   = "<?php echo addslashes($patientArr['patient']); ?>";
    var patientPhone  = "<?php echo $patientArr['contact_number']; ?>";
    var payableAmount = "<?php echo $payableAmount; ?>";
    var branch        = "<?php echo $branchName; ?>";
    var paymentType        = "<?php echo $paymentType; ?>";
    var reference_id     = "<?php echo $patient['id']; ?>";
    var reference_type   = "patient";
</script>    
    <?php 
        $arogyaCoins = coins($patientArr); 
        echo $arogyaCoins['html'];
    ?>
</div>
<!--Form to save data-->
<div class="hidden_form" style="display:none;">
    <?php echo form_open_multipart('clinic/patient/bill/' . $patient['id'], array("class" => "form-horizontal")); ?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="font-20 mt-15 mb-1">Bill Details</h5>
                    <div class="form-group">
                        <label for="payment_sub_category_id" class="col-md-8 control-label">Payment Type</label>
                        <div class="col-md-10">
                            <select name="title" id="title" class="form-control" required>
                                <option value="">--Select--</option>
                                <option value="Pre Booking Amount">Pre Booking Amount</option>
                                <option value="Admission Amount">Admission Amount</option>
                                <option value="Add-on Amount">Add-on Amount</option>
                                <option value="Discharge Amount">Discharge Amount</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group ">
                        <label for="price" class="col-md-8 control-label">Price</label>
                        <div class="col-md-10">
                            <input type="text" name="price" value="" class="form-control" id="paymentCategoryPrice"
                                required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="remark" class="col-md-8 control-label">Remark</label>
                        <div class="col-md-10 mt-1">
                            <textarea name="remark" class="form-control" id="remark" rows="5"></textarea>
                        </div>
                    </div>

                </div>
                <div class="col-md-6">
                    <div id="online_payment_section">
                        <div class="form-group mt-20">
                            <label for="payment_mode" class="col-md-8 control-label">Mode of Payment</label>
                            <div class="col-md-10">
                                <select name="payment_mode" id="payment_mode" class="form-control" required>
                                    <option value="">--Select--</option>
                                    <option value="online">Online</option>
                                    <option value="offline">Offline</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group" id="online_payment_method">
                            <label for="payment_method" class="col-md-8 control-label">Payment Method</label>
                            <div class="col-md-10">
                                <select name="payment_method" id="payment_method" class="form-control" required>
                                    <option value="">--Select--</option>
                                    <option value="Paytm">Paytm</option>
                                    <option value="Google Pay">Google Pay</option>
                                    <option value="Phone Pay">Phone Pay</option>
                                    <option value="Savein">Savein</option>
                                    <option value="Netbanking">Netbanking </option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Debit cards">Debit cards</option>
                                    <option value="Credit Cards">Credit Cards</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="transaction_date" class="col-md-8 control-label">Bill Date</label>
                            <div class="col-md-10">
                                <input type="text" name="transaction_date" id="transaction_date"
                                    value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" readonly
                                    required>
                            </div>
                        </div>
                        <div class="form-group" id="online_trnsation_id">
                            <label for="transaction_id" class="col-md-8 control-label">Transaction/Reciept ID </label>
                            <div class="col-md-10">
                                <input type="text" name="transaction_id" id="transaction_id" value=""
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-4 col-sm-8">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </div>
        </div>
    </div>
    <?php echo form_close(); ?>
    <!--End of Form to save data//-->
</div>
<!--Data display of branch-->

<div class="row">
    <div class="col-md-12">
        <h5>Patient Deposit Details</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th>Payment Title</th>
                <th>Price</th>
                <th>Mode</th>
                <th>Method</th>
                <th>Transaction ID</th>
                <th>Transaction Date</th>
                <th>Status</th>
                <th>Remark</th>
                <th>Created Date</th>
                <th>Action</th>
            </tr>
            <?php
			$this->CI->load->model('Payment_model');
			$dataBill = $this->CI->Payment_model->get_patient_payment($patient['id']);
			$depositTotal = $totalDepositPrice = 0;
			if (!empty($dataBill)) {
				foreach ($dataBill as $c) { ?>
            <tr>
                <td><?php echo $c['title'] ? $c['title'] : ""; ?></td>
                <td><?php echo $depositTotal = (int) ($c['Price'] ?? 0); ?></td>
                <td><?php echo $c['mode'] ? ucfirst($c['mode']) : "N\A"; ?></td>
                <td><?php echo $c['payment_method'] ? ucfirst($c['payment_method']) : "N\A"; ?></td>
                <td><?php echo $c['transaction_id'] ? $c['transaction_id'] : "N\A"; ?></td>
                <td><?php echo $c['transaction_date'] ? $c['transaction_date'] : "N\A"; ?></td>
                <td><?php if ($c['status'] == 'unpaid') {
							echo "<span class='text-danger'>" . ucfirst($c['status']) . "</span>";
						} else {
							echo "<span class='text-success'>" . ucfirst($c['status']) . "</span>";
						} ?>
                </td>
                <td><?php echo $c['remark']; ?></td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?> </td>
                <td>
                    <?php if (!empty($depositTotal)) { ?>
                    <?php if ($c['status'] == 'paid') { ?>
                    <a href="<?php echo site_url('clinic/patient/print_patient_payment/' . $c['id']); ?>"
                        id="patient_payment_print_btn" target="_blank" class="btn btn-info"><i class="fa fa-print"></i>
                        Print</a>
                    <?php } ?>
                    <a href="<?php echo site_url('clinic/patient/edit_patient_payment/' . $patient['id'] . '/' . $c['id']); ?>"
                        class="btn btn-info"><i class="fa fa-edit"></i></a>
                    <?php } ?>
                </td>
            </tr>
            <?php $totalDepositPrice = (int) $totalDepositPrice + $depositTotal;
				}
				?>
            <tr>
                <th class="text-right"> Total Amount (₹)</th>
                <td><?php echo $totalDepositPrice; ?> </td>
            </tr>
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center"> No Deposit</th>
            </tr>
            <?php } ?>
        </table>
    </div>
    <!--  Pattient service listing start for Normal patient-->
      <!-- , 'TPA', 'TPA (Private Insurance)' -->
    <?php if (in_array($patientArr['patient_type'], ['NORMAL'])) {
		include APPPATH . "views/wallet/packageListingOnMedicine.php"; ?>
    <!--  Patient service bill start here    -->
    <div class=" mt-5 pt-1 col-md-<?= count($walletPackage) > 0 ? '8' : '12' ?>"
        style="border:2px solid; background:#f1f3fa;">
        <?php
			$this->CI->load->model('Therapy_model');
			$PatientServiceList = $this->CI->Therapy_model->get_patient_service_list($patient['id']);
			$this->CI->load->model('Patient_invoices_model');
			$serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']);
			?>
        <?php if(!in_array($patientArr['patient_type'],['TPA','TPA (Private Insurance)'])){ ?>
        <a href="<?php echo site_url('clinic/patient/service_list/' . $patient['id']); ?>"
            class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-list"></i> Add/Edit Service</a>
        <?php } ?>    
        <h5>Patient Care</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th colspan="3">Services</th>
                <th>Product Code</th>
                <th>HSN Code</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Created Date</th>
            </tr>
            <?php
				//print_r($PatientServiceList);
				$pcareTotalPrice = 0;
				if (!empty($PatientServiceList)) {
					$therapyTotalPrice = 0;
					foreach ($PatientServiceList as $PatientService) {
						?>
            <tr>
                <td colspan="3">
                    <?php echo $PatientService['service_name'] . ' (Rs.' . $PatientService['service_price'] . ')'; ?>
                </td>
                <td><?php echo $PatientService['prodcode']; ?></td>
                <td><?php echo $PatientService['hsn_code']; ?></td>
                <td> <?php echo $PatientService['service_price'] . " X " . $PatientService['total']; ?> </td>
                <td> <?php echo $therapyTotal = $PatientService['total'] * $PatientService['service_price']; ?> </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($PatientService['created_at'])); ?> </td>
            </tr>
            <?php $productP = $orignalAmount = $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
					}
					?>
            <tr>
                <th colspan="6" class="text-right"> Total Amount (₹)</th>
                <td><span id="serviceTotal"><?php echo $pcareTotalPrice + $therapyTotalPrice; ?></span></td>
            </tr>
            <tr>
                <th colspan="5" class="text-right">
                    <?php
							$dissParams = array('patient_id' => $patient['id'], 'discount_type' => 'service', 'patient_type' => 'ipd');
							$PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);
							$discount_ser_percentage = $PatientSerDiscount['discount_percentage'] ?? '';
							$discount_ser_fixed = $PatientSerDiscount['discount_fixed'] ?? '';
							$discount_ser_status = $PatientSerDiscount['status'] ?? '';
							?>
                    <?php if (!empty($discount_ser_status)) {
								if ($discount_ser_status == 'pending' || $discount_ser_status == 'cancel') {
									echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_ser_status) . '</span>';
                                    if($discount_ser_status == 'pending') {
                                        echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientSerDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
                                    }
								} else {
									echo '<span class="text-success">Discount ' . ucfirst($discount_ser_status) . '</span>';
								}
							} else {
                                /*<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $patient['id'] ?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button> */
								if(($patient['patient_panel'] != 'NORMAL') || in_array(_allSession('id'), [2130, 64])): ?>
                            <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $patient['id'], 'patient_discount_type' => 'service', 'total_amount' => $therapyTotalPrice??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
                    <?php endif; } ?>
                </th>
                <th class="text-right">
                    <?php $productP = $totalPrice = $pcareTotalPrice + $therapyTotalPrice; ?>
                    Discount <?php if (!empty($discount_ser_percentage))
								echo $discount_ser_percentage . "%"; ?> (₹)
                </th>
                <td class='discountApply'><?php if (!empty($discount_ser_percentage)) {
							echo $_discount = $totalPrice * ($discount_ser_percentage / 100);
						} else {
							echo $_discount = $discount_ser_fixed;
						} ?>
                </td>
            </tr>
            <tr>
                <th colspan="6" class="text-right"> Payable Amount (₹)</th>
                    <td><?php if($discount_ser_status=='approved') {

                                if($discount_ser_percentage) { 
                                echo $totalPayableAmt = $totalPayable= $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
                                } else {  
                                $totalPayableAmt = $totalPayable = $totalPrice - $discount_ser_fixed;
                                echo $totalPayable;
                                }
                                }else{
                                $_discount = 0;	
                                echo $totalPayableAmt = $totalPrice;
                                }
                    ?> </td>

            </tr>
            <?php
					$isServices = true;
					echo form_open_multipart('clinic/patient/print_normal_patient_care_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank", "id" => "serviceFormClinic")); ?>
            <?php include APPPATH . "views/wallet/calculationForPurchase.php"; ?>
            <tr>
                <?php if (!$walletHistory || ($outStanding > 0 && !$pendingAmount)) {
                            if( (!isset($GET_Arogya['__arogya_apply']) || !$GET_Arogya['__arogya_apply']) || $outStanding > 0  ){
                                $this->load->view('blocks/paymentTrRow', ['draftInvoice' => 'clinic/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount, 'layout' => 'serviceFormClinic']);
                            }else{ ?>
                                <td colspan="8" class="text-right">
                                    <input type="hidden" name="payment[payment_mode][]" value="arogya_points" />
                                    <input type="hidden" name="payment[payment_method][]" value="arogya_points" />
                                    <input type="hidden" name="payment[transaction_id][]" value="<?= 'arogya_'.time() ?>" />	
                                    <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
                                    <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
                                    <input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">
                                </td>
                            <?php }
						} else { ?>
                <td colspan="8" class="text-right">
                    <input type="hidden" name="payment[payment_mode][]" value="wallet" />
                    <input type="hidden" name="payment[payment_method][]" value="wallet" />
                    <input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_' . time() ?>" />
                    <!--<input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />-->
                    <!--<input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />-->
                    <?php
								$provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
								if (!$provide) { ?>
								<div class="d-flex">
                                <div>
                                    <label>Transaction Date <span class='text-danger'>*</span></label>
                                    <div class="d-flex orderCalanderIcon position-relative">
                                        <input type="text" name="payment[transaction_date][]" value="" class="form-control datepickersMedicine dateRange required" id="transation_date_<?php echo $layout; ?>" readonly>
                                        <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                    </div>
                                </div>
                                <div class="ml-2">
                                    <label>Order Date <span class='text-danger'>*</span></label>
                                    <div class="d-flex orderCalanderIcon position-relative">
                                        <input type="text" name="payment[order_date][]" value="" class="form-control datepickersMedicine dateRange required" id="order_date_<?php echo $layout; ?>" readonly >
                                        <i class="fa fa-calendar" style="position: absolute; right: 8px; font-size: 16px; top: 6px;"></i>
                                    </div>
                                </div>
                            </div>
                     <?php if(empty($patient['discharge']) && $patient['patient_panel']=='NORMAL'){ echo "<span style='color:red'>After patient discharge, service billing will be enabled.</span>"; }else{ ?>       
                    <input type="submit" name="pushOrder" class="btn btn-info text-light"
                        value="Print Inoice & Push Order" id="create_invoice_link"
                        onclick="return confirm('Are you sure?')">
                    <?php } } else {
									noteForInstallment($provide);
								} ?>
                </td>
                <?php } ?>
            </tr>
            <?php echo form_close(); ?>
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
        </table>
        <!--Paid  product invoice listing start//-->
        <?php
			if (!empty($serviceBill)) { ?>
        <h5>Service Invoice Details</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th>UHID</th>
                <th>Amount(₹)</th>
                <th>GST Amount(₹)</th>
                <th>Invoice Id</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php
					foreach ($serviceBill as $key => $c) { ?>
            <tr>
                <td><?php echo $c['uhid']; ?></td>
                <td><?php echo $c['amount_with_tax']; ?></td>
                <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
                <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?>
                </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                <td>
                    <?php if ($c['order_status'] == 'cancelled' || $c['status'] == 'cancelled') {
									echo '<span class="text-danger">Cancelled</span>';
								} else { ?>
                    <?php if (!empty($c['order_id'])) { ?>
                    <a href="<?php echo site_url('clinic/orders/invoice/' . $c['order_id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                    <?php } else { ?>
                    <a href="<?php echo site_url('clinic/invoice/service_export/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                    <?php } ?>
                    <?php } ?>
                </td>
            </tr>
            <?php if ($c['discount_amount']) { ?>
            <tr>
                <td colspan="5">
                    <h5>Invoice Dicount Details</h5>
            </tr>
            <tr>
                <th>Amount(₹)</th>
                <th>approver_name</th>
                <th>approver_mobile</th>
                <th>approver_role</th>
                <th colspan="2">Remark</th>
            </tr>
            <tr>
                <td><?php echo $c['discount_amount']; ?></td>
                <td><?php echo $c['approver_name']; ?></td>
                <td><?php echo $c['approver_mobile']; ?></td>
                <td><?php echo $c['approver_role']; ?></td>
                <td colspan="2"><?php echo $c['remark']; ?></td>
            </tr>
            <?php } ?>
            <?php } ?>
        </table>
        <?php } ?>
        <!--  product invoice listing end//-->
    </div>
    <!--  Pattient service listing end for Normal patient-->
    <?php } else { ?>
    <!--  Pattient service listing start for Panel patient-->
    <div class="col-md-12 mt-5" style="border:2px solid; background:#f1f3fa;">
        <?php
			$this->CI->load->model('Therapy_model');
			$PatientExtraTherapy = $this->CI->Therapy_model->get_patient_extra_therapy($patient['id']);
			$this->CI->load->model('Patient_invoices_model');
			$serviceBill = $this->CI->Patient_invoices_model->get_patient_services_invoices($patient['id']);
			$UserGroupID = $this->session->userdata('group_id');
			if ($UserGroupID != 13) {
				?>
        <?php if (!empty($PatientExtraTherapy)) { ?>
        <a href="<?php echo site_url('clinic/patient/therapy/' . $patient['id']); ?>"
            class="btn btn-info btn-sm float_right mr-2"><i class="fa fa-edit"></i> Therapy</a>
        <?php } ?>
        <h5>Patient Care </h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th colspan="2">Services</th>
                <th>Product Code</th>
                <th>QTY/Days</th>
                <th>Total Amount</th>
                <th>Created Date</th>
            </tr>
            <?php

					if (!empty($PatientExtraTherapy)) {
						$therapyTotalPrice = 0;
						foreach ($PatientExtraTherapy as $extraTherapy) {
							?>
            <tr>
                <td colspan="2">
                    <?php echo $extraTherapy['therapy_name'] . ' (Rs.' . $extraTherapy['therapy_price'] . ')'; ?>
                </td>
                <td><?php echo $extraTherapy['prodcode']; ?></td>
                <td> <?php echo $extraTherapy['therapy_price'] . " X " . $extraTherapy['total']; ?> </td>
                <td> <?php echo $therapyTotal = $extraTherapy['total'] * $extraTherapy['therapy_price']; ?> </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($extraTherapy['created_at'])); ?> </td>
            </tr>
            <?php $therapyTotalPrice = $therapyTotalPrice + $therapyTotal;
						}
						?>
            <tr>
                <th colspan="4" class="text-right"> Total Amount (₹)</th>
                <td><span id="serviceTotal"><?php echo $therapyTotalPrice; ?></span></td>
            </tr>
            <tr>
                <th colspan="3" class="text-right">
                    <?php
								$dissParams = array('patient_id' => $patient['id'], 'discount_type' => 'service', 'patient_type' => 'ipd');
								$PatientSerDiscount = $this->CI->Patient_model->get_patient_discount($dissParams);
								$discount_ser_percentage = $PatientSerDiscount['discount_percentage'];
								$discount_ser_fixed = $PatientSerDiscount['discount_fixed'];
								$discount_ser_status = $PatientSerDiscount['status'];
								?>
                    <?php if (!empty($discount_ser_status)) {
									if ($discount_ser_status == 'pending' || $discount_ser_status == 'cancel') {
										echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_ser_status) . '</span>';
                                        if($discount_ser_status == 'pending') {
                                            echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientSerDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
                                        }
									} else {
										echo '<span class="text-success">Discount ' . ucfirst($discount_ser_status) . '</span>';
									}
								} else { 
                                    /*<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" id="<?= $patient['id'] ?>" data-from="account" data-type="service" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>*/
                                    if(($patient['patient_panel'] != 'NORMAL') || in_array(_allSession('id'), [2130, 64])): ?>
                        <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $patient['id'], 'patient_discount_type' => 'service', 'total_amount' => $therapyTotalPrice??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
                    <?php endif; } ?>
                </th>
                <th class="text-right">
                    <?php $totalPrice = $therapyTotalPrice; ?>
                    Discount <?php if (!empty($discount_ser_percentage))
									echo $discount_ser_percentage . "%"; ?> (₹)
                </th>
                <td class='discountApply'><?php if (!empty($discount_ser_percentage)) {
								echo $totalPrice * ($discount_ser_percentage / 100);
							} else {
								echo $discount_ser_fixed;
							} ?>
                </td>
            </tr>
            <tr>
                <th colspan="4" class="text-right"> Payable Amount (₹)</th>
                <td><?php if($discount_ser_status=='approved') {

                                if($discount_ser_percentage) { 
                                echo $totalPayableAmt = $totalPayable= $totalPrice - ($totalPrice * ($discount_ser_percentage / 100));
                                } else {  
                                $totalPayableAmt = $totalPayable = $totalPrice - $discount_ser_fixed;
                                echo $totalPayable;
                                }
                                }else{
                                $_discount = 0;	
                                echo $totalPayableAmt = $totalPrice;
                                }
                    ?> </td>
            </tr>
            <!--Form start to appointment invoice data-->
            <?php echo form_open_multipart('clinic/patient/print_patient_care_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <tr>
                <td colspan='5'></td>
                <td>
                    <label for="invoice_date" class="control-label">Invoice Date<span
                            class="text-danger">*</span></label> <br>
                    <input type="text" name="invoice_date" value="<?php echo date('Y-m-d'); ?>"
                        class="form-control-static datepicker mb-3" id="invoice_date" readonly required> <br>
                    <input type="submit" name="submitInvoice" class="btn btn-info" value="Create & Print Invoice"
                        id="create_invoice_link" onclick="return confirm('Are you sure?')">
                </td>
            </tr>
            <?php echo form_close(); ?>
            <!--Form closed to appointment invoice data-->
            <?php } else { ?>
            <tr>
                <th colspan="7" class="text-center">Service is not exists</th>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
        <!--Paid  product invoice listing start//-->
        <?php
			if (!empty($serviceBill)) { ?>
        <h5>Service Invoice Details</h5>
        <table class="table table-striped table-bordered">
            <tr>
                <th align="left" width="8%"><input type="checkbox" id="chkAll" /></th>
                <th>UHID</th>
                <th>Amount(₹)</th>
                <th>GST Amount(₹)</th>
                <th>Invoice Id</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php echo form_open_multipart('clinic/patient/print_all_service_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank")); ?>
            <?php
					foreach ($serviceBill as $key => $c) { ?>
            <tr>
                <td class="printInvoiceMain">
                    <?php if ($c['status'] != 'cancelled') { ?>
                    <input type="checkbox" name="printInvoiceID[]" id="printInvoiceID"
                        value="<?php echo $c['id']; ?>" />
                    <?php } ?>
                </td>
                <td><?php echo $c['uhid']; ?></td>
                <td><?php echo $c['amount_with_tax']; ?></td>
                <td><?php echo $c['gst_amount'] ? $c['gst_amount'] : 'N\A'; ?></td>
                <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?>
                </td>
                <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                <td>
                    <?php if ($c['status'] == 'cancelled') {
									echo '<span class="text-danger">Cancelled</span>';
								} else { ?>
                    <a href="<?php echo site_url('clinic/invoice/service_export/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-print"></i></a>
                    <?php if ($patientArr['patient_type'] != 'NORMAL') { ?>
                    <a href="<?php echo site_url('clinic/invoice/view/' . $c['id']); ?>" target="_blank"
                        class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
                    <?php $lockedInoice = $this->CI->Patient_invoices_model->get_locked_invoice($c['id']);
										if (!empty($lockedInoice)) { ?>
                    <a href="<?php echo site_url('clinic/invoice/locked_invoice_view/' . $c['id']); ?>" target="_blank"
                        class="action-icon" title="View Locked Invoice"> <i class="zmdi zmdi-lock"></i></a>
                    <?php }
									}
								} ?>
                </td>
            </tr>
            <?php if ($c['discount_amount']) { ?>
            <tr>
                <td colspan="5">
                    <h5>Invoice Dicount Details</h5>
            </tr>
            <tr>
                <th>Amount(₹)</th>
                <th>approver_name</th>
                <th>approver_mobile</th>
                <th>approver_role</th>
                <th colspan="2">Remark</th>
            </tr>
            <tr>
                <td><?php echo $c['discount_amount']; ?></td>
                <td><?php echo $c['approver_name']; ?></td>
                <td><?php echo $c['approver_mobile']; ?></td>
                <td><?php echo $c['approver_role']; ?></td>
                <td colspan="2"><?php echo $c['remark']; ?></td>
            </tr>
            <?php } ?>
            <?php } ?>
            <tr>
                <td><input type="submit" class="btn btn-info" value="Print All"
                        onClick="return patientAllInvoiceConfirm()"></td>
            </tr>
            <?php echo form_close(); ?>
        </table>
        <?php } ?>
        <!--  product invoice listing end//-->
    </div>
    <?php } ?>
    <!--  Pattient service listing end for Panel patient-->

    <!--  Pattient Product listing start for Billing-->
    <div class="col-md-12 mt-5 pt-1" style="border:2px solid; background:#f1f3fa;">
        <div class="row">
            <?php include APPPATH . "views/wallet/packageListingOnMedicine.php"; ?>
            <div class="col-md-<?= count($walletPackage) > 0 ? '8' : '12' ?> p-0" style="background: #fff;">
                <?php
                $medicine_priduct_ids = [];
				$this->CI->load->model('Package_model');
				//$PatientMedicine = $this->CI->Medicine_model->get_patient_billing_medicine_list($patient['id']);
				

				$PatientMedicine = $this->CI->Medicine_model->getPatientSelectedMedicine($patient['id']);

				$productMedicines = $nonProductMedicine = [];
				if ($PatientMedicine) {

					$nonProductMedicine = array_values(array_filter($PatientMedicine, function ($value) {
						return $value['isNonWallet'];
					}));

					$productMedicines = array_values(array_filter($PatientMedicine, function ($value) {
						return !$value['isNonWallet'];
					}));
				}

				//print_r($PatientMedicine);
				$this->CI->load->model('Patient_invoices_model');
				$productBill = $this->CI->Patient_invoices_model->get_patient_product_invoices($patient['id']);

				if ($nonProductMedicine) {
					$appointment = $patient;
					include APPPATH . 'views/blocks/AddNonProduct.php';
				}

				?>
                <?php if (!empty($productMedicines) && empty($productBill)) { ?>
                <a href="<?php echo site_url('clinic/patient/medicine/' . $patient['id']); ?>"
                    class="btn btn-info float_right  mr-2" target="_blank"><i class="fa fa-edit"></i> Medicine</a>
                <?php } ?>
                <h5>Product List for Billing</h5>
                <table class="table table-striped table-bordered">
                    <?= form_open_multipart('clinic/patient/print_patient_product_bill/' . $patient['id'], array("class" => "form-horizontal", "target" => "_blank", 'id' => 'medicineForm')); ?>
                    <tr>
                        <th>Medicine</small></th>
                        <th>HSN</th>
                        <th>GST</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Discount</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    <?php
					$productTotalPrice = 0;
					$taxSumArray = [];
					//print_r($PatientMedicine);
					if (!empty($productMedicines)) {
						foreach ($productMedicines as $medicine) {
                            $medicine_priduct_ids[] = $medicine['product_id'];
							?>
                    <tr>
                        <td><?php echo $medicine['medicine_name']; ?></td>
                        <td> <?php echo $medicine['hsn_code']; ?> </td>
                        <td> <?php echo $medicine['gst_rate']; ?> </td>
                        <td> <?php echo $medicine['qty']; ?> </td>
                        <td> <?php echo $medicine['price_with_gst']; ?> </td>
                        <td> <?php echo $medicine['medicine_type'] == 'free' ? "100%" : "0%"; ?> </td>
                        <td> <?php
								if ($medicine['medicine_type'] == 'free') {
									echo $withoutGSTotal = 0;
								} else {
									echo $withoutGSTotal = $medicine['total_with_gst'];
									if (isset($taxSumArray[$medicine['gst_rate']])) {
										$taxSumArray[$medicine['gst_rate']] += $withoutGSTotal;
									}
								}
								?>
                        </td>
                        <td><?php echo date("d-m-Y h:i A", strtotime($medicine['created_at'])); ?> </td>
                    </tr>
                    <?php
							$productP = $orignalAmount = $productTotalPrice = $productTotalPrice + $withoutGSTotal;
						}
						?>
                    <tr>
                        <th colspan="6" class="text-right"> Total Amount (₹)</th>
                        <td><span id="productTotal"><?php echo $productTotalPrice; ?></span></td>
                    </tr>
                    <?php $totalTax = 0;
						foreach ($taxSumArray as $gst => $taxSum) {
							if ($taxSum > 0) {
								$totalGST = $taxSum * ($gst / 100);
								$totalTax += $totalGST;
								?>
                    <tr>
                        <td colspan="6" class="text-center"><strong>Output CGST @<?php echo $gst / 2; ?>%</strong></td>
                        <td>
                            <?php $totalCgst = $totalGST / 2;
										echo round($totalCgst, 2);
										?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center"><strong>Output SGST @<?php echo $gst / 2; ?>%</strong></td>
                        <td>
                            <?php $totalSgst = $totalGST / 2;
										echo round($totalSgst, 2);
										?>
                        </td>
                    </tr>
                    <?php
							}
						}
						?>
                    <tr>
                        <th colspan="3" class="text-right">
                            <?php
								$disParams = array('patient_id' => $patient['id'], 'discount_type' => 'product', 'patient_type' => 'ipd');
								$PatientDiscount = $this->CI->Patient_model->get_patient_discount($disParams);
								$discount_percentage = $PatientDiscount['discount_percentage'] ?? '';
								$discount_fixed = $PatientDiscount['discount_fixed'] ?? '';
								$discount_status = $PatientDiscount['status'] ?? '';
								?>
                            <?php if (!empty($discount_status)) {
									if ($discount_status == 'pending' || $discount_status == 'cancel') {
										echo '<span class="text-danger">Discount Approval ' . ucfirst($discount_status) . '</span>';
                                        if($discount_status == 'pending') {
                                            echo '<a href="javascript:;" data-url="Discount_approval/discount_approvers" data-id="' . $PatientDiscount['id'] . '" class="action-icon customPopup ml-1" title="View approver"> <i class="zmdi zmdi-eye"></i></a>';
                                        }
									} else {
										echo '<span class="text-success">Discount ' . ucfirst($discount_status) . '</span>';
									}
								} else { ?>
                            <?php if (empty($productBill)) { 
                                /*<button type="button" class="btn btn-outline-info btn-sm servicePatientDiscount" data-from="account" data-type="product" id="<?= $patient['id'] ?>" data-toggle="modal" data-target="#clickDiscountConfirmModal">Add Discount</button>*/
                                if(($patient['patient_panel'] != 'NORMAL') || in_array(_allSession('id'), [2130, 64])): ?>
                                <a href='javascript:;' class="btn btn-outline-info customPopup" data-url="admin/Discount_approval/discount_popup" data-id="<?=  htmlspecialchars(json_encode(['patient_discount_id' => $patient['id'], 'patient_discount_type' => 'product', 'total_amount' => $productTotalPrice??0 ,  'discount_from' => 'pharma', 'patient_type' => (segment(2) == 'appointment'?'opd': 'ipd'  )])) ?>" >Add Discount</a>
                            <?php endif; }
								}
								?>
                        </th>
                        <th colspan="3" class="text-right"> Discount
                            <?php if (!empty($discount_percentage))
									echo $discount_percentage . "%"; ?> (₹)
                        </th>
                        <td>
                            <?php if (!empty($discount_percentage)) {
									echo $_discount = $totalPayable = $productTotalPrice * ($discount_percentage / 100);
								} else {
									echo $_discount = $discount_fixed;
								}
								?>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="6" class="text-right"> Payable Amount (₹)</th>
                        <td><?php 
                            if($discount_status=='approved') {
                                if($discount_percentage) {  
                                    $totalDiscount= $productTotalPrice - ($productTotalPrice * ($discount_percentage / 100));
                                    echo $totalDiscount;
                                //echo $totalPayable = $productTotalPrice - $totalDiscount ;
                                } else {  
                                    $totalPayableAmt = $totalPayable = $productTotalPrice - $discount_fixed;
                                    echo $totalPayable;
                                }
                            }else{
                                echo $totalPayableAmt = $productTotalPrice;
                            }
                        ?> 
                        </td>
                    </tr>
                    <tr>
                        <?php
							include APPPATH . "views/wallet/calculationForPurchase.php"; ?>
                    </tr>
                    <?php
						if (!$walletPackage || ($outStanding > 0 && !$pendingAmount)) {
							$this->load->view('blocks/paymentTrRow', ['draftInvoice' => 'clinic/appointment/draft_invoice_medicine/', 'data' => $appointment, 'discount' => $PatientDiscount, 'layout' => 'product_medicine']);
						} else { ?>
                    <input type="hidden" name="payment[payment_mode][]" value="wallet" />
                    <input type="hidden" name="payment[payment_method][]" value="wallet" />
                    <input type="hidden" name="payment[transaction_id][]" value="<?= 'wallet_' . time() ?>" />
                    <input type="hidden" name="payment[order_date][]" value="<?php echo date('Y-m-d'); ?>" />
                    <input type="hidden" name="payment[transation_date][]" value="<?php echo date('Y-m-d'); ?>" />
                    <td colspan="8" class="text-right">
                        <?php
								$provide = pendingWalletCheck($walletPackage, $finalAmount, $outStanding);
								if (!$provide) {
									echo '<input type="submit"  name="pushOrder" class="btn btn-info text-light" value="Print Inoice & Push Order" id="create_invoice_link">';
								} else {
									noteForInstallment($provide);
								}
								?>
                    </td>

                    <?php }
					} else { ?>
                    <tr>
                        <th colspan="7" class="text-center">Medicine not available for Billing</th>
                    </tr>
                    <?php } ?>
                    </form>
                </table>
            </div>
            <!--End of No data//-->
            <!--Paid  product invoice listing start//-->
            <?php
			if (!empty($productBill)) { ?>
            <h5>Product Invoice Details</h5>
            <table class="table table-striped table-bordered">
                <tr>
                    <th>UHID</th>
                    <th>Order ID</th>
                    <th>Invoice Id</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php
					foreach ($productBill as $key => $c) { ?>
                <tr>
                    <td><?php echo $c['uhid']; ?></td>
                    <td><?php echo $c['order_id']; ?></td>
                    <td><?php echo $c['company_initials']; ?>-<?php echo $c['year']; ?>-<?php echo $c['month']; ?>-<?php echo $c['serial_no']; ?>
                    </td>
                    <td><?php echo date("d-m-Y h:i A", strtotime($c['created'])); ?></td>
                    <td>
                        <a href="<?php echo site_url('clinic/invoice/view_detail/' . $c['id']); ?>" target="_blank"
                            class="action-icon" title="Print"> <i class="zmdi zmdi-eye"></i></a>
                        <a href="<?php echo site_url('clinic/orders/invoice/' . $c['order_id']); ?>" target="_blank"
                            class="action-icon" title="Print"> <i class="zmdi zmdi-print"></i></a>
                        <?php $invoiceDate = date('Y-m-d', strtotime($c['created'] . ' + ' . $configArr['invoice_locked_days'] . ' days'));
								if ($invoiceDate >= date('Y-m-d')) { ?>
                        <a href="<?php echo site_url('clinic/orders/edit_order/' . $c['order_id']); ?>" target="_blank"
                            class="action-icon" title="Edit"> <i class="zmdi zmdi-edit"></i></a>
                        <?php
								} else {
									echo " Edit Locked";
								}
								?>
                    </td>
                </tr>
                <?php if ($c['discount_amount']) { ?>
                <tr>
                    <td colspan="5">
                        <h5>Invoice Dicount Details</h5>
                </tr>
                <tr>
                    <th>Amount(₹)</th>
                    <th>approver_name</th>
                    <th>approver_mobile</th>
                    <th>approver_role</th>
                    <th colspan="2">Remark</th>
                </tr>
                <tr>
                    <td><?php echo $c['discount_amount']; ?></td>
                    <td><?php echo $c['approver_name']; ?></td>
                    <td><?php echo $c['approver_mobile']; ?></td>
                    <td><?php echo $c['approver_role']; ?></td>
                    <td colspan="2"><?php echo $c['remark']; ?></td>
                </tr>
                <?php } ?>
                <?php } ?>
            </table>
            <?php } ?>
            <!--  product invoice listing end//-->

        </div>
    </div>
    <!--End of Data display of Bill Details//-->

    <?php include('confirm_invoice_modal.php'); ?>
    <?php include('confirm_discount_modal.php'); ?>
    <!--JQuery-->
    <script>
    $(".datepicker").datepicker({
        dateFormat: "yy-mm-dd",
        changeYear: true,
        changeMonth: true,
        maxDate: 0,
        showOn: 'button',
        buttonText: 'Show Date',
        buttonImageOnly: true,
        buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
    });

    $('#discount_percentage').on('change', function() {
        if (this.value > 0) {
            $("#discount_fixed").val('');
            $("#discount_fixed").attr('disabled', 'disabled');
        } else {
            $("#discount_fixed").removeAttr('disabled');
        }
    });

    $("#chkAll").click(function() {
        $(".printInvoiceMain input[type=checkbox]").prop("checked", this.checked);
    });

    function patientAllInvoiceConfirm() {
        if (!$('.printInvoiceMain input[type=checkbox]:checked').length > 0) {
            alert("Please Check atleast one Invoice");
            return false;
        } else {
            alert("Are you sure want to print all Invoice?");
            return true;
        }

    }

    $(document).on('change', '#selectPatientPackage', function() {
        let val = $(this).children('option:selected').val();
        var baseUrl = window.location.href.split('?')[0];
        var newUrl = baseUrl + '?selectedPack=' + val;
        window.location.href = newUrl;
    })

    $('.select_search').select2();

    async function checkMedicine() {

	var branchID = $("#medBranchId").val();
	var productIds = <?= json_encode($medicine_priduct_ids) ?>;
	var appointment = <?= $appointment['id'] ?? $patient['id'] ?>;

	// console.log("Checking medicine stock:", branchID, productIds);

	// Get realtime stock
	const response = await getProductQuantityMultiple(
		productIds,
		branchID
	);

	// console.log("Final Multiple Quantity Response:", response);

	if (!response || !response.data) {
		return false;
	}

	// Check cart quantity against realtime quantity
	const result = await $.ajax({
		url: "<?= base_url('admin/Ajaxdata/checkMedicineStock') ?>",
		type: "POST",
		dataType: "json",
		data: {
			appointment_id: appointment,
			stock_data: JSON.stringify(response.data)
		}
	});

	// console.log("Stock Check:", result);

	if (result.status && result.items.length > 0) {

		var unavailableItems = result.items;

		let html = `
			<div style="text-align:left; font-size:13px;
				color:#555; max-height:300px; overflow-y:auto;
			">
		`;

		$.each(unavailableItems, function(index, item) {

			let isOutOfStock = parseInt(item.available_qty) <= 0;

			html += `
				<div style="padding:10px 12px; margin-bottom:8px;
					border:1px solid #e5e5e5; border-radius:6px; background:#fafafa;
				">
					<div style="font-size:13px; font-weight:600;
						color:#333; margin-bottom:5px;
					">
						${item.product_name}
					</div>

					<div style="display:flex; gap:18px;
						font-size:12px; color:#666;
					">
						<span>
							Required:
							<strong style="color:#333;">${item.added_qty}</strong>
						</span>

						<span>
							Available:
							<strong style="color:${isOutOfStock ? '#dc3545' : '#d97706'};">
								${item.available_qty}
							</strong>
						</span>
					</div>

					<div style="margin-top:5px; font-size:12px;
						color:#dc3545;
					">
						${item.message}
					</div>
				</div>
			`;

		});

		html += `
			</div>

			<div style="margin-top:8px; padding:7px 10px; background:#fff8e1;
				border-radius:5px; font-size:14px; color:#795548; text-align:left;
			">
				Please update the medicine quantity before continuing.
			</div>
		`;

		await Swal.fire({
			title: 'Medicine Stock Changed',
			html: html,
			confirmButtonText: 'OK',
			allowOutsideClick: false
		});

		return false;
	}

	// Stock is OK
	return true;
}
    </script>