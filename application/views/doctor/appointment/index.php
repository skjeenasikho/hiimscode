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


<?php initialFormProgress($pending); ?>

<div class="padding_10">
  <a href="<?php echo site_url('doctor/appointment/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Today Appointment'); ?></h5>
<div class="padding_10 float_right">
	<?php include('confirm_modal.php'); ?>
</div>

<div style="clear:both;"></div> 
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
	<thead>
		<tr>
			<th>#</th>
			<th>IAF</th>
			<th>Patient Per.</th>
			<th>UHID</th>
			<th>OPD ID</th>
			<th>Patient</th>
			<th>Doctor</th>
			<th>App Date</th>
			<th>App Time</th>
			<th>Gender</th>
			<th>Age</th>
			<th>Contact</th>
			<th>Type</th>
			<th>City</th>
			<th>State</th>
			<th>Created At</th>
			<th data-orderable="false">Actions</th>
		</tr>
	</thead>
	<tbody>		
	<?php 
		$sr=1;
	    $this->CI->load->model('Payment_model');
	    $this->CI->load->model('Registration_model');
	    $this->CI->load->model('Doctor_model');
		$historyBack = urlencode(base_url('doctor/appointment/index'));
	   foreach($appointment as $c){ ?>
    		<tr>
	    		<td><?php echo $sr; ?></td>
				<?php if(in_array(_allSession('id'), jatayudoctors())): ?>
					<td><a href="<?= base_url("doctor/appointment/patientIAF/{$c['id']}") ?>" class="btn btn-success text-light p-1">IAF</a></td>
				<?php else: ?>
					<td><a href="<?= base_url("doctor/PatientInitialForm?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back=").backUrl() ?>" class="btn btn-success text-light p-1">IAF</a></td>
				<?php endif;

				if($c['meta_value']){
					$patientPerUrl = site_url("doctor/PatientInitialForm/iafPerciptionPdf?uhid={$c['uhid']}&aid={$c['id']}&back={$historyBack}");
				}else{
					$patientPerUrl = ($c['totalFill'] > 5)?site_url("doctor/PatientInitialForm/iafPatientPerception?uhid={$c['uhid']}&aid={$c['id']}&patient_id={$c['patient_id']}&back={$historyBack}"):'javascript:;';
				}
				$colorPer = ($c['totalFill'] > 5)? 'success': 'danger';
				echo "<td><a target='_blank' href='$patientPerUrl' class='btn btn-{$colorPer}'>Patient Per.</a></td>";
				
				?>
				
				<td><a href="<?php echo site_url('doctor/appointment/details/'.$c['id']); ?>" title="view"><?php echo $c['uhid']; ?></a></td>
				<td><?php echo $c['patient_id']; ?></td>
				<td>
					<?php
						$patientArr = $this->CI->Registration_model->get_patient_registration($c['patient_id']);
						echo $patientArr['patient'];
					?>
				</td>
				<td><?php echo $c['doctor_name']; ?></td>
				<td><?php echo date("d-m-Y", strtotime($c['date_app'])); ?></td>
				<td><?php echo $c['time_slot']; ?></td>
				<td><?php echo $patientArr['gender']; ?></td>
				<td><?php echo $patientArr['age']; ?></td>
				<td><?php echo "XXXXX".substr($patientArr['contact_number'], 5, 12); ?></td>
				<td><?php echo $patientArr['patient_type']; ?></td>
				<td><?php echo $patientArr['city']; ?></td>
				<td><?php echo $patientArr['state']; ?></td>
				<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at']));  ?></td>
				<td>
					<a href="<?php echo site_url('doctor/appointment/details/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
					<a href="<?php echo site_url('doctor/appointment/prescription/'.$c['id']); ?>" target="blank" class="action-icon" title="prescription pad"> <i class="zmdi zmdi-book"></i></a>
					<a target="_blank" href="<?php echo site_url("doctor/PatientInitialForm/pdf/?aid={$c['id']}&patient_id={$c['patient_id']}&uhid=").encrypt($c['uhid']); ?>"  class="action-icon" title="Patient Form"> <i class="zmdi zmdi-download"></i></a>
					<?php if($c['doctor_checked'] == 'no'){ ?>
						<button data-toggle="modal" data-target="#modal_popup_revenue" uid="<?php echo $c['id']; ?>"  ustatus="<?php echo $c['doctor_checked']; ?>" style="color:white!important;font-family: emoji;" class=" btn btn-danger user_status" title="Doctor Confirmation"> Pending</button>
					<?php }else{ ?>
						<button class= "btn btn-success" style="color:white!important;font-family: emoji;">Confirmed</button> 
					<?php } ?>
	    		</td>
    		</tr>
   <?php $sr++; 
		} ?>
	</tbody>	
</table>

<?php if(count($appointment)==0){ ?>
 			<div align="center"><h3>Data is not exists</h3></div>
<?php } ?>
<div class="modal modal-danger fade" id="modal_popup_revenue">
    <div class="modal-dialog modal-sm" style=" text-align: center;padding-right:0px!important;">
        <?php echo form_open_multipart('doctor/appointment/patient_check_status',array("class"=>"form-horizontal")); ?>
         
	     	 <div class="modal-content">
                <div class="modal-header" >
                <h4 style="text-align: center;width: 100%;font-family: emoji;">Are you sure<br> you checked this patient</h4>
                    <input type="hidden" name="id" id="user_id" value="">
					<input type="hidden" name="status" id="user_status" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger pull-left cst-dd" data-dismiss="modal">No</button>
                    <button type="submit" name="submit" class="btn btn-success cst-dd">Yes</button>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>

<script type="text/javascript">
	$(document).on('click','.user_status',function(){
		var id = $(this).attr('uid');
		var status = $(this).attr('ustatus'); 
		$('#user_id').val(id); 
		$('#user_status').val(status); 
		$('#modal_popup_revenue').modal({backdrop: 'static', keyboard: true, show: true}); //show modal popup

	});

	function doctor_opd_room_confirm(){
		$('#confirmOPDRoomModal').modal({show:true});
	}  
	$(document).ready(function() {
		$('#opd_id').on('change', function() {
		var success = confirm('Are you sure you want to change the OPD Room?');
		if(success)
		{ this.form.submit(); }   		
		});
	});

	document.querySelector('.timeIcon').addEventListener('click', function(){
		this.closest('.initialFormProgress').remove();
	})
</script>
