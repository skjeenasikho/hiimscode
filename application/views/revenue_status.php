 
<!--Data display of patient-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Name</th>		
		<th>Username</th>
		<th>Status</th>
		<th>Revenue Status</th>
    </tr>
</thead>
<tbody>		
	<?php 
	     
		$sr=1;
	   foreach($result as $c){  
	?>
	<tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['name']; ?></td>
		<td><?php echo $c['email']; ?></td>
		<td style="color: green;"><b><?php echo $c['status']; ?></b></td>
		<td>
			<?php if($c['revenue_status'] == 'pending' || $c['revenue_status'] == ''){?>
				<a href="" class="btn btn-danger cst-approval user_status" data-toggle="modal" data-target="#modal_popup_revenue" uid="<?php echo $c['id']; ?>"  ustatus="<?php echo $c['revenue_status']; ?>" >Pending</a>
			<?php }else{ ?>
				<a href="" class="btn btn-success cst-approval user_status" data-toggle="modal" data-target="#modal_popup_revenue" uid="<?php echo $c['id']; ?>"  ustatus="<?php echo $c['revenue_status']; ?>" >Approved</a>
			<?php } ?>
		</td>
	</tr>

	<?php $sr++; } ?>
</tbody>		
</table>

<div class="modal modal-danger fade" id="modal_popup_revenue">

    <div class="modal-dialog modal-sm">

      <!--   //create form to change user status -->
    	<form action="<?php echo base_url(); ?>homecontroller/user_status_changed" method="post"> 
	     	 <div class="modal-content">

		        <div class="modal-header" style="height: 150px;">

		          	<h4 style="margin-top: 50px; text-align: center;">Are you sure, do you change user status?</h4>

                  <!--  //getting value in hidden field with the hep of ID's -->
					<input type="hidden" name="id" id="user_id" value="">
					<input type="hidden" name="status" id="user_status" value="">

		        </div>

		        <div class="modal-footer">

		            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">No</button>

		            <button type="submit" name="submit" class="btn btn-success">Yes</button>

		        </div>

	        </div>

        </form>

    </div>

 </div>
<!--End of Data display of patient//--> 

<script type="text/javascript">
	$(document).on('click','.user_status',function(){

		var id = $(this).attr('uid'); //get attribute value in variable
		var status = $(this).attr('ustatus'); //get attribute value in variable
		// alert(status);
		$('#user_id').val(id); //pass attribute value in ID
		$('#user_status').val(status);  //pass attribute value in ID

		$('#modal_popup_revenue').modal({backdrop: 'static', keyboard: true, show: true}); //show modal popup

	});

</script>
