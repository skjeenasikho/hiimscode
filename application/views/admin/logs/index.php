<div class="padding_10">
		   <a href="<?php echo site_url('admin/logs/index'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1">Admin Logs</h5>
<!--Action-->
<?php 
$branchId=$this->session->userdata('login_branch');
if($branchId==0){
?>
<div>
	<div  class="float_right py-2">
		<ul class="left-side-navbar d-flex">
			<li class="hide-phone app-search">
                <?php echo form_open_multipart('admin/logs/search/',array("class"=>"form-horizontal")); ?>
				<div class="float_left">
				<?php
					   $this->CI =& get_instance();
					   $this->CI->load->database();	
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
			    <?php echo form_close(); ?>
            </li>
		</ul>
	</div>
</div>
<?php } ?>
<!--End of Action//--> 
    <div style="clear:both;"></div>   
<!--Data display of logs-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive">
<thead>
   <tr>
	    <th style="width: 5%">#</th>
		<th style="width: 15%">Branch</th>
		<th style="width: 20%">Log Title</th>
		<th style="width: 45%">Notes</th>
		<th style="width: 15%">Date</th>		
    </tr>
</thead>
<tbody>	
	<?php $sr=1;
		  foreach($logs as $c){ ?>
    <tr>
	    <td><?php echo $sr; ?></td>
	    <td><?php 
		   $this->CI->load->model('Branch_model');
		   $dataArrLogs = $this->CI->Branch_model->get_branch($c['branch_id']);
		   echo $dataArrLogs['name']; ?></td>
		<td><?php echo $c['log_title']; ?></td>
		<td><?php echo $c['notes']; ?></td>
		<td><?php echo date("d-m-Y h:i A", strtotime($c['created_at'])); ?></td>		
    </tr>
	<?php $sr++; } ?>
</thead>
</table>
<!--End of Data display of logs//--> 

