<script>
$(document).ready(function(){
       $("#report_uhid").keyup(function(){
		   var valueSelected = this.value;
		   if(valueSelected.length>4){
			   $.ajax({
					url: "<?php echo base_url('admin/ajaxdata/search_patient_uhid') ?>",
					type: "GET",
					dataType: "json",
					data: {patient_uhid:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
					success: function (response) {																									
						  if(response){
							  $("#uhid_result").html("<option value=''>--Select--</option>");
							  var arraylen = response.length;
							  for( var i = 0; i<arraylen; i++){
							   var id = response[i]['id'];
							   var name = response[i]['patient_name'];
							   $("#uhid_result").append("<option value='"+id+"'>"+name+"</option>");
							 }
						  }else{
						   $("#uhid_result").html("<option value=''>--Select--</option>");
						  }
			   
					},
					error: function(jqXHR, textStatus, errorThrown) {
					   console.log(textStatus, errorThrown);
					}
				});
		   }
		
      });
	  
	   $("#expense_category").change(function(){
		   var valueSelected = this.value;		   
			   $.ajax({
					url: "<?php echo base_url('admin/ajaxdata/get_expense_subcategory') ?>",
					type: "GET",
					dataType: "json",
					data: {expense_category:valueSelected, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
					success: function (response) {																									
						  if(response){
							  $("#expense_sub_category").html("<option value=''>--Select--</option>");
							  var arraylen = response.length;
							  for( var i = 0; i<arraylen; i++){
							   var id = response[i]['id'];
							   var name = response[i]['category'];
							   $("#expense_sub_category").append("<option value='"+id+"'>"+name+"</option>");
							 }
						  }else{
						   $("#expense_sub_category").html("<option value=''>--Select--</option>");
						  }
			   
					},
					error: function(jqXHR, textStatus, errorThrown) {
					   console.log(textStatus, errorThrown);
					}
				});
		
      });
	  
	$("#select_report").change(function(){
	   var reportSelected = this.value;	
	   var branch_id=$("#report_branch_id option:selected").val();
	   $("#"+reportSelected+"_branch").val(branch_id);
       var arr = [ "report_1", "report_2", "report_3", "report_4", "report_5" , "report_6" , "report_7" , "report_8" , "report_9" , "report_10", "report_11", "report_12","report_13","report_14","report_15","report_16","report_17","report_18","report_19","report_20"];
	       jQuery.each( arr, function( i, val ) { 		 
		    if(reportSelected==val){ 
		      $( "#" + val ).show();
		     }else{			 
			  $( "#" + val ).hide();	 
			 }
		   });		    
	 });
	
	 
	  var reportVal = $("#select_report option:selected").val(); 
	  if(reportVal){
	     $( "#" + reportVal ).show();
	  }
	  
	$("#report_branch_id").change(function(){  
	  $("#select_report").val('');  
	 });
	  
});	  
	  
 function patientReportExportDateChange(id,report){ 
	  var valueSelected = $("#"+id).val();	  
	     if (valueSelected=='date_range'){ 
		  $("#report_start_date"+report).attr('required', true);
		   $("#report_end_date"+report).attr('required', true);
          $("#report_date_range"+report).show();
		 }else{ 
	  	  $("#report_date_range"+report).hide();
		  $("#report_start_date"+report).attr('required', false);
          $("#report_end_date"+report).attr('required', false);		  
	     }
	 
 }
 	
</script> 
