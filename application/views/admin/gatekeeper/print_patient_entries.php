<link rel="stylesheet" href="<?php echo base_url(); ?>public/css/custom.css"> 
<!--*************************************************
*********mpdf header footer page no******************
****************************************************-->
<htmlpageheader name="firstpage" class="hide">
</htmlpageheader>

<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span  class="padding_5"> &nbsp; &nbsp; &nbsp;
     &nbsp; &nbsp; &nbsp; </span>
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
	 <style>
    table tr td{
      border: 1px solid #c9c7c7;
    }
    <?php 
        $n = explode(' ',$alldetails['created_at']);
        $date = $n[0];
        $time = $n[1];
        $newDate = date("d-m-Y", strtotime($date));

        $photoUrl = ($alldetails['is_photo_aws'] == 'yes') 
				? awsBucketUrl . 'gate/' . $alldetails['profile_pic'] 
				: FCPATH . 'public/entry/' . $alldetails['profile_pic'];
    ?>
     </style>
    <div class="container" style=" padding:4px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;">
    
        <table width="100%" style="border: 1px solid #c9c7c7">
          <tr>
            <td width="20%" style=" border:none;"><img src="<?php echo FCPATH.('public/uploads/shuddhi_img.png'); ?>" alt="Hiims" style="width:160px;"></td>
            <td width="80%" style="text-align:center;float:right; border:none;">
                <p style="font-size:22px;font-weight: 700;letter-spacing: 1px; margin:5px 0px;float:right;" ><img src="<?php echo $photoUrl; ?>" width="80px"></p>
            </td>
          </tr>
          <tr style="">
              <td width="80%" style=" padding: 5px;  border-left: none;"><strong>Gate OPD Token Number</strong> <br></td>
			 <td width="20%" style=" padding: 5px;  border-left: none;"><strong><?php echo $alldetails['opd_token']; ?></strong><br></td>
          </tr>
          <tr style="">
           
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Name</strong> <br></td>
			 <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['name']; ?> <br></td>
			 
          </tr>
          <tr style="">
           
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Age</strong><br></td>
			        <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['age']; ?><br></td>
			 
          </tr>
          <tr style="">
           
           <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Visitor Type</strong><br></td>
            <td width="50%" style=" padding: 5px;  border-left: none;"><?php
// define your human-readable labels once
$typeLabels = [
    'patient'        => '(IPD/Day care) Patient',
    'opd_patient'    => 'OPD Patient',
    'temporary_staff'=> 'Temporary Staff',
];

// look up the label, or fall back to the raw type
$typeKey = $alldetails['type'];
echo isset($typeLabels[$typeKey])
     ? $typeLabels[$typeKey]
     : htmlspecialchars($typeKey, ENT_QUOTES, 'UTF-8');
?><br></td>
     
        </tr>
        
        <tr style="">
          <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Date</strong><br></td>
          <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $newDate ?> <?php echo $time; ?><br></td>
        </tr>
       
       <tr>
              <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Contact</strong> <br></td>
			    <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['contact_no']; ?><br></td>
          </tr>
           <tr>
              <td width="50%" style=" padding: 5px; border-left: none;"><strong>State</strong></td>
              <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['patient_state']; ?><br></td>
          </tr>
            <tr>
              <td width="50%" style=" padding: 5px; border-left: none;"><strong>Addtess</strong></td>
              <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['patient_address']; ?><br></td>
          </tr>
          <tr>
              <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Gate Pass Number</strong> <br></td>
			 <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['token']; ?><br></td>
          </tr>
          <tr>
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Purpose</strong> <br></td>
			 <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['purpose']; ?> <br></td>
          </tr>
          <tr>
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Gate Keeper</strong> <br></td>
			 <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['gatekeeper_name']; ?> <br></td>
          </tr>
          <tr>
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Attendent Name's</strong> <br></td>
			   <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['attendent_name']; ?> <br></td>
          </tr>
          <tr>
             <td width="50%" style=" padding: 5px;  border-left: none;"><strong>Vehicle Number</strong> <br></td>
			   <td width="50%" style=" padding: 5px;  border-left: none;"><?php echo $alldetails['vehicle_number']; ?> <br></td>
          </tr>
        </table>
	  
		
		
    </div>