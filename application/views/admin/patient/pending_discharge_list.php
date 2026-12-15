<?php 
	error_reporting(E_ALL);
	ini_set('display_errors', 1);
	
?>
<style>

table.dataTable th {
   border-right: 1px solid #e3eaef;
   border-left: 1px solid #e3eaef;
}

 table.dataTable td {
   border-right: 1px solid #e3eaef;
   border-left: 1px solid #e3eaef;
   text-align: center;
   height: 25px;
}
 table.dataTable td.child {
   text-align: justify;
}
table.dataTable {
    border-collapse: separate;
    empty-cells: hide;
}
	.SerachDatatableFilter span{
	    position: absolute;
		right: 0;
		z-index: 2;
		top: 0px;
		padding: 7px;
		background: transparent;
		color: black;
		cursor: pointer;

	}

	.SerachDatatableFilter input:focus{
	    border: 1px solid #dbdbdb;
	}

	.SerachDatatableFilter input{
	    padding-right: 28px;
		padding-left: 5px;

	}

	.form-group.has-search.position-relative.SerachDatatableFilter {
    	margin-bottom: 2px;
	}

	#pendingDischargeDatatable_filter{
		display: none !important;
	}

	.table thead th{
		vertical-align: top !important;
	}

</style>

<div class="row">
	<div class="col-md-12">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Pending Discharge Patient'); ?></h5>
	</div>
	<div class="d-flex justify-content-start p-2">
		<a href="<?php echo base_url('admin/patient/export_pending_discharge'); ?>" class="btn btn-primary" title="Download CSV">
			<i class="fa fa-download"></i> Export CSV
		</a>
	</div>
	<?php 
	 if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } ?>

	<div class="col-md-12">
		<div class='pt-4 pb-4'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
				<div class="col-md-6" style="display: flex; justify-content: center">
				<div style="display: flex; visibility: hidden; justify-content: center; align-items: flex-end;">
					<p class="text-center p-0 m-0" style="color: red;">In case of any issue, Kindly press ( CTRL + SHIFT + R )</p>
				</div>
				</div>
				<div class="col-md-5">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>
				<div class='col-md-1' style="display: flex; justify-content: center; align-items: end;">
					<label></label>
					<button class="btn btn-success mt-2 text-light" id="resetOpdDatatable">Reset</button>
				</div>

			</div>
		</div>
		
	</div>
</div>



<!--End of Action//-->
 <div style="clear:both;"></div>
<!--Data display of branch-->

<?php 
	$header = [
		[ 'name' => '#' ],
		[ 'name' => 'Branch'],
		[ 'name' => 'UHID'],
		[ 'name' => 'Patient'],
		[ 'name' => 'Parent Name'],
		[ 'name' => 'Patient Staus'],
		[ 'name' => 'Patient Type'],
		[ 'name' => 'Discharged Date'],
		[ 'name' => 'Action']
	];
	echo renderDatatable(['headers' => $header, 'id' => 'pendingDischargeDatatable', 'class' => 'dischargeDatatable','skalton' => 6 ]);
?>

<!--End of Data display of branch//-->
<!--JQuery-->
	