<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','SMS'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/sms/save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
<div style="clear:both;"></div>     
<!--Data display of SMS--> 
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
        <th>SMS Title</th>
		<th>SMS Header</th> 
        <th>Template Name</th>
        <th>Template ID</th>
	    <th>Content</th>
        <th>SMS Type</th>
        <th>Status</th>
        <th>Created Date</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>		
	<?php 
	     foreach($sms as $c){ ?>
    <tr>
		<td><?php echo $c['sms_title']; ?></td>
        <td><?php echo $c['header']; ?></td>
        <td><?php echo $c['template_name']; ?></td>
        <td><?php echo $c['template_id']; ?></td>
        <td><?php echo $c['content']; ?></td>
        <td><?php echo $c['sms_type']; ?></td>
        <td><span class="btn <?php if($c['status']=='active') echo 'btn-success'; else echo 'btn-danger'; ?>"><?php echo ucfirst($c['status']); ?></span></td>	
        <td><?php echo date("d-m-Y", strtotime($c['created_at'])); ?></td>
		<td>
            <a href="<?php echo site_url('admin/sms/details/'.$c['id']); ?>"  class="action-icon"> <i class="zmdi zmdi-eye"></i></a>
            <a href="<?php echo site_url('admin/sms/save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php  } ?>
</thead>		
</table>