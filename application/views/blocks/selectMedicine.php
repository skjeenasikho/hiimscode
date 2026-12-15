<table class="table table-striped table-bordered">
    <tr>
	    <th align="left"><input type="checkbox" id="chkAll" /></th>
		<th>Medicine</th>
		<th>QTY</th>
		<th>By Doctor</th>
		<th>Dosage</th>
		<th>Frequency</th>
		<th>Days</th>
		<th>remark</th>
		<th>Status</th>
		<th>Barcode</th>
		<th>Price</th>
		<th>Date</th>
        <th>Action</th>
    </tr>
	<tr class="hidden_form" style="display:none;" type-medicine="" >
		<td></td>
	 	<?php //echo form_open_multipart('admin/appointment/medicine/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
		<input type="hidden" name="medicine_type" class="form-control" id="medicine_type" value="paid">
		<input type="hidden" name="medBranchId" id="medBranchId" value="<?=$branch['branch_user']?>">  
	    <?php
            $this->CI->load->model('Medicine_model');
            $dataArr = $this->CI->Medicine_model->get_branch_medicine($appointment['branch_id']);
	    ?>
    	<td style='display: none'>
			<select name="medicine_id" class="form-control medicineListingDropDown isWalletYes" required>
				<option> - - - - Select - - - - </option> 
				<?php  
				for($i=0;$i<count($dataArr);$i++) { 
					if(  $dataArr[$i]['isNonWallet'] ){
						continue;
					}

				?> 
					<option value="<?=$dataArr[$i]['id']?>" data-id="<?=$dataArr[$i]['remaining_quantity']?>" data-product-id="<?=$dataArr[$i]['product_id']?>"><?=ucfirst($dataArr[$i]['name'])?></option> 
				<?php } ?> 			   
			</select>
        </td>
        <td style='display: none'>
			<select name="medicine_id"  class="form-control medicineListingDropDown isWalletNo" required>
				<option>---- Select ----</option>
				<?php
					for($i=0;$i<count($dataArr);$i++){ 
						if(  !$dataArr[$i]['isNonWallet'] ){
							continue;
						}
						?>
						<option value="<?=$dataArr[$i]['id']?>"  data-id="<?=$dataArr[$i]['remaining_quantity']?>" data-product-id="<?=$dataArr[$i]['product_id']?>">
						<?=ucfirst($dataArr[$i]['name'])?></option>
			<?php } ?>
			</select>
         </td>
		 <td>
			<select name="qty" id="paid_medicine_qty" class="form-control" style="width:70px;">
				<option value="">--Select--</option>
			</select>
     	</td>
		<td>
		<?php
		  $this->CI->load->model('Doctor_model');
		  $doctorArr = $this->CI->Doctor_model->get_branch_doctors($appointment['branch_id']);
		?>
            <select name="doctor_id"  id="sel_doctor_id"  class="form-control" required>
				<option value="">---- Select ----</option>
				<?php
				 for($i=0;$i<count($doctorArr);$i++)
				 {
				?>
				 <option value="<?=$doctorArr[$i]['id']?>" <?php if($doctorArr[$i]['id']==$appointment['doctor_id']) echo "selected"; ?>><?=$doctorArr[$i]['name']?></option>
				<?php
				 }
				?>
			</select>
	    </td>
		<td>
			<!-- <input type="text" name="dosage" class="form-control" id="dosage" placeholder="00 mg" required>  -->
			<select name="dosage"  id="dosage"  class="form-control" required>
				<option value="1-1-1">1-1-1</option>
				<option value="1-0-1">1-0-1</option>
				<option value="1-1-0">1-1-0</option>
				<option value="0-1-1">0-1-1</option>
				<option value="0-0-1">0-0-1</option>
				<option value="1-0-0">1-0-0</option>
				<option value="2-2-2">2-2-2</option>
				<option value="2-0-2">2-0-2</option>
				<option value="0-0-2">0-0-2</option>
			</select>
		</td>
		<td>
			<!-- <input type="text" name="frequency" class="form-control" id="frequency" placeholder="0-0-0" required>  -->
			<select name="frequency"  id="frequency"  class="form-control" required>
				<option value="1-Spoon">1 Spoon</option>
				<option value="2-Spoon">2 Spoon</option>
				<option value="1/2-Spoon">1/2 Spoon</option>
				<option value="10-Mg">10 Mg</option>
				<option value="20-Mg">20 Mg</option>
				<option value="30-Mg">30 Mg</option>
				<option value="50-Mg">50 Mg</option>
				<option value="100-Mg">100 Mg</option>
				<option value="150-Mg">150-Mg</option>
				<option value="200-Mg">1200 Mg</option>
				<option value="250-Mg">250 Mg</option>
				<option value="300-Mg">300 Mg</option>
				<option value="500-Mg">500 Mg</option>
				<option value="1-Drop">1 Drop</option>
				<option value="2-Drop">2 Drop</option>
				<option value="3-Drop">3 Drop</option>
				<option value="4-Drop">4 Drop</option>
				<option value="5-Drop">5 Drop</option>
			</select>
		</td>
		<td><input type="number" name="days" class="form-control" id="days" required> </td>
		<td><input type="text" name="remark" class="form-control" id="remark"></td>
		<td><button type="button" ids="add_order_product" class="btn btn-success add_order_product">Add</button></td>
    </tr>
    <tr>
		<td colspan="13">
			<div class="order_medicine_outer" id="order_medicine_outer">
				<?php echo form_open_multipart('admin/appointment/medicine/'.$appointment['id'],array("class"=>"form-horizontal")); ?>
					<div class="order_medicine ml-4" id="order_medicine"></div>
					<button type="submit" id="add_order_medicine" class="btn btn-success mt-1" style="display:none;">Save All</button>
			<?php echo form_close(); ?>
			</div>
		</td>
	</tr>
	<?php
		// $this->CI->load->model('Medicine_model');
		// $dataMedicine = $this->CI->Medicine_model->get_opd_patient_medicine_list($appointment['id']);
		$price_with_gst=0;
		$medQty=0;
		foreach($dataMedicine as $c){
	 		if(empty($c['order_id'])){ ?>
				<tr>
					<td>
						<?php 	if($c['medicine_type']!='outside' && $c['status']=="pending" && $c['barcode_applicable']=="N"){ ?>
									<input type="checkbox" name="med_status_change" value="<?php echo $c['id']; ?>" />
						<?php   }else{ ?>
									<input type="hidden" id="saved_med_id_<?php echo $c['medicine_id']; ?>" name="saved_med_id_<?php echo $c['medicine_id']; ?>" value="<?php echo $c['medicine_id']; ?>" />
						<?php 	} ?>
					</td>
					<td><?php echo $c['medicine_name'] ? $c['medicine_name'] : 'N/A'; ?></td>
					<td><?php echo $c['qty']; $medQty += $c['qty']; ?></td>
					<td>
						<?php
							$this->CI->load->model('Doctor_model');
							$doctorArr = $this->CI->Doctor_model->get_doctor($c['doctor_id']);
							echo $doctorArr['name'] ? $doctorArr['name'] : 'N/A';
						?>
					</td>
					<td><?php echo $c['dosage']; ?></td>
					<td><?php echo $c['frequency']; ?></td>
					<td><?php echo $c['days']; ?></td>
					<td><?php echo $c['remark']; ?></td>
					<td>
						<?php 
							if($c['medicine_type']!='outside'){
								if($this->session->userdata('group_id')==5){
									if($c['status']=="pending"){ 
											if($c['barcode_applicable']=="Y"){ 
												$branch_id=$this->session->userdata('login_branch');
												$barArr=array('patient_id'=>$appointment['id'],'branch_id'=>$branch_id,'patient_medicine_id'=>$c['id'],'product_id'=>$c['product_id'],'qty'=>$c['qty'],'medicine_id'=>$c['medicine_id']); ?>
												<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-target="#medicineBarcodeConfirmModal"><i class="ti-shine"></i> Barcode</button>
									<?php }else{ ?>
												<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" data-target="#medicineConfirmModal" onClick="patientMedicineConfirm(this.id)"><i class="ti-shine"></i> <?php echo ucfirst($c['status']); ?></button>
									<?php }
									}else{ ?>
										<button type="button" class="btn btn-outline-info mb-2 mr-2"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>
							<?php } ?>
						<?php }else{
									if($c['status']=="pending"){ ?>
										<button type="button" class="btn btn-outline-warning mb-2 mr-2"><i class="ti-shine"></i>  <?php echo ucfirst($c['status']); ?></button>
							<?php }else{ ?>
										<button type="button" class="btn btn-outline-info mb-2 mr-2"><i class="ti-check"></i>  <?php echo ucfirst($c['status']); ?></button>
							<?php  }
								}
							}else{ echo "N\A"; }
						?>
				</td>
				<td class="text-center"><?php echo $c['barcode_applicable']; ?></td>
				<td class="text-center">
						<?php   echo $c['price_with_gst']."*".$c['qty']."=";
								echo $medTotal=$c['price_with_gst']*$c['qty'];
								$price_with_gst+=$medTotal; ?>
					</td>
					<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
					<td>
						<?php if($c['invoice_id']=="" && $c['order_id']==""){ ?>
						<!--a href="<?php //echo site_url('admin/appointment/medicine_edit/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a-->
						<a href="<?php echo site_url('admin/appointment/remove_medicine/'.$c['id']); ?>" onclick="return confirm('Are you sure you want to delete?');" class="action-icon"> <i class="zmdi zmdi-delete"></i></a>
						<?php } ?>
					</td>
				</tr>
	<?php } 
		} 
	?>
	<tr class="Medicine_total">
	<?php if($this->session->userdata('group_id')==5){ ?>
			<td>
				<button type="button" class="btn btn-outline-warning mb-2 mr-2" id="<?=$c['id'];?>" data-toggle="modal" onClick="patientAllMedicineConfirm()"><i class="fa fa-arrow-circle-right"></i></i></button>
			</td>
			<th class="text-right">Total Qty</th>
			<th><?php echo $medQty; ?></th>
			<th colspan="7"></th>
			<th>Total Price</th>
			<th><?php echo $price_with_gst; ?> </th>
			<th colspan="2"></th>
	<?php } ?>
	</tr>
</table>
<?php section('script') ?>
	<script>
		$('.medicineListingDropDown').on('select2:select', function (e) {
			if($(`#added_medicine_id_${e.params.data.id}`).length > 0 || $(`#saved_med_id_${e.params.data.id}`).length > 0 ) {
				Swal.fire({
					icon: "error",
					title: "Oops...",
					text: `${e.params.data.text} medicine already added.`,
				});
				$('.medicineListingDropDown').val(null).trigger('change');
			}
		});
	</script>
<?php end_section() ?>