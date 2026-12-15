<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Patient Referral Report'; ?></h3>
<hr>
<!--*************************************************
*********mpdf header footer page no******************
****************************************************-->
<htmlpageheader name="firstpage" class="hide">
</htmlpageheader>

<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span  class="padding_5"> &nbsp; &nbsp; &nbsp;
     &nbsp; &nbsp; &nbsp;</span>
    <span class="float_right"></span>         
</htmlpageheader>      
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" /> 
   
<htmlpagefooter name="myfooter"  class="hide">                          
     <div align="center">
               <br><span class="padding_10">Page {PAGENO} of {nbpg}</span> 
     </div>
</htmlpagefooter>    

<sethtmlpagefooter name="myfooter" value="on" />
<!--*************************************************
*********#////mpdf header footer page no******************
****************************************************-->
<!--Data display of department-->    
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left">S No.</th>
		<th align="left">NAME</th>
		<th align="left">FATHER NAME</th>
		<th align="left">ADDRESS</th>
		<th align="left">CARD NO</th>
		<th align="left">UHID</th>
		<th align="left">MOBILE NO</th>
		<th align="left">THERAPY START DATE</th>
		<th align="left">THERAPY END DATE</th>
		<th align="left">NO OF DAYS THERAPY TAKEN</th>	
		<th align="left">TYPE OF PATIENT</th>		
		<th align="left">PANEL</th>
		<th align="left">STATUS</th>
		<th align="left">MOVEMENT</th>		
		<th align="left">AMOUNT</th>
        <th align="left">MODE OF PAYMENT</th>
        <th align="left">PAYMENT STATUS</th>		
	</tr>
	<?php $sr=1;
	 foreach($empInfo as $c){ 
        if ($c['discharge_patient_id']  != $c['invoice_patient_id'] && $c['lama_patient_id']  != $c['invoice_patient_id'] ) {
            $status = "Continue";
        }else if($c['lama_patient_id']){
            $status = "Lama";
        }else if($c['discharge_patient_id']  == $c['invoice_patient_id']){
            $status = "Discharge";
        }
        $start_date = date_format($c['start_date'], "Y-m-d");
        $end_date = date_format($c['end_date'], "Y-m-d");
    ?>
    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['patient_name']; ?></td>
		<td><?php echo $c['parent_name']; ?></td>
		<td><?php echo $c['city']; ?></td>
		<td><?php echo $c['benificiary_id']; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['contact_number']; ?></td>
		<td><?php echo $start_date; ?></td>
		<td><?php echo $end_date; ?></td>
		<td><?php echo $c['count_no_of_therapy']; ?></td>
		<td><?php echo $c['type_of_patient']; ?></td>		
		<td><?php echo $c['panel']; ?></td>
		<td><?php echo $status; ?></td>
		<td><?php echo $c['file_status']; ?></td>
		<td><?php echo $c['total_payment']; ?></td>
        <td><?php echo $c['mode_of_payment']; ?></td>		
        <td><?php echo $c['payment_status']; ?></td>
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 