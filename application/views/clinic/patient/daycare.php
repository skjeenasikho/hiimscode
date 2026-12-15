<div class="padding_10">
<a href="<?php echo site_url('clinic/patient/daycare'); ?>" class="btn btn-success float_right">Refresh</a>
<?php 
$userGroupID=$this->session->userdata('group_id');
if($userGroupID==14){ ?>
<a href="<?php echo site_url('clinic/patient/daycare_active_export'); ?>" class="btn btn-success float_right mr-3">Daycare Export</a>
<?php } ?>
</div>
<div class="row">
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Day Care Patient'); ?></h5>
	<p class="search-error" id="searchError">Please Select at least one input field.</p>
</div>
<!--Action-->
<div>
	<?php echo form_open_multipart('clinic/patient/search_daycare/',array("class"=>"form-horizontal",'id'=>"daycareForm")); ?>
	 <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
		<div class="float_left padding_10">
		<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control">
				<option value="">--Select Branch--</option>
				<?php
				 for($i=0;$i<count($dataArrBracnh);$i++)
				 {
				?>
				 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
		 </div>
		   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	    <?php } ?>
		 <div class="float_left padding_10">
		 <?php
			   $this->CI->load->model('Doctor_model');
			   $branchID=$branchId==0 ? $branch_id : $branchId;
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
				 <option value="<?=$dataArr[$i]['id']?>" <?php if($doctor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['name']?></option>
				<?php
				 }
				?>
			  </select>
			  </div>
			  <div class="float_left padding_10">  
				<?php 
					$branchId=$this->session->userdata('login_branch'); 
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
	 <div  class="float_left">
			<ul class="left-side-navbar d-flex align-items-center">
				<li>
				   <label class="label-3">UHID</label> <input name="uhid" type="text" value="<?php echo $this->input->post('uhid'); ?>" autocomplete="off" class="form-control-static textbox-d " >
				</li>
				<li>
				  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d ">
				</li>
			</ul>
			<ul class="left-side-navbar d-flex align-items-center mt-2 mb-2">
				<li>
				   <label class="label-5" > Date From </label><input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" autocomplete="off" class="form-control-static datepicker textbox-d" >
				</li>
				<li>
				   <label  class="label-6">To</label> <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" autocomplete="off" class="form-control-static to_datepicker textbox-d">
				</li>
			</ul>
	    </div>
	  <div class="float_left pl-10 pt-4">
	<button type="submit" class="mr-0 btn btn-sm btn-success float_left mt-3 ml-3">Search</button>
</div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//-->
    <div style="clear:both;"></div>
<!--Data display of patient-->
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th>
		<?php if($branchId==0){ ?>
		<th>Branch</th>
		<?php } ?>
		<th>UHID</th>
		<th>Name</th>
		<th>Doctor</th>
		<th>Age</th>
		<th>File Status</th>
		<th>Type</th>
		<th>Prescribed Days</th>
		<th>Received</th>
		<th>Last therapy date</th>
		<th>Admit Date</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>	
	<?php $sr= 1;
	     $this->CI->load->model('Branch_model');
	     $this->CI->load->model('Therapy_model');
	    foreach($patient as $c){ 
	    $plannerArr = $this->CI->Therapy_model->get_patient_therapy_planner_detail($c['uhid']);
	    ?>
         <tr>
	     <td><?php echo $sr; ?></td>
		 <?php if($branchId==0){ ?>
		 <td><?php
		 $dataArr = $this->CI->Branch_model->get_branch($c['branch_id']);
		 echo $dataArr['name'];?>
		 </td>
		 <?php } ?>
           <td><a href="<?php echo site_url('clinic/patient/details/'.$c['id']); ?>" target="_blank" title="view"><?php echo $c['uhid']; ?></a></td>
		  <td><?php echo $c['patient_name'];?></td>	
		  <td><?php echo $c['doctor_name'];?></td>
		  <td><?php echo $c['age']; ?></td>
		  <td style="color:blue;"> <?php echo $c['file_status']; ?></td>
		  <td><?php echo $c['patient_type']; ?></td>
		  <td><?= $plannerArr['prescribed_days']??'N\A'; ?></td>
		  <td><?php if($plannerArr['day_number']==NULL){
			 echo "N\A"; 
		  } else{ echo $plannerArr['day_number'];
		  }?></td>
		  <td><?php 
		      if($plannerArr['therapy_date']=='0000-00-00' || $plannerArr['therapy_date']==NULL){
				   echo "N\A"; 
			    }else{ echo date("d-m-Y", strtotime($plannerArr['therapy_date'])); } ?>
		  </td>
		  <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
		  <td>
    <a href="<?php echo site_url('clinic/patient/details/'.$c['id']); ?>" target="_blank" class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
    <!--a href="<?php //echo site_url('clinic/patient/save/'.$c['id']); ?>" target="_blank" class="action-icon" title="edit"> <i class="zmdi zmdi-edit"></i></a-->
         </td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
<!--End of Data display of patient//-->

<!--JQuery-->
<script>
$('#daycareForm').click(function() {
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
