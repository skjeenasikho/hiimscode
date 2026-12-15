$(document).ready(function(){
       $("#branch_id").change(function(){
		   var valueSelected = this.value;
		   var baseURL= "<?php echo base_url();?>";
		   $.ajax({
				url: baseURL+"index.php/admin/doctor/get_branch_doctors",
				type: "get",
					data: {id:valueSelected},
				success: function (response) {
					 console.log(response);
					  //$('#manualimport').html( 'Data Imported' );
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});
			
         //alert("Value has been changed to: "+$(this).val());
		 //get_doctor
      });
});