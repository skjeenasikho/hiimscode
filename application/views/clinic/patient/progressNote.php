
<?php if($authorized == 0){ ?>

	<span class="text-warning text-center w-100 d-block">You are not authorized to access this patient's progress note.</span>
	<?php 
}
else { ?>

<div class="padding_10">
		   <a href="<?php echo site_url('clinic/patient/progressNote'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Progress Note'); ?></h5>
<div>
	<?php 
	$getId = $this->uri->segment('4');
	
	
      if($firstNoteCount == 0){
	?>
	
	
	<div class="float_left padding_10">
		<a href="<?php echo site_url('clinic/patient/addProgressnote')."/".$getId; ?>"
			class="btn btn-success">Add</a>
	</div>
	
	<?php } ?>
	
		<?php if($firstNoteCount > 0){
	?>
	<div class="float_right padding_10">
		<a href="<?php echo site_url('clinic/patient/AllprintProgressNote')."/".$getId;; ?>"
			class="btn btn-success">All Print</a>
	</div>
	
		<?php } ?>
	</div>

	  <div style="clear:both;"></div>
	<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Date</th>
		<th>Patient Id</th>
		<th>Patient uhid</th>
		<th>Invoice Id</th>
		<th>BP</th>
		<th>Pulse</th>
		<th>Temp.</th>
		<th>Action</th>
    </tr>
</thead>
<tbody>
    
    <?php 
if($firstNoteCount > 0){
    
    $sr=1; 
    foreach ($proNote as $proNotec) {
    
       $patientID = $proNotec['patient_id'];
       $id        = $proNotec['id'];
        if(!empty($proNotec['bp'])){
            $bp = $proNotec['bp'];
            $pulse = $proNotec['pulse'];
            $temprature = $proNotec['temprature'];
        }else{
            $this->CI->load->model('Patient_invoices_model');
	        $invoice = $this->CI->Patient_model->getProgressNoteById($patientID,$id);
            $bp      = $invoice->bp;
            $pulse      = $invoice->pulse;
            $temprature      = $invoice->temprature;

        }
    ?>
        <tr>
            <td><?php echo $sr; ?></td>
            <td><?php echo $proNotec['created']; ?></td>
            <td><?php echo $proNotec['patient_id']; ?></td>
            <td><?php echo $proNotec['uhid']; ?></td>
            <td><?php echo $proNotec['id']; ?></td>
            <td><?php echo $bp; ?></td>
            <td><?php echo $pulse; ?></td>
            <td><?php echo $temprature; ?></td>
            <td>
                <a href="<?php echo site_url('clinic/patient/updateProgressnote/'.$getId.'/'.$proNotec['id']) ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
                <a href="<?php echo site_url('clinic/patient/printProgressNote/'.$getId.'/'.$proNotec['id']) ?>" id="printProgressNote" target="_blank" class="btn btn-info"><i class="fa fa-print"></i> Print</a>
            </td>
        </tr>
    <?php $sr++; } } else{
    ?>
        <tr><td colspan="9" class="text-center">No Record Found</td></tr>
    <?php
    }?>
</tbody>

</table>
<?php } ?>