<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Invoive Reciept</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
     .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
    .top-header h4 {
    width:170px;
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
                         <h4 style="letter-spacing:.4px;"> INVOICE SUMMARY</h4>
                         <table class="logo-table" style="border:none; " border="none">
                           <tr style="border:none">
                             <td style="border:none">
                                <img style="max-width: 150px; margin-left:20px; " src="public\uploads\logo11.png" alt="logo">
                              </td>
                              <td style="border:none; padding-left: 35px;">
                                <h2 style="margin-left:50px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($billArry['branchDetail']['firm_name']){ echo $billArry['branchDetail']['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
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
             <div class="col-md-6" width="25%" style="font-size:12px; line-height: 24px; float:right;">
                <p style="line-height:20px; font-size:11px; padding-top:2px;">Sex: <?php echo $billArry['patientDetail']['gender']; ?> 
				<p style="line-height:14px; font-size:11px; padding-top:-10px;">Age: <?php echo $billArry['patientDetail']['age']; ?>
                <p style=" font-size:11px; line-height:16px; padding-top:-10px;">UHID : <?php echo $billArry['patientDetail']['uhid']; ?></strong><br>
                
                <?php if($billArry['type'] == 'day_care') {
                   $textLabel = 'OPD';
                }else {
                   $textLabel = 'IPD';

                }
                
                ?>
                  <?php echo $textLabel; ?> No : <?php echo $billArry['patient_id']; ?> <br>
                  Card No.: <?php echo $billArry['patientDetail']['benificiary_id'] ? $billArry['patientDetail']['benificiary_id'] : 'N\A'; ?>  <br>
                  State Name : <?php echo $billArry['branchDetail']['state']; ?><br> Code : <?php echo $billArry['branchDetail']['state_code']; ?><br>
              </p>
             </div>
         </div>
       </div>

     <table width="100%">
         <tr style="background: #c2fafc;">
             <th width="25%" class="column-header">Date</th>
                <th width="25%" class="column-header">Invoice No.</th>
                <th width="25%" class="column-header">Party Name</th>
                <th width="30%" class="column-header">Bill Amount</th>
        </tr>
        <?php  
              $therapyTotalPrice=0; 
              $productTotalPrice=0; 
			  $totalDays=0;
              foreach($billArry['invoiceDetail'] as $key=>$invoiceDetail){?>
         <tr>
            <td style="text-align: center; border-right: 1px solid #000;"><?php echo date("d-m-Y", strtotime($invoiceDetail['created'])) ; ?> </td>
            <td style="text-align: center; border-right: 1px solid #000;"><?php echo $invoiceDetail['serial_no']; ?></td>
            <td style="text-align: center; border-right: 1px solid #000;"><?php echo  $billArry['patientDetail']['patient']; ?></td>
            <td style="text-align: center; border-right: 1px solid #000;"><?php echo $invoiceDetail['amount_with_tax']; ?></td>
        </tr>
        <?php $invTotalPrice+= $invoiceDetail['amount_with_tax'];
                  $gstTotalPrice+= $invoiceDetail['gst_amount'];  
				   $totalDays+=1; 
              } 
             ?>
           <tr style="border:1px solid #000;">
           <td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000; font-size:11px;">Todal Days: <?php echo $totalDays; ?></td>
           <td  style="border-right: 1px solid #000; text-align: center; font-size:11px;">SGST@ 0.00</td>
           <td style="border-right: 1px solid #000; text-align: center; font-size:12px;">0.00</td>
         </tr>
		 <tr style="border:1px solid #000;">
            <td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
           <td  style="border-right: 1px solid #000; text-align: center; font-size:11px;">CGST@ 0.00</td>
           <td style="border-right: 1px solid #000; text-align: center; font-size:12px;">0.00</td>
         </tr>
		 <tr style="border:1px solid #000;">
            <td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
           <td  style="border-right: 1px solid #000; text-align: center; font-size:11px;">IGST@ 0.00</td>
           <td style="border-right: 1px solid #000; text-align: center; font-size:12px;">0.00</td>
         </tr>
			
          <tr style="border:1px solid #000;">
            <td colspan="2"  style=" padding-left:15px;  border-right: 1px solid #000;"></td>
           <td  style="border-right: 1px solid #000; text-align: center; font-weight: bold;"> Total Amount ₹ </td>
           <td style="border-right: 1px solid #000; text-align: center; font-weight: bold;"><strong> <?php echo $invTotalPrice; ?></strong></td>
         </tr>

    </table>
		
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">   
                  <strong>Amount (in words)</strong> : <?=$TotalAmountInWord?> Only<br>
                   THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:11px; line-height: 20px;  padding:20px 15px; text-align: end;">
                  <p>FOR JEENA SIKHO LIFE CARE LTD.</p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>
    </div><!-- container -->
	</body>
</html>
<!-- partial -->