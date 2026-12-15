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

<div class="padding_10">
		   <a href="<?php echo site_url('clinicmain/therapy_list_for_reception'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Clinic Therapy List'); ?></h5>
	<?php echo form_open_multipart('clinicmain/therapy_list_for_reception',array("class"=>"form-horizontal")); ?>
  	<div class="form-row">
        <div class="input-group col-md-6 mx-auto">
					<ul class="left-side-navbar c-display-flex align-items-center mt-2 mb-2">
						<li>
							<label class="label-5 c-select-date"> Date: </label>
						</li>
						<li>
							<input name="selected_date" type="text" value="<?php echo $_POST['selected_date'] ? $_POST['selected_date'] : date('Y-m-d'); ?>" autocomplete="off" class="form-control-static datepicker textbox-d" readonly>
						</li>
						<li>
							<button type="submit" class="mr-0 btn btn-sm btn-success float_left ml-3 custom-search-btn">Search</button>
						</li>
					</ul>
        </div>
    </div>
	<?php echo form_close(); ?>
<div class="clearfix"></div>
<!--Data display of branch-->
<table id="state-saving-datatable-22" class="table activate-select dt-responsive nowrap" style="display:none;">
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
</tbody>
</table>

<div class="scroll-me" style="overflow-x: scroll;">
	<table class="table activate-select dt-responsive nowrap dtHorizontalExample" style="width: max-content;">
		<thead>
			<tr>
				<th>#</th>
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
		    <!-- <th>Proceed to Bill</th> -->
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
				 //$getTotal[$key] = array(count($val));
				  ?>
				 <tr>
					 <td><?php echo $k; ?></td>
		 			<td style="vertical-align: top;"><a href="<?php echo site_url('clinicmain/therapy_detail/'.$val[0]['uhid'].'/'.$val[0]['id']); ?>"><?php echo $val[0]['uhid']; ?></a></td>
					<td><?php
						if(strlen($val[0]['branch_name']) > 20)
						{
						    echo substr($val[0]['branch_name'], 0, 20)."..";
						}
						else
						{
						    echo $val[0]['branch_name'];
						} ?>
					</td>
					<td><?php echo $val[0]['patient']; ?></td><?php
					$therapyIDPush = array();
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
				<td><?php echo date('d-m-Y', strtotime($val[0]['created_at'])); ?></td>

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
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd",
		changeYear: true,
		changeMonth: true,
		 maxDate: '0', 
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
