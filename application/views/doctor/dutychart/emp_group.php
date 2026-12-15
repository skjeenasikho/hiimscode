<div class="padding_10">
   <a href="<?php echo site_url('doctor/dutychart/group'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Duty Roaster'); ?></h5>
<!--Action-->
<div>

</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>    
<!--Data display of branch-->  
<h5 class="font-20 mt-15 mb-1 text-center">Emp Duty Group</h5>     
<div class="wrapper1">
	<div class="div1"></div>
</div>
<div class="wrapper2">
<div class="div2"> 
<?php $dutyAdminArr = $this->CI->Dutychart_model->get_duty_admin_list(); ?>
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	  <th>#</th>
	  <th>Emp Name</th>
	  <th>Emp ID</th>
	  <th>DESIGNATION</th>
      <td>Group Admin</td>		 
    </tr>
</thead>
<tbody>	
		<?php $sr=1;
		foreach($doctor as $doc){ ?>
		<tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $doc['name']; ?></td>
		<td><?php echo $doc['emp_id']; ?></td>
		<td>Doctor</td>
		<td>
		 <input type="hidden" name="employee_id" id="employee_id_<?=$sr?>" value="<?php echo $doc['emp_id']; ?>">
		  <input type="hidden" name="group_id" id="group_id_<?=$sr?>" value="<?php echo $doc['group_id']; ?>">
		 <select name="duty_admin_id" id="adminEmpID_<?=$sr?>" class="form-control select_search duty_admin_id"> 
		   <option value="">--Select--</option> 
			<?php foreach($dutyAdminArr as $duty) { ?>
			  <option value="<?=$duty->emp_id?>" <?php if($doc['duty_admin_emp']==$duty->emp_id) echo "selected"; ?>> <?=$duty->name.' '.$duty->emp_id?> </option> 
			 <?php  }  ?> 
		  </select> 
		</td>		 
		</tr>
		<script type="text/javascript">
		$('.select_search').select2();
		</script>
		<?php $sr++; } 
		
	//nurse listing start here

		foreach($nurse as $nur){ ?>
		<tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $nur['name']; ?></td>
		<td><?php echo $nur['emp_id']; ?></td>
		<td>Nurse</td>
		<td>
		<input type="hidden" name="employee_id" id="employee_id_<?=$sr?>" value="<?php echo $nur['emp_id']; ?>">
		<input type="hidden" name="group_id" id="group_id_<?=$sr?>" value="<?php echo $nur['group_id']; ?>">
		 <select name="duty_admin_id" id="adminEmpID_<?=$sr?>" class="form-control select_search duty_admin_id"> 
		   <option value="">--Select--</option> 
			<?php foreach($dutyAdminArr as $duty) { ?>
			  <option value="<?=$duty->emp_id?>" data-id="<?=$nur['group_id']?>" <?php if($nur['duty_admin_emp']==$duty->emp_id) echo "selected"; ?>> <?=$duty->name.' '.$duty->emp_id?> </option> 
			 <?php  }  ?> 
		  </select> 
		</td>		 
		</tr>
		<script type="text/javascript">
		$('.select_search').select2();
		</script>
		<?php $sr++; } 
	
	//User listing start here
		
		foreach($users as $user){ ?>
		<tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $user['name']; ?></td>
		<td><?php echo $user['emp_id']; ?></td>
		<td><?php echo $user['group_name']; ?></td>
		<td>
		<input type="hidden" name="employee_id" id="employee_id_<?=$sr?>" value="<?php echo $user['emp_id']; ?>">
		<input type="hidden" name="group_id" id="group_id_<?=$sr?>" value="<?php echo $user['group_id']; ?>">
		 <select name="duty_admin_id" id="adminEmpID_<?=$sr?>" class="form-control select_search duty_admin_id"> 
		   <option value="">--Select--</option> 
			<?php foreach($dutyAdminArr as $duty) { ?>
			  <option value="<?=$duty->emp_id?>" data-id="<?=$users['group_id']?>" <?php if($user['duty_admin_emp']==$duty->emp_id) echo "selected"; ?>> <?=$duty->name.' '.$duty->emp_id?> </option> 
			 <?php  }  ?> 
		  </select> 
		</td>		 
		</tr>
		<script type="text/javascript">
		$('.select_search').select2();
		</script>
		<?php $sr++; } ?>
	
</tbody>	
</table>
</div>
</div>
<!--End of Data display of Duty Roaster//--> 
<script>
$(".duty_admin_id").change(function(){ 
	 var getAdminDutyID = $(this).val();
	 var selRowID=$(this).attr('id');
	 var getRowID =selRowID.split("_");
     var getEmpID = $('#employee_id_'+getRowID[1]).val();  	
	 var getGroupID = $('#group_id_'+getRowID[1]).val();
	 $.ajax({
				url: "<?php echo base_url('admin/ajaxdata/add_duty_admin_group') ?>",
				type: "get",
				dataType: "json",
				data: {employee_id:getEmpID,admin_emp_id:getAdminDutyID,admin_group_id:getGroupID, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					  if(response){
						  alert('successfully saved');
					  }
		         
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});

  });
</script>




