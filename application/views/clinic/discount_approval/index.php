<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient for discount Approval'); ?></h5>
<!--Data display of company-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
		<th>#</th>
		<th>UHID</th>
		<th>Name</th>
		<th>Phone</th>
		<th>Type</th>
		<th>Discount For</th>
		<th>Amount</th>
		<th>Discount</th>
		<th>Discount Remark</th>
		<th>Status</th>
		<th>Approved By</th>
		<th>Approval Requiest Date</th>
		<th>Aaction</th>	
    </tr>
</thead>
<tbody>	
	<?php $sr=1; 
	 foreach($discount_data as $c){ ?> 
    <tr> 
	     <td><?php echo $sr; ?></td>
		  <?php 
		  if($c['patient_type']=='opd'){
		   $patientArr = $this->CI->Discount_approval_model->get_opd_discount_approval_patient($c['patient_id']);
		   ?>
		   <td><?php echo $patientArr['uhid']; ?></td>
	    	<td><?php echo $patientArr['patient'];?> </td>		
			<td><?php echo $patientArr['contact_number']; ?></td>
		   <?php }else{ ?>
		     <td><?php echo $c['uhid']; ?></td>
	    	<td><?php echo $c['patient'];?> </td>		
			<td><?php echo $c['contact_number']; ?></td>
		  <?php } ?>		
		    <td><?php echo ucfirst($c['discount_type']); ?></td>
			<td><?php echo ucfirst($c['total_amount']); ?></td>
			<td>
			 <?php if(!empty($c['discount_percentage'])){ echo $c['discount_percentage']."%"; }else{ echo $c['discount_fixed']; } ?> 
			 </td>
			 <td><?= $c['discount_remark']??'N/A'; ?></td>
			<td>
			<?php if($c['status']=='approved'){ 
			  echo '<span class="text-success">'.ucfirst($c['status']).'</span>';
			  }else{
              echo '<span class="text-danger">'.ucfirst($c['status']).'</span>';
			  }  
			  ?>
			 </td>
			  <td>
			 <?php if(!empty($c['approved_group_id'])){
					if($c['approved_group_id']==3 || $c['approved_group_id']==4){ 
					 $this->CI->load->model('Doctor_model');
					 $dataArr = $this->CI->Doctor_model->get_doctor($c['approved_by']);
					 echo $dataArr['name'];
				    }else{
					 $this->CI->load->model('Users_model');
					 $usersArr = $this->CI->Users_model->get_users($c['approved_by']);
					 echo $usersArr['name'];  
				   }
			    }
			  ?>
			  </td>
		    <td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?>
		<td>
		<?php if($c['status']=='pending'){ ?>
           <button type="button" class="btn btn-outline-info btn-sm approvalClinicPatientDiscount" data-per="<?= $c['discount_percentage'];?>" data-fixed="<?= $c['discount_fixed'];?>" id="<?= $c['id']?>" data-toggle="modal" data-target="#clickDiscountConfirmModal"><i class="zmdi zmdi-eye"></i></button>
		<?php } ?> 
        </td>
    </tr>
	<?php $sr++; } ?>
</tbody>	
</table>
<!--End of Data display of discount_data//--> 

<!--No data-->
<?php
	if(count($discount_data)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->

<?php include('confirm_discount_modal.php'); ?>
<script>
    	  $(".approvalClinicPatientDiscount" ).click(function() { 
		  var discount_id=$(this).attr("id");
		   var disPer=$(this).attr("data-per");
		   var disFixed=$(this).attr("data-fixed");
		   if(disPer!=''){
			$('#app_discount_percentage').val(disPer);
            $('#app_discount_fixed').hide();
			$('#app_discount_percentage').show();
		   }
          if(disFixed!=''){
            $('#app_discount_fixed').val(disFixed);
			$('#app_discount_percentage').hide();
			$('#app_discount_fixed').show();
		   }
		  $('#app_discount_id').val(discount_id);

		});
</script>
