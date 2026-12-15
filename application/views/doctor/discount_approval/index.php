<div class="padding_10">
<a href="<?php echo site_url('doctor/discount_approval'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient for discount Approval'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Data display of company-->
<!--Action-->
<div>
	<?php echo form_open_multipart('doctor/discount_approval/search/',array("class"=>"form-horizontal","id"=>"discountForm")); ?>
	 <div class="float_left padding_10">
	     <?php
		   $branchID=$this->session->userdata('login_branch');
		   $login_type=$this->session->userdata('login_type');
		    echo '<input name="branch_id" type="hidden" value="'.$branchID.'">';
			if(!empty($branchID) && $login_type=='nurse'){
			$this->CI->load->model('Doctor_model');
			$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
			?>
		  <select name="doctor_id"  id="search_doctor_id"  class="form-control">
			<option value="">--Select doctor--</option>
			<?php
			 for($i=0;$i<count($dataArr);$i++)
			 {
			?>
			 <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
			<?php
			 }
			?>
		  </select>
		   <?php }else{
		     $doctorId=$this->session->userdata('id');
		     echo '<input name="doctor_id" type="hidden" value="'.$doctorId.'">';
		   } ?>
		  </div>
		   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" class="form-control-static to_datepicker">
				</li>
				<li>
				   UHID <input name="uhid" type="text" value="<?php echo $this->input->post('uhid');?>" class="form-control-static">
				</li>
			</ul>
	    </div>
	  <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
   <div style="clear:both;"></div>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>UHID</th>
		<th>Name</th>
		<th>Phone</th>
		<th>Type</th>
		<th>Amount</th>
		<th>Discount</th>
		<th>Discount Remark</th>
		<th>Status</th>
		<th>Approved By</th>
		<th>Approval Requiest Date</th>
		<th>Aaction</th>

    </tr>
</thead>
<tbody>
	<?php $sr=1;
	  $this->CI->load->model('Discount_approval_model');
	   $this->CI->load->model('Doctor_model');
	    $this->CI->load->model('Users_model');
	 foreach($discount_data as $c){	 ?>
    <tr>
	     <td><?php echo $sr; ?></td>
		 <?php
		  if($c['patient_type']=='opd'){
		   $patientArr = $this->CI->Discount_approval_model->get_opd_discount_approval_patient($c['patient_id']);
		   ?>
		   <td><?php echo $patientArr['uhid']; ?></td>
	    	<td><?php echo $patientArr['patient'];?> </td>
			<td><?php echo $patientArr['contact_number']; ?></td>
		   <?php }else{ ?>
		     <td><?php echo $c['uhid']; ?></td>
	    	<td><?php echo $c['patient'];?> </td>
			<td><?php echo $c['contact_number']; ?></td>
		  <?php } ?>
		    <td><?php echo ucfirst($c['discount_type']); ?></td>
			<td><?php echo ucfirst($c['total_amount']); ?></td>
			
			<td>
			 <?php if(!empty($c['discount_percentage'])){ echo $c['discount_percentage']."%"; }else{ echo $c['discount_fixed']; } ?>
			 </td>
			  <td><?= $c['discount_remark']??'N/A'; ?></td>
			<td>
			<?php if($c['status']=='approved'){
			  echo '<span class="text-success">'.ucfirst($c['status']).'</span>';
			  }else{
              echo '<span class="text-danger">'.ucfirst($c['status']).'</span>';
			  }
			  ?>
			 </td>
			 <td>
			 <?php  if(!empty($c['approved_group_id'])){
					 if($c['approved_group_id']==3 || $c['approved_group_id']==4){
					  $dataArr = $this->CI->Doctor_model->get_doctor($c['approved_by']);
					  echo $dataArr['name'];
				     }else{
					  $usersArr = $this->CI->Users_model->get_users($c['approved_by']);
					  echo $usersArr['name'];
				   }
			    }
			  ?>
			  </td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
		<td>
		<?php if($c['invoice_id']==''){ ?>
           <button type="button" class="btn btn-outline-info btn-sm approvalPatientDiscount" data-per="<?= $c['discount_percentage'];?>" data-fixed="<?= $c['discount_fixed'];?>" id="<?= $c['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal"><i class="zmdi zmdi-eye"></i></button>
		   <?php }else{ echo '<span class="text-danger">Order Created</span>'; }  ?>
	    </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of discount_data//-->

<?php include('confirm_discount_modal.php'); ?>
<!--JQuery-->
<script>
$('#discountForm').click(function() {
	// $this = $(this);
	var els = $('input[type=text]').filter(function() {
			// alert("fffff");
	    return this.value !== "" && this.value !== "0";
			// return false;
	});
	// alert(els.length);
	if(els.length <= 0) {
		// alert("please select one");
		$('#searchError').show();
		return false;
	} else {
		$('#searchError').hide();
		return true;
	}
});

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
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
	  if(new Date(endDate) <= new Date(startDate))
		{
	     alert("End Date must be greater then start date");
		 $(".to_datepicker").val('');
		}
	 }
});
</script>
