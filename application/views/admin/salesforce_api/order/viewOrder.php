<?php


 

$branchId=$this->session->userdata('login_branch');
$groupId=$this->session->userdata('group_id');
$this->CI->load->model('Configuration_model');
$configArr = $this->CI->Configuration_model->get_configuration();

$payload  = json_decode($log['payload_data'],true);
$branch_name = '';
if($payload['branch_id'] == 270){
    $branch_name = 'Saleforce';
}
?>
<style>
	table#all-apilog-datatable tr th, table#all-apilog-datatable tr td {
		font-size: 11px;
	}

	#all-apilog-datatable_filter{display:none}
</style>
<div class="row" style="padding-bottom:20px;">
		 <div class="col align-self-end">
		 	<a href="<?php echo site_url('admin/SalesForceApi/order'); ?>" class="btn btn-success float_left ml-2">Back</a>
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
    <tr><th>Name</th><td><?= $log['name'] ?? $payload['customer_name']
    ?></td></tr>
    <tr><th>Number</th><td><?= $log['number'] ?? $payload['contact_no'] ?></td></tr>
    <tr><th>Branch Name</th><td><?= $log['bname'] ?? $branch_name ?></td></tr>
    <tr><th>Patient UHID</th><td><?= $log['uhid'] ?></td></tr>
    <tr><th>Salesforce ID</th><td><?= $log['saleforce_order_id'] ?></td></tr>
    <tr><th>Order ID</th><td><?= $log['order_id'] ?></td></tr>
    <tr><th>Order Type</th><td><?= $log['order_type'] ?></td></tr>
    <tr><th>Status</th><td><?= $log['status'] ?></td></tr>
     
    
   
    
   

	<tr>
	  <th>Payload</th>
		<td>
			<button class="btn btn-sm btn-info" onclick="togglePayload()">Show Payload</button>
			<div id="payloadBox" style="display: none; margin-top: 10px;">
				<pre><?= json_encode(json_decode($log['payload_data']), JSON_PRETTY_PRINT) ?></pre>
			</div>
		</td>
	</tr>
    <tr>
	  <th>Message</th>
		<td>
			<pre>
				<?php
					$decoded = json_decode($log['message'], true);
					if (json_last_error() === JSON_ERROR_NONE) {
						// It's valid JSON — pretty print it
						echo json_encode($decoded, JSON_PRETTY_PRINT);
					} else {
						// Not JSON — show as plain text
						echo  ($log['message']);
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

 
