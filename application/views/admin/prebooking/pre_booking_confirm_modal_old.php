<!-- Modal DELETE CONFIRM START -->
<div id="clickPreBookingConfirmModal" class="modal fade">
	<div class="modal-dialog modal-confirm">      
		<div class="modal-content">
		 
			<?php echo form_open_multipart('admin/prebooking/pre_booking_confirm/'.$c['id'],array("class"=>"form-horizontal","id"=>"form_discount")); ?>
		 	<input type="hidden" name="booking_id" id="booking_id" class="form-control" value="<?php echo $c['id'];  ?>">
			<input type="hidden" name="patient_uhid" id="patient_uhid" class="form-control" value="<?php echo $c['uhid'];  ?>">
			<div class="modal-header flex-column">
				<h4 class="modal-title w-100">Are you sure?</h4>
                 <p class="mt-20 text-center w-100">Please Check and Confirm Booking Details</p>	
				 
				 <div class="form-group w-100">
					<div class="custom-control w-100 text-center px-5 mt-3">
						<?php healthCardInput($this, 'resistration', $c) ?>
					</div>
					 <div class="row">
					  <div class="custom-control w-100 text-center px-5 mt-3">
						<?php $c['booking_type']='opd'; ?>
						Booking Type<br>
					   <select name="booking_type" id="booking_type" class="form-control" required> 
						 <option value="opd"  <?php if($c['booking_type']=='opd') echo 'selected'; ?>>OPD</option> 
						 <!--option value="ipd"  <?php if($c['booking_type']=='ipd') echo 'selected'; ?>>IPD</option--> 
					   </select>
		             </div> 
					    <div class="custom-control w-100 text-center px-5 mt-3">
						    Doctor<br> 
						    <?php  
                				$this->CI->load->model('Doctor_model');
                                if($branchId==0){
                				    $dataArr = $this->CI->Doctor_model->get_active_doctor_list();
                				}else{
                				    $dataArr = $this->CI->Doctor_model->get_branch_doctors($branchId);
                				}
                			?>
					        <select name="doctor_id" id="doctor_id" class="form-control" required> 
						        <option value="">--Select--</option>
                				<?php for($i=0;$i<count($dataArr);$i++){ ?>
                				    <option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('doctor_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
                				<?php } ?> 
					        </select>
		                </div> 

						<div class="custom-control w-100 text-center px-5 mt-3">
							<label for="consultancy_id" class="control-label">Consultancy Fee</label>
							<?php
								$constArray = callModel('Therapy_model', 'get_all_consultancy_services');
							?>
							<select name="consultancy_id"  id="consultancy_id"  class="form-control">
								<option value='0' selected>--Select--</option>
								<?php
									for($i=0;$i<count($constArray);$i++){ 
										if(!in_array($constArray[$i]['price'], [300, 500])){
											continue;
										} ?>
										<option value="<?=$constArray[$i]['id']?>">
											<?=$constArray[$i]['name']?>
										</option>
								<?php
									}
								?>
							</select>
						</div>
						<div class="custom-control w-100 text-center px-5 mt-3">
							<label for="patient_type" class="control-label">Govt Empanelment <span class="text-danger">*</span></label>
							<?php
								$panelArr = callModel('Branch_model', 'get_all_panel');
							?>
							<select name="patient_type"  id="patient_type"  class="form-control" required>
								<option value="">--Select--</option>
							<?php
							for($i=0;$i<count($panelArr);$i++){
								?><option value="<?=$panelArr[$i]['name']?>" <?= ($c['patient_type'] == $panelArr[$i]['name'] )?'selected': '' ?> ><?=$panelArr[$i]['name']?></option>
								<?php }	?>
							</select>
						</div>
					</div>
					 
					
				     <div class="row" id="pre_booking_opd" <?php if($c['booking_type']=='ipd') echo 'style="display:none"'; ?>>
                      <div class="custom-control w-100 text-center px-0 mt-3">
						Appointment Date<br>
						<input name="appointment_date" id="appointment_date" type="text" value="<?php echo date("Y-m-d"); ?>" class="form-control-static datepicker">
			  	      </div>
					  <div class="custom-control w-80 text-center mt-3 mx-5">
					   Appointment Time<br>
					   <input name="appointment_time" id="appointment_time" type="text" value="<?php echo $c['appointment_time']; ?>" class="form-control">
				      </div>
					  <!-- <div class="custom-control w-80 text-center mt-3 mx-5 d-none">
					   Price at the time of Bookung<br>
					   <input name="appointment_price" id="appointment_price" type="text" value="<?php echo $c['price']; ?>" class="form-control" <?php if($c['payment_status']=='paid'){ echo "disabled"; } ?>>
				      </div> -->
					</div>
					
					 <div class="row" id="pre_booking_ipd" <?php if($c['booking_type']=='opd') echo 'style="display:none"'; ?>>
                      <div class="custom-control w-100 text-center px-5 mt-3">
						Package<br>
						<?php $branchPackageArr = $this->CI->Package_model->get_branch_package($c['branch_id']); ?>
						 <select name="package_id"  id="package_id"  class="form-control"> 
							<option value="">--Select Branch--</option> 
							<?php 
							 for($i=0;$i<count($branchPackageArr);$i++) 
							 {  
							?> 
							 <option value="<?=$branchPackageArr[$i]['id']?>" <?php if($packageArr['package']==$branchPackageArr[$i]['package']){ echo "selected";} ?>><?=$branchPackageArr[$i]['package']?></option> 
							<?php 
							 } 
							?> 
						  </select>
			  	      </div>
					  <div class="custom-control w-80 text-center mt-3 mx-5">
					  Start Date<br>
					   <input name="package_start_date" id="package_start_date" type="text" value="<?php echo $c['package_start_date']; ?>" class="form-control-static datepicker">
				      </div>
					  <div class="custom-control w-80 text-center mt-3 mx-5">
					   End Date<br>
					   <input name="package_end_date" id="package_end_date" type="text" value="<?php echo $c['package_end_date']; ?>" class="form-control-static to_datepicker">
				      </div>
					  <div class="custom-control w-80 text-center mt-3 mx-5">
					   Price at the time of Bookung<br>
					   <input name="booking_price" id="appointment_price" type="text" value="<?php echo $c['price']; ?>" class="form-control" <?php if($c['payment_status']=='paid'){ echo "disabled"; } ?>>
				      </div>
					   <div class="custom-control w-80 text-center mt-3 mx-5">Payment Remark<br>      
						 <input type="text" name="payment_remark" value="" class="form-control" id="payment_remark"> 
				    </div>	
					</div>
					<?php if($c['payment_status']=='unpaid'){ ?>
					 <div class="row">
					  <div class="custom-control w-80 text-center mt-3 mx-5">Payment Mode<span class="text-danger">*</span><br>       
					    <select name="payment_mode"  id="order_payment_mode"  class="form-control" required> 
						 <option value="">--Select--</option> 
						 <option value="online">Online</option> 
						 <option value="offline">Offline(Cash)</option> 			
					    </select>
					  </div>
			         <div class="custom-control w-80 text-center mt-3 mx-5">Payment Method<span class="text-danger">*</span><br>       
					  <select name="payment_method"  id="payment_method"  class="form-control" required> 
						<option value="">--Select--</option> 
						<option value="Paytm">Paytm</option> 
						<option value="Google Pay">Google Pay</option>
						<option value="Phone Pay">Phone Pay</option>
						<option value="Netbanking">Netbanking </option>
						<option value="Bank Transfer">Bank Transfer</option>
						<option value="Debit cards">Debit cards</option>
						<option value="Credit Cards">Credit Cards</option>
						<option value="Other">Other/Cash</option>				
					   </select>
					  </div>
	                <div class="custom-control w-80 text-center mt-3 mx-5">Transation ID</label><br>                
					   <input type="text" name="transaction_id"  id="transaction_id"  value="" class="form-control">
					</div>
				    <div class="custom-control w-80 text-center mt-3 mx-5">Transation Date<span class="text-danger">*</span><br>      
						 <input type="text" name="transation_date" value="<?php echo date('Y-m-d'); ?>" class="form-control-static datepicker" id="transation_date" required> 
				    </div>
                   
					 </div>
					<?php } ?>
										 
					</div>
					</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="submit" id="discountSubmit" class="btn btn-danger">Submit</button>
			</div>
			 <?php echo form_close(); ?>
         </div>
			
	</div>
</div> 
<!-- Modal END -->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		 minDate: 0,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
		onSelect: function(startDate, inst) 
		 { 
		  var endDate=$(".to_datepicker").val();
		  if(new Date(startDate) > new Date(endDate))
			{ 
	        alert("Start Date must be less then end date"); 
		    $(".datepicker").val('');
		   }
	    }
	});
	$( ".to_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) < new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".to_datepicker").val('');
		}
	 }		
});

$(document).ready(function(){
       $("#booking_type").change(function(){
		   var valueSelected = this.value;
		  if(valueSelected=='opd'){ 
		   $("#appointment_date").attr('required', true);
           $("#appointment_time").attr('required', true);
           $("#package_id").attr('required', false);
		   $("#package_start_date").attr('required', false);
		   $("#package_end_date").attr('required', false);		   
	       $('#pre_booking_ipd').hide();
		   $('#pre_booking_opd').show();
		  }else{
		   $("#package_id").attr('required', true);
		   $("#package_start_date").attr('required', true);
		   $("#package_end_date").attr('required', true);
		   $("#appointment_date").attr('required', false);
           $("#appointment_time").attr('required', false);
		   $('#pre_booking_opd').hide();	
		   $('#pre_booking_ipd').show();
          }
		 });
 });	
 
 
 	function toggleAttachmentBox() {
		var selected = $('#patient_type').val().trim().toUpperCase();
		if (selected === 'NORMAL') {
			if($('.jsHealthCardNotActive').length === 0){
				$('.jsRequired').html('*');
				$('input[id=jshealth_card_no]').prop('required', true);
            $('input[id=jshealth_card_no]').prop('readonly', false);
			}
			$('#attachment_box').hide();
		} else {
			if(selected !== ''){
				if($('.jsHealthCardNotActive').length === 0){
					$('.jsRequired').html('');
					$('input[id=jshealth_card_no]').prop('required', false);
               $('input[id=jshealth_card_no]').prop('readonly', true);
					$('input[id=jshealth_card_no]').val('');
				}
			}
			$('#attachment_box').show();
		}
	}

// Initial check on page load
	toggleAttachmentBox();

	// Trigger on change
	$('#patient_type').change(function () {
		toggleAttachmentBox();
		
	});


	</script>