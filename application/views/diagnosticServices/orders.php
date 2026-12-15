<style>
    .arogyaContainer .addButton{
        position: absolute;
        right: 0;
        margin: 6px;
        top: 0px;
    }
    <?php datatableStyle("arogyaBranchRule"); ?>
</style>

<div class="row">
	<div class="col-md-12">
		<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Diagnostic Service Orders'); ?></h5>
	</div>
	<div class="col-md-12">
		<div class='pt-2 pb-2'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= getBranch() ?>'>
				<div class="col-md-6" style="display: flex; justify-content: center">
                    <div style="display: flex; justify-content: center; align-items: flex-end; visibility: hidden;">
                        <p class="text-center p-0 m-0" style="color: red;">In case of any issue, Kindly press ( CTRL + SHIFT + R )</p>
                    </div>
				</div>
				<div class="col-md-5">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>
				<div class='col-md-1' style="display: flex;justify-content: center;align-items: end;" >
					<div>
						<label></label>
						<button class="btn btn-success mt-2 text-light" id="resetDatatable">Reset</button>
					</div>
				</div>

			</div>
		</div>
		
	</div>
</div>

<div class="card arogyaContainer" style="box-shadow: none; background: transparent;">
    <div class="card-body">
        <input type="hidden" id="loginBranchId" value='<?= getBranch() ?>'>
        <?php if(isset($allBranch)){ ?>
                <input type='hidden' id="allBranch" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
        <?php } ?>
         <div style="clear:both;"></div>
        <?php 
            $header = [
                [ 'name' => '#' ],
                [ 'name' => 'Branch' ],
                [ 'name' => 'Order No.'],
                [ 'name' => 'Patient UHID'],
                [ 'name' => 'Patient Name'],
                //[ 'name' => 'Payment Mode'],
                [ 'name' => 'Amount'],
                //[ 'name' => 'Status'],
                [ 'name' => 'Chandan Visit No.'],
                [ 'name' => 'Date'],
                [ 'name' => 'Actions']
            ];
            echo renderDatatable(['headers' => $header, 'id' => 'diagnosticServiceOrder', 'class' => 'diagnosticServiceOrder','skalton' => 6 ]);
        ?>

        <div style="clear:both;"></div>
    </div>
</div>
<?php section('script') ?>
    <script>
        $('.dsoBranchList').select2();
    </script>
<?php end_section() ?>