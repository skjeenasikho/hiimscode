<link rel="stylesheet"
	href="<?php echo base_url(); ?>public/css/custom.css"> 
<h3 class="font-20 mt-15 mb-1"><?php echo str_replace('_',' ',' Patient Service Report_'); ?></h3>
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
<!--Data display of Service Report--> 
<table   cellspacing="3" cellpadding="3" class="table" align="center">
    <tr>
          <th>S No.</th>
          <!-- <th>ITEM NAME</th> -->
          <th align="left">Bill Number</th>
          <th align="left">Date</th>
          <th align="left">Type</th>
          <th align="left">NAME Description</th>
          <th align="left">RATE</th>
          <th align="left">Quantity</th>
          <th align="left">Value</th> 
    </tr>
  
     <?php $sr=1;
      foreach($reportData as $c){ 
     $createdAt = date('Y-m-d', strtotime($c['created_at']));
          ?>
    <tr>
          <td><?php echo $sr; ?></td>
          <td><?php echo $c['invoice_id']; ?></td>
          <td><?php $createdAt; ?></td>
          <td>Services</td>
          <td><?php echo $c['patient_name ']; ?> <?php echo $c['patient_type']; ?>Card No.<?php echo $c['benificiary_id']; ?></td>
          <td><?php echo $c['therapy_price']; ?></td> 
          <td>1</td>
          <td><?php echo $c['diagnosis_name']; ?></td>
          <td><?php echo $c['therapy_price']; ?></td>  
    </tr>
     <?php $sr++; 
      } 
     ?>
</table>