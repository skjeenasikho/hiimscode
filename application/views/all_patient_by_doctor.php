<?php  ?>
<style>
  body {
  overflow: hidden; /* Hide scrollbars */
} 
    
    table,th,td { border: 2px solid black;font-size:15px; }
    .cst-m{ background-color:#ebc398; color: black;font-size: 25px; font-weight: 900; vertical-align: middle;}
    .cst-d{ background-color:#93d8dd; color: black; }
    .cst-t{ max-width:100%; width: -webkit-fill-available; }
    
    td.text-center.cst-c { color: black; font-weight: 900;background-color:#FCE5CD;}
    td.text-center.cst-n { color: black; font-weight: 900; font-size:10px; background-color:#e8f5cb;}
	.dark-green{
		color: black; 
		font-size:10px;
		background-color:#fce5cd;
		border-bottom:1px solid #ededed;
		    padding: 5px;
    vertical-align: top;
    border-top: 1px solid #e3eaef;
    font-size: 10px;
    line-height: 16px;
	text-align:left;
	font-weight: 900;
	width:220px;
	}
	.light-green{
		color: black; 
		background-color:#D9EAD3;
		border-bottom:1px solid #ededed;
		    padding: 5px;
    vertical-align: top;
    border-top: 1px solid #e3eaef;
    font-size: 10px;
    line-height: 16px;
	text-align:left;
	font-weight: 900;
	width:220px;
	}
    .cst-del{background-color:#ffe89c;    color: black;  font-weight: 600;}
    .table th { padding: 5px; vertical-align: top; border-top: 1px solid #e3eaef; font-size: 12px; line-height: 19px; font-weight: 900; }
    .table td{ padding: 0px; vertical-align: top; border-top: 1px solid #e3eaef; font-size: 10px; line-height: 16px; font-weight: 900; }
    td.text-center.cst-n { color: black; font-weight: 700; font-size: 9px; background-color: #e8f5cb; }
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
/*div.scroll {
        width: 100%;
        height: 55%;
        overflow-x: hidden;
        overflow-y: auto;
        text-align:justify;
            }*/

.cst-z {
    width: 100px;
    color: black;
    font-weight: 700;
    font-size: 9px;
    background-color:#D9EAD3;
}
table.text-center.cst-t.table.table-bordered {
    margin-bottom: 0px;
}



#table-wrapper {
  position:relative;
  margin-bottom:30px;
  width:100%;
}
#table-scroll {
  height:550px;
  overflow:auto;  
  margin-top:0px;
}
#table-wrapper table {
  width:100%;

}
.table .text-bold{
    font-size:15px;
    font-weight:800;
    padding:10px 0px 10px 0px;
}


</style>
<body>
<div class="container-fluid table-container">
    <div class="row">
        <div class="col-md-12">
    <table class="text-center cst-t table table-bordered">
               <tr>
                      <?php
                        $branch_id = $this->session->userdata('login_branch');
                        
                        $countDaycarePatient = $this->CI->Dashboard_model->count_all_daycare($branch_id);
                        $countIPDPatient = $this->CI->Dashboard_model->count_ipd_patient($branch_id);
                      ?>
                    <th colspan="2" class="text-center cst-d text-bold">DATE: &nbsp; <?php echo date("d/m/Y"); ?></th>
                    <th colspan="8" class="text-center cst-m text-bold">EVERY HUMAN BEING IS THE AUTHOR OF HIS OWN HEALTH OR DISEASE</th>
                    <th colspan="2" class="text-center cst-d text-bold">TOTAL PT: &nbsp;<?php  echo $countIPDPatient+$countDaycarePatient; ?></th>
                  </tr>
                  <tr class="scroll-row">
                        <td class="text-center cst-c">DAY</td>
                        <td class="text-center cst-z ">DR</td>
                        <?php 
                            $day=date('d');
                            foreach($get_rosters as $keys => $c ){
                                $shift = json_decode($c['shift'],true);
                                $shift_hour = json_decode($c['shift_hour'],true);
                                $shift[$day];
                                if($c['type'] == "DOCTOR" && $shift[$day] == "D" ){
                                    $get_doctor_rosters = $this->Dashboard_model->get_doctor_info_by_id($c['user_id']);
                                 if(count($get_doctor_rosters) > 5 ){ 
                        ?>
                                <div class='marquee-with-options'>
                        <?php    }    ?> 
                            <td class="text-center cst-del " ><?php echo $get_doctor_rosters['name']; ?></td>
                         <?php if(count($get_doctor_rosters) > 5 ){?>
                	        </div>    
                	    <?php } ?>
                      <?php } } ?>
                   
                  </tr>
                  <tr>
                    <td class="text-center cst-c">NIGHT</td>
                    <td class="text-center cst-z custom-dr">DR</td>
                    <?php 
                        foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                         if($c['type'] == "DOCTOR" && $shift[$day] == "N" ){
                          $get_doctor_rosters = $this->Dashboard_model->get_doctor_info_by_id($c['user_id']);
                    ?>
                        
                        <td class="text-center cst-del custom-dr" ><?php echo $get_doctor_rosters['name']; ?></td>
                   
                   <?php  } } ?>
                  </tr>
                  <tr>
                    <td class="text-center cst-c">MORNING</td>
                    <td class="text-center cst-z custom-dr">NURSE</td>
                     <?php 
                         foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                         if($c['type'] == "NURSE" && $shift[$day] == "M" ){
                          $get_nurse_rosters = $this->Dashboard_model->get_nurse_info_by_id($c['user_id']);
                       
                    ?>
                    
                    <td class="text-center cst-del custom-dr"><?php echo $get_nurse_rosters['name']; ?></td>
                   <?php }  } ?>
                  </tr>
                  <tr>
                    <td class="text-center cst-c">EVENING</td>
                    <td class="text-center cst-z custom-dr">NURSE</td>
                    <?php 
                         foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                         if($c['type'] == "NURSE" && $shift[$day] == "E" ){
                          $get_nurse_rosters = $this->Dashboard_model->get_nurse_info_by_id($c['user_id']);
                       
                    ?> 
                    
                    <td class="text-center cst-del custom-dr"><?php echo $get_nurse_rosters['name']; ?></td>
                  
                    
                   <?php } } ?>
                    
                   
                  </tr>
                  <tr>
                    <td class="text-center cst-c">NIGHT</td>
                    <td class="text-center cst-z custom-dr">NURSE</td>
                     <?php 
                        foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                         if($c['type'] == "NURSE" && $shift[$day] == "N" ){
                          $get_nurse_rosters = $this->Dashboard_model->get_nurse_info_by_id($c['user_id']);
                          
                    ?>
                    
                    <td class="text-center cst-del custom-dr"><?php echo $get_nurse_rosters['name']; ?></td>
                    <?php } } ?>
                    
                  </tr>
                  <tr>
                    <th colspan="1" class="text-center cst-d"></th>
                    <th colspan="2" class="text-center cst-d">CRASH CART INVENTORY ()	</th>
                    <th colspan="2" class="text-center cst-d">OUTSOURCE INVENTORY</th>
                    <th colspan="2" class="text-center cst-d">CRASH CART INVENTORY ()</th>
                    <th colspan="2" class="text-center cst-d" >MEDICINE INVENTORY</th>
                    <th colspan="2" class="text-center cst-d">CRASH CART INVENTORY</th>
                  </tr>
                  <tr>
                    <td class="text-center cst-c">DAY</td>
                    <td class="text-center cst-z custom-dr">GDA</td>
                     <?php 
                        foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                        if($c['type'] == "USER" && $shift[$day] == "D" ){
                        $get_user_rosters = $this->Dashboard_model->get_user_info_by_id($c['user_id']);
                    ?>
                    
                    <td class="text-center cst-del custom-dr"><?php echo $get_user_rosters['name']; ?></td>
                    <?php }  } ?>
                    
                   
                  </tr>
                  <tr>
                    <td class="text-center cst-c">NIGHT</td>
                    <td class="text-center cst-z custom-dr">GDA</td>
                    <?php 
                    foreach($get_rosters as $keys => $c ){
                            $shift = json_decode($c['shift'],true);
                            $shift_hour = json_decode($c['shift_hour'],true);
                        if($c['type'] == "USER" && $shift[$day] == "N" ){
                        $get_user_rosters = $this->Dashboard_model->get_user_info_by_id($c['user_id']);
                    ?>
                    
                    <td class="text-center cst-del custom-dr"><?php echo $get_user_rosters['name']; ?></td>
                    <?php }  } ?>
                    
                   
                  </tr>

                  </table>
    <div id="table-wrapper">
  <div id="table-scroll">
    <table class="text-center cst-t customD table table-bordered mb-5 pb-5 tableFixHead" >  
                <thead>  <tr>
                    <th colspan="2" class="text-center cst-d">INVENTORY	</th>
                    <th colspan="2" class="text-center cst-d">INVENTORY </th>
                    <th colspan="2" class="text-center cst-d">INVENTORY </th>
                    <th colspan="2" class="text-center cst-d">INVENTORY </th>
                   
				
                  </tr>
                  </thead>
                  
                    <?php
                        $branch_id = $this->session->userdata('login_branch');
                        $get_all_rooms_rosters = $this->CI->Dashboard_model->get_all_rooms_details($branch_id);
                        //$key_values = array_column($get_all_rooms_rosters, 'bed_number'); 
                        //array_multisort($key_values, SORT_ASC, $get_all_rooms_rosters);
                        $get_all_daycare_patient = $this->CI->Dashboard_model->get_all_daycare_patient($branch_id);
					    $totalColumn = 3;
						$totalRecord=count($get_all_rooms_rosters)+count($get_all_daycare_patient);
						$recordPerColumns = ceil(115 / $totalColumn);
						if(!empty($get_all_rooms_rosters)){
                         ?>
                         <tbody>
						  <tr>
                          <td colspan="2">
              		     <?php $sr=1; 
						    foreach($get_all_rooms_rosters as $bedsRosters){ 
						      $get_room_beds = $this->CI->Dashboard_model->get_beds_by_room_id($bedsRosters['room_id']);
						      $key_values = array_column($get_room_beds, 'bed_number'); 
                              array_multisort($key_values, SORT_ASC, $get_room_beds);
						      foreach($get_room_beds as $bed){
						         $params = ['room_no' => $bedsRosters['room_id'], 'bed_no' => $bed['id']];
                                 $get_patient_name = $this->CI->Dashboard_model->get_patient_by_id($params);
    							 $floorName=$bedsRosters['floor_name'];
    						     if(!empty($newFloorName) && $floorName!=$newFloorName){
    						      $newFloorName=$floorName;
                                  echo "</td><td  colspan='2'>";
                                  $sr=0;							  
    						    }else{ $newFloorName=$floorName; }
    							//echo "<pre>"; print_r($bedsRosters); ?>
    							<div class="container">
    							<div class="row ">
    							  <div class="col-md-6 dark-green">
    							  <?php echo $bedsRosters['floor_name'].'/'.$bedsRosters['room_number'].'/'.$bed['bed_number']; ?>
    							  </div>
    							  <div class="col-md-6 light-green">
    							  <?php if($get_patient_name['patient']){ echo $get_patient_name['patient']; }else{ echo "-"; } ?>
    							  </div>
    							</div>
    							</div>
    						   <?php 
    						   if($sr==$recordPerColumns){ 
    						    echo "</td><td  colspan='2'>"; 
    							$sr=0;
    							}else{
						     $sr++;
							}
							 }
							} ?>
						<?php } ?>
						</td><td colspan='2'>
                        <?php if(!empty($get_all_daycare_patient)){ 
                         $i=1;    
                    	 foreach($get_all_daycare_patient as $daycarePatient){
						 ?>
						 <div class="container">
							<div class="row ">
							  <div class="col-md-6 dark-green"><?php echo $i; ?> DC</div>
                             <div class="col-md-6 light-green"><?php if($daycarePatient['patient_name']){ echo $daycarePatient['patient_name']; }else{ echo "-"; } ?>
						 </div>
						 </div>
							</div>
						<?php $i++;
						}
						}
                       ?>
					   </td>
                 </tr>	
                 </tbody>
            </table>
        </div>
        </div>
        </div>
    </div>
</div>
 </body>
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
</script>

	