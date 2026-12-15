
<style>
	.trLight{
		color: #495057;
		background-color: #e9ecef;
		border-color: #dee2e6;
	}
	.rotate-down {
		transform: rotate(90deg);
		transition: transform 0.2s ease;
	}
</style>
<div class="row">
	<div class="col-md-3">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Today Therapy List'); ?></h5>
	</div>
	<div class="col-md-2">
		<div class='form-group'>
			<label>Panel</label>
			<select class='form-control'>
				<option value=''>All</option>
				<?php 
					$panel = unserialize($panel['panel']);
					foreach($panel as $value) { ?>
						<option value="<?=$value; ?>" <?php if( isset($_GET['panel']) && $_GET['panel'] == $value) { echo 'selected'; }?>> 
							<?=$value; ?>
						</option>
					<?php }
				?>
			</select>
		</div>
	</div>
	<div class="col-md-2">
		<div class='form-group'>
			<label>Branch</label>
			<select class='form-control' name='branchName'>
				<option value=''>All</option>
				<?php 
					if($branch){
						foreach($branch as $key => $value){
							$select = "";
							if(isset($_GET['branch']) && $_GET['branch'] == $value['id'] ){
								$select = "selected";
							}
							echo "<option {$select} value='{$value['id']}' >{$value['name']}</option>";
						}
					}
				?>
			</select>
		</div>
	</div>
	<div class="col-md-5">
		<label>Date</label>
		<div class="d-flex">
			<div class='w-100' style="margin-right: 50px;">
				<input name="dates" class="form-control listDateFilter" value="<?= $_GET['date']??'' ?>" />
			</div>
			<a href="<?= base_url('clinicmain/today_therapy_list'); ?>" class="btn btn-success mr-4 text-light" id="resettodayTherapyList">Reset</a>
			<?php 
				$query = parse_url($_SERVER['REQUEST_URI']); 
			
			?>
			<a href="<?= base_url('clinicmain/exportTherapyList?'.$query['query']??''); ?>" class="btn btn-info text-light" id="exportTherapyList">Export</a>
		</div>
	</div>
</div>
<table class='table table-bordered table-sm mt-4' id="todayTherapyList">
    <thead>
        <th>PHOTO</th>
        <th>UHID</th>
        <th>Branch</th>
        <th>Type</th>
        <th>Date</th>
        <th>Proceed to Bill</th>
        <th>Bill Cofirmed</th>
    </thead>
	<tbody>
		<?php 
			if($therapy){
				foreach($therapy as $key => $value){ 
					$isInvoiceEmpty = in_array('', $value['invoice_id']);
					$isPending = in_array('pending', $value['status']);
				?>
				<tr class="trLight" data-patient_id="<?= $key ?>">
					<td> 
						<div class='ml-2'>
							<span class='cursor-pointer p-2 toggleServices'>
								<i class="fa fa-angle-right " style="font-size: 20px;" aria-hidden="true"></i>
							</span>
							<img src='<?= $value['photo'] ?>' class='ml-2' style='width:50px; height:50px; border-radius: 50%;' />
							<span class='ml-2'><?= $value['patientName'] ?></span>
						</div>
					</td>
					<td><a href="<?php $thId = reset(array_keys($value['service_details'])); echo base_url("clinicmain/therapy_detail/{$value['uhid']}/{$thId}") ?>"><?= $value['uhid'] ?></a> </td>
					<td><?= $value['branch'] ?></td>
					<td><?= $value['type'] ?></td>
					<td><?= $value['date'] ?></td>
					<td class="text-center">
						
						<?php 
							if($isInvoiceEmpty){ 
								if($isPending){ ?>
									<a data-patientid="<?= $key ?>" data-therapyid="<?= implode(', ', array_keys($value['invoice_id'])) ?>" data-patienttype="<?= $value['type'] ?>" href="<?= site_url('clinicmain/'. ($value['type'] == 'ipd')?'ipd_therapy_list': 'therapy_list'); ?>" class="btn btn-info c-padding text-white allTherapyCompleteModal">Proceed</a>
							<?php
								}else{
									echo "<span class='text-success'><i class='fa fa-check-square-o fa-2x' aria-hidden='true'></i></span>";	
								}
							}else{
								echo "<span class='text-success'>Completed</span>";
							}
						?>
					</td>
					<td>
						<span class='text-<?= (!$isInvoiceEmpty)?'success': 'danger'; ?>'><?= (!$isInvoiceEmpty)?'Completed': 'Pending'; ?></span>
					</td>
				</tr>
				<tr class="d-none" id="<?= "patientServices_{$key}" ?>">
				  <td colspan="8">
					<div>
						<table class='table table-sm '>
							<thead>
								<th>Sr No.</th>
								<th>Service Name</th>
								<th>Status</th>
							</thead>
							<tbody>
								<?php 
									if($value['service_details']){
										$i = 1;
										foreach($value['service_details'] as $keyServ => $valueServ ){ ?>
											<tr>
												<td><?= ($i)  ?></td>
												<td><?= $valueServ['therapy_name'] ?></td>					
												<td><span class="text-<?= ($valueServ['status'] == 'completed' )?'success': 'danger'; ?>"><?= ucfirst($valueServ['status']) ?></span></td>					
											</tr>
										<?php	
											$i++;
										}
									}
									
									?>
								</tbody>
						</table>
					</div>
				  </td>
				</tr>

			<?php 
				}
			}
		?>
	</tbody>
</table>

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
				<h4 class="modal-title w-100">Are you sure to Complete all the Therapies?</h4>
                 <p class="mt-20">Please fill given details before completed patient therapy</p>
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
						 <input type="hidden" name="therapy_date" id="therapy_date" class="form-control-static" value="<?=date('Y-m-d')?>" required readonly>
						<input type="hidden" class="form-control" name="therapist_remark" id="therapist_remark" cols="42" rows="4"/>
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
<script>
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
<?php 
$ViewScript = <<<EOD
<script>
	
    $(function() {
        $('.listDateFilter').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minYear: 1940,
            maxYear: parseInt(moment().format('YYYY'),10),
            maxDate: moment(),
            autoApply: true,
            locale: {
                format: 'DD-MM-YYYY'
            },
			
        }, function(start, end, label) {
			let url = new URL(window.location.href);
			url.searchParams.set('date', start.format('DD-MM-YYYY'));
			window.location.href = url.toString();
        });
    });

	$(document).on('change', 'select[name=branchName]', function(){
		let url = new URL(window.location.href);
		url.searchParams.set('branch', $(this).val());
		window.location.href = url.toString();
	})

	$(document).on('click', '.toggleServices', function(){
		let patient_id = $(this).closest('tr').data('patient_id');
		let current = $(this);
		let element = $('#patientServices_' + patient_id);
		if (element.hasClass('d-none')) {
			current.children('i').addClass('rotate-down')
			element.removeClass('d-none').hide().fadeIn(200);
		} else {
			element.fadeOut(200, function () {
				current.children('i').removeClass('rotate-down')
				element.addClass('d-none');
			});
		}
	});

</script>
EOD;

$this->load->vars(['ViewScript' => $ViewScript]); ?>
	
