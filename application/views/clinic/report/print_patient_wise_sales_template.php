<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo 'Patient Wise Sales Report'; ?></h3>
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

 <?php //print_r($unique_hotels);    ?>
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
		<th align="left">S No.</th>
        <th align="left">Patitnt Name</th>
        <?php 
            $col = 1;
			foreach ($unique_hotels as $row) {
        ?>
		    <th align="left"><?php echo $row['month_wise']; ?></th>
        <?php $col++; } ?>	
        <th align="left">Total Amount</th>
	</tr>
	<?php 
   
     foreach($payInfo as $index => $columns) {
        foreach($columns as $key => $value) {
            if ($key == 'uhid') {
                $filtered[$value][] = $columns;
            }
        }
    }
    $sr = 1;
	 foreach($filtered as $c){ 
        //$colm = B;
       // print_r($c);
        
    ?>
    <tr>
        <td><?php echo  $sr; ?></td>
		<td><?php echo  $c[0]['patient_name']; ?></td>
    <?php
        $i = 0;
        $total = 0;
        foreach ($unique_hotels as $keyss => $rowData) {
						
            if ($c[$i]['month_wise'] == $keyss ) {
                $prices = $c[$i]['awt_total'];
               
        ?>
    
		    <td><?php echo round($prices, 2); ?></td>
    
	<?php 
                $total += $prices;
                $i = $i++; 
            }else{
               ?>
                <td></td>
               <?php
            }
           
        }
       ?>
        <td><?php echo  $total; ?></td>
        </tr>
       <?php 
      
        $sr++;
	 } 
     //die;
	?>
</table>
<!--End of Data display of report Data//--> 