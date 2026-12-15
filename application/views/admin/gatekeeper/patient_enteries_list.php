<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<style>
.pr-10 {
  padding-right: 10px !important;
}
td.wrap, th.wrap {
  white-space: normal !important;
  word-wrap: break-word;
  /* optional: set a max width so wrap actually happens */
  max-width: 100px;
}
</style>
<?php echo form_open_multipart('admin/patiententry/search/',array("class"=>"form-horizontal")); ?>
	  <?php
	    $branchId=$this->session->userdata('login_branch');
		if($branchId==0){
	   ?>
	<div class="float_left padding_10">
	   <?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control">
			<option value="">--Select Branch--</option>
			<?php
			 for($i=0;$i<count($dataArrBracnh);$i++)
			 {
			?>
			 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option>
			<?php
			 }
			?>
		  </select>
	  </div>
	   <?php }else{ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
	  <div  class="float_left  pr-10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li>
				  <label class="label-4" > Contact No.</label> <input name="contact_number" type="text" value="<?php echo $this->input->post('contact_number'); ?>" autocomplete="off" class="form-control-static textbox-d" required>
				  <button type="submit" class="mr-0 btn btn-sm btn-success ">Search</button>
				</li>
			</ul>
	    </div>
	
<?php echo form_close(); 
 $userGroup=$this->session->userdata['group_id'];
 if($userGroup == 23){
 ?>
  <a href="<?php echo site_url('admin/patiententry') ?>" class="btn btn-success" style="float: right;">Add Patient</a>
<?php } ?>
<?php echo form_open_multipart('admin/patiententry/patient_details',array("class"=>"form-horizontal ml-2")); ?> 
    <input type="date" id="selected-date" value="<?php  if($selected_data){ echo $selected_data; }else{ echo date('Y-m-d'); } ?>" name="date">
    <input type="submit" name="submit" class="btn btn-primary">
<?php echo form_close(); ?>
<div style="clear:both;"></div>    
<!--Data display of appointment-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th class="wrap">Name</th>
		<th>Token</th>
		<th>OPD Token</th>
		<th>Age</th>
		<th>Contact</th>
		<th>Gatekeeper Name</th>
		<th>Purpose</th>
		<th>Patient Visitor</th>
		<th>No of Attendent</th>
		<th>Date</th>
		<th>Time In</th>
		<th>Time Out</th>
		<th></th>
		<th>Action</th>
    </tr>
</thead>
<tbody>	
	<?php $sr=1;
	  foreach($patient_detail as $c){
		$n = explode(' ',$c['created_at']);
	  $date = $n[0];
	  $time = $n[1];
		?>
    <tr>
	    <td><?php echo $sr; ?></td>
	    <td><?php echo $c['name']; ?></td>
		<td><?php echo $c['token']; ?></td>
		<td><?php echo $c['opd_token']; ?></td>
		<td><?php echo $c['age'];?></td>
		<td><?php echo $c['contact_no']; ?></td>
		<td><?php echo $c['gatekeeper_name']; ?></td>
		<td><?php echo $c['purpose']; ?></td>
		<td><?php
// define your human-readable labels once
$typeLabels = [
    'patient'        => '(IPD/Day care) Patient',
    'opd_patient'    => 'OPD Patient',
    'temporary_staff'=> 'Temporary Staff',
];

// look up the label, or fall back to the raw type
$typeKey = $c['type'];
echo isset($typeLabels[$typeKey])
     ? $typeLabels[$typeKey]
     : htmlspecialchars($typeKey, ENT_QUOTES, 'UTF-8');
?></td>
		<td><?php echo $c['no_of_attendent']; ?></td>
		<td><?php echo $date; ?></td>
		<td><?php echo $time; ?></td>
		<td>
		    <?php 
		        if($c['timeouts'] ==""){
					if($userGroup == 23){
		    ?>
		    <form method="post" class="change_userlevel" action="<?php echo base_url('admin/patiententry/update_time_out_status'); ?>" >
                <input type="hidden" name="id" id="user_id"; value="<?php echo $c['id']; ?>">
                <input type="hidden" name="timeouts" id="timeouts" value="<?php echo date("Y-m-d H:i:s"); ?>" class="form-group  " >
                <button type="submit"   name="submit" onclick="return confirm('Are you sure?');" class="form-group" style="width: 50px"><i class="fa fa-clock-o"></i></button>
            </form>
            <?php }
			   }else{ 
				
				echo $c['timeouts']; } 
				$photoUrl = ($c['is_photo_aws'] == 'yes') 
				? awsBucketUrl . 'gate/' . $c['profile_pic'] 
				: base_url() . 'public/entry/' . $c['profile_pic'];
				?>
		</td>
		<td><img src="<?php echo $photoUrl; ?>" width="70px"></td>
		<td>
		    <!--<a href="<?php echo site_url('admin/patiententry/edit_patient_details/'.$c['id']); ?>"  class="action-icon" ><i class="fa fa-edit"></i></a>-->
		    <!-- <a href="<?php echo site_url('admin/patiententry/delete_pat/'.$c['id']); ?>"  class="action-icon" ><i class="fa fa-trash"></i></a> -->
		    <a href="<?php echo site_url('admin/patiententry/print_patient_entry/'.$c['id']); ?>" class="action-icon" target="_blank"><i class="fa fa-print"></i></a>
		</td>
    </tr>
	<?php $sr++; } ?>
</tbody>
</table>
