 <?php 
  $branchId=$this->session->userdata('login_branch');
  $branch_id=$this->session->userdata('branch_id');  
?>
<a href="<?php echo site_url('clinic/appointment/details/'.$patient_id); ?>" class="btn btn-info"><i class="arrow_left"></i> Back</a> 
<div class="row  mb-5">
<div class="col-md-2"><h5 class="font-20">Download</h5></div>
</div>	
<!--Action-->
<!--Patient Bill Summary start-->
	<div class="row">
		<div class="col-md-4" id="report_1">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				   <h4 class="mb-4 font-weight-bold text-center">Patient Bill Summary</h4>
						<div class="row mb-3">
							<div class="col-md-12">
							   <a href="<?php echo base_url('clinic/appointment/patient_bill_summary/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				</div>
			 
		    </div>
	    </div>
<!--Patient Bill Summary end-->
<!--Patient Item Summary start-->	
		<div class="col-md-4" id="report_2">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				   <h4 class="mb-4 font-weight-bold text-center">Patient Item Summary</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/patient_item_summary_report/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>
		    </div>
	    </div>
<!--Patient Item Summary end-->			
<!--Invoice Report start-->
		<div class="col-md-4" id="report_3">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				 	<h4 class="mb-4 font-weight-bold text-center">Invoice Report</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/patient_invoice_report/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>			 
		      </div>
	     </div>
<!--Invoice Report end-->
<!--Daily Basis Summary start-->
		<div class="col-md-4" id="report_3">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				 	<h4 class="mb-4 font-weight-bold text-center">Daily Basis Summary</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/daily_basis_summary_report/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>			 
		      </div>
	     </div>
<!--Daily Basis Summary end-->
<!--Admission Form start-->
		<div class="col-md-4" id="report_3">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				 	<h4 class="mb-4 font-weight-bold text-center">OPD Form</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/opd_form/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>			 
		      </div>
	     </div>
<!--Admission Form end-->
<!--Admission Form start-->
		<div class="col-md-4" id="report_3">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				 	<h4 class="mb-4 font-weight-bold text-center">Admission Form</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/patientcghs/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>			 
		      </div>
	     </div>
<!--Admission Form end-->
<!--Discharge Form start-->
		<div class="col-md-4" id="report_3">	  
			<div class="card px-3" id="card-box">			
				<div class="card-body">
				 	<h4 class="mb-4 font-weight-bold text-center">Discharge Form</h4>
						<div class="row mb-3">
							<div class="col-md-12">
								 <a href="<?php echo base_url('clinic/appointment/patientcghs2/'.$patient_id); ?> " target="_blank">
								<button type="button" class="btn btn-success mx-auto text-center d-block">Download</button>
								</a>
							</div>
						</div>
				    </div>			 
		      </div>
	     </div>
<!--Discharge Form end-->
</div>

<!--End of Action//--> 
 <script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	
	$(".to_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) <= new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".to_datepicker").val('');
		}
	 }		
});

$("form").submit(function(){
 	var branch_id=$("#report_branch_id option:selected").val();
	var select_report=$("#select_report option:selected").val();	
	if(branch_id=='' || select_report=='')
	{
	 alert('Branch and Report type must be selected');	
	  return false;	
	}else{
	 return true;
	}
});
</script>  
