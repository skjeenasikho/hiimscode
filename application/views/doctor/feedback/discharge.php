<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Discharge Feedback'); ?></h5>  
<div style="clear:both;"></div>          
<table id="state-saving-datatable" class="table activate-select dt-responsive">
<thead>
    <tr>
    <th>#</th>
    <th>patient Id</th>
    <th>Ptient Uhid</th>
    <th>Patient Name</th>
    <th>Experience</th>
    <th>Rating</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php $sr=1;
  foreach($discharge as $c){ ?>
    <tr>
        <td><?php echo $sr; ?></td>
        <td><?php echo $c['patient_id']; ?></td>
        <td><?php echo $c['p_uhid']; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
        <td><?php echo  "XXXXX".substr($c['contact_number'], 5, 12); ?></td>
		<td><?php echo $c['address']; ?></td>
        <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?><span></td>
		<td>
            <a href="<?php echo site_url('doctor/feedback/discharge_details/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-eye"></i></a>        
	    </td>
    </tr>
	<?php $sr++; } ?>
  </tbody>
