<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Bill Reciept</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
   <style>
	 	@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
	 .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
	 }
    .top-header h4 {
    width:150px;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
	}
	th{
		font-size:15px;
		 font-weight:bold;
		  padding:5px;
	}
	td{
		padding:5px 0px;
	}

	table {
	  width: 100%;
	}
    </style>
 </head>
  <body>  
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
<!--Data display of patient--> 
	 
    
    <div class="container">
            <?php
        $branchId=$this->session->userdata('login_branch');
        // print_r($getCurrentBranch); echo "<br>"; die;
            ?>

	  <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
        	 <div class="container">
        	 	 <div class="row">
        	 	 	<div class="col-md-12">
        	 	 	   <h4 style="letter-spacing:.4px;"> ITEM SUMMARY</h4>
        	 	 		 <table class="logo-table" style="border:none;" border="none">
                           <tr style="border:none">
                             <td style="border:none">
                                <img style="max-width: 150px; margin-left:20px; " src="public\uploads\logo11.png" alt="logo">
                              </td>
                             <td style="border:none;  padding-left: 35px;">
                              <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($billArry['branchDetail']['firm_name']){ echo $billArry['branchDetail']['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
                              </td>
                              <?php
                              if(!empty($getCurrentBranch['branch_logo'])) { ?>
                                 <td style="border:none">
                                   <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php echo $getCurrentBranch['branch_logo']; ?>" alt="logo">
                                 </td>
                             <?php
                              } ?>
                           </tr>
                         </table>
        	 	 		  <p style="width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
        	 	 		 	 <?php echo  $billArry['branchDetail']['address']; ?><br>
			                     <?php echo $billArry['branchDetail']['district']; ?>, <?php echo $billArry['branchDetail']['state']; ?> (<?php echo $billArry['branchDetail']['pin_code']; ?>)
        	 	 		 </p>
			    	</div>
        	 	 </div>
        	 </div>
       </div>


       <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
       	 <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <strong><?php echo $billArry['branchDetail']['gst_number']; ?></strong></span></p>
       </div>



       <div class="detail" width="100%" style="border:1px solid #000;">
       	 <div class="row">
       	 	 <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:16px; float:left;">
       	 	 	<p style="line-height:20px; font-size:11px;"> Name: <?php echo $billArry['patientDetail']['patient']; ?><br>
				   Father/Husband Name. <?php echo $billArry['patientDetail']['parent_name']; ?><br>
				 Address. <?php echo $billArry['patientDetail']['address'].', '.$billArry['patientDetail']['area'].', '.$billArry['patientDetail']['tehsil'].', '.$billArry['patientDetail']['city'].', '.$billArry['patientDetail']['state'].'('.$billArry['patientDetail']['pin_code'].')'; ?></p>
       	 	 </div>
       	 	 <div class="col-md-6" width="15%" style=" padding:0px 15px; line-height:16px; float:left;">
       	 	 	
       	 	 </div>
       	 	 <div class="col-md-6" width="25%" style="font-size:13px; line-height: 24px; float: right;">
       	 	    <?php if($billArry['discharge_date']) {echo '<p style="line-height:20px; font-size:11px; padding-top:2px;">Discharge Date:'.date("d-m-Y", strtotime($billArry['discharge_date'])); } ?>
       	 	 	<p style="line-height:20px; font-size:11px; padding-top:-10px;">Sex: <?php echo $billArry['patientDetail']['gender']; ?>
                <p style="line-height:14px; font-size:11px; padding-top:-10px;">Age: <?php echo $billArry['patientDetail']['age']; ?>				
       	 	 	<p style=" font-size:11px; line-height:16px; padding-top:-10px;">UHID : <?php echo $billArry['patientDetail']['uhid']; ?></strong><br>
       	 	 	<?php if($billArry['type'] == 'day_care') {
                   $textLabel = 'OPD';
                }else {
                   $textLabel = 'IPD';

                }
                
                ?>
                  <?php echo $textLabel; ?> No : <?php echo $billArry['patient_id']; ?> <br>
				  Card No.: <?php echo $billArry['patientDetail']['benificiary_id'] ? $billArry['patientDetail']['benificiary_id'] : 'N\A'; ?> <br>
                  State Name : <?php echo $billArry['branchDetail']['state']; ?><br> Code : <?php echo $billArry['branchDetail']['state_code']; ?><br>
                </p>
       	 	 </div>
       	 </div>
       </div>
		<?php //pre($billArry['therapyDetail']); ?>
      <table width="100%">
       	 <tr style="background: #c2fafc;">
       	 	 <th width="60%"> PROCEDURE DETAILS </th>
       	 	 <th width="15%"> Code </th>
       	 	 <th width="10%"> QTY/Days </th>
       	 	 <th width="10%"> RATE </th>
       	 	 <th width="15%"> AMOUNT</th>

       	</tr>
       	 <?php  
			  $therapyTotalPrice=0; 
              $productTotalPrice=0;
		 foreach($billArry['productDetail'] as $key=>$productDetail){ 
			if(!empty($productDetail)){ 
			?>
       	 <tr>
       	 	<td style="text-align: left; padding-left:15px; border-right: 1px solid #000;"><?php echo $productDetail['medicine_name']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $productDetail['hsn_code']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $productDetail['qty']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $productDetail['total_with_gst']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $productTotal=$productDetail['qty']*$productDetail['total_with_gst']; ?></td>
       	 </tr>
       	 <?php 
		    $productTotalPrice += $productTotal;
			}
		   } 
		 foreach($billArry['therapyDetail'] as $key=>$therapyDetail){
			
			?>
       	 <tr>
       	 	<td style="text-align: left; padding-left:15px; border-right: 1px solid #000;"><?php echo $therapyDetail['therapy_name']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $therapyDetail['hsnCode']??'N/A'; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $therapyDetail['total']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $therapyDetail['therapy_price']; ?></td>
       	 	<td style="text-align: center; border-right: 1px solid #000;"><?php echo $therapyTotal=$therapyDetail['therapy_price']*$therapyDetail['total']; ?></td>
       	 </tr>
       	 <?php 
		     $therapyTotalPrice += $therapyTotal;
		  } 
		 ?>
	   	 <tr style="border:1px solid #000;">
       	 	<td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; font-weight: bold;"> Total ₹ </td>
       	   <td style="border-right: 1px solid #000; padding-left:15px; font-weight: bold;"><strong> <?php echo $totalPrice=$invoiceTotalPrice + $therapyTotalPrice + $productTotalPrice; ?></strong></td>
       	 </tr> 
           <tr>
       	   <td colspan="2" style=" padding-left:15px;  border-right: 1px solid #000;"></td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; ">Discount</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;"><?php echo $totalDiscount=$billArry['serviceDiscount']+$billArry['productDiscount']; ?></td>
       	 </tr> 
       	 <tr>
       	    <td colspan="2"  style=" padding-left:15px; border-right: 1px solid #000;"> Bank Name : <?php echo $billArry['branchDetail']['bank_name']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; ">SGST@ 0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	  <tr>
       	  <td colspan="2" style=" padding-left:15px;  border-right: 1px solid #000;"> A/C No. : <?php echo $billArry['branchDetail']['acc_no']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">CGST@ 0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	 <tr>
       	   <td colspan="2" style=" padding-left:15px;  border-right: 1px solid #000;"> Ifsc Code : <?php echo $billArry['branchDetail']['ifsc_code']; ?>  </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; ">IGST@ 0.00</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px;">0.00</td>
       	 </tr>

       	 <tr>
       	   <td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"> Branch Name: <?php echo $billArry['branchDetail']['district']; ?> </td>
       	   <td colspan="2" style="border-right: 1px solid #000; padding-left:15px; border-bottom: 1px solid #000; font-weight: bold;">Total Amount ₹</td>
       	   <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding-left:15px; font-weight: bold;"><?php 
					 echo $totalPayable=$totalPrice-$totalDiscount;   ?>
                   
               </td>
       	 </tr>

      </table>


      <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">		
    	    	   THIS IS COMPUTER GENERATED SUMMARY HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:11px; line-height: 20px; padding:10px 0 0 15px; text-align: end;">
                  <p>FOR JEENA SIKHO LIFE CARE LTD.</p>
                 <br>
                 <br>
				 <p>Auth/Sign</p>
                </td>
            </tr>
        </table>
		 <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="75%" style="font-size:11px; padding:10px 15px; line-height:18px; border-right: 1px solid #cccccc9c;">		
    	    	   1. Herbal oils are used according to the body constitute of individual.<br>
                   <!--p></p> 2. Duration the treatment is <?php echo $billArry['total_inovice']; ?> days.<br></p-->
                   2. we are not recycling the oil.<br>
                   <?php if($billArry['patient_panel']!='NORMAL'){ ?>
                   3. On Credit, to be paid by <?php echo ucfirst($billArry['patient_panel']); ?>
                   <?php } ?>
                </td>
            </tr>
        </table>

 </div><!-- container -->
   </body>
</html>
<!-- partial -->