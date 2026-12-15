<div class="col-md-4" id="DoctorRefferReportNew" style="display: none;">
	<div class="card px-3 card-min-height" id="card-box">
		<div class="card-body">
		<?php echo form_open_multipart('admin/masterReport/Doctor_Referral_Generate/',array("class"=>"form-horizontal","name"=>"report_download")); ?>
			<input type="hidden" name="branch_id" id="report_18_branch">
			<h4 class="mb-4 font-weight-bold text-center">Doctor Referral</h4>
				<div class="row mb-3">
					<div class="w-100">
						<div class="row ">
							<div class="col-md-12 mb-0">
								<label for="report_date" class="control-label font-16">Date</label>
								<input name="date" class="dateRangeReport form-control" readonly required />
							</div>
						</div>
					</div>
					<div class="col-md-12 mt-4 w-100 px-0">
						<button type="submit" class="btn btn-success mx-0 text-center d-block cst-button w-100 text-light">Generate Report</button>
					</div>
				</div>
		<?php echo form_close(); ?>
		</div>
	</div>
</div>
<?php section('script') ?>
<script>
	$('.dateRangeReport').daterangepicker({
		startDate: moment(),
		endDate: moment(),
		autoApply: true,
		maxSpan: {
            months: 1
        },
		locale: {
			format: 'DD-MM-YYYY'
		},
		ranges: {
			'Today': [
				moment(),
				moment()
			],
			'Yesterday': [
				moment().subtract(1, 'days'),
				moment().subtract(1, 'days')
			]
		}
	}, function(start, end) {
		$('.dateRangeReport').val(
			start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY')
		);
	});

	$('.dateRangeReport').val(
		moment().format('DD-MM-YYYY') + ' - ' + moment().format('DD-MM-YYYY')
	);
</script>
<?php end_section() ?>