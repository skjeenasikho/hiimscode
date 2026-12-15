<div class="padding_10">
		   <a href="<?php echo site_url('admin/diet/diagnosis'); ?>" class="btn btn-success float_right">Refresh</a>	
	</div>
	<h5 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ','Diagnosis Diet'); ?></h5>
<!--Action-->
<div>
	<div class="float_left padding_10">
		<a href="<?php echo site_url('admin/diet/diagnosis_save'); ?>"
			class="btn btn-success">Add</a>
	</div>
</div>
<!--End of Action//--> 
 
  <div class="float_left padding_10"> 
          <?php echo form_open_multipart('admin/diet/diagnosis_search/',array("class"=>"form-horizontal")); ?> 
          <?php 
             $this->CI->load->model('Diagnosis_model'); 
             $diagnosisArr = $this->CI->Diagnosis_model->get_diagnosis_list(); 
			 //print_r($categoryArr);
		  ?> 
		  <select name="diet_diagnosis"  id="search_branch_id"  class="form-control" required> 
            <option value="">---- Select Diagnosis ----</option> 
            <?php 
             for($i=0;$i<count($diagnosisArr);$i++) 
             {  
            ?> 
             <option value="<?=$diagnosisArr[$i]['id']?>" <?php if($diagnosisArr[$i]['id']==$this->input->post('diet_diagnosis')){ echo "selected";} ?>><?=$diagnosisArr[$i]['name']?></option> 
            <?php 
             } 
            ?> 
          </select> 
		   <?php echo form_close(); ?>
       </div>    
	    <div style="clear:both;"></div>  
<!--Data display of diet-->       
<table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
<thead>
    <tr>
	    <th>#</th>
		<th>Diagnosis Name</th>
		<th>Diet Schedule</th>
        <th>Diet Detail</th>
		<th data-orderable="false">Instruction</th>
		<th>Status</th>
		<th data-orderable="false">Actions</th>
    </tr>
</thead>
<tbody>		
	<?php $sr=1;
	foreach($diet as $c){ ?>
    <tr>
	    <td><?=$sr?></td>
		<td><?php echo $c['diagnosis_name']; ?></td>
		<td><?php echo $c['diet_schedule']; ?></td>
		<td>
		<?php if(!empty($c['diet_detail'])){
		  $diet_detail=explode(',',$c['diet_detail']);
		  $num_of_items = count($diet_detail);
          $num_count = 0;
		  foreach($diet_detail as $diet){
			$dietArr=$this->Diet_model->get_diet($diet);
			 echo $dietArr['diet'];
			 $num_count = $num_count + 1;
             if($num_count < $num_of_items) {
              echo ", ";
             }			
		  }
		}else{ echo "N\A"; }
		?>
		</td>
		<td><?php echo $c['instructions']; ?></td>
		<td><?php if($c['status']=='active'){ echo '<span class="btn-outline-success">'.ucfirst($c['status']); }else{ echo '<span class="btn-outline-danger">'.ucfirst($c['status']); } ?></span></td>
		<td>
            <a href="<?php echo site_url('admin/diet/diagnosis_save/'.$c['id']); ?>" class="action-icon"> <i class="zmdi zmdi-edit"></i></a>
        </td>
    </tr>
	<?php $sr++; } ?>
</thead>		
</table>
<!--End of Data display of diet//--> 
