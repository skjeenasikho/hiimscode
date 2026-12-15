<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Payment Reciept</title>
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
<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/custom.css"> 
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
	<div class="container" style=" padding:14px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;">
         <div class="top-header" style=" border:1px solid #000; padding:10px 30px 0px 0px; text-align:center; ">
             <div class="container" >
                 <div class="row" width="100%">
                    <div class="col-md-2" width="20%" style="float:left;">
                         <img src="<?php echo base_url('public/uploads/shuddhi_logo.png'); ?>" alt="Hiims" style="margin:20px 0 0 15px;">
                    </div>
                    <div class="col-md-8" width="60%" style="float: left;">
                         <h4 style="letter-spacing:.4px;"> PAYMENT RECEIPT</h4>
                         <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($branchDetail['firm_name']){ echo $branchDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
                         <p style="width:90%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                             <?php echo $branchDetail['address']; ?>, <br><?php echo $branchDetail['area']; ?>,<?php echo $branchDetail['tehsil']; ?><br> 
                             <?php echo $branchDetail['district']; ?>, <?php echo $branchDetail['state']; ?> <?php echo $branchDetail['pin_code']; ?>
                         </p>
                    </div>
                    <div class="col-md-2" width="20%" style="float: left;">
                        <img src="<?php echo base_url('public/uploads/nabh.jpg'); ?>" alt="NABH" style="width:150px;">
                    </div>
                 </div>
             </div>
       </div>
    
        <div class="detail" width="100%" style="border-left:1px solid #000; border-right:1px solid #000;">
         <div class="row">
             <div class="col-md-6" width="50%" style=" padding:0px 15px; line-height:16px; float:left;">
                <p style="padding:-8px 0px 2px 0px; font-size:13px;" >Receipt No: <strong>JS<?php echo $PatientPayment['id'];  ?></strong></p> 
                 
                <p style="padding:-8px 0px 2px 0px; font-size:13px;" > Date: <strong><?php echo date("d-m-Y", strtotime($PatientPayment['created_at']));  ?></strong></p>
                <p style="line-height:20px; font-size:13px; font-weight:bold;"> Patient Name:  <?php echo $patientDetails['patient']; ?><br>
                 Address: <?php echo $patientDetails['address']; ?><br>
              City: <?php echo $patientDetails['city']; ?>  State: <?php echo $patientDetails['state']; ?></p>
             </div>
             <div class="col-md-6" width="5%" style=" padding:0px 15px; line-height:16px; float:left;">
                
             </div>
             <div class="col-md-6" width="30%" style="font-size:12px; line-height: 24px; float:right;">
                <p style="padding:-8px 0px 2px 0px; font-size:13px;" > Patient UHID : <strong><?php echo $patientDetails['uhid']; ?></strong></p> </div>
         </div>
       </div>

        <table width="100%">
         <tr style="background: #c2fafc;">
             <th width="80%" class="column-header" style="text-align: left; padding-left:15px;">Item Name</th>
             <th width="20%" class="column-header">Amount</th>
         </tr>
         <tr style="border:1px solid #000;">
             <td style="font-size: 12.8px; border-right:1px solid #000; padding: 7px 15px; text-align: left; letter-spacing: .3px;"><?php echo $PatientPayment['title']; ?></td>
             <td style="font-size: 12.8px; padding: 5px 10px; text-align: center;"> ₹ <?php echo $PatientPayment['Price']; ?></td>
           </tr>
            <tr>
                  <td style="font-size:16.2px; border-left: none; border-right:1px solid #000; text-align: right; padding:10px;"><strong>Total Amount: </strong></td>
                  <td style="text-align: center;"> ₹ <?php echo $PatientPayment['Price']; ?></td>    
                </tr>
       
    </table>
     <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="55%" style="font-size:12px; padding:20px 15px; line-height:24px; border-right: 1px solid #cccccc9c;">        
                   THIS IS COMPUTER GENERATED INVOICE HENCE REQUIRES NO SIGNATURE.
                </td>
                <td width="45%" style="font-size:11px; line-height: 20px;  padding:20px 15px; text-align: end;">
                  <p><strong>FOR <?php echo $branchDetail['firm_name_bill_footer']; ?></strong></p>
                 <br>
                 <br>
                 <br>
                </td>
            </tr>
        </table>	
    </div>
</body>
</html>
	
	
	
	
 