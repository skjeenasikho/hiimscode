<a  href="<?php echo site_url('clinic/room/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Room'); ?></h5>
<!--Data display of room with id--> 
<?php
	$c = $room;
?> 
<table class="table table-striped table-bordered">  
<tr><td>Floor</td><td>
 <?php 																																										
	$this->CI->load->model('Room_model');
	$floorArr = $this->CI->Room_model->get_floor($c['floor_id']);
	echo $floorArr['floor'];
 ?>
</td></tr>
       
<tr><td>Room Type</td><td><?php echo ucfirst($c['room_type']); ?></td></tr>

<tr><td>Bed Capacity</td><td><?php echo $c['bed_capacity']; ?></td></tr>

</table>
<!--End of Data display of room with id//--> 