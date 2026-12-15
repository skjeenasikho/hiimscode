<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Progress Notes</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.0/css/font-awesome.min.css" integrity="sha512-FEQLazq9ecqLN5T6wWq26hCZf7kPqUbFC9vsHNbXMJtSZZWAcbJspT+/NEAQkBfFReZ8r9QlA9JHaAuo28MTJA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <style>
    table,th, td {
       border: 1px solid black;
       border-collapse: collapse;
        }
        strong{
            font-weight: 600;
        }
        p{
            color:#35353a!important;
            font-size:12px;
        }
        .square {
  height: 40px;
  width: 40px;
  border:1px solid #000;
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
 <style>
        .custom-table {
            border-collapse: collapse; /* Collapse borders into a single border */
            width: 100%; /* Optional: Adjust table width as needed */
        }
        .custom-table th, .custom-table td {
            border: 1px solid #000; /* Add border to th and td elements */
            padding: 8px; /* Optional: Add padding to th and td elements */
            text-align: left; /* Optional: Align text within th and td elements */
        }
        .custom-table th {
            background-color: #f2f2f2; /* Optional: Add background color to th elements */
        }
    </style>
<!--Data display of patient--> 
<div class="container" style="padding:14px 0px; max-width: 800px; margin:0 auto; font-family: system-ui;"> 
<?php
        $branchId=$this->session->userdata('login_branch');

            ?> 
            
            <div class="top_header" style="padding:-20px; margin:0px;">
    <div class="row" style="padding-top:-50px;">
      <table class="logo-table" style="border:none;" border="none">
       <tr style="border:none">
         <td style="border:none">
            <img style="max-width: 150px; margin-left:20px; " src="public\uploads\logo11.png" alt="logo">
          </td>
         <td style="border:none">
            <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          </td>
          <?php
          
          if(!empty($patient_detail['branch_logo'])) { ?>
             <td style="border:none">
               <img style="max-width: 120px; height; 100px; margin-left:20px;" src="public\<?php echo $patient_detail['branch_logo']; ?>" alt="logo">
             </td>
         <?php
          } ?>
       </tr>
     </table><br>
         </div> 
         </div>
         
         
         
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patient_detail['address']; ?>, <?php echo $patient_detail['district']; ?>, <?php echo $patient_detail['state']; ?>-<?php echo $patient_detail['pin_code']; ?><br>PH.<?php echo $patient_detail['phone_number']; ?>
   
     <p style="font-size:14px;">Patient Name: <b><?php echo $patient_detail['patient']; ?></b>  &ensp; &nbsp;
       UHID: <b><?php echo $patient_detail['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       OPD No.: <b><?php echo $patient_detail['id']; ?></b>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
       <h2 style="text-align:center">Progress Notes</h2>
    </header>
    
         <?php
            if($all_notes){
                $CI =& get_instance();
                    $CI->load->model('Branch_model');
                     $CI->load->model('Patient_model');
                foreach($all_notes as $note){
                    $patientID = $note['patient_id'];
                    $id = $note['id'];
                    
                   
                   
                    $progressNoteprint = $this->Patient_model->getProgressNoteById($patientID,$id);
                    $branchDetail=$this->Branch_model->get_branch($progressNoteprint->branch_id);
                    $patientcghs=$this->Patient_model->get_cghs_patient_details($patientID);
                    $invoice_detail= $this->Patient_model->get_invoice_detail($id);
                
         ?>
         
    
       <table style="text-align:center; " width=100% >
           <tr>
               <td style="line-height:20px; color:#333; padding:5px;" width=20%>DATE </td>
               <td style="line-height:20px; color:#333; padding:5px;"  width=45%>BEFORE THERAPY</td>
               <td style="line-height:20px; color:#333; padding:5px;"  width=35%>AFTER THERAPY</td>
           </tr>
           <tr>
               <td style="height: auto; text-align: left;padding-left:10px;">
                   <span style="display:block;font-weight:bold;padding-top:50px;padding-bottom:50px;">
                      
                       <?php echo date("d-m-Y", strtotime($invoice_detail->created)); ?></span><br/><br/><br/>
                   <span style="display:block;padding-top:50px;padding-bottom:50px;margin-top:50px;margin-bottom:50px;">
                   BP- <?php echo $progressNoteprint->bp; ?><br>PULSE-<?php echo $progressNoteprint->pulse; ?><br>TEMP-<?php echo $progressNoteprint->temprature; ?><br>PAIN SCALE-<?php echo $progressNoteprint->pain_scale; ?>
                   </span>
                   </td>
               <td>
                   Case Seen By <?php echo $patientcghs['name']; ?><br/><br/><br/>
                   <?php echo nl2br($progressNoteprint->before_therapy_remark); ?>
               </td><td>
                   <br><br>
                   <?php 
                    
                     if($progressNoteprint->after_therapy_condition == 'Other'){

                        $options = [
                            'Vital_Normal' => 'Vital Normal',
                            'Gc_stable' => 'Gc Stable',
                            'No_Complication' => 'No Complication',
                            'No_Added_Complaint' => 'No Added Complaint',
                            'Other' => 'Other',
    
                        ];
                    }else{
                         $options = [
                            'Vital_Normal' => 'Vital Normal',
                            'Gc_stable' => 'Gc Stable',
                            'No_Complication' => 'No Complication',
                        ];
                    }
                    
                    foreach($options as $key=>$option){
                        if($progressNoteprint->after_therapy_condition == $key){
                            ?>
                                <span style="display:block;font-weight:bold"><?php echo $option; ?></span><br/>
                            <?php
                        }else{
                           echo $option.'<br>'; 
                        }
                    }
                    
                    if($progressNoteprint->after_therapy_condition == 'Other'){
                        
                        ?>
                          <span style="display:block;font-weight:bold"><?php echo $progressNoteprint->after_therapy_condition_other; ?></span><br/>

                        <?php
                    }
                   ?>
                   
                   
                   
                   <!--Advice -->
                   
                   <br/><br/><br/>
                   <?php echo $progressNoteprint->advice; ?>
                   
                 
               </td>
                 <br/><br/>
               </tr>
               
            
    
         
    </table>
    
       <?php } } ?>
    
  

</body>
</html>
