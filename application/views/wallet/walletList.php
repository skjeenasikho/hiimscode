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

	#opdDatatable_filter{
		display: none !important;
	}

	.table thead th{
		vertical-align: top !important;
	}

	table.dataTable.nowrap td:nth-child(4), table.dataTable.nowrap th:nth-child(4) {
    	white-space: normal !important;
		max-width: 200px;
	}

	table.dataTable.nowrap td:nth-child(2), table.dataTable.nowrap th:nth-child(2) {
    	white-space: normal !important;
		max-width: 200px;
	}

	table.dataTable.nowrap td:nth-child(7), table.dataTable.nowrap th:nth-child(7) {
    	white-space: normal !important;
		max-width: 180px;
	}
	#walletListDatatable_filter{
		display: none;
	}

</style>

<div class="row">
	<div class="col-md-12">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Wallet'); ?></h5>
	</div>

	<?php if(isset($package)){ ?>
			<input type='hidden' id="allDoctor" value = "<?= htmlspecialchars(json_encode($package), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } 
	 if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } ?>

	<div class="col-md-12">
		<div class='pt-4 pb-4'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= getBranch(); ?>'>
				<div class="col-md-6" style="display: flex; justify-content: center">
				<div style="display: flex; justify-content: center; align-items: flex-end;">
					<p class="text-center p-0 m-0" style="color: red; visibility: hidden;">In case of any issue, Kindly press ( CTRL + SHIFT + R )</p>
				</div>
				</div>
				<div class="col-md-5">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>
				<div class='col-md-1'>
					<label></label>
					<button class="btn btn-success mt-2 text-light" id="resetOpdDatatable">Reset</button>
				</div>

			</div>
		</div>
		
	</div>
</div>



<!--End of Action//-->
 <div style="clear:both;"></div>
<!--Data display of appointment-->

<?php 
	$header = [
		[ 'name' => '#' ],
		[ 'name' => 'Branch'],
		[ 'name' => 'Name'],
		[ 'name' => 'UHID'],
		[ 'name' => 'Package'],
		[ 'name' => 'Package₹'],
		[ 'name' => 'Actual₹'],
		[ 'name' => 'Added By'],
		[ 'name' => 'Expire'],
		[ 'name' => 'Status'],
		[ 'name' => 'Actions']
	];
	echo renderDatatable(['headers' => $header, 'id' => 'walletListDatatable', 'class' => 'walletListDatatable','skalton' => 6 ]);
?>


