<style>
table.table-bordered { 
    width: 100%;
    border: 2px solid white!important;
    box-shadow: 6px 4px 30px rgba(0,0,0,.10);
   
}
/* .table-bordered td, .table-bordered th {
    border: 2px solid white;
    font-size: 10px;
    padding: 10px;
    
} */
.cst-doctorinfo {
    background-color:#41a64326;
    padding: 2px;
    color: black;
    font-weight: 600;
    text-align: center;
}

.cst-roominfo {
    background-color:#7dc8656e;
    color: black;
    padding: 2px;
    font-weight: 600;
    /* width: 78px; */
    text-align: center; 
}
th.cst-roominfo {
    font-weight: 900;
}
th.cst-doctorinfo {
    font-weight: 900;
}
th.total_patient {
    background-color: #ebede1;
    padding: 4px 4px 4px 4px;
}
table td, th {
        border: solid 1px #666;
        width: 180px;
        word-wrap: break-word; 
        font-size:10px;
      }
.marquee,
      .marquee-with-options,
      .marquee-vert-before,
      .marquee-vert {
       overflow: hidden;
      }
      .container-fluid {
    width: 100%;
    padding-right: 0px; 
     padding-left: 0px; 
    margin-right: auto;
    margin-left: auto;
}
h2{
    color:#0903dd;
    font-weight:bold;
}
p.total_patient {
    width: 14%;
    background-color: #29726859;
    padding: 6px;
    color: black;
}


</style>

<?php 
$loginUserbranchId=$this->session->userdata('login_branch'); 
$loginUserId=$this->session->userdata('id'); 
$getUserData = $this->CI->Dashboard_model->getAllUserIdForGraph($loginUserId);
if($loginUser['login_branch']==0){
$loginUser['login_branch']=$branch_id;	
}
$UserGroupID=$this->session->userdata('group_id');
if($UserGroupID==1 || $UserGroupID==17){
?>
 <div class="row card-box-main w-75 mb-3 mt-2">
 <div class="col-sm-6 col-md-6 col-xl-3">
 <?php echo form_open_multipart('homecontroller/branch_search/',array("class"=>"form-horizontal")); ?>
 <?php
	   $this->CI->load->model('Branch_model');
	   $dataArrBracnh = $this->CI->Branch_model->get_all_branch();
	?>
	 <select name="branch_id"  id="search_branch_id"  class="form-control"> 
		<option value="">--Select Branch--</option> 
		<?php 
		 for($i=0;$i<count($dataArrBracnh);$i++) 
		 {  ?> 
		 <option value="<?=$dataArrBracnh[$i]['id']?>" <?php if($branch_id==$dataArrBracnh[$i]['id']){ echo "selected";} ?>><?=$dataArrBracnh[$i]['name']?></option> 
		<?php } ?> 
    </select>
	 <?php echo form_close(); ?>
</div>
<div class="col-sm-6 col-md-6 col-xl-6 d-flex">
            <h4 class=" ml-auto mr-auto">Today IPD / Daycare Patients</h4>
        </div>	  
</div>
<?php if (empty($branch_id)) { ?>
    <div class="alert alert-warning text-center" style="font-weight: bold; font-size: 14px;">
        Please select a branch to view patient data.
    </div>
<?php return; } ?>
<?php } ?>
<div class="container-fluid">

 <div class="row">
     <div class="col-md-12">
    <div class="table-responsives">
        <?php if(count($doctor_wise_patients) > 5 ){?>
        <div class='marquee-with-options'>
        <?php } ?>    
		<table aria-hidden="true" border="1" width="100%">
		  <tr>
			<?php 
                $j = 36;
                foreach ($doctor_wise_patients as $class_name => $doctor_data): 
            ?>  <?php if(count($j) > 36){ ?>
                        <th  class="cst-doctorinfo" ><?php echo $class_name; ?></th>
                        <th class="cst-roominfo" style="" >Room/Bed</th>
                    <?php }else{ ?>
                        <th  class="cst-doctorinfo" ><?php echo $class_name; ?></th>
                        <th class="cst-roominfo" style="" >Room/Bed</th>
                    <?php }?>
            <?php 
                $j++;
                endforeach; 
            ?>
		  </tr>
		  <?php $max_doctors = 0; ?>
            <?php foreach ($doctor_wise_patients as $class_name => $doctor_data): ?>
                <?php if (count($doctor_data) > $max_doctors): ?>
                    <?php $max_doctors = count($doctor_data); ?>
                <?php endif; ?>
            <?php endforeach; ?>
		  <?php for ($i = 0; $i < $max_doctors; $i++): ?>
		  <tr>
			    <?php $total_no_patient = ""; 
                        foreach ($doctor_wise_patients as $class_name => $doctor_data): 
                            
                    ?>
                        <?php if (isset($doctor_data[$i])): ?>
                            <td  class="cst-doctorinfo"><?php echo $doctor_data[$i]['name']; ?></td>
                            <td  class="cst-roominfo" > <?php echo $doctor_data[$i]['bed_number']; ?></td>
                        <?php else: ?>
                            <td class="cst-doctorinfo"></td>
                            <td nowrap class="cst-roominfo"></td>
                        <?php endif; ?>
                         
                        <?php 
                        $count_patt = $doctor_data[$i]['count_patient'];
                        $total += count($doctor_data[$i]['name']); 
                        ?>
                    <?php endforeach; ?>
		  </tr>
		  <?php endfor; ?>
		  <tfoot class ="cst-tfoot">
                
                    <tr>  
                        <?php  foreach($count_doctor as $count_pat){ ?>
                          <td class="cst-doctorinfo"><?php echo $count_pat->nmber_of_patient_count; ?></td>
                          <td class="cst-roominfo"></td>
                        <?php } ?>
                        
                    </tr>
                
                   
            </tfoot>
		 </table>
		 <?php if(count($doctor_wise_patients) > 5 ){?>
	    </div>    
	    <?php } ?>
        <div class="d-flex">
            <p class="total_patient" style="text-align:center;">Total Patients</p>
            <p class="total_patient" style="text-align:center;"><?php echo $total; ?></p>
                    
        </div>
    </div>
</div>

</div>
</div>
	
	

<script>
$(function(){
  var $mwo = $('.marquee-with-options');
  
  $('.marquee-with-options').marquee({
    speed: 30,
    gap: 0,
    delayBeforeStart: 0,
    direction: 'left',
    duplicated: true,
    pauseOnHover: true
  });
});

setInterval(function(){
  // reload the page
  location.reload();
}, 3600000); // 3600000 milliseconds = 1 hour
</script>
<script>
$('#search_branch_id').change(function() {
    $(this).closest('form').submit();
});
</script>
	