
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
	.back-btn {
    z-index: 999;
    position: relative;
}

</style>





 

<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Payment History'); ?></h5>
<!--Action-->
<div class="back-btn">
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/razarpayposmachine/index'); ?>"
			class="btn btn-success">Back</a>
	</div>
</div>

 <input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
 <!-- <div class="float_right padding_8">
					<div class="selectBranch">
						<label>Date</label>
						<input name="dates" class="form-control" />
					</div>
				</div>

 <div class='float_right padding_10'>
					<label></label>
					<button class="btn btn-success mt-2 text-light" id="resethistorylogstable">Reset</button>
				</div>  -->

                <div class="col-md-12">
		<div class='pt-4 pb-4'>
			<div class="row">
				<input type="hidden" id="loginBranchId" value='<?= $this->session->userdata('login_branch'); ?>'>
				<div class="col-md-6" style="display: flex; justify-content: center">
				<div style="display: flex; justify-content: center; align-items: flex-end;">
					<p class="text-center p-0 m-0" style="color: red;">In case of any issue, Kindly press ( CTRL + SHIFT + R )</p>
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
					<button class="btn btn-success mt-2 text-light" id="resethistorylogstable">Reset</button>
				</div>

			</div>
		</div>
		
	</div>
</div>
    <div style="clear:both;"></div> 
     
    
	<?php if(isset($allBranch)){ ?>
			<input type='hidden' id="allBranchs" value = "<?= htmlspecialchars(json_encode($allBranch), ENT_QUOTES, 'UTF-8') ?>" />
	<?php } ?>

<!--Data display of users-->       
<table id="history-log-datatable" class="table activate-select dt-responsive nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>Branch</th>
            <th>Patient Name</th>
            <th>Patient Uhid</th>
        
            <th>Amount</th>	
            <th>TxnId</th>
            <th>Machine Aligned To</th>
            <th>Role</th>
            <th>Payment Type</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
<tbody>	
</tbody>
	
</table>
  
