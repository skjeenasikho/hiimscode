<a  href="<?php echo site_url('doctor/feedback/therapy'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','THERAPY DETAIL'); ?></h5>  
<!--Data display of Feedback-->       
	
<?php echo form_open_multipart('doctor/feedback/save/'.$therapy['id'],array("class"=>"form-horizontal")); ?>

<div style="clear:both;"></div>    
<table class="table table-striped table-bordered">  

        <tr><td>Patient Uhid</td><td><?php echo $therapy['p_uhid']; ?></td></tr>

		<tr><td>Therapy_Id</td><td><?php echo $therapy['therapy_id']; ?></td></tr>

		<tr><td>Therapy_Name</td><td><?php echo $therapy['therapy_name']; ?></td></tr>

		<tr><td>Experience</td><td><?php echo $therapy['experience']; ?></td></tr>

        <tr><td>Rating</td><td><?php echo $therapy['rating']; ?></td></tr>

        <tr><td>Comment</td><td><?php echo $therapy['comment']; ?></td></tr>

        <tr><td>Date</td><td><?php echo date("d-m-Y", strtotime($therapy['created_at']));?></td></tr>

		<tr><td>status</td>
        <td>
        <select name="status"  id="status"  class="form-control" style="width:20%"/> 
            <option value="active" <?php if($therapy['status']=='active'){ echo "selected";} ?>>Active</option> 
			<option value="inactive" <?php if($therapy['status']=='inactive'){ echo "selected";} ?>>Inactive</option> 
          </select></td>
    </tr>
</table>
<button type="submit" class="btn btn-success"><?php if(empty($therapy['id'])){?>Save<?php }else{?>Update<?php } ?></button>
<?php echo form_close(); ?>