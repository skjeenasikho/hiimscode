<style>
	.fa{
		position: absolute,
		right: 0
	}
</style>

<a  href="<?php echo site_url('admin/orders/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1">Create Order</h5>
<!--Form to save data-->
<?php 
   $this->CI->load->model('Configuration_model');
   $userPreviousEntryPermission = $this->CI->Configuration_model->get_user_previous_entry_permission();
   $branchId=$this->session->userdata('login_branch');
   if(!empty($orderDetail)){ ?>
      <div id="customer_order_history_list">
         <div class="panel-group mb-10" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="panel panel-default">
               <div class="panel-heading" role="tab" id="headingOne">
                  <h4 class="panel-title">
                     <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="true" aria-controls="collapseSeven">
                     <i class="more-less fa fa-plus"></i> Order History
                     </a>
                  </h4>
               </div>
               <div id="collapseEight" class="panel-collapse collapse show" role="tabpanel" aria-labelledby="headingOne">
                  <div class="panel-body">
                     <div class="form-group">
                        <div class="row">
                           <div class="col-md-12">
                              <table class="table table-striped table-bordered">
                                 <tr>
                                    <th>Cuntomer Name</th>
                                    <th>Order Price</th>
                                    <th>Order Type</th>
                                    <th>Address</th>
                                    <th>State</th>
                                    <th>Address</th>
                                    <th>Tehsil</th>
                                    <th>Area</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                 </tr>
                                 <?php $this->CI->load->model('Order_model'); 
                                    foreach($orderDetail as  $order){
                                       $customerAdd=$this->Order_model->get_address_detail_by_areaid($order['area_id']);
                                       $ksStatus=$order["status"]==1 ? "Success" : "Pending";
                                       echo '<tr>';	
                                       echo '<td>'.$order['customer_name'].'</td>';
                                       echo '<td>'.$order['order_price'].'</td>';
                                       echo '<td>'.ucfirst($order['order_type']).'</td>';
                                       echo '<td>'.$order['address'].'</td>';
                                       echo '<td>'.$customerAdd['state_name'].'</td>';
                                       echo '<td>'.$customerAdd['districts_name'].'</td>';
                                       echo '<td>'.$customerAdd['tehsil_name'].'</td>';
                                       echo '<td>'.$customerAdd['name'].'</td>';
                                       echo '<td>'.$ksStatus.'</td>';
                                       echo '<td>'.date("d-m-Y h:i A", strtotime($order['created_at'])).'</td>';
                                       echo '<td><a href="'.site_url('admin/orders/details/'.$order['id']).'" class="action-icon" target="_blank"> <i class="zmdi zmdi-eye"></i></a></td>';
                                       echo '</tr>';
                                    } ?>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
<?php } ?>
<?php if(!empty($orderDetail)){ $customerDetail=$orderDetail[0]; }else{ $customerDetail==array(); } ?>
<?php echo form_open_multipart('admin/orders/create_order/',array("class"=>"form-horizontal")); ?>
    <div class="card">
		<div class='card-body'>
			<div class="form-group mt-3">
				<div class="row mt-3">
					<?php
						if($branchId==0){
						?>
					<div class="col-md-4">
						<label for="Branch" class="control-label">Branch</label>       
						<?php 
						$this->CI->load->model('Branch_model'); 
						$dataArr = $this->CI->Branch_model->get_all_branch(); 
						?> 
						<select name="branch_id"  id="branch_id"  class="form-control globalSelect2"/>
						<option value="">--Select--</option>
						<?php 
							for($i=0;$i<count($dataArr);$i++) 
							{  
							?> 
						<option value="<?=$dataArr[$i]['id']?>" <?php if($nurse['branch_id']==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
						<?php 
							} 
							?> 
						</select>
					</div>
					<?php }else{ ?>
					<input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
					<?php } ?>		 
					<div class="col-md-4"> 
						<label for="Phone" class="control-label">Phone <span class="text-danger">*</span></label> 
						<input type="text" name="phone" value="<?php echo $contact_number ? $contact_number : $this->input->post('phone'); ?>" class="form-control" id="create_order_phone" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" required> 
						<span class="error_input" id="phone_error"></span>
					</div>
					<div class="col-md-4">
						<label for="order_type" class="control-label">Order Type <span class="text-danger">*</span></label>         	   
						<select name="order_type" class="form-control" id="cust_order_type" required>
						<option value="">--- Select Order Type ---</option>
						<!--option value="retail">Retail</option-->
						<option value="cod">COD</option>
						<option value="prepaid">Prepaid</option>
						<option value="advance_amount">Advance Amount</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="patient_type" class="control-label">Patient Type <span class="text-danger">*</span></label>         	   
						<select name="patient_admit_type" class="form-control" id="patient_admit_type" required>
						<option value="">--- Select Patient Type ---</option>
						<option value="opd" <?php if($customerDetail['patient_admit_type']=='opd'){ echo "selected";} ?>>OPD</option>
						<option value="ipd" <?php if($customerDetail['patient_admit_type']=='ipd'){ echo "selected";} ?>>IPD</option>
						<option value="day_care" <?php if($customerDetail['patient_admit_type']=='day_care'){ echo "selected";} ?>>Day Care</option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="order_type" class="control-label">Doctor<span class="text-danger">*</span></label>         	   
						<?php 
						if($branchId>0){ 
						$this->CI->load->model('Doctor_model');
						$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
						?>
						<select name="doctor_name"  id="doctor_name"  class="form-control" required>
						<option value="">--Select--</option>
						<?php 
							for($i=0;$i<count($dataArr);$i++) 
							{  
							?> 
						<option value="<?=$dataArr[$i]['name']?>" <?php if($customerDetail['doctor_name']==$dataArr[$i]['name']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
						<?php 
							} 
							?> 
						<option value="other">Other</option>
						</select>
						<?php }else{ ?>
						<input type="text" name="doctor_name" value="<?php echo $this->input->post('doctor_name'); ?>" class="form-control" id="doctor_name" />
						<?php } ?>
					</div>
					<div class="col-md-4">
						<label for="Phone" class="control-label">Alternate Phone Number</label> 
						<input type="text" name="alternate_phone" value="<?php echo $customerDetail['alternate_no'] ? $customerDetail['alternate_no'] : $this->input->post('alternate_phone'); ?>" class="form-control" id="alternate_phone" /> 
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="first_name" class="control-label">Patient First Name <span class="text-danger">*</span></label>          
						<input type="text" name="first_name" value="<?php echo $customerDetail['customer_name'] ? $customerDetail['customer_name'] : $this->input->post('first_name'); ?>" class="form-control" id="first_name" required> 
					</div>
					<div class="col-md-4">
						<label for="last_name" class="control-label">Patient Last Name</label>          
						<input type="text" name="last_name" value="<?php echo $this->input->post('last_name'); ?>" class="form-control" id="last_name" />        
					</div>
					<div class="col-md-4">
						<label for="Email" class="control-label">Email</label> 
						<input type="text" name="email" value="<?php echo $customerDetail['email_address'] ? $customerDetail['email_address'] : $this->input->post('email'); ?>" class="form-control" id="email" /> 
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="gender" class="control-label">Gender <span class="text-danger">*</span></label> 
						<select name="gender" class="form-control" id="gender" required>
						<option value="">--- Select Gender ---</option>
						<option value="M" <?php if($customerDetail['gender']=='M') echo 'selected'; ?>>Male</option>
						<option value="F" <?php if($customerDetail['gender']=='F') echo 'selected'; ?>>Female</option>
						</select>
					</div>
					<div class="col-md-4 mt-3">
						<label for="dob" class="control-label  mt-3">DOB</label> 
						<input type="text" name="dob" value="<?php echo $customerDetail['dob'] ? $customerDetail['dob'] : $this->input->post('dob'); ?>" class="form-control-static datepicker" autocomplete="off" id="dob" /> 
					</div>
					<div class="col-md-4">
						<label for="age" class="control-label">Age (In Years)</label> 
						<input type="text" name="age" value="<?php echo $customerDetail['age'] ? $customerDetail['age'] : $this->input->post('age'); ?>" maxlength="3" class="form-control" autocomplete="off" id="patient_age" /> 
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4"> 
						<label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label> 			
						<input type="text" name="pin_code" value="<?php echo $customerDetail['pin_code'] ? $customerDetail['pin_code'] : $this->input->post('pin_code'); ?>" class="form-control" id="pin_code" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="6" required>        
					</div>
					<div class="col-md-4">
						<label for="country" class="control-label">Country <span class="text-danger">*</span></label> 
						<?php 
						$this->CI->load->model('Registration_model'); 
						$countryArr = $this->CI->Registration_model->get_all_country();
						?>	
						<select name="country"  id="patient_country"  class="form-control" required>
						<option value="">--Select--</option>
						<?php 
							for($i=0;$i<count($countryArr);$i++) 
							{  
							?> 
						<option value="<?=$countryArr[$i]['country']?>" data-id="<?=$countryArr[$i]['id']?>" <?php if($countryArr[$i]['country']=='India'){ echo "selected";} ?>><?=$countryArr[$i]['country']?></option>
						<?php 
							} 
							?> 
						</select>
					</div>
					<div class="col-md-4">
						<label for="state" class="control-label">State <span class="text-danger">*</span></label> 
						<?php 
						$stateArr = $this->CI->Registration_model->get_all_india_states();
						?>	
						<select name="state"  id="patient_state"  class="form-control" required>
						<option value="">--Select--</option>
						<?php 
							for($i=0;$i<count($stateArr);$i++) 
							{  
							?> 
						<option value="<?=$stateArr[$i]['name']?>" data-id="<?=$stateArr[$i]['id']?>" <?php if($stateArr[$i]['name']==$customerDetail['state']) echo 'selected'; ?>><?=$stateArr[$i]['name']?></option>
						<?php 
							} 
							?> 
						</select>
					</div>
				</div>
				<div class="row  mt-3">
					<div class="col-md-4">
						<label for="district" class="control-label">City <span class="text-danger">*</span></label> 
						<select name="district"  id="patient_city"  class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?=$customerDetail['district']?>" selected><?=$customerDetail['district']?></option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="tehsil" class="control-label">Tehsil <span class="text-danger">*</span></label> 
						<select name="tehsil"  id="patient_tehsil"  class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?=$customerDetail['tehsil']?>" selected><?=$customerDetail['tehsil']?></option>
						</select>
					</div>
					<div class="col-md-4">
						<label for="area" class="control-label">Area <span class="text-danger">*</span></label> 
						<select name="area_id"  id="patient_area"  class="form-control" required>
						<option value="">--Select--</option>
						<option value="<?=$customerDetail['area_id']?>" data-id="<?=$customerDetail['area']?>" selected><?=$customerDetail['area']?></option>
						</select>
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-md-12"> 
						<label for="Address" class="control-label">Address <span class="text-danger">*</span></label>       
						<input type="text" name="address" value="<?php echo $customerDetail['address']? $customerDetail['area'] : $this->input->post('address'); ?>" class="form-control" id="address" required>         
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-md-4"> 
						<label for="landmark" class="control-label">Landmark</label>       
						<input type="text" name="landmark" value="<?php echo $customerDetail['landmark'] ? $customerDetail['landmark'] : $this->input->post('landmark'); ?>" class="form-control" id="landmark" />         
					</div>
					<div class="col-md-4"> 
						<label for="disposition_remark" class="control-label">Disposition Remark</label>       
						<input type="text" name="disposition_remark" value="<?php echo $customerDetail['disposition_remark'] ? $customerDetail['disposition_remark'] : $this->input->post('disposition_remark'); ?>" class="form-control" id="disposition_remark" />         
					</div>
					<div class="col-md-4"> 
						<label for="symptoms" class="control-label">Symptoms</label>       
						<input type="text" name="symptoms" value="<?php echo $customerDetail['symptoms'] ? $customerDetail['symptoms'] : $this->input->post('symptoms'); ?>" class="form-control" id="symptoms" />         
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-md-4"> 
						<label for="problems" class="control-label">Problems</label>       
						<input type="text" name="problems" value="<?php echo $customerDetail['problem'] ? $customerDetail['problem'] : $this->input->post('problems'); ?>" class="form-control" id="problems" />         
					</div>
					<div class="col-md-4"> 
						<label for="remark" class="control-label">General Remark</label>       
						<input type="text" name="remark" value="<?php echo $this->input->post('remark'); ?>" class="form-control" id="remark" />         
					</div>
				</div>
				<div class="row mt-3">
					<div class="col-md-4" id="input_advance_amount" style="display:none;"> 
						<label for="advance_amount" class="control-label">Advance Amount</label>       
						<input type="text" name="advance_amount" value="<?php echo $this->input->post('advance_amount'); ?>" class="form-control" id="advance_amount" onkeypress="inputAmount(event)"/>         
					</div>
					<div class="col-md-4" id="input_delivery_charge" style="display:none;"> 
						<label for="delivery_charge" class="control-label">Delivery Charge</label>       
						<input type="text" name="delivery_charge" value="<?php echo $this->input->post('delivery_charge') ? $this->input->post('delivery_charge') : 0; ?>" class="form-control" id="delivery_charge" onkeypress="inputAmount(event)"/>         
					</div>
				</div>
			</div>
		</div>
	</div>
	

	<div class="card">
		<div class='card-body'>
			<div class="form-group" id="orderBookingAmount" >
				<div class="row mt-3">
					<div class="col-md-3">
					<label for="order_date" class="control-label">Order Date<span class="text-danger">*</span></label> <br>  
					<?php if($userPreviousEntryPermission=='true'){ ?>      
                        <input type="text" name="order_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker mb-3" id="order_date" readonly required> 
                		 <?php }else{ ?>
                		 <input type="text" name="order_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static mb-3" id="order_date" readonly required> 
                	<?php } ?>
                	</div>
					<div class="col-md-3">
					<label for="order_time" class="control-label">Order Time<span class="text-danger">* (FORMAT: 23:59:59)</span></label> <br>      
					<input type="time" name="order_time" value="<?php echo date('h:i:s'); ?>" class="form-control-static" id="order_time" required>
					</div>
				</div>
			</div>
		</div>
	</div>



	<div class="card">
		<div class='card-body'>
			<table class="table table-striped table-bordered">
				<tr>
					<th>Add Medicine</th>
					<th>QTY</th>
					<th></th>
				</tr>
				<tr class="hidden_form">
					<td width="30%">
						<?php 
						$this->CI->load->model('Medicine_model'); 
						//$dataArr = $this->CI->Medicine_model->get_branch_medicine($branchId); 
						$dataArr = $this->CI->Medicine_model->get_branch_medicine_whqty($branchId); 
						?>
						<div id="branch_medicine_list">
						<select name="medicine_id" id="order_medicine_id" class="form-control select_search">
							<option value="">---- Select ----</option>
							<?php  
								for($i=0;$i<count($dataArr);$i++) 
								{  
								?> 
							<option value="<?=$dataArr[$i]['id']?>"><?=ucfirst($dataArr[$i]['name'])?> (<?=$dataArr[$i]['crm_quantity']?>)</option>
							<?php 
								} 
								?> 			   
						</select>
						</div>
						<div id="branch_active_medicine_list" style="display:none;">
						<?php 
							$dataMadArr = $this->CI->Medicine_model->get_branch_active_medicine($branchId); 
							?>
						<select name="medicine_id" id="" class="form-control select_search select2-selection__rendered">
							<option value="">---- Select ----</option>
							<?php  
								for($i=0;$i<count($dataMadArr);$i++) 
								{  
								?> 
							<option value="<?=$dataMadArr[$i]['id']?>"><?=ucfirst($dataMadArr[$i]['name'])?></option>
							<?php 
								} 
								?> 			   
						</select>
						</div>
					</td>
					<td>
						<select name="qty" id="order_qty" class="form-control" style="width:60px;">
						<?php  
							for($i=1;$i<11;$i++) 
							{  
							?> 
						<option value="<?=$i?>"><?=$i?></option>
						<?php } ?> 			   
						</select>
					</td>
					<td><a href="#" class="btn btn-success" id="add_order_mdicine">Add</a></td>
				</tr>
			</table>
			<div class="container-fluid mt-3 bg-light" id="order_medicine"></div>
			<input name="order_total" type="hidden" class="form-control" id="order_total" value="">
			<div class="row mt-3">
				<div class="col-md-4  offset-md-4">
					<div class="mt-3" id="orderGrandTotal" style="font-weight:bold;"></div>
				</div>
				<div class="col-md-4 offset-md-4 mt-3"> 
					<label for="discount" class="control-label">Discount (<small>Fixed Amount</small>)</label>
					<input type="number" name="discount" value="<?php echo $this->input->post('discount'); ?>" class="form-control" id="discount" step=".01">         
				</div>
				<div class="col-md-4 mt-3"> 
					<label for="discount" class="control-label">Discount Approved By</label>       
					<input type="text" name="discount_approved_by" value="<?php echo $this->input->post('discount_approved_by'); ?>" class="form-control" id="discount_approved_by" />         
				</div>
				<div class="col-md-4  mt-3">
					<div class="mt-3" id="orderGrandTotal" style="font-weight:bold;"></div>
				</div>
				<div class="col-md-4 mt-3"> 
					<label for="discount" class="control-label"> Recieved Amount (₹)</label>       
					<input type="hidden" name="payable_amount"  id="payable_amount"  value="<?php ?>" class="form-control">
					<input type="text" name="recieved_amount"  id="recieved_amount"  value="<?php ?>" class="form-control"></td>         
				</div>
				<div class="col-md-4 mt-3"> 
					<label for="discount" class="control-label"> Due Amount (₹)</label>       
					<input type="text" name="due_amount"  id="due_amount"  value="0" class="form-control" readonly></td>        
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class='card-body'>
			<div class="form-group" id="orderBookingAmount" >
				<table class='table'>
					<thead>
						<th>Payment Mode</th>
						<th>Payment Method</th>
						<th>Transaction ID</th>
						<th>Amount <span class="text-danger">*</span></th>
						<th>Transaction Date <span class="text-danger">*</span></th>
						<th></th>
					</thead>
					<tbody>
						<tr>
							<td>
								<select name="payment[payment_mode][]"  id="order_payment_mode"  class="form-control" required>
									<option value="">--Select--</option>
									<option value="online">Online</option>
									<option value="offline">Offline(Cash)</option>
								</select>
							</td>
							<td>
								<select name="payment[payment_method][]"  id="payment_method"  class="form-control">
									<option value="">--Select--</option>
									<option value="Paytm">Paytm</option>
									<option value="Google Pay">Google Pay</option>
									<option value="Phone Pay">Phone Pay</option>
									<option value="Savein">Savein</option>
									<option value="Netbanking">Netbanking </option>
									<option value="Bank Transfer">Bank Transfer</option>
									<option value="Debit cards">Debit cards</option>
									<option value="Credit Cards">Credit Cards</option>
									<option value="Other">Other/Cash</option>
								</select>
							</td>
							<td>
								<input type="text" name="payment[transaction_id][]"  id="transaction_id"  value="" class="form-control">
							</td>
							<td>
								<input type="text" name="payment[amount][]"  id="amount"  value="" class="form-control">
							</td>
							<td>
								<div class="d-flex orderCalanderIcon position-relative">
									<input type="" name="payment[transaction_date][]" value="" class="form-control datepickers datepicker1" count="1" readonly required>
									<i class="fa fa-calendar" style="position: absolute; right: 6px; font-size: 16px; top: 4px;"></i>
								</div>     
							</td>
							<td class='position-relative'>
								<button class='btn btn-success addMorePayment' type='button'><i class="fa fa-solid fa-plus text-light"></i></button>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="card" style="margin-bottom: 5rem;">
		<div class='card-body'>
			<div class="form-group">
				<div class="col-sm-offset-4 col-sm-12 col-md-12">
					<button type="submit" class="btn btn-success float-right text-light" id="btn_review_order">Review Order</button>
				</div>
			</div>
		</div>
	</div>
<?php echo form_close(); ?>
<!--End of Form to save data//-->	
 <!--JQuery-->
 <script>
$('.select_search').select2();
</script>	
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		yearRange: "-80:+0",
		changeMonth: true,
		 maxDate: '0', 
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	
	
	   $(document).ready(function(){
		$('.datepickers').daterangepicker({
			singleDatePicker: true,
			showDropdowns: true,
			minYear: 1940,
			maxYear: parseInt(moment().format('YYYY'),10),
			maxDate: moment(),
			autoApply: true,
			"drops": "up",
			locale: {
        		format: 'DD-MM-YYYY'
      		} 
		});
   })

   $(document).on('click', '.addMorePayment', function() {
		let tr = $(this).closest('tr').clone();
		tr.find('.addMorePayment').removeClass('addMorePayment').removeClass('btn-success').addClass('deleteRow').
		addClass('btn-danger').children('i').removeClass('fa-plus').addClass('fa-trash');
		let id = Math.floor(Math.random() * 100000000);
		tr.find('.datepickers').parent().remove();

		
		tr.find('.dateRange').daterangepicker({
			singleDatePicker: true,
			showDropdowns: true,
			minYear: 2020,
			maxYear: parseInt(moment().format('YYYY'),10),
			maxDate: moment(),
			autoApply: true,
			"drops": "up",
			locale: {
        		format: 'DD-MM-YYYY'
      		}
		
		});	

		tr.find('select').val('');
		tr.find('input').val('');
		$(this).closest('tbody').append(tr);

	});

	$(document).on('click', '.deleteRow', function() {
		$(this).closest('tr').remove();
	});

$('#order_medicine').on('click', '#cust_order_remove', function () { 
  var removeID=$(this).prop('class'); 
  var medPrice = $("#med_price_"+removeID).val();
  var order_total = $("#order_total").val();
  var orderTotal=Number(order_total) - Number(medPrice);
  $("#order_total").val(orderTotal);
  $("#orderGrandTotal").html('Total Rs. '+orderTotal);
  $("#open_free_inner-"+removeID).remove();
    
});

$('#btn_review_order').click(function () { 
  if ($('#added_medicine_id').val()>0) {
	  return true;
  }else{
        alert('Please add medicine and other validation to proceed order');
		return false;
    } 
});

$('#btn_review_order').click(function () { 
     if ($('#advance_amount').val()===$('#recieved_amount').val()) {
	    alert('Advance Amount equal to order amount, please change Order Type Prepaid');
	    return false;
        }else{
    	return true;
        }
    
});

$("#cust_order_type").change(function() {
	if ($('#cust_order_type').val()=='advance_amount') {
	   $('#input_advance_amount').show();	
	   $('#orderBookingAmount').show();
	   $('#input_delivery_charge').show();
	   $("#order_payment_mode").attr('required', true);	
	   $("#advance_amount").attr('required', true);
	   $('#branch_active_medicine_list').show();
	   $('#branch_medicine_list').hide();
	   $('#branch_medicine_list select').removeAttr('id');
	   $("#branch_active_medicine_list select").attr("id","order_medicine_id");
	   //$("#discount").attr('disabled', true);
	   $("#discount_approved_by").attr('disabled', true);
	}else if($('#cust_order_type').val()=='cod'){
	    $('#input_delivery_charge').show();
	    $('#orderBookingAmount').hide();	
	    $('#input_advance_amount').hide();
		$("#order_payment_mode").attr('required', false);	
		$("#advance_amount").attr('required', false);
        $('#branch_active_medicine_list').show();
	    $('#branch_medicine_list').hide();
	    $('#branch_medicine_list select').removeAttr('id');
	    $("#branch_active_medicine_list select").attr("id","order_medicine_id");
		//$("#discount").attr('disabled', true);
	   $("#discount_approved_by").attr('disabled', true);
    }else if($('#cust_order_type').val()=='prepaid'){
		$('#orderBookingAmount').show();
	    $('#input_advance_amount').hide();
	    $('#input_delivery_charge').show();
        $("#order_payment_mode").attr('required', true);	
        $("#advance_amount").attr('required', false);
        $('#branch_active_medicine_list').show();
	    $('#branch_medicine_list').hide();
	    $('#branch_medicine_list select').removeAttr('id');
	    $("#branch_active_medicine_list select").attr("id","order_medicine_id"); 
        //$("#discount").attr('disabled', true);
	   $("#discount_approved_by").attr('disabled', true);		
	}else{	
	   $('#orderBookingAmount').show();
	   $('#input_advance_amount').hide();
	   $('#input_delivery_charge').hide();
       $("#order_payment_mode").attr('required', true);	
       $("#advance_amount").attr('required', false);	 
	   $('#branch_active_medicine_list').hide();
	   $('#branch_medicine_list').show();
	   $('#branch_active_medicine_list select').removeAttr('id');
	   $("#branch_medicine_list select").attr("id","order_medicine_id");
	   $("#discount").removeAttr('disabled', true);
	   $("#discount_approved_by").removeAttr('disabled', true);
	}
	
});

$("#recieved_amount").change(function(){
     var getPayAmount = $('#payable_amount').val();		 
	 var getRecAmount = $('#recieved_amount').val();
	 var getDiscount = $('#discount').val();
	 var dueAmount=getPayAmount-getRecAmount-getDiscount;
	 if(dueAmount > 0 && dueAmount < getPayAmount){
	 $('#due_amount').val(dueAmount);
	 }else{ 
	 alert("You have enter invalid amount"); 
	 $('#recieved_amount').val(getPayAmount);
	 $('#due_amount').val(0);
	 return false; 
	 }
});

$("#discount").change(function(){
     var getOrderTotal = $('#order_total').val();		 
	 var getDiscount = $('#discount').val();
	 var payAmount=getOrderTotal-getDiscount;
	 if(payAmount >= 0){
	  $('#recieved_amount').val(payAmount).toFixed(2);
	 }else{
	  alert("Invalid discount amount");
	  $('#discount').val("");
	  return false;
	 }
});

$('#patient_age').change(function(){
    var getAge = $('#patient_age').val();	
    if(getAge>120){
     alert('Invalid patient age');  
     $('#patient_age').val('');
    }
});

function inputAmount(e) {
  e = e || window.event;
  var charCode = (typeof e.which == "undefined") ? e.keyCode : e.which;
  var charStr = String.fromCharCode(charCode);
  if (!charStr.match(/^[0-9]+$/))
    e.preventDefault();
}

$(function() {
   $(this).bind("contextmenu", function(e) {
     e.preventDefault();
   });
}); 
$(document).keydown(function (event) {
  if (event.keyCode == 123) { // Prevent F12
     return false;
   } else if (event.ctrlKey && event.shiftKey && event.keyCode == 73) { // Prevent Ctrl+Shift+I        
     return false;
  }
});

</script>				