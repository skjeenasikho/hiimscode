<!-- Modal DELETE CONFIRM START -->
<div id="existPatientConfirmModal" class="modal fade" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog modal-lg">
		<div class="modal-content p-5">
			<div class="modal-header flex-column">
				<h5 class="modal-title w-100 pb-1 text-center">Patient Already Exist</h5>
				</div>
				<?php //if( _allSession()['group_id'] != VOPDGROUPID ){ ?>
					<div class="modal-body">
						<div class="form-group w-100 mt-1"> 
							<div class="row" id="existRegistration"><a class="w-100 text-right p-1" id="linkAddMember">Add New Member</a>
								<table class="table table-striped table-bordered">
								<tr>
								<th>UHID</th>
								<th>Name</th>
								<th>Branch</th>
								<th>Action</th>
								</tr>
								</table>
							</div>
						</div>			
					</div>
				 <?php //} ?>
                 <a type="button" href="<?= base_url( (_allSession()['group_id'] == VOPDGROUPID )?'admin/registration/vopd':'admin/registration/index')?>" class="btn btn-danger w-10 mt-2" style="width:10%;">Close</a>
		</div>
	</div>
</div> 
<!-- Modal END -->