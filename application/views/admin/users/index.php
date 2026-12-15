<div class="padding_10">
  <a href="<?php echo site_url('admin/users/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Users'); ?></h5>
<!--Action-->
<div>
	<?php  $userId=$this->session->userdata['id']; ?>
	<div class="float_left padding_10">
		<?php if (in_array($userId, [509, 111])){ ?>
		<a href="<?php echo site_url('admin/users/save'); ?>"
			class="btn btn-success">Add</a>
			<?php } ?>
	</div>
	<div class="float_left padding_10">
		<i class="fa fa-download"></i> Export <select name="xeport_type" class="select"
		   onChange="window.open('<?php echo site_url('admin/users/export'); ?>/'+this.value, '_blank')">	
			<option>Select..</option>
			<option>Pdf</option>
			<option>CSV</option>
		</select>
	</div>
	<?php echo form_open_multipart('admin/users/search/',array("class"=>"form-horizontal")); ?>
	<?php
	  $branchId=$this->session->userdata('login_branch'); 
	  if($branchId==0){
    ?>
	<div class="float_right padding_10">
	<?php
		   $this->CI->load->model('Branch_model');
		   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
		   //print_r($dataArrBracnh);
		?>
		 <select name="branch_id"  id="search_branch_id"  class="form-control select_search"> 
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
	<?php echo form_close(); ?>
</div>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<!--Data display of users-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Branch</th>
		<th>Name</th>
		<th>Username/Email</th>
		<th>Phone</th>	
		<th>Group/Role</th>
		<th>Emp ID</th>
		<th>Previous Entry Permission<br><label><input type="checkbox" id="check_all_permissions">Uncheck All</label></th>
		<th>Permission Date</th>
		<th>Status</th>
		<th>Actions</th>
    </tr>
</thead>
<tbody>		
	<?php 
	 $userGroupID=$this->session->userdata('group_id');
	  $sr=1; 
	  foreach($users as $c){ ?>
        <tr><td><?php echo $sr; ?></td>
		<td>
		<?php 
             $this->CI->load->model('Branch_model'); 
             $branchArr = $this->CI->Branch_model->get_branch($c['branch_id']); 
			 echo $branchArr['name'] ? : 'Super';
          ?> 
		  </td>
		<td><?php echo ucfirst($c['name']); ?></td>
		<td><?php echo $c['email']; ?></td>
		<td><?php echo $c['phone']; ?></td>	
		<td><?php 
		     $this->CI->load->model('Groups_model'); 
             $groupArr = $this->CI->Groups_model->get_groups($c['group_id']); 
			 echo $groupArr['name']; ?>
		</td>
		<td><?php echo $c['emp_id']; ?></td>
		<td><input type="checkbox" class="permission_checkbox" id="permission_id_<?php echo $c['id']; ?>" value="<?php echo $c['id']; ?>" <?php if($c['previous_entry_permission']=='true') echo 'checked'; ?>></td>
		<td>

		<?php
			$formatted_permission_date = (!empty($c['permission_date']) && $c['permission_date'] !== '0000-00-00')
    ? date("Y-m-d", strtotime($c['permission_date']))
    : '';

			
		?>

		<input type="date" class="form-control permission_date_input" data-user-id="<?php echo $c['id']; ?>" id="permission_date_<?php echo $c['id']; ?>" 
			style="width: 150px; display: inline-block;" 
			value="<?php echo $formatted_permission_date; ?>" 
		/>
		<button type="button" class="btn btn-success set-permission-date" data-user-id="<?php echo $c['id']; ?>"
		>Set Date</button></td>
	
	    <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>		
		<td>
            <a href="<?php echo site_url('admin/users/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
           <?php if (in_array($userId, [509, 111])){ ?>
            <a href="<?php echo site_url('admin/users/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
            <?php } ?>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of users//--> 
<script>
$(document).ready(function() {
	/*$("input:checkbox").change(function() {
		var userID=$(this).val();
		var isChecked=$(this).is(":checked");
		$.ajax({
			 url: "<?php //echo base_url('admin/ajaxdata/update_user_previous_entry_permission') ?>",
			 type: "get",
			 dataType: "json",
			 data: {user_id:userID,is_checked:isChecked, "<?php //echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
			 success: function (response) {
					 if(response){
						 alert('Permission updated successfully');
					 }

			 },
			 error: function(jqXHR, textStatus, errorThrown) {
					console.log(textStatus, errorThrown);
		    }
	 });
		
	});*/

	let isBulkAction = false;
    let bulkTotal = 0;
    let bulkCompleted = 0;
	$('#check_all_permissions').on('click', function (e) {
		e.preventDefault();
		e.stopPropagation();

		// Only target currently checked boxes
		const checkboxesToUncheck = $('.permission_checkbox:checked');
		console.log(checkboxesToUncheck.length, 'checkboxes to uncheck');

		if (checkboxesToUncheck.length === 0) {
			alert('No checked boxes to uncheck.');
			return;
		}

		isBulkAction = true;
		bulkTotal = checkboxesToUncheck.length;
		bulkCompleted = 0;

		checkboxesToUncheck.each(function () {
			$(this).prop('checked', false).trigger('change');
		});
	});
     function updatePermissionDate(userID, dateValue, isChecked) {
		const $input = $('input.permission_date_input[data-user-id="' + userID + '"]');

		if ($input.length) {
			$input.val('');
			 if (isChecked) {
				$input.val(dateValue);
			 }
			console.log(`Date updated for user ${userID}:`, dateValue);
		} else {
			console.warn(`Input for user ${userID} not found.`);
		}
	}
    // Handle permission checkbox change
    $(document).on('change', '.permission_checkbox', function () {
        const userID = $(this).val();
        const isChecked = $(this).is(':checked');
		const today = new Date();
		const day = String(today.getDate()).padStart(2, '0');
		const month = String(today.getMonth() + 1).padStart(2, '0');
		const year = today.getFullYear();

		// Correct format for input type=date
		const formattedDate = `${year}-${month}-${day}`; // "2025-05-19"

		// Try setting before AJAX
	   //     const formattedDate = today.toISOString().split('T')[0]; // YYYY-MM-DD

		updatePermissionDate(userID, formattedDate, isChecked);
        $.ajax({
            url: "<?php echo base_url('admin/ajaxdata/update_user_previous_entry_permission') ?>",
            type: "get",
            dataType: "json",
            data: {
                user_id: userID,
                is_checked: isChecked,
                "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
            },
            success: function (response) {
                if (isBulkAction) {
                    bulkCompleted++;
                    if (bulkCompleted === bulkTotal) {
                        isBulkAction = false;
                        alert('Permission updated successfully');
                    }
                } else {
                    alert('Permission updated successfully');
                }
			},
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
            }
        });
    });
		$(document).on('input change', '.permission_date_input', function () {
		const $input = $(this);
		const selectedDate = $input.val();
		$input.data('selected-date', selectedDate); // Store it safely
	});
	$(document).on('click', '.set-permission-date', function () {
     const userId = $(this).data('user-id');

	let $input = $('#permission_date_' + userId);
	let selectedDate = $input.data('selected-date'); // Get from stored data

	// If not found, fallback to actual value
	if (!selectedDate) {
		$input = $(this).closest('.dtr-data').find('input.permission_date_input');
		selectedDate = $input.data('selected-date') || $input.val();
	}

	if (!selectedDate) {
		Swal.fire({
			icon: 'warning',
			title: 'Missing Date',
			text: 'Please select a permission date.',
			confirmButtonColor: '#dc3545'
		});
		return;
	}

	// ✅ Use selectedDate here for AJAX or form submission
	console.log("Final permission date to use:", selectedDate);

		
    
	$.ajax({
        url: "<?php echo base_url('admin/ajaxdata/update_permission_date'); ?>",
        type: "POST",
        dataType: "json",
        data: {
            user_id: userId,
            permission_date: selectedDate,
            "<?php echo $this->security->get_csrf_token_name(); ?>": "<?php echo $this->security->get_csrf_hash(); ?>"
        },
        success: function (response) {
            if (response.success) {
                //alert("Permission date updated successfully!");
                	Swal.fire({
						icon: 'success',
						title: 'Success',
						text: 'Permission date updated successfully!',
						confirmButtonColor: '#28a745' // green button
					});
              //  location.reload(); // Or update date column manually
            } else {
                alert("Failed to update.");
            }
        },
        error: function () {
            alert("AJAX error.");
        }
    });
});
 
});


$('.select_search').select2();
$('#search_branch_id').on('select2:select', function (e) {
    this.form.submit();
});
</script>
