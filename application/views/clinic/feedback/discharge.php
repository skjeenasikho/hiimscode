<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Patient Discharge Feedback'); ?></h5>  
<div style="clear:both;"></div>          
<table id="state-saving-datatable" class="table activate-select dt-responsive">
<thead>
    <tr>
    <th>#</th>
    <th>Patient Id</th>
    <th>Ptient UHID</th>
    <th>Patient Name</th>
    <th>Contact Number</th>
    <th>Address</th>
   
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
        <td><?php echo $c['contact_number']; ?></td>
        <td><?php echo $c['address']; ?></td>
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?><span></td>
		<td>
            <a href="<?php echo site_url('clinic/feedback/discharge_details/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>        
	    </td>
    </tr>
	<?php $sr++; } ?>
  </tbody>
