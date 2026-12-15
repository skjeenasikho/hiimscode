<div class="padding_10">
	 <a href="<?php echo site_url('admin/beds/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Beds'); ?></h5>
<!--Action-->
  <div>
	<div class="float_left padding_10">
	 <a href="<?php echo site_url('admin/beds/save'); ?>" class="btn btn-success">Add</a>
	</div>

	<?php echo form_open_multipart('admin/beds/search/',array("class"=>"form-horizontal", "id"=>"bed_search")); ?>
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
		 <select name="branch_id"  id="beds_branch_id"  class="form-control globalSelect2"> 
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
	   <input name="branch_id" id="beds_branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
	 <div class="float_left padding_10">
		 <?php 																																										
		$this->CI->load->model('Room_model');
		$dataArr = $this->CI->Room_model->get_all_floor();
	  ?>
	  <select name="floor_id"  id="search_floor_id"  class="form-control globalSelect2"> 
		<option value="">--Select Floor--</option> 
		<?php 
		 for($i=0;$i<count($dataArr);$i++) 
		 {  
		?> 
		 <option value="<?=$dataArr[$i]['id']?>" <?php if($floor_id==$dataArr[$i]['id']){ echo "selected";} ?>><?=$dataArr[$i]['floor']?></option> 
		<?php 
		 } 
		?> 
	  </select>
		 </div>
		 <div class="float_left padding_10">
		 <?php 																																										
		  $this->CI->load->model('Room_model');
		  $roomArr = $this->CI->Room_model->get_room_by_branch_floor($branch_id,$floor_id);
		  ?>
		 <select name="room_id"  id="beds_room_id"  class="form-control globalSelect2"> 
		  <option value="">--Select Room--</option> 
		  <?php 
		 for($i=0;$i<count($roomArr);$i++) 
		 {  
		?> 
		 <option value="<?=$roomArr[$i]['id']?>" <?php if($room_id==$roomArr[$i]['id']){ echo "selected";} ?>><?=$roomArr[$i]['room_type'].'('.$roomArr[$i]['room_number'].')'; ?></option> 
		<?php 
		 } 
		?> 
		 </select>
	 </div>
	<?php echo form_close(); ?>           
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>   
<!--Data display of room-->  
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Room</th>
		<th>Bed Number</th>	
		<th>Room Number</th>	
		<th>QR Code</th>	
		<th>Available</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php  $sr=1;
	    array_multisort(array_column($beds, 'available'), SORT_DESC, array_column($beds, 'room_id'), SORT_DESC,  $beds);	    	
	    foreach($beds as $c){ ?>
    <tr> 
	     <td><?php echo $sr; ?> </td>
		 <td><?php echo $c['branch_name']; ?></td>
	    <td>
		<?php 																																										
			$this->CI->load->model('Room_model');
			$roomArr = $this->CI->Room_model->get_room($c['room_id']);
			echo ucfirst($roomArr['room_type']);
		 ?>
		 </td>
		<td><?php echo ucfirst($c['bed_number']); ?></td>
		<td><?php echo ucfirst($c['room_number']); ?></td>
		<td>
		    <?php if(!empty($c['barcode_url'])){ ?>
		    <img src="<?php echo site_url('helpdesk.hiims.in/hiims-helpdesk/storage/app/public/qr-code/').$c['barcode_url']; ?>" style="width:100px;">
		    <?php } ?>
		</td>
		<td><span class="btn <?php if($c['available']=='yes') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['available']); ?><span></td>
		<td><span class="<?php if($c['status']=='active') echo 'text-success'; else echo 'text-danger'; ?>"><?php echo ucfirst($c['status']); ?><span></td>
		<td>
            <!--a target="blank" href="<?php echo site_url('admin/beds/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a-->
			<?php $groupId = $this->session->userdata('group_id');
			if($groupId == 1 || in_array(_allSession('id'), [1970, 1971]) ){
			?>
		    <a target="blank" href="<?php echo site_url('admin/beds/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
			<?php  } ?>
	    </td>
    </tr>
	<?php $sr++; } ?>
</thead>	
</table>
<!--End of Data display of room//--> 
