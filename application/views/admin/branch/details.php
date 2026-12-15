<a  href="<?php echo site_url('admin/branch/index'); ?>" class="btn btn-info"><i class="arrow_left"></i> List</a>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Branch'); ?></h5>
<!--Data display of branch with id-->
<?php
	$c = $branch;
?>
<table class="table table-striped table-bordered">
	<tr>
		<td>Branch Logo</td>
		<?php
		 if(!empty($c['branch_logo'])) {
		?>
				<td>
					<img src="<?php echo site_url().'public/'.$c['branch_logo']; ?>" class="branch-logo" />
				</td>
		<?php
		 } else {
		 		echo "<td></td>";
		 }
		?>
	</tr>

	<tr>
	<td>Branch Logo 2</td>
	<?php
	 if(!empty($c['branch_logo_2'])) {
	?>
			<td>
				<img src="<?php echo site_url().'public/'.$c['branch_logo_2']; ?>" class="branch-logo" />
			</td>
	<?php
	} else {
		echo "<td></td>";
	}
	?>
</tr>
<tr><td>Name</td><td><?php echo $c['name']; ?></td></tr>

<tr><td>Phone Number</td><td><?php echo $c['phone_number']; ?></td></tr>

<tr><td>Country</td><td><?php echo $c['country']; ?></td></tr>

<tr><td>State</td><td><?php echo $c['state']; ?></td></tr>

<tr><td>District</td><td><?php echo $c['district']; ?></td></tr>

<tr><td>Tehsil</td><td><?php echo $c['tehsil']; ?></td></tr>

<tr><td>Area</td><td><?php echo $c['area']; ?></td></tr>

<tr><td>Area Id</td><td><?php echo $c['area_id']; ?></td></tr>

<tr><td>Pin Code</td><td><?php echo $c['pin_code']; ?></td></tr>

<tr><td>Address</td><td><?php echo $c['address']; ?></td></tr>

<tr><td>Description</td><td><?php echo $c['description']; ?></td></tr>

<tr><td>Type</td><td><?php echo $c['type']; ?></td></tr>

<tr><td>Bank Name</td><td><?php echo $c['bank_name']; ?></td></tr>

<tr><td>Account Number</td><td><?php echo $c['acc_no']; ?></td></tr>

<tr><td>IFSC Code</td><td><?php echo $c['ifsc_code']; ?></td></tr>

<tr><td>Bank Branch Name</td><td><?php echo $c['bank_branch_name']; ?></td></tr>

<tr><td>GST Number</td><td><?php echo $c['gst_number']; ?></td></tr>

<tr><td>State Code</td><td><?php echo $c['state_code']; ?></td></tr>

<tr><td>Branch Code</td><td><?php echo $c['branch_code']; ?></td></tr>

<tr><td>Branch ID</td><td><?php echo $c['branch_id']; ?></td></tr>

<tr><td>Branch User</td><td><?php echo $c['branch_user']; ?></td></tr>

<tr><td>Is Under Panel</td><td><?php echo ucfirst($c['is_panel']); ?></td></tr>

<?php $panel=unserialize($c['panel']);   ?>

<tr><td>Panel</td><td><?php echo implode(", ",$panel); ?></td></tr>

<tr><td>Show to Agent</td><td><?php echo ucfirst($c['show_to_agent']); ?></td></tr>

<tr><td>Is Franchise</td><td><?php echo ucfirst($c['is_franchise']); ?></td></tr>

<tr><td>Shuddhi id</td><td><?php echo ucfirst($c['shuddhi_uuid']); ?></td></tr>
<tr><td>Branch Name</td><td><?php echo ucfirst($c['branch_name']); ?></td></tr>
<tr><td>New Branch Code</td><td><?php echo ucfirst($c['branch_code_new']); ?></td></tr>

<tr><td>WiFi Status</td><td><?php echo ucfirst($c['wifi_status']); ?></td></tr>

<tr><td>Branch Status</td><td><?php echo ucfirst($c['branch_status']); ?></td></tr>

<tr><td>API Status</td><td><?php echo ucfirst($c['status']); ?></td></tr>
</table>
<!--End of Data display of branch with id//-->
