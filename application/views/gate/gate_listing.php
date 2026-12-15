
	<div class="container patient_wraper">
		<h1 class="page_head">Daily Reports</h1>

		<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
			<li class="nav-item">
				<a class="nav-link active" id="all-tab" href="<?php echo base_url('gate/gate/gateLisiting?tab=linked') ?>" aria-controls="pills-home" aria-selected="true">All</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="patient-tab" href="<?php echo base_url('gate/gate/patientLisiting') ?>" aria-controls="pills-profile" aria-selected="false">Patient</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="old-patient-tab" href="<?php echo base_url('gate/gate/oldpatientLisiting') ?>" aria-controls="pills-contact" aria-selected="false">Revisit Patient</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="patient-visitor-tab" href="<?php echo base_url('gate/gate/patientvisitorLisiting') ?>" aria-controls="pills-contact" aria-selected="false">Patient Visitor</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="others-tab" href="<?php echo base_url('gate/gate/othervisitorLisiting') ?>" aria-controls="pills-contact" aria-selected="false">Others</a>
			</li>
		</ul>
			
		<!--div class="tab-pane fade show" id="al" role="tabpanel" aria-labelledby="pills-home-tab">
			<label class="sub_head">Search</label>
				<div class="search_filter_wrapper">
					<?php echo form_open_multipart('gate/gate/gateLisiting?tab=linked',array("class"=>"form-horizontal", "id"=>"gate")); ?>
					<div class="form-group d-flex align-items-center">
						<input type="hidden" name="searchtab" value="<?php echo $this->input->get('tab') ?: 'linked'; ?>" id="searchtab">
						<input class="form-control mr-sm-2 search_input" type="search" name="search" placeholder="Search by Name, Mobile Number" aria-label="Search" value="<?php echo set_value('search', $this->input->post('search')); ?>">
						<?php if ($this->input->post('search')): ?>
							<a href="<?php echo base_url('gate/gate/gateLisiting'); ?>" class="btn btn-outline-danger ml-2">Clear</a>
						<?php endif; ?>
					</div>	
					<?php echo form_close(); ?>

					<?php echo form_open_multipart('gate/gate/gateLisiting/',array("class"=>"form-horizontal", "id"=>"gate")); ?>
					<div class="filter_box">
						<input type="text" name="datefilter" value="<?php echo set_value('datefilter', $this->input->post('datefilter')); ?>" placeholder="Filter by Date" id="datepicker"/>
						<input type="submit" class="btn btn-success" name="filter" value="filter">
					</div>
					<?php echo form_close(); ?>
			</div>
		</div-->


		<div class="tab-content" id="pills-tabContent">
		
			<div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="pills-home-tab">
				
				<!--ul class="nav nav-pills mb-3" id="all-sub-tab" role="tablist">
					<li class="nav-item">
						<a class="nav-link  <?= ($this->input->get('tab') == 'linked') ? 'active' : '' ?>" id="all-linkedtab-tab"  href="<?php echo base_url('gate/gate/gateLisiting?tab=linked'); ?>" onclick="document.getElementById('searchtab').value='linked'" aria-controls="all-linkedtab" aria-selected="false">Patient Visitors</a>
					</li>
					<li class="nav-item">
						<a class="nav-link  <?= ($this->input->get('tab') == 'unlinked') ? 'active' : '' ?>" id="all-unlinkedtab-tab"  href="<?php echo base_url('gate/gate/gateLisiting?tab=unlinked'); ?>" onclick="document.getElementById('searchtab').value='unlinked'" aria-controls="all-unlinkedtab" aria-selected="true">Only Visitors</a>
					</li>					
				</ul-->
				<div class="tab-content" id="pills-tabContent">			
					
					<div class="tab-pane fade <?= ($this->input->get('tab') == 'linked') ? 'show active' : '' ?>" id="all-linkedtab" role="tabpanel" aria-labelledby="pills-linked-tab">				
						
						<!-- Search bar -->
						<div class="tab-pane fade show" id="al" role="tabpanel" aria-labelledby="pills-home-tab">
							<label class="sub_head">Search</label>
								<div class="search_filter_wrapper">
									<?php echo form_open_multipart('gate/gate/gateLisiting?tab=linked',array("class"=>"form-horizontal", "id"=>"gate")); ?>
									<div class="form-group d-flex align-items-center">
										<input type="hidden" name="searchtab" value="<?php echo $this->input->get('tab') ?: 'linked'; ?>" id="searchtab">
										<input class="form-control mr-sm-2 search_input" type="search" name="search" placeholder="Search by Name, Mobile Number" aria-label="Search" value="<?php echo set_value('search', $this->input->post('search')); ?>">
										<?php if ($this->input->post('search')): ?>
											<a href="<?php echo base_url('gate/gate/gateLisiting?tab=linked'); ?>" class="btn btn-outline-danger ml-2">Clear</a>
										<?php endif; ?>
									</div>	
									<?php echo form_close(); ?>

									<?php echo form_open_multipart('gate/gate/gateLisiting?tab=linked',array("class"=>"form-horizontal", "id"=>"gate")); ?>
									<div class="filter_box">
										<input type="text" name="datefilter" value="<?php echo set_value('datefilter', $this->input->post('datefilter')); ?>" placeholder="Filter by Date" class="datepicker"/>
										<input type="submit" class="btn btn-success" name="filter" value="filter">
									</div>
									<?php if ($this->input->post('datefilter')): ?>
										<a href="<?php echo base_url('gate/gate/gateLisiting?tab=linked'); ?>" class="btn btn-outline-danger ml-2 float-right">Clear</a>
									<?php endif; ?>
									<?php echo form_close(); ?>
								</div>
								<div class="col-3 float-right pt-2 pb-2">
									<select class="form-control allvisitors">
										<option value="linked" selected>Patient Visitors</option>
										<option value="unlinked">Only Visitors</option>
									</select>
								</div>
						</div>
						<!-- Search bar -->

						<div class="table-responsive reports_wrap">
							<table class="table">
								<thead>
									<tr>
										<th scope="col">Sr.</th>
										<th scope="col">Patient Name</th>
										<th scope="col">Visitor Name</th>
										<th scope="col">Type</th>
										<th scope="col">Registration No.</th>
										<th scope="col">Token No.</th>
										<th scope="col">created</th>
										<th scope="col">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php if($linked_visitors){
										$i=1;
										foreach($linked_visitors as $linked_visitor){?>
									<tr>
										<th scope="row"><?php echo $i; ?></th>
										<td class='word-wrap'><?php echo $linked_visitor['patient_name']?$linked_visitor['patient_name']:'N/A';?></td>
										<td class='word-wrap'><?php echo $linked_visitor['visitor_name']?$linked_visitor['visitor_name']:'N/A';?></td>
										<td class='word-wrap'><?php echo $linked_visitor['visitor_type']?$linked_visitor['visitor_type']:'N/A';?></td>
										<td class='word-wrap'><?php echo $linked_visitor['register_token'];?></td>
										<td class='word-wrap'><?php echo $linked_visitor['patient_token'];?></td>
										<td><?php echo $linked_visitor['created_at'];?></td>
										<td class="action_links">
											<a href="<?php echo base_url('gate/gate/lvisitorDetails/' . $linked_visitor['pid']); ?>"><i class="fas fa-eye eye_icon"></i></a>
											<a href="<?php echo site_url('gate/gate/print_patient_entry/'.$linked_visitor['pid']); ?>" class="action-icon" target="_blank"><i class="fa fa-print eye_icon"></i></a>
										</td>
									</tr>
									<?php $i++; }  } ?>
								</tbody>
							</table>
						</div>
						<nav aria-label="Page navigation example" class="pagination_wrapper">
							<?= isset($linked_pagination) ? $linked_pagination : ''; ?>
						</nav>
					</div>
					

					<div class="tab-pane fade <?= ($this->input->get('tab') == 'unlinked') ? 'show active' : '' ?>" id="all-unlinkedtab" role="tabpanel" aria-labelledby="pills-unlinked-tab">
						
						<!-- Search bar -->
						<div class="tab-pane fade show" id="al" role="tabpanel" aria-labelledby="pills-home-tab">
							<label class="sub_head">Search</label>
								<div class="search_filter_wrapper">
									<?php echo form_open_multipart('gate/gate/gateLisiting?tab=unlinked',array("class"=>"form-horizontal", "id"=>"gate")); ?>
									<div class="form-group d-flex align-items-center">
										<input type="hidden" name="searchtab" value="<?php echo $this->input->get('tab') ?: 'linked'; ?>" id="searchtab">
										<input class="form-control mr-sm-2 search_input" type="search" name="search" placeholder="Search by Name, Mobile Number" aria-label="Search" value="<?php echo set_value('search', $this->input->post('search')); ?>">
										<?php if ($this->input->post('search')): ?>
											<a href="<?php echo base_url('gate/gate/gateLisiting?tab=unlinked'); ?>" class="btn btn-outline-danger ml-2">Clear</a>
										<?php endif; ?>
									</div>	
									<?php echo form_close(); ?>

									<?php echo form_open_multipart('gate/gate/gateLisiting?tab=unlinked',array("class"=>"form-horizontal", "id"=>"gateunlinked")); ?>
									<div class="filter_box">
										<input type="text" name="datefilter" value="<?php echo set_value('datefilter', $this->input->post('datefilter')); ?>" placeholder="Filter by Date" class="datepicker"/>
										<input type="submit" class="btn btn-success" name="filter" value="filter">
									</div>
									<?php if ($this->input->post('datefilter')): ?>
										<a href="<?php echo base_url('gate/gate/gateLisiting?tab=unlinked'); ?>" class="btn btn-outline-danger ml-2 float-right">Clear</a>
									<?php endif; ?>
									<?php echo form_close(); ?>
							</div>
							<div class="col-3 float-right pt-2 pb-2">
									<select class="form-control allvisitors">
										<option value="linked" >Patient Visitors</option>
										<option value="unlinked" selected>Only Visitors</option>
									</select>
								</div>
						</div>
						<!-- Search bar -->

						<div class="table-responsive reports_wrap">
							<table class="table">
								<thead>
									<tr>
										<th scope="col">Sr.</th>
										<th scope="col">Patient Name</th>
										<th scope="col">Visitor Name</th>
										<th scope="col">Type</th>
										<th scope="col">created</th>
										<th scope="col">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php if($unlinked_visitors){
										$i=1;
										foreach($unlinked_visitors as $unlinked_visitor){?>
									<tr>
										<th scope="row"><?php echo $i; ?></th>
										<td class='word-wrap'><?php echo $unlinked_visitor['patient_name']?$unlinked_visitor['patient_name']:'N/A';?></td>
										<td class='word-wrap'><?php echo $unlinked_visitor['visitor_name']?$unlinked_visitor['visitor_name']:'N/A';?></td>
										<td class='word-wrap'><?php echo $unlinked_visitor['visitor_type']?$unlinked_visitor['visitor_type']:'N/A';?></td>
										<td><?php echo $unlinked_visitor['created_at'];?></td>
										<td class="action_links">
											<a href="<?php echo base_url('gate/gate/uvisitorDetails/' . $unlinked_visitor['id']); ?>"><i class="fas fa-eye eye_icon"></i></a>
											<a href="<?php echo site_url('gate/gate/print_patient_entry/'.$unlinked_visitor['id']); ?>" class="action-icon" target="_blank"><i class="fa fa-print eye_icon"></i></a>
										</td>
									</tr>
									<?php $i++; }  } ?>
								</tbody>
							</table>
						</div>
						<nav aria-label="Page navigation example" class="pagination_wrapper">
							<?= isset($unlinked_pagination) ? $unlinked_pagination : ''; ?>
						</nav>
					</div>					

				</div>


			</div>
			
		</div>
		   
	</div>	
	
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
    <script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
	<script>
		$(function() {
			$('.datepicker').daterangepicker({
				autoUpdateInput: false,
				locale: {
					format: 'YYYY-MM-DD',
					cancelLabel: 'Clear'
				}
			});

			$('.datepicker').on('apply.daterangepicker', function(ev, picker) {
				$(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
			});

			$('#all-unlinkedtab-tab').click(function(){
				$('#searchtab').val('unlinked');
			});
			$('#all-linkedtab-tab').click(function(){
				$('#searchtab').val('linked');
			});

			$('.allvisitors').change(function(){
				var val = $(this).val();
    			if(val == 'linked'){
					window.location.href = '<?php echo base_url("gate/gate/gateLisiting"); ?>?tab=linked';
				}else{
					window.location.href = '<?php echo base_url("gate/gate/gateLisiting"); ?>?tab=unlinked';
				}
			});

			document.getElementById('gateform').addEventListener('submit', function(e) {
				var tab = document.getElementById('searchtab').value || 'linked';
				this.action = '<?php echo base_url("gate/gate/gateLisiting"); ?>' + '?tab=' + tab;
			});

			const urlParams = new URLSearchParams(window.location.search);
			const activeTab = urlParams.get('tab');
			if (activeTab === 'unlinked') {
				$('#all-unlinkedtab-tab').tab('show');
				$('#searchtab').val('unlinked');
			} else {
				$('#all-linkedtab-tab').tab('show');
				$('#searchtab').val('linked');
			}
		});
	</script>
	