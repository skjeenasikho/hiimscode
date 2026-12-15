<style>
    .cst-dd {  width: 100px; border-radius: 23px; color: white!important; font-family: math; }
	.initialFormProgress .card{
		width: 50%;
	}

	.initialFormProgress .card-title {
  		display: flex;
	}

	.count{
		border-radius: 100%;
		font-size: 18px;
		font-weight: 800;
		color: #fff;
		width: 50px;
		height: 50px;
		display: flex;
		align-items: center;
		justify-content: center;
		margin: 0;
	}
	.count-description {
		text-align: center;
		padding-left: 22px;
		font-size: 17px;
		display: flex;
		align-items: center;
	}

	.timeIcon{
		top: 10px;
		right: 5px;
		cursor: pointer;
	}

	.timeIcon i{
		font-size: 15px;
	}

	.bgDanger{
		color: #721c24;
		background-color: #f8d7da;
		border-color: #f5c6cb;
	}

	.bgWaring{
		color: #856404;
		background-color: #fff3cd;
		border-color: #ffeeba;
	}

	.bgSuccess{
		color: #155724;
		background-color: #d4edda;
		border-color: #c3e6cb;
	}



	.bgDangerProcess{
		background-color: #721c24;
	}

	.bgWaringProcess{
		background-color: #856404;
	}

	.bgSuccessProcess{
		background-color: #155724;
	}

	

	.processbar{
		height: 5px;
		max-width: 100%;
	}

	.processBarContainer{
		background-color: #e3e3e3;
		height: 5px;
  		width: 100%;
	}

</style>
<style>
#all-appointment-history-datatable_filter {
    display: none !important;
}	
</style>
<?php initialFormProgress($pending); ?>
<div class="padding_10">
		   <a href="<?php echo site_url('doctor/appointment/appointment_history'); ?>" class="btn btn-success float_right">Refresh</a>
	</div>
	<div class="row">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Appointment History'); ?></h5>
		<p class="search-error" id="searchError">Please Select at least one input field.</p>
	</div>
	<?php if($this->router->fetch_method()=='appointment_history'){ ?>
	<small>Last 15 days Appointment</small>
	<?php } ?>
<!--Action-->
<?php /*<div>
	<?php echo form_open_multipart('doctor/appointment/search_history/',array("class"=>"form-horizontal","id"=>"appHistoryForm")); ?>
	 <div class="float_left padding_10">
	     <?php
		       $branchID=$this->session->userdata('login_branch');
			   $login_type=$this->session->userdata('login_type');
			    echo '<input name="branch_id" type="hidden" value="'.$branchID.'">';
			    if(!empty($branchID)  && $login_type=='nurse'){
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
	    <button type="submit" class="mr-0 btn btn-sm btn-success float_left">Search</button>
       </div>
	 <?php echo form_close(); ?>
</div> */?>
<!--End of Action//-->
<!--- Filter---->
<div class="custom_filter">
   <a href="javascript:;" id="all-appointment-history-toggle-form">Filter</a>
</div>
<div id="form-container">
   <div class="filter">
      <div class="row">
         <div class="col-md-12 date_range" id="date_range_sec">
            <div class="form-group">
               <label for="date_range">Date Range</label>
               <input name="date_range" id="date_range" type="text" value="" autocomplete="off" class="form-control" placeholder="Date Range" />
            </div>
         </div>
         <div class="col-md-5 d-none clear-filter" id="clear_filter">
            <div class="form-group">
               <a class="btn btn-danger clear-filter-btn" href="javascript:;"> Clear Filter</a>
            </div>
         </div>
      </div>
	  <?php /*if($branchId == 0){ ?>
		<div class="row">
			<div class="col-12">
					<select name="branch" id="filter_branch" class="form-control">
						<option value="">Select Branch</option>
						<?php 
							if($branchs){ 
								foreach($branchs as $branch){
							?>
								<option value="<?php echo $branch['id']; ?>"><?php echo $branch['name']; ?></option>
							<?php
								}
							} 
					?>
					</select>
			</div>
		</div>

	  <?php } */ ?>
	  <div class="row">
         <!--<div class="col-md-6">
            <div class="form-group">
               <input name="contact_no" id ="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>-->
         <div class="col-md-6">
            <div class="form-group">
               <!-- <input name="patient_uhid" id ="filter_patient_uhid" type="text" value="" autocomplete="off" class="form-control" placeholder="UHID" /> -->
			   <input name="uhid" id="filter_uhid"  type="text" value="" autocomplete="off" class="form-control" placeholder="Patient Uhid" />
            </div>
         </div>
		 <div class="col-md-6">
            <div class="form-group">
			<input name="contact_no" id ="filter_contact_no" type="text" value="" autocomplete="off" class="form-control" placeholder="Contact No." maxlength="10" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
            </div>
         </div>
      </div>
	  <div class="row">
		<div class="col-md-6">
            <div class="form-group">
               <input name="customer_name" id ="filter_customer_name" type="text" value="" autocomplete="off" class="form-control" placeholder="Customer Name" />
            </div>
         </div>
      </div>
	  
   </div>
</div>

<!--- Filter---->
   <div style="clear:both;"></div>
<!--Data display of appointment-->
<table id="all-appointment-history-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
	    <th>IAF</th>
		<th>Patient Per.</th>
		<th>UHID</th>
		<th>Patient</th>
		<th>Doctor</th>
		<th>App Date</th>
		<th>App Time</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>City</th>
		<th>State</th>
		<th>Created At</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<?php 
/*<tbody>
	<?php $sr=1;
	  $this->CI->load->model('Payment_model');
	  foreach($appointment as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
		<td><a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-<?= ($c['totalFill'])?'success':'danger'; ?> text-light p-1">IAF <?= ($c['totalFill'])?'<i class="fa fa-check" aria-hidden="true"></i>':'<i class="fa fa-times" aria-hidden="true"></i>'; ?></a></td>
		<td> <a href="<?php echo site_url('doctor/appointment/history_details/'.$c['id']); ?>" title="view"><?php echo $c['uhid']; ?></a></td>
		<td>
		<?php echo $c['patient'];?></td>
		<td><?php echo $c['doctor_name']; ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
		<td><?php echo $c['time_slot']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['age']; ?></td>
		<td><?php echo "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
		<td>
			 <a target="_blank" href="<?php echo site_url("doctor/PatientInitialForm/pdf/?aid={$c['id']}&patient_id={$c['patient_id']}&uhid=").encrypt($c['uhid']); ?>"  class="action-icon" title="Patient Form"> <i class="zmdi zmdi-download"></i></a>
		     <?php
		    $patientPaymentArr = $this->CI->Payment_model->get_patient_appointment_payment($c['id'],$c['date_app']);
		    if(empty($patientPaymentArr)){
			  echo '<span class="text-danger" title="payment Pending">Cancel</a>';
		    }else{ ?>
            <a href="<?php echo site_url('doctor/appointment/history_details/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
			<?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>*/?>
</table>
<!--End of Data display of appointment//-->

<!--JQuery-->
<script>
var base_url = '<?php echo base_url();?>';
$('#appHistoryForm').click(function() {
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
	  var dtrange=new Date(startDate);
	  dtrange.setMonth(dtrange.getMonth() + 1);
	  if(new Date(dtrange) < new Date(endDate))
		{
	     alert("You can select maximun 1 month date range");
		 $(".to_datepicker").val('');
		}
	 }
});
document.querySelector('.timeIcon').addEventListener('click', function(){
		this.closest('.initialFormProgress').remove();
	})
$("#all-appointment-history-toggle-form").click(function () {
		$("#form-container").toggleClass("form-visible");
});	
</script>
