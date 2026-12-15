<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css'>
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

<tr><td>Room Number</td><td><?php echo $c['room_number']; ?></td></tr>

<tr><td>Toilet Sheet</td><td><?php echo $c['room_toilet']; ?></td></tr>

<tr><td>Room Images</td>
<td>
<ul class="list-inline">
		<?php if($c['room_images']){
			$attachment=unserialize($c['room_images']); 
			    $sr=0;
				 foreach($attachment as $key => $docAttachment){
				     echo '<li data-toggle="modal" data-target="#myModal"><a href="#myGallery" data-slide-to="'.$sr.'"><img src="'.base_url().'public/'.$docAttachment.'" class="picture_120x120 m-1 img_patient_document"></a></li>';					 
				$sr++;
				}
			  }			
			?>
		 </ul>	
</td>
</tr>


</table>
<!--End of Data display of room with id//--> 
<!--begin modal window-->
	<div class="modal fade" id="myModal">
	<div class="modal-dialog">
	<div class="modal-content">
	<div class="modal-header">
	<button type="button" class="close" data-dismiss="modal" title="Close"> <span class="glyphicon glyphicon-remove"></span></button>
	</div>
	<div class="modal-body">
	
	<!--CAROUSEL CODE GOES HERE-->
	<!--begin carousel-->
	<div id="myGallery" class="carousel slide" data-interval="false">
		<div class="carousel-inner">
		<?php if($c['room_images']){
			$attachment=unserialize($c['room_images']); 
			    $srr=1;
				 foreach($attachment as $key => $docAttachment){
					 ?>
					 <div class="item <?php if($srr==1) echo 'active'; ?>">
					 <?php 
				     echo '<img src="'.base_url().'public/'.$docAttachment.'" class="m-1">';					 
				    echo '</div>';
				  $srr++;
				  }
			  }			
			?>		
		</div>
		<a class="left carousel-control" href="#myGallery" role="button" data-slide="prev"> <span class="glyphicon glyphicon-chevron-left"></span></a> <a class="right carousel-control" href="#myGallery" role="button" data-slide="next"> <span class="glyphicon glyphicon-chevron-right"></span></a>
		</div>
		</div>

		</div>
		</div>
	</div>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
	<script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js'></script>