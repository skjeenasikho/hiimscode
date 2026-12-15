<?php
function getCountTharapyByUsers($therapy) {
	$j=1;
	 foreach($therapy as $c){
		 $dsid = $c['uhid'];
		 $products[$dsid][] = $c;
	$j++;
	 }
	 $productsarray = array_values($products);
	 $getTotal4 = array();
	 foreach($productsarray as $key => $val) {
		 $getTotal[$key] = array(count($val));
	}
	$getTotal = array_merge($getTotal, $getTotal4);
	$getMax = max($getTotal);
	// $totalColumns = implode("",$getMax);
	$totalColumns = $getMax[0];
	return $totalColumns;
}

//echo "selected date: ".$_POST['selected_date'];
?>
<style media="screen">
	.width-80 {
		width: 80%;
	}
</style>
<div class="padding_10">
           <a href="<?php echo site_url('clinicmain/ipd_therapy_list'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Clinic IPD Therapy List'); ?></h5>
	<?php echo form_open_multipart('clinicmain/ipd_therapy_list',array("class"=>"form-horizontal")); ?>
  	<div class="form-row">
        <div class="input-group col-md-6 mx-auto">
					<ul class="left-side-navbar c-display-flex align-items-center mt-2 mb-2" style="position: relative; top: -13px;">
						<li>
							<label class="label-5 c-select-date"> Date: </label>
						</li>
						<li>
							<input name="selected_date" type="text" value="<?php echo $this->input->post('selected_date') ? $this->input->post('selected_date') : date('Y-m-d'); ?>" autocomplete="off" class="form-control-static datepicker textbox-d" readonly>
						</li>
						<li>
							<button type="submit" class="mr-0 btn btn-sm btn-success float_left ml-3 custom-search-btn">Search</button>
						</li>
					</ul>
        </div>
		<div class="col-md-3">
			<?php
				$this->CI->load->model('Branch_model');
				$dataArrBracnh = $this->CI->Branch_model->get_clinic_access_branch_list();
			?>
			<select name="branch_id"  id="search_branch_id"  class="form-control width-80">
				<option value="">--Select Branch--</option>
				<?php
					for($i=0;$i<count($dataArrBracnh);$i++)
				{  ?>
					<option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($_POST['branch_id']==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
				<?php } ?>
			</select>

		</div>
		<div class="col-md-3">
			<!-- <div class="float_left"> -->
			<?php
				$branchId=$this->session->userdata('login_branch');
				$this->CI->load->model('Patient_model');
				$BracnhPanel = $this->CI->Patient_model->get_branch_panel_by_id($branchId);
				$NewBracnhPanel=unserialize($BracnhPanel['panel']);
			?>
				<select name="panel_id"  id="search_panel_id"  class="form-control width-80">
					<option value="">--Select Panel--</option>
					<?php foreach($NewBracnhPanel as $NewBracnhPanel1) { ?>
						<option value="<?=$NewBracnhPanel1; ?>" <?php if($_POST['panel_id'] == $NewBracnhPanel1) { echo 'selected'; }?>> <?=$NewBracnhPanel1; ?></option>
					<?php } ?>
				</select>
				<!-- </div> -->
		</div>
		<input type="hidden" name="get_branch_id" value="<?php echo $_POST['branch_id'] ;?>">
    </div>

	<?php echo form_close(); ?>
<div class="clearfix"></div>
<!--Data display of branch-->
<table id="state-saving-datatable-00" class="table activate-select dt-responsive nowrap" style="display:none;">
<thead>
    <tr>
		<th>#</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Contact</th>
		<th>Branch</th>
		<th>Patient Type</th>
		<th>Therapy</th>
		<th>Category</th>
		<th>Therapy Date</th>
		<th>Therapist</th>
		<th>Therapist Remark</th>
		<th>Status</th>
		<th>Created Date</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>
	<?php  $srno=1;
	  foreach($therapy as $c){
	  ?>
    <tr>
	     <td><?php echo $srno; ?></td>
		<td> <a href="<?php echo site_url('clinicmain/therapy_detail/'.$c['uhid'].'/'.$c['id']); ?>"><?php echo $c['uhid'];?></a> </td>
		<td><?php echo $c['patient'];?> </td>
		<td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['branch_name']; ?> </td>
		<td><?php echo $c['patient_type']; ?> </td>
		<td><?php echo $c['therapy_name'];?> </td>
		<td><?php echo ucfirst($c['therapy_category']); ?></td>
		<td><?php if(!empty($c['therapy_date'])){ echo date("d-m-Y", strtotime($c['therapy_date'])); }else{ echo "N\A"; } ?> </td>
		<td><?php echo $c['therapist_name']; ?></td>
		<td><?php echo $c['therapist_remark']; ?></td>
		<td><span class="btn  btn-sm <?php if($c['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?> </td>
	    <td>
		   <a href="<?php echo site_url('clinicmain/therapy_detail/'.$c['uhid'].'/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
	    </td>
    </tr>
	<?php $srno++; } ?>
</thead>
</table>

<div class="scroll-me" style="overflow-x: scroll;">
	<table class="table activate-select dt-responsive nowrap dtHorizontalExample" style="width: max-content;">
		<thead>
			<tr>
			 <th>#</th>
		     <th>PHOTO</th>
		     <th>UHID</th>
		     <th>Branch</th>
			 <th>Paitent</th>
				<?php
				$length = getCountTharapyByUsers($therapy);
				// echo "length: ".$length;
		      for($i=1; $i<=$length; $i++){ ?>
		    <th>Service <?php echo $i; ?></th>
		    <th>Status</th>
		    <?php
		    } ?>
			<th>Date</th>
		    <th>Proceed</th>
		    <th>Bill Cofirmed</th>
		  </tr>
		</thead>
		<tbody>
			<?php
			$j=1;
			 foreach($therapy as $c){
			 $dsid = $c['uhid'];
			 $products[$dsid][] = $c;
			 $j++;
			 }
			 $productsarray = array_values($products);
			 // echo count($productsarray);
			 $k=1;
			 foreach($productsarray as $key => $val) {
			     $patientPhoto = $this->CI->Patient_model->get_patient_photo_bydate($val[0]['patient_id'],date("Y-m-d", strtotime($val[0]['created_at'])));
				 if(!empty($patientPhoto)){ 
				      if($patientPhoto['is_aws']=='yes'){
				        $ptPhoto=awsBucketUrl.'patient_photo/'.$patientPhoto['photo'];      
				      }else{
				        $ptPhoto='/public/patientPhoto/'.$patientPhoto['photo'];
				      }
				      
				  }else{ $ptPhoto="/public/patientPhoto/no_image.png";} 
				 //$getTotal[$key] = array(count($val));
				  ?>
			 <tr>
			    <td><?php echo $k; ?></td>
			    <td><img src="<?php echo $ptPhoto; ?>" style="width:60px; height:60px;"></td>
		 		<td style="vertical-align: top;"><a href="<?php echo site_url('clinicmain/therapy_detail/'.$val[0]['uhid'].'/'.$val[0]['id']); ?>"><?php echo $val[0]['uhid']; ?></a></td>
				<td><span title="<?php echo $val[0]['branch_name']; ?>"><?php echo substr($val[0]['branch_name'], 0, 20);   ?></span></td>
		 	    <td><?php echo $val[0]['patient']; ?></td><?php
				$therapyIDPush = array();
				$pendingCount=0;
			    for($i=0; $i<=$length-1; $i++){
						$getTherapyID = $val[$i]['id'];
						array_push($therapyIDPush, $getTherapyID);
						$getPatientID= $val[$i]['patient_id'];
						$therapyName= $val[$i]['therapy_name'];
						if($therapyName) {  ?>
							<td><?php echo $therapyName; ?></td>
							<td style="vertical-align: top;">
								<span class="btn btn-sm c-padding <?php if($val[$i]['status']=='completed') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($val[$i]['status']); ?></span>
							</td><?php
							if($val[$i]['status']=='pending'){
			                $pendingCount=$pendingCount+1;				    
							}
						} else { echo '<td style="text-align:left; vertical-align: top;">N\A</td><td style="text-align:left; vertical-align: top;">N\A</td>'; }
				 	} ?>
				<?php
					$patientType = $val[0]['patient_services_patient_type'];
					if($patientType == "opd") {
							$url = site_url('clinic/appointment/bill/'.$val[0]['patient_id']);
					} else if($patientType == "day_care") {
							$url = site_url('clinic/patient/bill/'.$val[0]['patient_id']);
					} else if($patientType == "ipd") {
							$url = site_url('clinic/patient/bill/'.$val[0]['patient_id']);
					} else {
							$url = "#";
					}
					//print_r($therapyIDPush);
					$setTherapyID = array();
					foreach($therapyIDPush as $key => $value) {
							$setTherapyID[] = $value;
					}
					$putTherapyID = implode(',', array_filter($setTherapyID));
				?>
				<td><?php echo date("d-m-Y", strtotime($val[0]['created_at'])); ?></td>
				<td style="vertical-align: top;">
					<?php
					if($val[0]['invoice_id'] == NULL) { if($pendingCount>0){ ?>
						<a data-patientid="<?php echo $val[0]['patient_id']; ?>" data-therapyid="<?php echo $putTherapyID; ?>" data-patienttype="<?php echo $val[0]['patient_type']; ?>" href="<?php echo site_url('clinicmain/ipd_therapy_list'); ?>" class="btn btn-info c-padding text-white allTherapyCompleteModal">Proceed to Therapy</a>
						<?php } ?>
						<!--a data-patientid="<?php echo $val[0]['patient_id']; ?>" data-therapyid="<?php echo $putTherapyID; ?>" data-patienttype="<?php echo $val[0]['patient_type']; ?>" href="<?php echo $url; ?>" class="btn btn-info c-padding text-white allTherapyCompleteModal">Proceed to Bill</a-->
						<?php
					} else { ?>
						<div class="disable-outer">
							<a data-patientid="" data-therapyid="" data-patienttype="" href="<?php echo $url; ?>" class="btn btn-info c-padding text-white disable-proceed-btn">Proceed</a>
						</div>
					<?php
					} ?>
				</td>
				<td style="vertical-align: top;">
						<?php
								if($val[0]['invoice_id'] != NULL) {
										$billConfirmedStatus = "Completed";
										$btnClass = "btn-success";
								} else {
										$billConfirmedStatus = "Pending";
										$btnClass = "btn-danger";
								}
						?>
						<span class="btn  btn-sm c-padding <?php echo $btnClass; ?>"><?php echo ucfirst($billConfirmedStatus); ?></span>
				</td>
			</tr><?php
				$k++;
			}
			?>

		</tbody>
	</table>
</div>
<!-- Modal -->
<!-- Modal DELETE CONFIRM START -->
<div id="clickAllTherapyModal" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
		<?php echo form_open_multipart('clinic/appointment/all_therapy_update_by_clinic_admin',array("class"=>"form-horizontal")); ?>
		  <input type="hidden" name="patient_id" class="form-control" id="putPatientID" value="">
			<input type="hidden" name="cpmpleted_therapy_id" id="cpmpleted_therapy_id" class="form-control" value="">
			<input type="hidden" name="bill_page_url" id="billPageUrl" class="form-control" value="">
			<input type="hidden" name="patient_type" id="putPatientType" class="form-control" value="">
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100">Are you sure you have completed all the therapies till date?</h5>
                 <p class="mt-20">Please select status of patient therapy</p>
                   <div class="form-group w-100 mt-20">
				   <div class="row">
                       <div class="col-md-4"><label class="status" for="emailaddress">Status</label></div>
						<div class="col-md-6">
						 <select name="status"  id="status"  class="form-control" required>
							<option value="">--Select--</option>
							<option value="completed" selected>Completed</option>
							<option value="pending" disabled>Pending</option>
                         </select>
                        </div>
					  </div>
					</div>
					 <!-- <div class="form-group w-100 mt-1"> -->
					  <!-- <div class="row"> -->
				   <!-- <div class="col-md-4"><label for="total_therapy" class="control-label">Therapy Date</label> </div> -->
				   <!-- <div class="col-md-8"> -->
						 <input type="hidden" name="therapy_date" id="therapy_date" class="form-control-static" value="<?=date('Y-m-d')?>" required readonly>
					 <!-- </div> -->
				   <!-- </div> -->
				   <!-- </div> -->
					<!-- <div class="form-group mt-20"> -->
						<!-- <label class="therapist_remark" for="emailaddress">Enter Remark</label> -->
						<input type="hidden" class="form-control" name="therapist_remark" id="therapist_remark" cols="42" rows="4"/>
					<!-- </div> -->
					</div>
			<div class="modal-body">
				<p id="modal_text"></p>
			</div>
			<div class="modal-footer justify-content-center">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a id="" href=""><button type="submit" class="btn btn-danger">Confirm</button></a>
			</div>
			 <?php echo form_close(); ?>
		</div>
	</div>
</div>
<!-- Modal END -->
<!--End of Data display of branch//-->
<!--JQuery-->
<script>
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
	var dtrange=new Date(startDate);
	 dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}
	 }
});

// $(document).ready(function () {
//   $('.dtHorizontalExample').DataTable({
//     "scrollX": true
//   });
//   $('.dataTables_length').addClass('bs-select');
// });

$(document).ready(function(){
	$('.allTherapyCompleteModal').click(function(event){
		event.preventDefault();
		var therapyID = $(this).data("therapyid");
		var patientID = $(this).data("patientid");
		var billPageUrl = $(this).attr("href");
		var getPatientType = $(this).data("patienttype");
		$("#billPageUrl").val(billPageUrl);
		$("#putPatientType").val(getPatientType);
		$("#putPatientID").val(patientID);
		$("#cpmpleted_therapy_id").val(therapyID);
		$("#clickAllTherapyModal").modal('show');
	});

});
</script>
