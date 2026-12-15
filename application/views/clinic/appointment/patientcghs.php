<!DOCTYPE html>
<html lang="en">
  <head>
      <title>Patient CGHS</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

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
     </style>

  </head>
  <body>
<div class="main-content" >
     <div class="row" style="padding-top:-50px;">
    <img style="max-width: 150px; margin-left:20px;  " src="public\uploads\shuddhi_logo.png" alt="logo">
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

                    <h5 style="color:#292929; padding-bottom:-10px; padding-top:15px; padding-left:-10px;">PACHKARMA</h5>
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
			     <p style="color:#343434; padding-top:-10px; word-spacing: 1px; line-height:20px; font-size:13px;">OPD No.:&nbsp;<b><?php echo $patientcghs['id']; ?></b></p>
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
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    <div class="opd" style="padding:0px 0px -20px 0px; margin:0px;">
    <p style="font-size:15px;">UHID :<b><?php echo $patientcghs['uhid']; ?>&nbsp; &nbsp;</b>
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    Room No:..........................  &nbsp;
    Date:.............................  &nbsp;
    </p>
    </div>

    <hr style="border-top:3px solid #000;">
    <h4 style="width:60%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:20px; font-size:16px;">ADMISSION & DISCHARGED RECORD (Day Care)</h4>
    <p style="font-size:12px; line-height:34px;">
    Name Of Patient (रोगी का नाम).:  <b><?php echo $patientcghs['patient']; ?></b><br>
    Name Of Father/Husband (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b><br>
    Date Of Treatment ( उपचार की तिथि ): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b>&nbsp;&nbsp;Time Of Treatment (उपचार का समय): <b><?php echo $patientcghs['time_slot']; ?></b><br>
    Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;Sex ( लिंग ): <b><?php echo $patientcghs['gender']; ?></b><br>
    Assistant Doctor (सहायक उपचारक): <b><?php echo $patientcghs['name']; ?></b><br>
    Doctor Incharge (संचालक उपचारक ): <b><?php echo $patientcghs['name']; ?></b><br>
    Treatment End Date(उपचार समाप्ति तिथि): .................................&ensp; Time End Of Treatment(उपचार का समय समाप्त): ...........................<br>
    Operation (If Any): .....................................................................................................................................................................<b><?php echo $patientcghs['surgeries']; ?></b><br>
    Procedure(प्रक्रिया): ..............................................................................................................................................................................................<br>
    Diagnosis (रोग निश्चय): <b><?php echo $patientcghs['diagnosis']; ?></b><br>
    Address: <b><?php echo $patientcghs['patient_address']; ?></b>, <b><?php echo $patientcghs['patient_city']; ?></b>, <b><?php echo $patientcghs['patient_state']; ?></b> <b><?php echo $patientcghs['patient_pincode']; ?></b><br>
    Phone No: <b><?php // echo $patientcghs['contact_number']; ?></b><br>
    </p>
    <table style="width:100%; font-size: 12px; line-height:30px;">
        <tr>
            <th style="vertical-align: text-top; height:50px;">Result</th>
            <th style="vertical-align: text-top; height:50px;">Cured/Relived</th>
            <th style="vertical-align: text-top; height:50px;">Investigation Only</th>
            <th style="vertical-align: text-top; height:50px;">Expired</th>
        </tr>
        </table>
<p style="font-size: 12px; line-height:30px;"><b>Payment:-</b> &ensp;CASH&ensp;________________________ &ensp;TPA Name/No.&ensp;___________________&ensp;GOVT.Insurance.&ensp;_______________________</p>
<h3 style="text-align: center; padding:0px; color:#35353a;">UNDER TAKING FOR TREATMENT INVESTIGATION & FINANCE ETC.</h3>
<p style="font-size: 12px; line-height:16px; padding:0px;">I am getting admitted on day care basis at Jeena Sikho Lifecare Ltd. at my own risk and i am ready for the ayurveda treatment. I am giving my consent after understanding benefit and out come of treatment. the information given by me are absolutely
correct.</p>
<p style="font-size: 12px; line-height:16px; padding:0px;">
मैं अपनी मर्जी नीना सीखो लाइफ केयर लिमिटेड क्लिनिक मे दिवसीय उपचार के लिए भर्ती हो रहा रही हूँ। मैं तैयार हूँ मेरे साथ होने वाली आयुर्वेदिक चिकित्सा पद्धति के लिए, और मैं सब कुछ सोच कर एवं चिकित्सा से होने वाले फायदा और परिणाम को समझ कर करवा रहा रही हूँ एवं मैंने जो विवरण दिया है वह पूर्णत: सही है ।</p>
<div class="outer3" style="padding-top:10px;">
       <div class="leftdiv" style=" width: 45%; float: left;">
      <p style="font-size: 12px; line-height:14px; padding:0px;"> Dated (दिनांक ) ................................................</p>
       <p style="font-size: 12px; line-height:14px; padding:0px;">Signature (हस्ताक्षर ) ......................................</p>
       </div>
       <div class="rightdiv" style="width: 45%; float: right;">
       <p style="font-size: 12px; line-height:14px; padding:0px;">Attendent (प्रत्यक्षी)....................................................................</p>
       <p style="font-size: 12px; line-height:14px; padding:0px;">Relationship with Patient ( रोगी के साथ सम्बंध).....................</p>
       </div>
      </div>
      <div style="page-break-before: always;"></div>

                <!--*************************************************
                      *********cghs page no 3******************
                ****************************************************-->
<h3 style="padding-left:5px; width:180px; background:#35353a; color:#fff;  line-height:30px; font-size:18px;">Terms & Conditions</h3>
<ol style="color:#2a292f; font-size:13px;">
    <li style="padding:10px 0px;"> I have opted on my own for admission into this clinic and will pay the bills as clinic rules and regulations.</li>

    <li style="padding:10px 0px;"> The management reserves the right to admit or discharge the case amendment /modify rules, regulation and the charges without notice or assigning any reason there of.</li>

    <li style="padding:10px 0px;"> The facilities provided in the room are maintained in working order but any failure in their functioning does not affect the charge
and the management accepts no liability for the same. The Clinic accepts no responsibility for any loss or inconvenience caused by strike, lock out, water, telephone, electricity and air-conditioning failure etc.</li>

    <li style="padding:10px 0px;"> Patients are advise not be bring any valuable or any jewellery or any other luggage with them. The Clinic will not be responsible for any loss or theft.</li>

    <li style="padding:10px 0px;"> Suggestions/complaints may be given in writing at the reception.</li>

    <li style="padding:10px 0px;"> All bills to be paid in cash, govt. insurance / TPA / private insurance / cheque's are not accepted.</li>
</ol>
<h2 style="margin-bottom:0px;">नियम व शर्तें</h2>
<div class="border" style="border-top: 2px solid #000; ">
</div>

<ol style="color:#2a292f; font-size:13px; margin-bottom:100px;">
    <li style="padding:10px 0px;"> मैंने इस क्लिनिक में प्रवेश के लिए अपना खुद का चयन किया है और क्लिनिक के नियमों और विनियमों के अनुसार बिल का भुगतान करूँगा / करूँगी |</li>

    <li style="padding:10px 0px;"> प्रबंधन नियमों को संशोधित करने का अधिकार सुरक्षित रखता है एवं विनियम और बिना किसी पूर्व सूचना के शुल्क या किसी भी |</li>

    <li style="padding:10px 0px;"> कमरे में उपलब्ध सुविधाएँ कामकाजी क्रम में रखी जाती है लेकिन उनके कामकाज में कोई विफलता चार्ज को प्रभावित नहीं करती है और प्रबंधन इसके लिए कोई देयता स्वीकार नहीं करता है । क्लिनिक स्ट्राइक, लॉक आउट वॉटर, टेलीफोन, बिजली और एयर कंडीशनिंग विफलता इत्यादि के कारण होने वाली किसी भी हानि या असुविधा के लिए कोई ज़िम्मेदारी स्वीकार नहीं करता है।</li>

    <li style="padding:10px 0px;"> मरीजों को सलाह दी जाती है की वे उनके साथ कोई मूल्यवान या कोई आभूषण या कोई अन्य समान ना लाएं | अतः क्लिनिक किसी भी नुकसान या बकाया के लिए जिम्मेदार नहीं होगा |</li>

    <li style="padding:10px 0px;"> रिसेप्शन पर लिखित में सुझाव / शिकायते दी जा सकती है ।</li>

    <li style="padding:10px 0px;"> सभी बिलों का भुगतान नकद में किया जाता है टीपीए / निजी बीमा / सरकारी बीमा आदि | चैक नहीं लिया जाता है |</li>
</ol>

<p style="font-size:13px;">Dated (दिनांक)...................................................................................</p>
<p>Signature (हस्ताक्षर ).................................................................................</p>
<p>Relationship of Patient ( रोगी से सम्बंध)..................................................</p>
<p>Witness (प्रत्यक्षी)........................................................................................</p>
<div style="page-break-before: always;"></div>

                <!--*************************************************
                      *********cghs page no 4******************
                ****************************************************-->

   <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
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
    OPD: <b><?php echo $patientcghs['id']; ?></b>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    Room No:..........................  &nbsp;
    Date:.............................  &nbsp;
    </p>
    </div>
    <h4 style="width:55%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:24px; font-size:14px;">Patient Record & Panchkarma consent Form</h4>
    <p style="line-height:5px;">Patient's Name (रोगी का नाम): <b><?php echo $patientcghs['patient']; ?></b></p>
    <p style="line-height:5px;">Father's/Husband's Name (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b></p>
    <p style="line-height:5px;">Date (दिनांक)............................................. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Age (उम): <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sex (लिंग): <b><?php echo $patientcghs['gender']; ?></b></p>
    <p style="line-height:5px;">Address(पता): <b><?php echo $patientcghs['patient_address']; ?></b>, <b><?php echo $patientcghs['patient_city']; ?></b>, <b><?php echo $patientcghs['patient_state']; ?></b> <b><?php echo $patientcghs['patient_pincode']; ?></b></p>
    <p style="line-height:5px;">Phone no.(फोन नं.): <b><?php //echo $patientcghs['contact_number']; ?></b>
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
                                  *********cghs page no 5*****************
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

  Contact Number: <b><?php //echo $patientcghs['contact_number']; ?></b></p>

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
                                  *********cghs page no 6*****************
                         ****************************************************-->

    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    <div class="opd" style="padding:0px 0px -20px 0px; margin:0px;">
    <p style="font-size:15px;">UHID :<b><?php echo $patientcghs['uhid']; ?>&nbsp; &nbsp;</b>
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    Room No:.....................  &nbsp;
    Date:........................  &nbsp;
    </p>
    </div>

    <hr style="border-top:3px solid #000;">
    <h4 style="width:30%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:25px; font-size:20px;">PROCEDURE</h4>
     <p>Patient's Name (रोगी का नाम).: <b><?php echo $patientcghs['uhid']; ?></b></p>
    <p>Father's/Husband's Name (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b></p>
    <p>Date (दिनांक): <b> <?php echo date("d-m-Y", strtotime($patientcghs['created_st']));  ?></b>&ensp;&ensp;&ensp;&ensp;Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;Sex ( लिंग ): <b><?php echo $patientcghs['gender']; ?></b></p>
    <p>Procedure Perform ( प्रक्रिया ).:.........................................................................................................................................................................</p>
    <p>Provisional Diagnosis (रोग निश्चय):<b><?php echo $patientcghs['diagnosis']; ?></b></p>
    <p>Final Diagnosis( रोग विनिश्चय) : <b><?php echo $patientcghs['diagnosis']; ?></b>&ensp;&ensp;</p>
    <p>Doctor Name ( चिकित्सक का नाम).:.....................................................................................................................................................................</p>
    <p>Therapist Name( सहायक का नाम ).:.....................................................................................................................................................................</p>
   <h4 style="padding:30px 0px 0px 0px"> Details Of Therapy:</h4>
    <?php foreach($counttherapy as $therapy){  ?>
         <div class="outerDiv" style=" line-height: 2; padding-left:20px;">
         <div class="rightdiv" style="width: 50%; float: left; font-size:12px; color:#333;">
         • <?php echo  $therapy['therapy_name']; ?>
       </div>
       <div class="leftdiv" style=" width: 50%; float: left; font-size:12px; color:#333;">
      <?php  echo  $therapy['total']; ?> days
       </div>
    <div style="ctear:both; "></div>
    </div>
    <?php  } ?>
   <div class="row" style="padding:40px 0px 0px 0px">
   <p > Doctor Name (चिकित्सक नाम): <b><?php echo $patientcghs['name']; ?></b></p>
    <p>Signature (हस्ताक्षर ):...................................................................</p>
    <p>Date (दिनांक):.................................................................................</p>
   </div>
    <div style="page-break-before: always;"></div>
                        <!--*************************************************
                               *********cghs page no 7******************
                        ****************************************************-->
    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    <div class="opd" style="padding:0px 0px -20px 0px; margin:0px;">
    <p style="font-size:15px;">UHID :<b><?php echo $patientcghs['uhid']; ?>&nbsp; &nbsp;</b>
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    Room No:..........................  &nbsp;
    Date:.............................  &nbsp;
    </p>
    </div>

    <hr style="border-top:3px solid #000;">
    <h4 style="width:50%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff; margin-top:-12px; line-height:25px; font-size:20px;">TREATMENT SUMMARY</h4>
    <p>
    Patient's Name (रोगी का नाम): <b><?php echo $patientcghs['patient']; ?></b></p>
    <p>W/O, S/O, D/O (पिता/पति का नाम): <b><?php echo $patientcghs['parent_name']; ?></b></p>
    <p>
    Date (दिनांक): .......................................................... &ensp;&ensp;Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;&ensp;&ensp;Sex ( लिंग ): <b><?php echo $patientcghs['gender']; ?></b></p>
    <p>Address: <b> <?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b></p>
    <p> Treatment Start Date (उपचार प्रारंभ तिथि): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b>&nbsp;&nbsp;&nbsp;&nbsp;
    Treatment Start Time(उपचार प्रारंभ समय): <b><?php echo $patientcghs['time_slot']; ?></b></p>
    <p>Treatment End Date(उपचार समाप्ति तिथि): .............................&ensp;&ensp;&ensp;Treatment End Time(उपचार समाप्ति समय) ................................. </p>
    <p>Doctor Name(चिकित्सक नाम): <b><?php echo $patientcghs['name']; ?></b>&ensp;&ensp;</p>
    <p>Chief Consultant(मुख्य सलाहकार): ....................................................................................................................................................................</p>
    <p style="padding-bottom:60px;"><b>CHIEF COMPLAINT AND HISTORY (मुख्य शिकायत और इतिहास)</b> AT THE TIME OF ADMISSION</p>
    <p>Past Medical History(पिछला मेडिकल इतिहास)</p>
    <p>Family History(परिवार के इतिहास)</p>
   <p> AT BEGINNING OF Treatment</p>
    <h4>Pain Scale - </h4>
    <div class="outer" style="font-size:13px; padding-top:-20px;">
       <div class="leftdiv" style=" width: 33%; float: left;">
        <h4>VITAL PARAMETERS</h4>
          <ol style="color:#35353a; font-size:13px; line-height: 20px;">
            <li>B.P.</li>
             <li>P/R</li>
             <li>SUGAR</li>
             <li>WEIGHT</li>
             <li>HEIGHT</li>
             <li>MENSTRUAL HISTORY</li>
          </ol>
        </div>
       <div class="rightdiv" style="width: 33%; float: right;">
        <h4>ASTHA SATHANA PARIKSHA</h4>
         <ol style="color:#35353a; font-size:13px; line-height: 20px;">
            <li>NADI</li>
             <li>MALA</li>
             <li>MUTRA</li>
             <li>JIWHA</li>
             <li>SHABDA</li>
             <li>SPARSHA  </li>
             <li>AKRUTI</li>
             <li>DRIKA</li>
             </ol>
        </div>
        <div class="rightdiv" style="width: 33%; float: right;">
          <h4>DASH VIDHA PARIKSHA</h4>
          <ol style="color:#35353a; font-size:13px; line-height: 20px;">
            <li>PRAKRUTI</li>
             <li>VIKRUTI</li>
             <li>SARA</li>
             <li>SAMHANA</li>
             <li>PRAMANA</li>
             <li>SATMYA </li>
             <li>SATVA</li>
             <li>AGNI</li>
             <li>VAYA</li>
             <li>VYAYAM SHAKTI</li>
            </ol>
       </div>
     </div>
     <div style="page-break-before: always;"></div>
                      <!--*************************************************
                            *********cghs page no 8******************
                      ****************************************************-->
    <h4 style=" width:250px; padding-bottom:60px; text-decoration: underline;">INVESTIGATION EXAMINATION</h4>
    <h4 style=" width:450px; padding-bottom:100px; text-decoration: underline;">DIAGNOSIS AND TREATMENT SUMMARY(रोग चिकित्सा वृतांत)</h4>
    <h4 style=" width:350px; padding-bottom:60px; text-decoration: underline;">DIET ADVISE ON DISCHARGE (आहार निर्देष)</h4>
    <p>Follow up (दोबारा कब आना है)_______________________________________________________________________________________</p>
    <h4>CONDITION AT THE TIME OF TREATMENT END</h4>
    <p>Home
    <input type="text" size="7"> &ensp;&ensp;
    Dead
    <input type="text" size="7"> &ensp;&ensp;
    Referred
    <input type="text" size="7"> &ensp;&ensp;
    Lama
    <input type="text" size="7"> &ensp;&ensp;
    </p>
    <div class="outerDiv">
       <div class="leftDiv" style="  width: 65%; float: left;">
           <p>1. WHEN TO OBTAIN EMERGENCY CALL (आपातकालीन समस्या में सम्पर्क)</p>
          <p>PH No. <b>9313666680, 8860421234</b></p>
          <p style="padding-top:100px;">2. Medicine at Discharge (औषधि छुट्टी के बाद )</p>
       </div>
       <div class="rightDiv" style="width: 30%; float: right;">
          <h4>VITALS:-</h4>
          <p style="font-size:13px; line-height:18px;"><input type="checkbox"> &ensp;Bp <br>
          <input type="checkbox"> &ensp;Sugar<br>
          <input type="checkbox"> &ensp;Temperature <br>
          <input type="checkbox"> &ensp;Pain<br>
          <input type="checkbox"> &ensp;Scale<br>
          <input type="checkbox"> &ensp;Pulse<br>
          <input type="checkbox"> &ensp;GC-(General Complaint)</p>
       </div>
    </div>
    <hr style=" margin-top:-10px;">
    <div class="outerDiv" style="padding-top:100px;">
       <div class="leftDiv" style=" width: 55%; float: left; padding-top:150px;">
          <p> Patient Exit Time...........................................</p>
       </div>
       <div class="rightDiv" style="width: 35%; float: right; padding-top:100px;" >
          <p>Dr. Name .....................................................</p>
          <p>Sign .............................................................</p>
          <p>Date ............................................................</p>
       </div>
    </div>
    <div style="page-break-before: always;"></div>
                         <!--*************************************************
                                *********cghs page no 9******************
                         ****************************************************-->
     <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <div style="border-top:1px solid #000;">
     </div>
    <h4 style="text-align: center;"><u>Feedback Form</u>(प्रतिक्रिया फॉर्म)</h4>
     <p>Name/ नाम: <b><?php echo $patientcghs['patient']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Age(आयु): <b><?php echo $patientcghs['age']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Sex(लिंग): <b><?php echo $patientcghs['gender']; ?></b></p>
     <p>OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; UHID No: <b><?php echo $patientcghs['uhid']; ?></b></p>
     <p>Address/ पता: <b> <?php echo $patientcghs['patient_address']; ?>,<?php echo $patientcghs['patient_state']; ?>,<?php echo $patientcghs['patient_city']; ?>-<?php echo $patientcghs['patient_pincode']; ?></b></p>
     <p>Phone No./ फोन न.: <b><?php //echo $patientcghs['contact_number']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;Email/ईमेल : <b><?php echo $patientcghs['email_address']; ?></b></p>
     <p>Name of Doctor / डॉक्टर का नाम: <b><?php echo $patientcghs['name']; ?></b></p>
     <h4 style="padding:10px 0px -10px 0px;">Dear Sir/Madam,प्रिय महोदय/ महोदया</h4>
     <p> We want to know your opinion. We would appreciate if you would spare us a moment of your valuable time in providing: us your feedback regarding various aspects of medical care and hospitality that were extended to your stay here with us.</p>
     <p>
     हम आपकी राय जानना चाहते हैं हम आप की सराहना करेंगे अगर आप हमें अपने मूल्यवान समय का एकक्षण देंगे जो हमें आपकी चिकित्सा, देखभाल और आतिथ्य के विभिन्न पहलुओं के बारे में आप की प्रतिक्रिया प्रदान करने में मदद करता है।
    जो हमारे यहाँ इलाज के दौरान अनुभव किया।</p>
    <table style="width:100%; color:#35353a; font-size:13px; line-height: 20px; ">
       <tr style="text-align: center;">
       <th >S.No</th>
       <th>Services/सेवाएं</th>
       <th>OUT OF 10</th>
       </tr>
       <tr>
       <td style="text-align: center;">1.</td>
       <td>Do you found,Time period spent on your assessment is sufficient or not?</td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>आपकी जांच के लिए डॉक्टर के द्वारा दिया गया समय पर्याप्त है या नहीं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">2.</td>
       <td>Explained about diagnosis and treatment?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>निदान और उपचार के बारे में समझाया ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">3.</td>
       <td>How is work experience of staff?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>कर्मचारियों का कार्य अनुभव कैसा हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">4.</td>
       <td>During your problem did employee or staff respond you on time or not?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>जब आप अपनी समस्या बताते हैं, तो कर्मचारी ठीक से सुनते हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">5.</td>
       <td>Did staff treat you with dignity and respect?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>क्या कर्मचारी आप से गरिमा और सम्मान के साथ व्यवहार करते हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">6.</td>
       <td>How would you feel during treatment?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>ईलाज के दौरान आपने कैसा अनुभव किया ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">7.</td>
       <td>Did you have confidence and trust in the staff?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>क्या आप कर्मचारी के कार्य क्षमता से संतुष्ट हैं ?</td>
       <td></td>
       </tr>
       <tr>
       <td style="text-align: center;">8.</td>
       <td>What one thing would you change about the department?<br>
       </td>
       <td></td>
       </tr>
       <tr>
       <td></td>
       <td>इस विभाग में कोई एक भी ऐसी चीज जिस में आप सुधार चाहते हैं ? </td>
       <td></td>
       </tr>
       <tr>
       <td colspan="2" style="outline: none; border:none;">
       <b>Your comments / आपके सुझाव</b>
       </td>
       <td style="outline: none; border:none;"> <b>OUT OF 10 Total Out of  &nbsp; &nbsp; /70 </b> </td>
       </tr>
    </table><br>
    <div class="outerDiv">
       <div class="leftDiv" style=" width: 60%; float: left;">
           <p>Signature(Hospital Authority)</p>
           <p>Date:....................................... </p>
       </div>
       <div class="rightDiv" style="width: 35%; float: right;">
           <p>Signature(Patient/Guardian)</p>
       </div>
    </div>
    <div style="page-break-before: always;"></div>

                 <!--*************************************************
                      *********cghs page no 10******************
                ****************************************************-->
     <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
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

      DOA (भर्ती की तारीख): <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b></p>

    <p>Age (उम्र): <b><?php echo $patientcghs['age']; ?></b>&ensp;&ensp;

     Sex (लिंग): <b> <?php echo $patientcghs['gender']; ?></b>&ensp;&ensp;

    UHID : <b><?php echo $patientcghs['uhid']; ?></b>&ensp;&ensp;

    IPD: ................................... &ensp;&ensp;
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </p>

    <p>W/O, S/O, D/O (f): <b><?php echo $patientcghs['parent_name']; ?></b>&ensp;&ensp;&ensp;&ensp;

    Days Of Panchkarma: ....................................</p>
   <p> Consultant Name (चिकित्सक नाम) : <b><?php echo $patientcghs['name']; ?></b></p>
    <p>Provisional Diagnosis (रोग निश्चय): ..............................................................................................................................................................</p>
    <!-- <p>Final Diagnosis( रोग विनिश्चय) :  <b><?php echo $patientcghs['diagnosis']; ?></b></p> -->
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
                             *********cghs page no 11******************
                       ****************************************************-->
    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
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
    OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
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
                            *********cghs page no 12******************
                       ****************************************************-->
    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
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
                            *********cghs page no 13******************
                      ****************************************************-->

    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
    <h3 style="width:35%; text-align: center; margin-left:auto; margin-right:auto; background:#000; color:#fff;  line-height:20px; font-size:15px;">Prakurti Assesment Form</h3>

    <p>UHID: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Room No:.................... &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date:.................................</b></p>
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
                        *********cghs page no 14******************
                  ****************************************************-->
   <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>

       <p>UHID: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Room No: ........................................................ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; OPD No.: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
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
                        *********cghs page no 15******************
                  ****************************************************-->


    <div class="top_header" style="padding:-20px; margin:0px;">
     <div class="leftDiv" style="width: 15%; float: left; padding-left:15px">
        <img style="max-width: 100px; margin-left:0px; vertical-align:middle;" src="public\uploads\shuddhi_logo.png" alt="logo">
     </div>
     <div class="rightDiv" style="width: 75%; float: left; padding-left:15px">
        <img style="max-width: 450px;  " src="public\uploads\jeenasikho_lifecare_black.jpeg" >
          <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $patientcghs['address']; ?>, <?php echo $patientcghs['district']; ?>, <?php echo $patientcghs['state']; ?>-<?php echo $patientcghs['pin_code']; ?><br>PH.<?php echo $patientcghs['phone_number']; ?>
     </div>
     </div>
     <h3 style="text-align:center">Daily Medication Schedule</h3>

   <p>UHID: <b><?php echo $patientcghs['uhid']; ?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OPD: <?php echo $patientcghs['id']; ?>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp; Date: _________________________________</p>
    <p>Patient Name: <b><?php echo $patientcghs['patient']; ?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    DOA: <b><?php echo date("d-m-Y", strtotime($patientcghs['date_app']));  ?></b></p>
<p>Allergies: __________________________________________________________________________________________________________________</p>
<p>Consultation: _______________________________________________________________________________________________________________</p>
<table style="text-align:center;" width="100%"  >
    <tr>
        <th colspan="3" style="font-size:14px; font-weight: bold; text-align:center;">PERSONAL MADICATION RECORD</th></tr>
   <tr>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Name:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Pharmacy:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">physician:</td>
</tr>
   <tr>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Name:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Pharmacy:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">physician:</td>
</tr>
   <tr>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Name:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Pharmacy:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">physician:</td>
</tr>
   <tr>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Name:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Pharmacy:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">physician:</td>
</tr>
   <tr>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Name:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">Pharmacy:</td>
    <td style="font-size: 13px; color:#35353a!important; text-align:left; padding-left:10px;">physician:</td>
</tr>
   </table><br>
   <table style="text-align:center;" width="100%"  >
      <tr style="font-size: 13px; color:#222; text-align:center;">
        <th>NAME OF DRUG</th>
        <th>DOSE</th>
        <th>DATE</th>
        <th colspan="11">TIME OF DRUG</th>
    </tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      <tr><td style="height:25px"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>


   </table>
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
