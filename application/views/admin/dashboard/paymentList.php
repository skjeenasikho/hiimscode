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

    #paymentListDatatable_filter{
        display: none !important;
    }

    .table thead th{
        vertical-align: top !important;
    }

    #paymentListDatatable thead tr th:nth-child(2){
        width: 200px !important;
    }

</style>

<div class="row">
	<div class="col-md-12">
        <a href='<?= $_GET['back'] ?>' class='btn btn-info'><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
		
	</div>
	<?php
	 if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } ?>
    <input type='hidden' id="payType" value = "<?= htmlspecialchars(json_encode($payType), ENT_QUOTES, 'UTF-8') ?>" />

	<div class="col-md-12">
		<div class='pt-4 pb-4'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
				<input type="hidden" id="mode" value='<?= ($_GET['mode']??'') ?>'>
				<div class="col-md-6" style="display: flex;">
                    <h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Payment Type History'); ?></h5>
				</div>
				<div class="col-md-5">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>
				<div class='col-md-1' style="display: flex;justify-content: center;" >
					<div>
						<label></label>
						<button class="btn btn-success mt-2 text-light resetDatatable" id="resetDatatable">Reset</button>
					</div>
				</div>

			</div>
		</div>
		
	</div>
</div>



<!--End of Action//-->
 <div style="clear:both;"></div>

 <?php 
	$header = [
		[ 'name' => '#' ],
		[ 'name' => 'Branch'],
		[ 'name' => 'Order/Wallet ID'],
		[ 'name' => 'Event'],
		[ 'name' => 'UHID'],
		[ 'name' => 'Date'],
		[ 'name' => 'Pay Type'],
		[ 'name' => 'Amount'],
		[ 'name' => 'Method'],
		[ 'name' => 'TXN ID'],
		[ 'name' => 'Remarks'],
	];
	echo renderDatatable(['headers' => $header, 'id' => 'paymentListDatatable', 'class' => 'paymentListDatatable','skalton' => 6 ]);
?>

<div style="clear:both;" class="mb-5"></div>