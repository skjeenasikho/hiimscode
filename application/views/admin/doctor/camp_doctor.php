<div class="padding_10">
	<a href="<?php echo site_url('admin/doctor/camp_doctor'); ?>" class="btn btn-success float_right">Refresh</a>
	<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
    	<a href="<?php echo site_url('admin/doctor/camp_doctor_save'); ?>" class="btn btn-success float_right mr-2">Add New</a>
	<?php } ?>
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Camp Doctor'); ?></h5>
<!--Action-->
<div>

	<?php if( !in_array($userGroup, [VIEWGROUP])){ ?>
		<div class="float_left padding_10">
		<a class="mb-2" href="<?php echo base_url(); ?>public/sample_camp_doctor.xlsx" class=" float_left text-success">Sample excel file</a><br>
		<?php echo form_open_multipart('admin/doctor/upload_camp_file/',array("class"=>"form-horizontal")); ?>
			<i class="fa fa-upload"></i> Upload Excel <input type="file" name="camp_file" value="" required>
			<button type="submit" name="submit" class="btn btn-sm btn-success">Upload</button> 
			<?php echo form_close(); ?>			
		</div>
	<?php } ?>
	<?php echo form_open_multipart('admin/doctor/camp_search/',array("class"=>"form-horizontal")); ?>
	<?php
	  $branchId=$this->session->userdata('login_branch'); 
	  if($branchId==0){
    ?>
	<div class="float_right padding_10">
		 <select name="camp_month"  id="search_camp_month"  onchange="this.form.submit()" class="form-control"> 
				<option value="">--Select Month--</option> 
			<?php
              for ($i=0; $i<=12; $i++) { 
              echo '<option value="'.date('Y-m', strtotime("first day of -".($i - 1)." month")).'">'.date('Y-m', strtotime("first day of -".($i - 1)." month")).'</option>';  
			  }  ?>
			  </select>
	 </div>
	 <?php } ?>
	<?php echo form_close(); ?>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<!--Data display of doctor-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	<th>#</th> 
	<th>Branch</th>
	<th>Doctor Name</th>
	<th>Employee ID</th>
	<th>discount %</th>
	<th>Discount Code</th>
	<th>Camp Date</th>
	<th>Status</th>
	<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr= 1;
	  foreach($doctor as $c){ ?>
    <tr>
    <td><?php echo $sr; ?>
	<td><?php echo $c['branch_name']; ?></td>
	<td><?php echo $c['doctor_name']; ?></td>
	<td><?php echo $c['emp_id']; ?></td>
	<td><?php echo $c['discount_percentage']; ?></td>
	<td><?php echo $c['discount_code']; ?></td>
	<td><?php echo $c['camp_date']; ?></td>
	<td><?php echo $c['status']=== 'true'? 'Active' : 'Inactive'; ?></td>
	<td>
	    <?php if($c['camp_date']>=date('Y-m-d')){ ?>
      <a href="<?php echo site_url('admin/doctor/camp_doctor_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
      <?php } ?>
    </td>
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of doctor//--> 

