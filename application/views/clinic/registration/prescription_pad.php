<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient CGHS</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        p{
            color:#35353a!important;
            font-size:20px;
            line-height:35px;
            font-weight:400;
        }
        ul li{
            color:#35353a!important;
            font-size:20px;
            line-height:40px;
        }
        h5{
            font-weight:600;
        }
        .company-name {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;                          /* ExtraBold, same as the image */
            color: #D87628;                            /* same orange as the image */
            text-transform: uppercase;                 /* write it normally, it shows in capitals */
            line-height: 1.1;
            letter-spacing: 0.5px;
            margin: 0;
            text-align: center;
        }
        @media print {
          @page { margin: 0; }
          body { margin: 1.6cm; }
        }
     </style>
  </head>
  <body>
       <div class="main-content" >
         <div class="row">
             <div class="col-md-3" style="max-width:200px;">
                <img style="vertical-align: middle;" src="<?php echo base_url('public/uploads/logo11.png'); ?>" alt="logo"> 
             </div>
             <div class="col-md-9" style="max-width:750px; float:right;">
               <h2 class="company-name">
                 <?php if($branchArr['firm_name']){ echo $branchArr['firm_name']; }else{ echo "JEENA SIKHO LIFECARE LTD"; } ?>
                 </h2>
               <!-- <img src="<?php //echo base_url('public/uploads/jeenasikho_lifecare.jpeg'); ?>" >   -->
               <p style="text-align:center; font-size: 20px; color:#434343; font-family: myFirstFont;"><?php echo $branchArr['address']; ?>, 
               <?php echo $branchArr['district']; ?>, <?php echo $branchArr['state']; ?>-<?php echo $branchArr['pin_code']; ?><br>PH.<?php echo $branchArr['phone_number']; ?>
             </div>
        </div>
     
    <div class="outerDiv" style=" border-top:2px solid #bbb;">
            <div class="leftDiv" style="width: 23%; float: left;  padding-right:15px; padding-top:30px;">
                 <div id="nav">
                    <h5 style="color:#292929;  padding-left:-10px; font-weight:bold;">ORTHOCARE</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Joint pain</li>
                       <li>Cervical Pain</li>
                       <li>Low Back Ache</li>
                    </ul>

                    <h5 style="color:#292929;  padding-top:20px; padding-left:-10px; font-weight:bold;">PACHKARMA</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Detoxification </li>
                       <li>Rejuvenation </li>
                       <li>Shirodhara,Shiro Basti, Shiro Pichu </li>
                       <li>Kati Basti, Prishta Basti Janu Basti </li>
                       <li>Akshi Tarpana </li>
                       <li>Nasya </li>
                       <li>Basti  </li>
                       <li>Abhyanga  </li>
                       <li>Swedanam  </li>
                    </ul>

                    <h5 style="color:#292929;  padding-top:20px; padding-left:-10px; font-weight:bold;">GASTOCARE </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747;">
                       <li>Acidity</li>
                       <li>Constipation </li>
                       <li>Liver Treatment</li>
                    </ul>

                    <h5 style="color:#292929;  padding-top:20px; padding-left:-10px; font-weight:bold;">FACILITY </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; ">
                    <li>Steamer</li>
                    <li>Panchkarmaoom</li>
                    <li>Ayurvedic Treatment</li>
                    </ul>
                 </div>
            </div>
.
              <div class="rightDiv" style="width:47%; float: left; padding-left:25px; border-left:2px solid #bbb; padding-top:30px;">
                  <p style="color:#343434; word-spacing: 1px; line-height:20px;">Name:&nbsp;<b><?php echo $appPatientArr['patient']; ?></b></p>
                  <p style="color:#343434;  word-spacing: 1px; line-height:20px;">W/o,D/o,S/o:&nbsp;<b><?php echo $appPatientArr['parent_name']; ?></b></p>
                  <p style="color:#343434;  word-spacing: 1px; line-height:20px; ">Chief Complaint</p>
                  <p style="color:#343434;  word-spacing: 1px; line-height:20px;">History</p>
                  <p style="color:#343434;  word-spacing: 1px; line-height:20px;">Menstrual History</p>
                  <?php  $this->CI->load->model('Diagnosis_model');
                   $d = $this->CI->Diagnosis_model->get_diagnosis($appointment['diagnosis']);
                       // print_r($d);
                     ?>
                  <p style="color:#343434;  word-spacing: 1px; line-height:20px; padding-bottom:10px; padding-top: 10px;">Diagnosis:&nbsp;<b><?php echo $d['name']; ?></b></p>
                   <p style="color:#343434;  word-spacing: 1px; ">
                    अष्टविध परिक्षा<br>
                    स्पर्श <br> 
                    शब्द<br>
                    Face (आकृति)<br>
                    Eye (दृष्टि)<br>
                    Jiwha (जिह्वा)<br>
                    Urine (मूत्र)<br>
                    Stool (मल)<br>
                  Nadi (वात, पित, कफ)<br>
                 (Dash Vidha)</p>
                 <p style="color:#343434; padding-top:8px; word-spacing: 1px;">
                 1. Prakruti<br>
                 2. Vikruti<br>
                 3. Sara<br>
                 4. Samhana<br>
                 5. Pramana<br>
                 6. Satmya<br>
                 7. Satva<br>
                 8. Aahar Shakti<br>
                 9. Vaya<br>
                 10. Vyayam Shakti
                </p>
                <p style="color:#343434; padding-top:8px; word-spacing: 1px;">
                 Vitals:<br>
                B.P.: <b><?php echo $appPatientArr['bp']; ?></b><br>
                Sugar Level: <b><?php echo $appPatientArr['sl']; ?></b><br>
                 Weight: <b><?php echo $appPatientArr['weight']; ?></b><br> 
                 Height: <b><?php echo $appPatientArr['height']; ?></b><br>
                 RBS.:
                 </p>
              </div>
              <div class="middleDiv" style=" width:30%; float: right; padding-left:15px;">
                 <h4 style="color:#024317; font-weight:bold;">
                     <?php echo $DoctorArr['name']; ?></</h4>
                 <?php   $doctorinfo=unserialize($DoctorArr['education']);
                   foreach($doctorinfo as $drinfo){ 
                //   print_r($drinfo);
                   ?>
                 <p style="line-height:20px;"><?php echo $drinfo['value1']; ?>, <?php echo $drinfo['value2']; ?>, <?php echo $drinfo['value3']; ?></p><?php } ?>
                 <?php 
                 if($DoctorArr['registeration']){
                  $registeration=unserialize($DoctorArr['registeration']);      
                 ?>
                 <p style="color:#024317!important; margin-top:-10px; font-weight:bold;">Reg No. <?php echo $registeration[0]['value1']; ?></p>
                 <?php } ?>
                 <p style="color:#343434; margin-top:10px; word-spacing: 1px; ">UHID No.:&nbsp;<b><?php echo $appPatientArr['uhid']; ?></b></p>             
			     <p style="color:#343434; margin-top:-20px; word-spacing: 1px;">OPD No.:&nbsp;<b><?php echo $appPatientArr['opdId']; ?></b></p>
                 <p style="color:#343434; margin-top:-20px; word-spacing: 1px;">Age:&nbsp;<b><?php echo $appPatientArr['age']; ?></b></p>
                 <p style="color:#343434; margin-top:-20px; word-spacing: 1px;">Gender:&nbsp;<b><?php echo $appPatientArr['gender']; ?></b></p>
                 <p style="color:#343434; margin-top:-20px; word-spacing: 1px;">Date:&nbsp;<b><?php echo date("d-m-Y H:i:s", strtotime($appointment['created_at'])); ?></b></p>
             </div>
            
    </div>
       <h5 style="clear:both; float:right;">NEXT CONSULTATION DATE: ...............................................................</h5>
    </div>
     </body>