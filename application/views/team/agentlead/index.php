<div class="padding_10">
	<a href="<?php echo site_url('team/agentlead/index'); ?>" class="btn btn-success float_right">Refresh</a>	
</div>
<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','My Leads'); ?></h5>
<!--Action-->
<div>
	<?php echo form_open_multipart('team/agentlead/search/',array("class"=>"form-horizontal")); ?>
	 <?php  
	    $branchId=$this->session->userdata('login_branch'); 
		if($branchId>0){ ?>
	       <input name="branch_id" type="hidden" value="<?php echo $branchId;?>">
	   <?php } ?>
			   <div  class="float_left padding_10">
			<ul class="left-side-navbar d-flex align-items-center">
				<li class="mr-15">               
				   Date From <input name="from_date" type="text" value="<?php echo $this->input->post('from_date'); ?>" class="form-control-static datepicker" autocomplete="off">
				</li>
				<li>               
				   to <input name="to_date" type="text" value="<?php echo $this->input->post('to_date'); ?>" class="form-control-static to_datepicker" autocomplete="off">
				</li>
			</ul>
	    </div>
	    
	    <div  class="float_left padding_10">
	    <button type="submit" class="mr-0 btn btn-success btn-sm float_left">Search</button>  
       </div>
	 <?php echo form_close(); ?>
</div>
<!--End of Action//--> 
   <div style="clear:both;"></div>
<!--Data display of appointment-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
 <thead>
    <tr>
	    <th>#</th>
		<th>UHID</th>	
		<th>Patient</th>
		<th>Gender</th>
		<th>Age</th>
		<th>Contact</th>
		<th>City</th>
		<th>State</th>
		<th>Type</th>
		<th data-orderable="false">Assign Date</th>
		<th data-orderable="false">Followup Date</th>
		<th data-orderable="false"></th>
		<th data-orderable="false">Actions</th>
    </tr>
	 </thead>
	 <tbody>
	<?php $sr=1; 
	 $today=date('Y-m-d');
	  $this->CI->load->model('Agent_followup_model');
      $this->CI->load->model('Followup_model'); 	  
	 foreach($lead as $c){ 
		 $getFollowUpArr = $this->CI->Agent_followup_model->get_latest_followup($c['uhid']);
       if($getFollowUpArr['followup_date'] >= $today){ 	 ?>
      <tr> 	
	    <td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>		
		<td><?php echo $c['patient']; ?></td>
		<td><?php echo $c['gender']; ?></td>
		<td><?php echo $c['age']; ?></td>
		<td><?php echo $c['contact_number']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['state']; ?></td>
		<td><?php echo strtoupper($c['patient_type']); ?></td>
		<td><?php echo date("d-m-Y", strtotime($c['created_at']));  ?></td>
		<td>
		 <?php if($today==$getFollowUpArr['followup_date'])
			  { 
		       echo '<span class="p-2 mb-2 bg-success">'.date("d-m-Y", strtotime($getFollowUpArr['followup_date'])).'</span>'; 
			  }else{ 
			   echo '<span class="p-2 mb-2 bg-warning">'.date("d-m-Y", strtotime($getFollowUpArr['followup_date'])).'</span>'; 
			  } 
			?>
		</td>
        <td><?php if($c['followup_type']=='report'){
            $reportArr = $this->CI->Followup_model->get_patient_report_byid($c['report_id']); 
			if(is_file(APPPATH.'../public/'.$reportArr['report_image']) && file_exists(APPPATH.'../public/'.$reportArr['report_image']))
			 {
			 $reportType = pathinfo($reportArr['report_image'], PATHINFO_EXTENSION);
			 if($reportType=='pdf'){ 				
			 ?>
			 <a href="<?php echo base_url().'public/'.$reportArr['report_image']?>" target="_blank">
			  <img src="<?php echo base_url().'public/uploads/pdf-logo.jpg'; ?>" class="picture_50x50 img_patient_report">
			 </a>
			 <?php }else{ ?>
			  <a href="<?php echo base_url().'public/'.$reportArr['report_image']?>" target="_blank">
			 <img src="<?php echo base_url().'public/'.$reportArr['report_image']?>" class="picture_50x50 img_patient_report">
			  </a>
			 <?php }
				}else{
			  ?>
			    <img src="<?php echo base_url()?>public/uploads/no_image.jpg" class="picture_50x50">
			 <?php } 
		  }
		?>	
       </td>				
		<td>
		    <a href="<?php echo site_url('team/agentlead/details/'.$c['id']); ?>"  class="action-icon" title="view"> <i class="zmdi zmdi-eye"></i></a>
        </td>
    </tr>
		<?php 
		$sr++;  
		}
		} 
		?>
	
	  </tbody>	 
</table>
<!--End of Data display of lead//--> 

<!--No data-->
<?php
	if(count($lead)==0){
?>
 <div align="center"><h3>Data is not exists</h3></div>
<?php
	}
?>
<!--End of No data//-->
<!--JQuery-->
<script>
	$( ".datepicker" ).datepicker({
		dateFormat: "yy-mm-dd", 
		changeYear: true,
		changeMonth: true,
		showOn: 'button',
		buttonText: 'Show Date',
		buttonImageOnly: true,
		buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	});
	
	$( ".to_datepicker" ).datepicker({	
	dateFormat: "yy-mm-dd", 
	changeYear: true,
	changeMonth: true,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',	
    onSelect: function(endDate, inst) 
	 { 
	 var startDate=$(".datepicker").val();
	  if(new Date(endDate) <= new Date(startDate))
		{ 
	     alert("End Date must be greater then start date"); 
		 $(".to_datepicker").val('');
		}
	 }		
});

$('.select_search').select2();

$("#chkAll").click(function () { 
	$("input[name='patient_status_change']").prop("checked", this.checked);
}); 
</script>  
