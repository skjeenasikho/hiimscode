<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Refund Product Report'; ?></h3>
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
<table   style="width:100%;" cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left" >S No.</th>
		<th align="left">UHID</th>
		<th align="left">PATIENT NAME</th>
		<th align="left">CARD NUMBER</th>	
		<th align="left">CASH</th>
		<th align="left">CREDIT</th>
		<th align="left">TOTAL</th>
				
	</tr>
	<?php $sr=1;
		 foreach($empInfo as $c){ 

	 		if ($c['mode'] == 'online') {
		        $onlinePrice = $c['Price'];
        	}else{
        		$offlinePrice = $c['Price'];
        	}
        	$total = $onlinePrice + $offlinePrice;
	 ?>

    <tr>
		<td><?php echo $sr; ?></td>
		<td><?php echo $c['uhid']; ?></td>
		<td><?php echo $c['patient']; ?></td>
		<td><?php echo $c['benificiary_id']; ?></td>
		<td><?php echo $offlinePrice; ?></td>	
		<td><?php echo $onlinePrice; ?></td>
		<td><?php echo $total; ?></td>

		
				
    </tr>
	<?php $sr++; 
	 } 
	?>
</table>
<!--End of Data display of report Data//--> 