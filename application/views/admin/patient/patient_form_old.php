<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient form</title>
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

  </head>
  <body>
   
                <!--*************************************************
                      *********cghs page no 1******************
                ****************************************************-->
<div class="main-content" >
     <div class="row" style="padding-top:-50px;">
    <img style="max-width: 150px; margin-left:20px;  " src="public\uploads\logo11.png" alt="logo">
     <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare.jpeg" >
     </div>
   
     <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;"><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     <hr style="margin-top:-10px; height:2px; color:#39594c;"></p>
    <div class="outerDiv" style=" font-size:14px; padding-top:20px; padding-bottom:10px;">
            <div class="leftDiv" style="width: 23%; float: left; border-right:1px solid #b1b1b1; padding-right:15px; padding-top:-15px;">
                 <div id="nav">
                    <h5 style="color:#292929; padding-bottom:-10px; padding-left:-10px;">ORTHOCARE</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; font-size:12px; line-height:20px;">
                       <li>Joint pain</li>
                       <li>Cervical Pain</li>
                       <li>Back Pain</li>
                       <li>RA,OA</li>
                       <li>Ankylosing Spondylitis</li>
                    </ul>

                    <h5 style="color:#292929; padding-bottom:-10px; padding-top:15px; padding-left:-10px;">PANCHKARMA</h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; font-size:12px; line-height:20px;">
                       <li>Detoxification </li>
                       <li>Rejuvenation </li>
                       <li>Shirodhara,Shiro Basti, Shiro Pichu </li>
                       <li>Kati Basti, Prishta Basti Janu Basti </li>
                       <li>Akshi Tarpana </li>
                       <li>Nasya </li>
                       <li>Basti  </li>
                       <li>Abhyanga  </li>
                       <li>Swedanam  </li>
                       <li>Virechan  </li>
                       <li>Vaman</li>
                    </ul>

                    <h5 style="color:#292929; padding-bottom:-10px; padding-top:15px; padding-left:-10px;">GASTOCARE </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; font-size:12px; line-height:20px;">
                       <li>Acidity</li>
                       <li>Constipation </li>
                       <li>Liver Treatment</li>
                       <li>Gastritis .I.B.S,</li>
                       <li>Ulcers</li>
                    </ul>

                    <h5 style="color:#292929; padding-bottom:-10px; padding-top:15px; padding-left:-10px;">FACILITY </h5>
                    <ul style="margin-left: 0; margin-right: 0; padding-left:0px; color:#474747; font-size:12px; line-height:20px;">
                    <li>In Patient Department(I.P.D) </li>
                    <li>Day Care Facility</li>
                    <li>Out Patient Department(O.P.D)</li>
                    </ul>
                 </div> 
            </div>
            
              <div class="rightDiv" style=" width: 35%; float: left; padding-left:15px">
                  <p class="dark" style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;"><strong>Name:</strong>&nbsp;<b><?php echo $patientcghs['patient']; ?></b></p>              
                  <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:23px; font-size:13px;">W/o,D/o,S/o:&nbsp;<b><?php echo $patientcghs['parent_name']; ?></b></p>
                  <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:23px; font-size:13px;">Chief Complaint</p>
                  <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:23px; font-size:13px;">History</p>
                  <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:23px; font-size:12px;">Menstrual History</p>
                  <p style="color:#343434; padding-top:5px; word-spacing: 1px; line-height:23px; font-size:12px;">
                  Diagnosis:&nbsp;<b><?php echo $patientcghs['diagnosis']; ?></b><br>
                                         अष्टविध परिक्षास्पर्शशब्द<br>
                  Face (आकृति)<br>
                  Eye (ਵਏ)<br>
                 Jiwha (जिह्वा)<br>
                 Urine (HE)<br>
                 Stool (मल)<br>
                 Nadi (वात, पित, कफ)</p>
                 <h6>(Dash Vidha)</h6>
                 <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:12px;">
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
                <p style="color:#343434; padding-top:-0px; word-spacing: 1px; line-height:20px; font-size:12px;">
                 Vitals:<br>
                 B.P.:<br>
                 Weight:<br>
                 Height:
                 </p>
              </div>
              <div class="middleDiv" style=" width: 35%; float: right; padding-left:15px">
			   <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">Doctor:&nbsp;<b><?php echo $patientcghs['name']; ?></b></p>
			    <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">IPD No.:&nbsp;<b><?php echo $patientcghs['id']; ?></b></p>
                 <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">UHID No.:&nbsp;<b><?php echo $patientcghs['uhid']; ?></b></p>
                 <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;
                 Sex:&nbsp;<b><?php echo $patientcghs['gender']; ?></b></p>
                 <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">Date: ..............................</p>
                 <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">Time: ..............................</p>
                </p>
            </div>
    </div>
      <div>
        <h5>NEXT CONSULTATION DATE: .............................&ensp;&ensp;&ensp;&ensp; &ensp;&ensp;&ensp; 
       Doctor Signature & Stamp: ...............................</h5>
           <p style="text-align: center; background-color:#10513D; color:white; font: size:10px; padding:7px;"> www.shuddhi.com </p>
       </div>
        <div style="page-break-before: always;"></div> 
       
                <!--*************************************************
                      *********cghs page no 2******************
                ****************************************************-->
                       
   
   <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <div style="border-top: 1px solid #000;">
     </div>
     
    <div class="opd" style="padding:0px 0px 0px 0px; margin:0px;">
    <p style="font-size:15px;">UHID :<b><?php echo $patientcghs['uhid']; ?>&nbsp; &nbsp;</b>
    IPD: <b><?php echo $patientcghs['id']; ?></b>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    Room No:..........................  &nbsp;
    Date:.............................  &nbsp;
    </p>
    </div>
    <h4 style="width:55%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:24px; font-size:14px;">Patient Record & Panchkarma consent Form</h4>
    <p style="line-height:5px;">Patient's Name (रोगी का नाम): <b><?php echo $patientcghs['patient']; ?></b></p>
    <p style="line-height:5px;">Father's/Husband's Name (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b></p>
    <p style="line-height:5px;">Date (दिनांक)............................................. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Age (उम): <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex (लिंग): <b><?php echo $patientcghs['gender']; ?></b></p>
    <p style="line-height:5px;">Address(पता): <b><?php echo $patientcghs['patient_address']; ?></b>, <b><?php echo $patientcghs['patient_city']; ?></b>, <b><?php echo $patientcghs['patient_state']; ?></b> <b><?php echo $patientcghs['patient_pincode']; ?></b></p>
    <p style="line-height:5px;">Phone no.(फोन नं.): <b><?php echo $patientcghs['contact_number']; ?></b>
    <p style="line-height:5px;">Treatment Benefits (उपचार के लाभ) .................................................................................................................................................................</p>
    <p style="line-height:5px;">Risk (जोखिम) ....................................................................................................................................................................................................... </p>
    <p style="line-height:5px;">Alternative (विकल्प) ...........................................................................................................................................................................................</p>
   <div>    
    <p style="padding:-10px 0px;">हमें हमारी थैरेपी के बारे में पूर्णत: बता दिया गया है एवं थैरेपी के आने वाले उपद्रवों के बारे मे भी बता दिया गया है | जैसे :-</p>
    <div class="outerDiv" style="padding:5px 0px 5px 0px;" >
       <div class="leftDiv" style="text-align:right; width: 40%; float: left; padding:-5px 0px -10px 30px;">
           <div class="first-col" >
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">घुटनों में सूजन </p>
              </div>
              <div class="right" >
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px;" >पैरों में दर्द</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">पेट मे भारीपन</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">कमर में दर्द</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">दर्द में वृद्धि </p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">बुखार आना</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
       </div>
       <div class="rightDiv" style="text-align:right; width: 30%; float: left; padding:-5px 0px -10px 50px;">
          <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">झनझनाहट</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">अकड़न</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">सुन्नपन</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">उल्टी</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">दस्त</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">बी.पी कम होना</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
       </div>
    </div>
        <p style="padding:-8px 0px -5px 0px;">आदि के बारे में डाक्टर द्वारा अवगत करा दिया गया है|मैं स्वत: अपनी इच्छानुसार अपनी होनी वाली थैरेपी ..... के बारे मे पूर्णत: ज्ञात होने के पश्चात इन्हें कराने के लिए तैयार हूँ | इसकी पूर्णत: ज़िम्मेदारी मेरी स्वयं की होगी |</p>
        <div style="padding:0px 0px 0px 0px;" iv class="outerDiv" >
           <div class="leftDiv" style=" width: 47.5%; float: left; padding:-10px 0px;"> 
             <p style="padding:-3px 0px;">&#10147; थैरेपिस्ट का नाम .......................................................................</p>
             <p style="padding:-5px 0px;">&#10147; डाक्टर का नाम .........................................................................</p>
             <p style="padding:-5px 0px;">&#10147; प्रत्याक्षी ...................................................................................</p>
           </div>

            <div class="rightDiv" style="width: 47.5%; float: right; padding:-10px 0px;">
              <p style="padding:-3px 0px;">थैरेपिस्ट हस्ताक्षर .............................................................................</p>
              <p style="padding:-3px 0px;">रोगी के हस्ताक्षर ...............................................................................</p>
              <p style="padding:-3px 0px;">दिनांक ..............................................................................................</p>
           </div>
        </div> 
        <p style="padding:-10px 0px;">We are informed about thetherapy&also about the complication in which e.g......</p>
     <div class="outerDiv" style="padding:5px 0px 5px 0px;" >
       <div class="leftDiv" style="text-align:right; width: 40%; float: left; padding:0px 0px -10px 30px;">
           <div class="first-col" >
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Swelling in Joints </p>
              </div>
              <div class="right" >
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px;" >Pain in Legs</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Tenderness in abdomen</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Backache</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Increase pain </p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:left ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Fever</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 40%; float: right;" type="text">
              </div>
           </div>
       </div>
       <div class="rightDiv" style="text-align:right; width: 30%; float: left; padding:0px 0px -10px 50px;">
          <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Tingling sensation</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Tenderness</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Numbness</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Vomiting</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Loose motion</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
           <div class="first-col">
              <div class="left" style="text-align:right ; width: 50%; float: left;">
                <p style="padding:-12px 0px">Decrease B.P</p>
              </div>
              <div class="right">
                <input style="text-align:left ; width: 50%; float: right;" type="text">
              </div>
           </div>
       </div>
    </div>

     <p><img style=" width: 30%; margin-left:30%;" src="public\uploads\form10.png" ></p>

   <p style="padding:0px">&#10147; After Explaining about the complication & the benefits I will be responsible for everything and give full permission to the doctors &the therapists to perform.....</p>
    <div class="outerDiv">
        <div class="rightDiv" style="width: 65%; float: left;">
        <p style="line-height: 5px;">&#10147;  Therapist's Signature .............................................</p>
        <p style="line-height: 5px;">&#10147;  Patient's Signature .................................................</p>
        <p style="line-height: 5px;">&#10147;   Date ........................................................................ </p>
        </div>
          <div class="leftDiv"  style="width:35%; float: right;">
            <p style="line-height: 5px;">&#10147;   Witness ....................................................</p>
            <p style="line-height: 5px;">&#10147;   Doctor's Name .........................................</p> 
        </div>
         </div>
         <div style="page-break-before: always;"></div>



<!--*************************************************
                            *********cghs page no 3******************
                      ****************************************************-->

                      <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    <h3 style="width:35%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff;  line-height:20px; font-size:15px;">Prakurti Assesment Form</h3>

    <p style="padding-bottom:10px;">UHID: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Room No:.................... &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date:.................................</b></p>
   <p style="padding:-20px 0px -5px 0px;">Kindly add mental, behavioral, emotional and physical profile subtotals to attain the final total. The dash with the highest total is your mind body type.</p>
    <table style="width:100%; font-size:9px; color:#35353a!important;">
       <tr>
       <th></th>
       <th>VATA</th>
       <th>PITTA</th>
       <th>KAPHA</th>
       <tr>
       <td colspan="4" style="background-color: black; color:white; font-size:11px; font-weight:bold;">MENTAL PROFILE</td>
       </tr>
       <tr>
       <td> Mental activity <input type="text"  size="8"></td>
       <td> Quick mind restless</td>
       <td> <input type="text" size="8"> Sharp intellect aggressive</td>
       <td><input type="text"  size="8"> Claim stead stable</td>
       </tr>
       <tr>
       <td> Memory <input type="text"  size="8"></td>
       <td> Short-term best</td>
       <td><input type="text"  size="8"> Good general memory</td>
       <td><input type="text" size="8"> Long-term best</td>
       </tr>
       <tr>
       <td> Thoughts  <input type="text" size="8"> </td>
       <td> Constantly charging</td>
       <td><input type="text"  size="8"> Fairly steady</td>
       <td><input type="text" size="8"> Steady stable fixed</td>
       </tr>
       <tr>
       <td> Concentration </td>
       <td> Short-learn focus best</td>
       <td><input type="text" size="8"> Better than average mental concentration</td>
       <td><input type="text" size="8"> Good ability for long term focus</td>
       </tr>
       <tr>
       <td> Ability to learn  <input type="text" size="8"></td>
       <td> Quick grasp of learning</td>
       <td><input type="text" size="8"> Medium to moderate grasp </td>
       <td><input type="text" size="8"> Slow to learn</td>
       </tr>
       <tr>
       <td> Dreams  <input type="text" size="8"> </td>
       <td> Fearful flying running </td>
       <td><input type="text" size="8"> Angry, fiery,violent adventurous</td>
       <td><input type="text" size="8"> Includes water clouds jumping relationship, romance </td>
       </tr>
       <tr>
       <td> Sleep  <input type="text" size="8"> </td>
       <td> Interrupted light</td>
       <td><input type="text" size="8"> Sound, medium</td>
       <td><input type="text" size="8"> Sound ,heavy long</td>
       </tr>
       <tr>
       <td> Speech <input type="text" size="8"></td>
       <td> Fast sometimes missing</td>
       <td><input type="text" size="8"> Fast sharp clear cut</td>
       <td><input type="text" size="8"> Sound clear sweet </td>
       </tr> 
       <tr>
       <td> Voice  <input type="text" size="8"></td>
       <td> High pitch</td>
       <td><input type="text" size="8"> Medium pitch</td>
       <td><input type="text" size="8"> Low pitch</td>
       </tr>
       <tr>
       <td> Mental profile</td>
       <td></td>
       <td></td>
       <td></td>
       </tr>
       <tr>
       <td colspan="4" style="background-color: black; color:#000; ">MENTAL PROFILE</td>
       </tr>
       <tr>
       <td> Eating speed  <input type="text" size="8"> </td>
       <td> Quick </td>
       <td><input type="text" size="8"> Medium</td>
       <td><input type="text"  size="8"> Show </td>
       </tr>
       <tr>
       <td> Hunger level  <input type="text"  size="8"> </td>
       <td> Irregular</td>
       <td><input type="text" size="8"> Sharp need food when hungry </td>
       <td><input type="text" size="8"> Can easily miss meals</td>
       </tr>
       <tr>
       <td> Food and drink  <input type="text" size="8"></td>
       <td> Prefers warm</td>
       <td><input type="text" size="8"> Prefers cold</td>
       <td><input type="text" size="8"> Prefers dry and warm</td>
       </tr>
       <tr>
       <td> Achieving goal  <input type="text" size="8"></td>
       <td> Easily distracted</td>
       <td><input type="text" size="8"> Focused of driven</td>
       <td><input type="text" size="8"> Slow and steady</td>
       </tr>
       <tr>
       <td> Giving/donation  <input type="text" maxlength="2" size="8"></td>
       <td> Gives small amounts</td>
       <td><input type="text" size="8"> Gives nothing or large amount infrequently</td>
       <td><input type="text" size="8"> Gives regularly and generously</td>
       </tr>
       <tr>
       <td> Relationships  <input type="text" size="8"></td>
       <td> Many casual</td>
       <td><input type="text" size="8"> Intense</td>
       <td><input type="text" size="8"> Long and deep</td>
       </tr>
       <tr>
       <td> Sex drive  <input type="text" size="8"></td>
       <td> Variable or law</td>
       <td><input type="text" size="8"> Moderate</td>
       <td><input type="text" size="8"> Strong </td>
       </tr>
       <tr>
       <td> Works best  <input type="text" maxlength="2" size="8"></td>
       <td> White supervised</td>
       <td><input type="text" size="8"> Alone</td>
       <td><input type="text" size="8"> In groups</td>
       </tr>
       <tr>
       <td>Weather preference<input type="text" maxlength="2" size="8"></td>
       <td> Aversion to cold</td>
       <td><input type="text" size="8"> Aversion to heat</td>
       <td><input type="text" size="8"> Aversion to damps cool </td>
       </tr>
       <tr>
       <td> Reaction to stress  <input type="text" size="8"></td>
       <td> Excites quickly</td>
       <td><input type="text" size="8"> Medium</td>
       <td><input type="text" size="8"> Slow to get excited</td>
       </tr>
       <tr>
       <td> Finances  <input type="text" size="8"></td>
       <td> Doesn't save spends quickly</td>
       <td><input type="text" size="8"> (Save but big heat)</td>
       <td><input type="text" size="8"> Save regularly accumulates wealth</td>
       </tr> 
       <tr>
       <td> Friendship <input type="text" size="8"></td>
       <td> Tends towards short term friendship makes friends</td>
       <td><input type="text" size="8"> Tends to be a longer friends related to occupation</td>
       <td><input type="text" size="8"> Tends to form long lasting</td>
       </tr>
       <tr>
       <td style="background-color:#333; color:white; font-size:11px; font-weight: bold; padding-left:5px;"> Vata type</td>
       <td colspan="3" > Dry to rough skin insomnia, constipation ,fatigue, headaches, intolerance of cold underweight or losing weight
       anxiety,worry and restlessness , attention deficit with hyperactivity disorder.</td>
       </tr>
       <tr>
       <td style="background-color:#333; color:white; font-size:11px; font-weight: bold; padding-left:5px;">Pitta type</td>
       <td colspan="3">Rashes inflammatory, skin condition, stomach ache, diarrhea, controlling and manipulative behavior, visualproblems, excessive body heat, hostility irritability and excessive competitive drive.</td>
       </tr>
       <tr>
       <td style="background-color:#333; color:white; font-size:11px; font-weight: bold; padding-left:5px;">Kapha type</td>
       <td colspan="3">Oily skin shows digestion, digestion, sinus congestion, nasal allergies, asthma, and obesity. Skin growths, possessiveness, neediness, apathy, depression, difficulty, paying attention.</td>
       </tr>
    </table>
   
    <div class="outerDiv3" style=" text-align: center;">
        <h5 style="padding:-15px 0px;">INSTRUCTIONS FOR PANCHKARMA TREATMENTS </h5>
       <div class="left3Div" style=" width: 40%; padding:-10px 0px; float: left; text-align: left;">
          <p style="font-size:10px !important; line-height: 14px;"> 1. Warm and hot water for drinking.<br>
          2. Hot water for bathing.<br>
          3. Avoid day sleep.<br>
          4. Avoid awakening in night.<br>
          5. Pass natural urges (urine & stools) before Panchkarma treatments. <br>
          6. Don't suppress natural urges.<br>
          7. Don't do excessive workout exercise</p>
       </div>
       <div class="right3Div" style=" width: 55%; float: right; text-align: left;">
          <p style="font-size:10px !important; line-height: 14px;">8. Don't expose to clod air of hot sun.<br>
          9. Avoid stress and strain during treatment.<br>
          10. Don't travel on vehicles immediately after treatment. <br>   
          11. Immediately after traveling or exercise should be not taking and panchkarma treatment. <br>
          12. Avoid coitus during treatment period. <br>
          13. Take proper rest during and after treatment.<br> 
          14. During treatment patient should be kept on light and hot diet.</p>
        </div>
     </div>
     <p style="color:#222; font-weight:bold;">Doctor Signature & Date...</p>
     <div style="page-break-before: always;"></div>







 <!--*************************************************
                      *********cghs page no 4******************
                ****************************************************-->
                <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <div class="border" style="border-top:1px solid #000;">
     </div>
     <h2 style="text-align: center; padding:10px 0px;">Charges Concern Form</h2>
     <p> Name (नाम): <b><?php echo $patientcghs['patient']; ?></b>&ensp;&ensp; 

      DOA (भर्ती की तारीख): <b><?php echo date("d-m-Y", strtotime($patientcghs['created_at']));  ?></b></p>

    <p>Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp; 
    
     Sex (लिंग): <b> <?php echo $patientcghs['gender']; ?></b>&ensp;&ensp; 
    
    UHID : <b><?php echo $patientcghs['uhid']; ?></b>&ensp;&ensp; 
    
    OPD: ................................... &ensp;&ensp; 
    IPD: <b><?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </b></p> 

    <p>W/O, S/O, D/O (f): <b><?php echo $patientcghs['parent_name']; ?></b>&ensp;&ensp;&ensp;&ensp;

    Days Of Panchkarma: ....................................</p>
   <p> Consultant Name (चिकित्सक नाम) : <b><?php echo $patientcghs['name']; ?></b></p>
    <p>Provisional Diagnosis (रोग निश्चय): ..............................................................................................................................................................</p>
    <p>Final Diagnosis( रोग विनिश्चय) :  <b><?php echo $patientcghs['diagnosis']; ?></b></p>
    <p>Procedure Details( प्रक्रिया विवरण) :  <b><?php echo $patientcghs['diagnosis']; ?></b></p>
    <p> 1. IPD Charges (आई पी डी प्रभार) .......................................................................................................................................................................</p>
    <p> 2. Doctor Consultation Charges (डॉक्टर परामर्श शुल्क) ...................................................................................................................................</p>
     <p> 3. Nursing Charges (नर्सिंग शुल्क ) ..................................................................................................................................................................</p>
    <p> 4.Package Charges Procedure wise:</p>
      <?php 
       $totalAmount=0;
       foreach($counttherapy as $therapy){  ?>
         <div class="outerDiv" style=" line-height: 2; ">
         <div class="leftdiv" style="width: 30%; float: left; font-size: 12px; padding-left:20px; font-weight:bold; color:#333;">
         • <?php echo  $therapy['therapy_name']; ?>
       </div>
       <div class=" middlediv" style="width: 20%; float: left; font-size: 12px; padding-left:10px; font-weight:bold; color:#333;">
     
       </div>
       <div class="rightdiv" style="width:  30%; float: left; font-size: 12px; padding-left:20px; font-weight:bold; color:#333;">
      
      </div>
      
    <div style="ctear:both;"></div>
    </div> 
    <?php 
    } ?> 
<br>

    <p>5. Doctor Fees (चिकित्सक शुल्क): <b><?php echo $patientcghs['doctor_fee']; ?></b></p>
    <p>6. Medicine (approx) costing:.....................................................................</p>
    <p> 7. Consumable (approx) charges:...................................................................</p>
    <p>8. Accessory (approx) charges:..............................................................</p>
    <p>9. Diet Charges (आहार शुल्क):..............................................................</p>
    <h3 style="padding-top:20px;">Total Estimated Package Rs. 
    <input  type="text" size="30" value=""> </h3>
.....................................................................................................................................................
   <div class="outerDiv">
       <div class="leftDiv" style=" width: 60%; float: left;">
           <h4>Patient Signature</h4>
           </div>
       <div class="rightDiv" style="width: 35%; float: right;"> 
           <h4>Receptionist Signature</h4>
       </div>
    </div>
    <div style="page-break-before: always;"></div>
     
     <!--*************************************************
                             *********cghs page no 5******************
                       ****************************************************-->
                       <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>

     <h2 style="text-align: center;"><u>VITAL CHART</u></h2>

     <div class="opd" style="padding:0px 0px -20px 0px; margin:0px;">
    <p style="font-size:14px;">Patient Name: <b><?php echo $patientcghs['patient']; ?></b>  &ensp;
    Room No:.....................  &nbsp; 
    IPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    UHID :<b><?php echo $patientcghs['uhid']; ?>  &nbsp;</b>
     </p>
    </div>

    
    <table style="margin-top:20px;" >
       <tr >
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;" >DATE</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">WEIGHT</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">TEMPERATURE</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">BLOOD PRESSURE</th> 
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">PULSE</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">RESPIRATION</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">RATE</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">PAIN</th>
       <th style="font-size: 12px; line-height:20px; color:#333; padding:5px;">Sign of Nursing Staff</th></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
       <tr><td style="height: 40px;"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    </table>
    <div style="page-break-before: always;"></div>
     <!--*************************************************
                        *********cghs page no 6******************
                  ****************************************************-->
   <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     
       <p>UHID: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Room No: ........................................................ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; IPD No.: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
       <h2 style="text-align:center">Progress Notes</h2>
    </header>
    <table style="text-align:center; " width=100%  >
       <tr>
       <td style="font-size: 12px; line-height:20px; color:#333; padding:5px;">DATA & TIME</td>
       <td style="font-size: 12px; line-height:20px; color:#333; padding:5px;">COMPLAINT/PROGRESS</td>
       <td style="font-size: 12px; line-height:20px; color:#333; padding:5px;">PAIN ACCESSMENT</td>
       <td style="font-size: 12px; line-height:20px; color:#333; padding:5px;">TREATMENT</td>
       <td style="font-size: 12px; line-height:20px; color:#333; padding:5px;">SIGNATURE</td>
       </tr>
       <tr><td style="height: 700px;"></td><td></td><td></td><td></td><td></td>
    </table>
    <div style="page-break-before: always;"></div>
    <!--*************************************************
                            *********cghs page no 7******************
                       ****************************************************-->
                       <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <div style="border-top:1px solid #333;">
     </div>
     <h2 style="text-align: center; padding-top:-5px;">Nutritional Assessment Form</h2>
     <h4 style="font-weight: bold; ">I. Identifying Information </h4>
      <div style="padding:-20px 0px -10px 20px;"><p>Full Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Date :________________________</p>
     <p>UHID NO: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Age: <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Sex: <b><?php echo $patientcghs['gender']; ?></b></p>
     </div>
     <p> <b>Ethnicity:</b>
     Hindu Muslim <input type="checkbox">&nbsp;&nbsp;
     Christian  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Sikh  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Jain  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Tribe  <input type="checkbox">&nbsp;&nbsp;&nbsp;
     Other: -<input type="checkbox"></p>
     <p>Referring Clinician:_______________________________________________________________</p>
     <p>Reason(s) For Visit:______________________________________________________________</p>
     <h4>II. Medical History (please give full details)</h4>
     <div class="outerDiv" style="padding-top:-25px;">
       <div class="leftdiv" style="width: 15%; float: left; padding-left:20px;">
         <p> • Diabetes <br>
          • HTN<br>
          • CAD <br>
          • THYROID <br>
          • MENTRUAL</p>
       </div>
       <div class="rightdiv" style=" width: 65%; float: right;">
          <p>HBA1C .................................... SINCE ......................................... MEDICATION <br>
          LAST RECORDED VALUE ........................... SINCE ........................ MEDICATION<br>
          STENT/BYPASS/MEDICINE SINCE ................................................. MEDICATION<br>
          REPORTS .................................... SINCE .................................. MEDICATION<br>
          MENSTRUALCYCLE ......................... SINCE ............................. MEDICATION</p>
       </div>
       <div class="middlediv" style="width: 15%; float: right;">
          <p>Yes or No<br>Yes or No<br>Yes or No<br>Yes or No<br> HISTORY </p>
       </div>
    </div>
    <p style="line-height: 18px; padding-top:-10px;"><b>Are you allergic to any food or drink? Yes or No</b><br>
    If yes, please specify: --_______________________________________________________________________________________________<br>
    Do you get a rash or edema from your allergy? Yes or No<br>
    <b>Do you take any vitamins, minerals and/or food supplements? Yes or No</b><br>
    If yes, which ones<br>
    <b>Have you had any major injuries, hospitalizations, or operations? Yes or No</b><br>
    If yes, what__________________________________________________________________________________________________________<br>
    <b> Do you have any chronic illnesses? Yes or No</b><br>
    If yes, please explain_________________________________________________________________________________________________<br>
    (Examples: Shortness of breath, Heartburn, Constipation, Excessive thirst, Headaches, Pain, bleeding etc)<br>
    <b>Do you take any medications on a regular basis? Yes or No</b><br>
    If yes, what medication and what dosage_______________________________________________________________________________<br>
    <b>Please explain about</b><br>
    Appetite:&nbsp;&nbsp;Food habits:&nbsp;&nbsp; Daily working hours:&nbsp;&nbsp;Exercise:&nbsp;&nbsp;Job profile:&nbsp;Height:&nbsp;&nbsp;Weight:<br>
    <b> Have you ever been diagnosed or do you suffer from anxiety? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br>
    <b>Have you ever been diagnosed or do you suffer from depression? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br>
    <b> Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? Yes or No</b><br>
    If yes, please explain________________________________________________________________________________________________<br><br></p>

    <div class="outerDiv">
       <div class="leftDiv" style=" width: 50%; float: left;">
            <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Doctor Signature</p>
           </div>
       <div class="rightDiv" style="width: 50%; float: right;"> 
            <p style="width:70%; border: 1px solid #333; padding:10px; text-align: center; font-weight:bold; l vertical-align: text-top; height:50px;">Patient Signature</p>
       </div>
    </div>  

    <div style="page-break-before: always;"></div>
     

 <!--*************************************************
                      *********cghs page no 8******************
                ****************************************************-->
         
                <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <div style="border-top: 1px solid #000;">
     </div>
    <h3 style="text-align: center; padding:-10px 0px;">COVID-19 MANDATORY SELF DECLARATION</h3>
 
  <p style="font-size:14px; line-height:25px;">Name: <b><?php echo $patientcghs['patient']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;

   Age: <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
    
 Gender: <b><?php echo $patientcghs['gender']; ?></b><br>
    
  Address: <b><?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b><br>
    
  Contact Number: <b><?php echo $patientcghs['contact_number']; ?></b></p>

    <p style="font-size:12px; padding-top:-5px;"> Due to the ongoing and rapidly changing situation with the novel-corona virus (COVID-19), we are requiring all visitors to the Shuddhi Ayurveda Panchkarma Hospital ( A unit of Jeena Sikho Lifecare Ltd), Hospital to fill-out the self-declaration form below </p> 
     <h4 style="padding:-10px 0px;" >Do you have any of the following flu-like symptoms ?</h4>
    <table style="width:70%; font-size: 12px; line-height:15px; color:#35353a; ">
       <tr >
          <td style="padding:3px 5px;">Fever</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Ory Cough</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Sore Throat</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Diarrhea</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Breathlessness</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Asthma</td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
       <tr>
          <td style="padding:3px 5px;">Other : Please specify   </td>
          <td style="padding:3px 5px;">Yes</td>
          <td style="padding:3px 5px;">No</td>
       </tr>
    </table>

    <p>• History of travel In the recent one month nationally and internationally?<br>
    _________________________________________________________________________________________________________________
    </p>
    <p>• Any contact history with a person who had returned from foreign country? If yes, please specify.<br>
    _________________________________________________________________________________________________________________</p>
    <p>•  Purpose of your visit: For consultation,Patient attendant/other reason?<br>
    _________________________________________________________________________________________________________________</p>
    <p>• Have you come in contact with the covid-19 positive patient in last one month?<br>
   _________________________________________________________________________________________________________________</p>
   <p> • Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify.<br>
   _________________________________________________________________________________________________________________</p>
    <p>• Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify.<br>
   _________________________________________________________________________________________________________________</p>
    <p>• Kindly share your status of Aarogya Setu app? Red/Orange/Green.        
    Ihereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.<br>
   _________________________________________________________________________________________________________________</p>
    <p >I hereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.     
    "If I am an asymptomatic carrier or an undiagnosed patient with covid-19, Iknow it may endanger doctors and Hospital staff. It is my responsibility to take appropriate precaution and to follow the protocols prescribed by them. Ialso know that"     
    I may get an infection from the clinic or form a doctor and Iwill take every precaution to prevent this from happening but      
    Iwill not at all hold Doctors and clinic staff accountable if such infection occurs to me or my accompanying persons.</p>
    <div class="row">
    <h5 style="text-align: right;">Patient Signature</h5>
    </div>
    <div style="page-break-before: always;"></div>
  
                
    <!--*************************************************
                        *********cghs page no 9******************
                  ****************************************************-->
                  <div class="top_header" style="padding:-20px; margin:0px;"> 
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\logo11.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" > 
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    
     <h2 style="text-align: center;"><u>Daily Feedback Form</u></h2>
     <p style="padding-top:-10px; word-spacing: 1px; line-height:30px; font-size:15px;">Patient Name: <b><?php echo $patientcghs['patient']; ?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Gender:&nbsp;<b><?php echo $patientcghs['gender']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    DATE: ....................................
  PRESENT COMPLAINT(वर्तमान शिकायत मे अवस्था)</p>

  <p style="padding:0px; margin:0px; font-size:30px;">&#x2022;</p> 
   <p style="padding:0px; margin:0px; font-size:30px;">&#x2022;</p>
   <p style="padding:0px; margin:0px; font-size:30px;">&#x2022;</p>
   <p style="padding:0px; margin:0px; font-size:30px;">&#x2022;</p>
   <p style="padding:0px; margin:0px; font-size:30px;">&#x2022;</p>
   <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:15px;">PATHAYA/APATHAYA</p>
   <table style="text-align:center;" width="100%"  >
      <tr style="font-size: 13px; color:#222; text-align:center;">
        <th>S.No</th>
        <th>DATE</th>
        <th>TIME</th>
        <th>TREATMENT</th>
        <th>COMPLAINT</th>
        <th>RECTIFICATION</th>
        <th>Improve</th>
        <th>Not Improve</th>
        <th>Pt.SIGI</th>
    </tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
   </table>  
  <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:15px; text-align:center">Ph No.9313666680</p>
 
  <div style="page-break-before: always;"></div>
      

                  
                      <!--*************************************************
                        *********cghs page no 10******************
                  ****************************************************-->

                  <div class="main-content" >
     <div class="row" style="padding-top:-50px;">
    <img style="max-width: 150px; margin-left:20px;  " src="public\uploads\logo11.png" alt="logo">
     <img style="max-width: 500px; " src="public\uploads\jeenasikho_lifecare.jpeg" >
     </div>
   
     <p style="text-align:center; margin-top:5px; font-size: 14px; color:#434343; font-family: myFirstFont;"><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     <hr style="margin-top:-10px; height:2px; color:#39594c;"></p>
   <h2 style="text-align: center;"><u>  Test Request Form</u></h2>
     <p style="color:#343434;  word-spacing: 1px; line-height:35px; font-size:15px;">Patient Name: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Age:&nbsp;<b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     Sex:&nbsp;<b><?php echo $patientcghs['gender']; ?></b><br>
     W/o,D/o,S/o:&nbsp;<b><?php echo $patientcghs['parent_name']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       UHID :<b><?php echo $patientcghs['uhid']; ?></b>&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       IPD: <b><?php echo $patientcghs['id']; ?></b> <br>
       Diagnosis: <b><?php echo $patientcghs['diagnosis']; ?></b><br>
       Name of Doctor: <b><?php echo $patientcghs['name']; ?></b><br>
       Time of Request:.......................................<br>
       1. Lab………………………………………………………………………………………...<br>
       2. Radiology…………………………………………………………………………………<br>
       3. Scanning………………………………………………………………………………….<br>
       4. Markers……………………………………………………………………………………<br> </p>
<table style="text-align:center;" width="100%"  >
      <tr style="font-size: 13px; color:#222; text-align:center;">
        <th style="line-height:70px; text-align:left; padding:-25px 0px 0px 15px;">Schedule time: </th>
        <th style="line-height:70px; text-align:left; padding:-25px 0px 0px 15px;">Information for test:</th>
      </table>
      <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:15px;">Consent for Medical report: -<br>
    
      <div class="outerDiv">
       <div class="leftDiv" style=" width: 85%; float: left;">
            <p style="padding:10px; text-align:left; font-size:15px; line-height:35px; ">
  1. With my willingness here I want to share my past medical report.<br>
  यहां अपनी इच्छा से मैं अपनी पिछली मेडिकल रिपोर्ट साझा करना चाहता/चहती हां।
<br>

 2. With my willingness here I want to get investigation done.<br>
 मैं यहां अपनी इच्छा से जांच कराना चाहता/चहती हूं।।।<br>

3. With my willingness here I do not want to get investigation done.<br>
मैं यहां अपनी मर्जी से जांच नहीं करवाना चाहता/चहती।</p><br>
           </div>
       <div class="rightDiv" style="width: 15%; float: right; padding-top:45px;"> 
       <div class="square"></div><br>
       <div class="square"></div><br>
       <div class="square"></div>
               </div>
    </div> 
    <div class="outerDiv">
       <div class="leftDiv" style=" width: 65%; float: left;">
       <p style=" line-height:30px; font-size:15px;"> Name of Doctor: <b><?php echo $patientcghs['name']; ?></b><br>
       Doctor signature…………………………… <br></p>
           </div>
       <div class="rightDiv" style="width: 35%; float: right;"> 
       <p style=" line-height:30px; font-size:15px;">Patient Signature<br>
       ......................................</p>
               </div>
    </div> 
    </body>
</html>
<script>
$(document).ready(function(){
setTimeout(function{
/* your code goes here , what action you want to do code it here .*/
},3000/* time in milliseconds */);
});
</script>

                 

                       
    
                       
   
                     

                
              



