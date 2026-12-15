<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient Photo Report</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
	   <style>
	     @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
     .top-header{
      font-family: 'Open Sans', sans-serif;
      font-family: 'Poppins', sans-serif;
     }
    .top-header h4 {
    width:130px;
    font-size: 16px;
    text-align:center;
    border-bottom:2px solid #000;
    margin: 0px auto;
    }
    table, th {
      border: 1px solid #000;
      border-collapse: collapse;
    }
    th{
        font-size:14px;
         font-weight:bold;
          padding:5px;
    }
    td{
        padding:5px 0px;
        border-right:1px solid #000;
        text-align: center;
        font-size:13px;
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
            <?php
       // print_r($branchDetail); echo "<br>"; die;
            ?>
      <div class="container">
     <div class="top-header" style=" border:1px solid #000; padding:0; text-align:center; ">
             <div class="container">
                 <div class="row">
                    <div class="col-md-12">
                          <table class="logo-table" style="border:none;" border="none">
                       <tr style="border:none">
                         <td style="border:none">
                            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\shuddhi_logo.png" alt="logo">
                          </td>
                         <td style="border:none">
                            <h2 style="line-height: 10px; color:#120573; font-family: 'Open Sans', sans-serif; margin-bottom:-10px;"> <?php if($branchDetail['firm_name']){ echo $branchDetail['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?> </h2>
                        
                          </td>
                          <?php
                          if(!empty($branchDetail['branch_logo'])) { ?>
                             <td style="border:none">
                               <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php echo $branchDetail['branch_logo']; ?>" alt="logo">
                             </td>
                         <?php
                          } ?>
                       </tr>
                      </table>
                          <p style="margin-top: -20px; width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                              <?php echo $branchDetail['address'].', '.$branchDetail['area']; ?><br>
                           Tehsil-<?php echo $branchDetail['tehsil']; ?> &nbsp; Distt-<?php echo $branchDetail['district']; ?></span>
                         </p>
                    </div>
                 </div>
             </div>
       </div>
        
        <div class="row" style=" border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
         <p style="text-align: center; margin: 0px auto;"><span style="font-size:12px; font-weight:600; color:#120573; ">GSTIN/UIN : <strong><?php echo $branchDetail['gst_number']; ?></strong></span></p>
       </div>
   </div>

        <table width="100%" >
            <tr>  
                <th width="10%">Sr. No.</th>
                <th width="90%">Photo</th>
             </tr>

                <?php  
			 $sr=1;
			 foreach($patientPhoto as $photo){ 
			  ?>
			  <tr style="border:1px solid #000;">
			  <td style="text-align: center; border-right: 1px solid #000; vertical-align: text-top; padding-top:10px;"><?php echo $sr; ?></td>
			   <td style="text-align: center; border-right: 1px solid #000;">
			     <strong>UHID:</strong> <?php echo $photo['uhid']; ?>&nbsp; &nbsp; &nbsp; &nbsp;
			     <strong>DATE:</strong> <?php echo date("d-m-Y", strtotime($photo['created_at'])); ?> <br><br>
			       <?php if($sr==1){ ?>
			           <?php if($photo['is_aws']=='yes'){ ?>
                	     <img style="width:65%; height:auto;" src="<?php  echo awsBucketUrl.'patient_photo/'.$photo['photo']; ?>">
                	   <?php }else{ ?>
                	     <img style="width:65%; height:auto;" src="public\patientPhoto\<?php echo $photo['photo']; ?>">
                       <?php } ?>
                  <?php }else{ ?>
                       <?php if($photo['is_aws']=='yes'){ ?>
                	    <img style="width:100%; height:auto;" src="<?php  echo awsBucketUrl.'patient_photo/'.$photo['photo']; ?>">
                	   <?php }else{ ?>
                	    <img style="width:100%; height:auto;" src="public\patientPhoto\<?php echo $photo['photo']; ?>">
                       <?php } ?>
			      <?php } ?>
			  </td>
			  </tr>
			 <?php  $sr++; 
			 }
			  ?>
			</table>

<!-- partial -->
