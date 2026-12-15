<table class="table table-striped table-bordered" id="patientVisit">
	<thead>
		<tr>
			<th>#</th>
			<th>Patient Name</th>
			<th>Patient UHID</th>
			<th>Gender</th>
			<th>City</th>
			<th>State</th>
			<th>Last Visit</th>
			<th>Action</th>
		</tr>
    </thead>
    <tbody>
    </tbody>
</table>

<div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Patient Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary text-light" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
	$(document).on('click', '.viewPatientVisit', function(){
		let uhid = $(this).attr('patientuhid');
		$.ajax({
			url:`<?= base_url('doctor/patient/viewPatientVisit') ?>`,
			method: 'GET',
			data: { uhid: uhid },
			error: (error) => console.log( error ),
			success: ( result ) => {
				$('#exampleModal').find('.modal-body').html(result)
				$('#exampleModal').modal('show');
			}
		})
	});

</script>