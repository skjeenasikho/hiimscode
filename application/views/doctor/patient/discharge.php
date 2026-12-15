<style media="screen">
.gimdi-btn {
	-webkit-transition-duration: 400ms;
	-o-transition-duration: 400ms;
	transition-duration: 400ms;
	font-size: 18px;
	padding: 3px 3px 3px 5px;
	border-radius: 0.15rem;
	font-weight: 600;
	letter-spacing: 0.5px;
	margin: 3px 5px;
}
</style>
<div class="padding_10">
<a href="<?php echo site_url('doctor/patient/discharge'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discharge Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<?php if($this->router->fetch_method()=='discharge'){ ?>
	<small>Last 15 days Discharge</small>
	<?php } ?>
<!--Action-->
	<?php echo form_open_multipart('doctor/patient/search_discharge/',array("class"=>"form-horizontal","id"=>"dischargeForm")); ?>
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
				   Date From <input name="from_date" type="text" value="<?php echo isset($key)?$this->input->post('from_date'):'';?>" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo isset($key)?$this->input->post('to_date'):'';?>" class="form-control-static to_datepicker">
				</li>
				<li>
				   UHID <input name="uhid" type="text" value="<?php echo isset($key)?$this->input->post('uhid'):'';?>" class="form-control-static">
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
<!--Data display of branch-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Parent Name</th>
		<th>Contact Number</th>
		<th>Discharged by</th>
		<th>Discharged Remark</th>
		<th>Discharged Date</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	    foreach($patient as $c){
	?>
	<tr>
	    <td><?php echo $sr; ?> </td>
	    <td>
		   <?php
			 $this->CI->load->model('Registration_model');
			 $patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
			 echo $patientArr['uhid'];
			 ?>
        </td>
		<td><?php echo $patientArr['patient'];?> </td>
		<td><?php echo $patientArr['parent_name']; ?></td>
		<td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
		<td>
		<?php
			 $this->CI->load->model('Users_model');
			 $userArr = $this->CI->Users_model->get_users($c['discharged_by']);
			 echo $userArr['name'];
			 ?>
		</td>
		<td><?php echo $c['remark']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
		<td>
			<a href="<?php echo site_url('doctor/patient/discharge_patient_pdf_file/'.$c['patient_ipd_id']); ?>" class="gimdi-btn  btn-danger"><i class="zmdi zmdi-collection-pdf"></i></a>
		<?php if($c['status']=='pending'){ ?>
		<a href="<?php echo site_url('doctor/patient/discharge_summary/'.$c['patient_ipd_id']); ?>" class="action-icon" title="Add Summary/Lama"><i class="zmdi zmdi-plus"></i></a>
		<?php }else{ ?>
		<a href="<?php echo site_url('doctor/patient/discharge_summary/'.$c['patient_ipd_id']); ?>" class="action-icon" title="Edit Summary/Lama"><i class="zmdi zmdi-edit"></i></a><br>
		<a href="<?php echo site_url('doctor/patient/export_summary/'.$c['patient_ipd_id']); ?>" target="_blank" class="action-icon" title="Print Summary"><i class="zmdi zmdi-print"></i></a>
		<?php } ?>
		</td>
    </tr>

	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of branch//-->
<script>
$('#dischargeForm').click(function() {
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

$('.select_search').select2();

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
	  var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}
	 }
});
</script>
