<?php


 

$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();
?>
<style>
	table#all-apilog-datatable tr th, table#all-apilog-datatable tr td {
		font-size: 11px;
	}

	#all-apilog-datatable_filter{display:none}
</style>
<div class="row" style="padding-bottom:20px;">
		 <div class="col align-self-end">
		 <a href="<?php echo site_url('admin/SalesForceApi/apilog'); ?>" class="btn btn-success float_left ml-2">Back</a>
		 </div>
</div>
<div class="row">
	<div class="col-12">
		<h5 class="font-20 mb-1"><?php echo str_replace('_',' ','- View Api log'); ?></h5>
	</div>
</div>



    <div style="clear:both;"></div>
<!--Data display of doctor-->
<input type="hidden" name="branch_id" id="branch_id" value="<?php echo $branchId; ?>" />
<table id="all-apilog-datatable" class="table activate-select dt-responsive nowrap">
<tr><th>ID</th><td><?= $log['id'] ?></td></tr>
    <tr><th>Post ID</th><td><?= $log['post_id'] ?></td></tr>
    <tr><th>Endpoint</th><td><?= $log['end_point'] ?></td></tr>
    <tr><th>Status</th><td><?= $log['status'] ?></td></tr>
    <tr><th>Source</th><td><?= $log['source'] ?></td></tr>
    <tr><th>IP Address</th><td><?= $log['ip_address'] ?></td></tr>
    <tr><th>Created At</th><td><?= $log['createdAt'] ?></td></tr>
    <tr><th>Error Code</th><td><?= $log['error_code'] ?></td></tr>
   

	<tr>
	  <th>Payload</th>
		<td>
			<button class="btn btn-sm btn-info" onclick="togglePayload()">Show Payload</button>
			<div id="payloadBox" style="display: none; margin-top: 10px;">
				<pre><?= json_encode(json_decode($log['pay_load']), JSON_PRETTY_PRINT) ?></pre>
			</div>
		</td>
	</tr>


    <tr>
	  <th>Response</th>
		<td>
			<pre>
				<?php
					$decoded = json_decode($log['response'], true);
					if (json_last_error() === JSON_ERROR_NONE) {
						// It's valid JSON — pretty print it
						echo json_encode($decoded, JSON_PRETTY_PRINT);
					} else {
						// Not JSON — show as plain text
						echo htmlspecialchars($log['response']);
					}
				?>
			</pre>
	   </td>
	</tr>


</table>
<script>
function togglePayload() {
    var payloadBox = document.getElementById('payloadBox');
    if (payloadBox.style.display === 'none') {
        payloadBox.style.display = 'block';
    } else {
        payloadBox.style.display = 'none';
    }
}
</script>

 
