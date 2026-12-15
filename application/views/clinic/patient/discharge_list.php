<div class="padding_10">
<a href="<?php echo site_url('clinic/patient/discharge_list'); ?>" class="btn btn-success float_right">Refresh</a>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discharge Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
	<?php echo form_open_multipart('clinic/patient/search_discharge/',array("class"=>"form-horizontal","id"=>"dischargeForm")); ?>
	 <div class="float_left padding_10">
	     <?php
		   $branchID=$this->session->userdata('login_branch');
		   $login_type=$this->session->userdata('login_type');
			echo '<input name="branch_id" type="hidden" value="'.$branchID.'">';
			$this->CI->load->model('Doctor_model');
			if(!empty($branchID)){
				$dataArr = $this->CI->Doctor_model->get_branch_doctors($branchID);
			   }else{
			    $dataArr = $this->CI->Doctor_model->get_all_doctor();
			   }
			?>
		  <select name="doctor_id"  id="search_doctor_id"  class="form-control">
			<option value="">--Select doctor--</option>
			<?php
			 for($i=0;$i<count($dataArr);$i++)
			 {
			?>
			 <option value="<?=$dataArr[$i]['id']?>" <?php if($this->input->post('doctor_id')==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
			<?php
			 }
			?>
		  </select>
			 
		  </div>
			<div class="col-md-4">
				<div class="float_left padding_10">  
					<?php $branchId=$this->session->userdata('login_branch'); 
						$this->CI->load->model('Patient_model');
						$BracnhPanel = $this->CI->Patient_model->get_branch_panel_by_id($branchId);
						$NewBracnhPanel=unserialize($BracnhPanel['panel']); 
					?>
					<select name="panel_id"  id="search_panel_id"  class="form-control"> 
						<option value="">--Select Panel--</option> 
						<?php foreach($NewBracnhPanel as $NewBracnhPanel1) { ?>
							<option value="<?=$NewBracnhPanel1; ?>" <?php if($_POST['panel_id'] == $NewBracnhPanel1) { echo 'selected'; }?>> <?=$NewBracnhPanel1; ?></option> 
						<?php } ?>
					</select> 
				</div>
				<input type="hidden" name="getpatienttype" value="<?php echo $_POST['panel_id']; ?>">
			</div>
		   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date');?>" autocomplete="off" class="form-control-static datepicker">
				</li>
				<li class="mr-15">
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date');?>" autocomplete="off" class="form-control-static to_datepicker">
				</li>
				<li>
				   UHID <input name="uhid" type="text" value="<?php echo $this->input->post('uhid');?>" autocomplete="off" class="form-control-static">
				</li>
			</ul>
	    </div>
	  <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-sm btn-success float_left">Search</button>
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
		<th>Discharged by</th>
		<th>Discharged Date</th>
		<th>File Status</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>
	<?php $sr=1;
	 foreach($patient as $c){ ?>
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
		<td>
		<?php
			 $this->CI->load->model('Users_model');
			 $userArr = $this->CI->Users_model->get_users($c['discharged_by']);
			 echo $userArr['name'];
			 ?>
		</td>
		<td><?php echo $c['discharge_date'];  ?> </td>
		<td style="color:blue;"><?php echo $c['file_status']; ?></td>
		<td>
		<a href="<?php echo site_url('clinic/patient/discharge_details/'.$c['patient_ipd_id']); ?>" target="_blank" class="action-icon" title="view"><i class="zmdi zmdi-eye"></i></a><br>
		<a href="<?php echo site_url('clinic/patient/discharge_summary/'.$c['patient_ipd_id']); ?>"  class="action-icon" title="print view" target="_blank"><i class="zmdi zmdi-print"></i></a>

		</td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of branch//-->
<!--No data-->
<?php
	if(count($patient)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<!--JQuery-->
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

	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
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
</script>
