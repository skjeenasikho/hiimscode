<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css'>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Room'); ?></h5>
<!--Action-->
<?php if( !in_array($userGroup, [VIEWGROUP]) || in_array(_allSession('id'), [1970, 1971]) ){ ?>
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/room/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<?php } ?>
<!--End of Action//--> 
   <div style="clear:both;"></div>  
<!--Data display of room-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Building</th>
		<th>Floor</th>
		<th>Type</th>
		<th>Bed Capacity</th>
		<th>Room Number</th>
		<th>Toilet Sheet</th>
		<th>Images</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php  	 $sr=1;
	array_multisort(array_column($room, 'branch_id'), SORT_DESC, $room);	
	foreach($room as $c){ 
	?>
    <tr> 
	 <td><?php echo $sr; ?> </td>
	 <td>
	     <?php
 		    $this->CI->load->model('Branch_model');
			$branchArr = $this->CI->Branch_model->get_branch($c['branch_id']);
			echo $branchArr['name'];
		 ?>
		</td>
		<td>
	     <?php
 		    $this->CI->load->model('Building_model');
			$buildingArr = $this->CI->Building_model->get_building($c['building_id']);
			echo $buildingArr['name'];
		 ?>
		</td>
		<td>
	     <?php 							
			$this->CI->load->model('Room_model');
			$floorArr = $this->CI->Room_model->get_floor($c['floor_id']);
			echo $floorArr['floor'];
		 ?>
		</td>
		<td><?php echo ucfirst($c['room_type']); ?></td>
		<td><?php echo $c['bed_capacity']; ?></td>
		<td><?php echo $c['room_number']; ?></td>
		<td><?php echo ucfirst($c['room_toilet']); ?></td>
		<td>
		<ul class="list-inline">
		<?php if($c['room_images']){
			$attachment=unserialize($c['room_images']); 
			    $ssr=1;
				 foreach($attachment as $key => $docAttachment){
				     echo '<li data-toggle="modal" data-target="#myModal'.$sr.'"><a href="#myGallery'.$sr.'" data-slide-to="'.$ssr.'"><img src="'.base_url().'public/'.$docAttachment.'" class="picture_50x50 m-1 img_patient_document"></a></li>';					 
				$ssr++;
				}
			  }			
			?>
		 </ul>	
		 <!--begin modal window-->
		<div class="modal fade" id="myModal<?=$sr?>">
		<div class="modal-dialog">
		<div class="modal-content">
		<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" title="Close"> <span class="glyphicon glyphicon-remove"></span></button>
		</div>
		<div class="modal-body">
		<!--CAROUSEL CODE GOES HERE-->
		<!--begin carousel-->
		<div id="myGallery<?=$sr?>" class="carousel slide" data-interval="false">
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
			<a class="left carousel-control" href="#myGallery<?=$sr?>" role="button" data-slide="prev"> <span class="glyphicon glyphicon-chevron-left"></span></a> 
			<a class="right carousel-control" href="#myGallery<?=$sr?>" role="button" data-slide="next"> <span class="glyphicon glyphicon-chevron-right"></span></a>
			</div>
			</div>

			</div>
			</div>
		  </div>	
		</td>	
		<td><?php echo ucfirst($c['status']); ?></td>
		<td>
            <a href="<?php echo site_url('admin/room/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
           <?php if( !in_array($userGroup, [VIEWGROUP]) || in_array(_allSession('id'), [1970, 1971]) ){ ?>
            <a href="<?php echo site_url('admin/room/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
            <?php } ?>
        </td>
    </tr>
	<?php  $sr++; } ?>
</thead>		
</table>	

<!--End of Data display of room//-->
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js'></script>
