   <!DOCTYPE html>
   <html>
   <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>pdf</title>
       <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Devanagari&display=swap" rel="stylesheet">

       <style type="text/css">
            
            p{
              font-family: 'Noto Serif Devanagari', serif;
            }
       </style>
   </head>
   <body style="font-family: 'Noto Serif Devanagari', serif;">
   <?php
   $CI =& get_instance();
   $CI->load->model('Appointment_model');
   $dietPlan = $CI->Appointment_model->get_diet_plan_by_id_for_print($appointment_id,$diatPlanId); 
     //    print('<pre>'); 
     //    print_r( $dietPlan);
     //    print('<pre>');
        ?>
    <div class="top_header" style="border-top: 5px solid green; padding-top:0px;"> 
     <div class="leftDiv" style="width: 11%; float: left; padding:0px 0px -10px 0px;">
         <img style="width: 100px; margin-left:10px; padding:5px 0px 0px 0px; " src="public\uploads\hiims-Logo.png" alt="logo">
     </div>
     <div class="centerDiv" style="width: 74%; float:left; padding:0px 0px -10px 0px;">
     <h3 style="text-align:center; padding-top:-5px">HIIMS</h3>
     <p style="text-align:center; font-size: 16px; color: red; padding-top:-20px">
     Hospital and Institute of Integrated Medical Sciences</p>
     <p style="text-align:center;  font-size: 16px; padding-top:-20px">
     (A Unit of Jeena Sikho Lifecare Ltd.)</p>
     </div>
     <div class="rightDiv" style="width: 15%; float: left; padding:0px 0px -10px 0px;">
        <img style=" padding-top:15px;" src="public\uploads\logo.png" alt="logo">
     </div>
     </div>
    <div class="border-bottom" style="border-bottom:2px solid green; margin-top:0px; padding-top:0px;">
     </div>
  <p style="padding-top:5px; font-family: ; font-size: 15px; line-height:20px;">रोगी का नाम- <?php echo $dietPlan['patient']; ?> &ensp;&ensp;&ensp;&ensp; Age- <?php echo $dietPlan['age']; ?> &ensp;&ensp;&ensp;&ensp;Wt- <?php echo $dietPlan['weight']; ?>  &ensp;&ensp;&ensp;&ensp;Ht- <?php echo $dietPlan['height']; ?> <br> <br>
     मुख्य बीमारी - <?php echo $dietPlan['diagnosis']; ?><br> <br>
     Consulting doctor-<?php echo $dietPlan['name']; ?><br><br>
    रात के खाने का समय .<?php echo $dietPlan['dinner_time']; ?> PM.&ensp;&ensp;&ensp;&ensp;
    सोने का समय .<?php echo $dietPlan['sleeping_time']; ?> PM.&ensp;&ensp;&ensp;&ensp;
     सुबह उठने का समय .<?php echo $dietPlan['wakeup_time']; ?> AM.<br><br>
     1. सुबह उठते ही .<br><br>
     A) काढ़ा / कषाय / हर्बल चाय:-<br>
     <?php $newdiet = unserialize($dietPlan['decoction']);
     $i = 0;
     foreach($newdiet as $newdiet1) {
          $getD = $newdiet1;
          echo $getD."&ensp;&ensp;";
          $i++;
     }
     //     echo $getD; ?><br><br>
    
     (हर काढ़ा अलग-अलग पीना है और 7 दिन बाद बदलना है)है स्वाद बढ़ाने के लिए हर काढ़े में थोड़ी -थोड़ी
   काली मिर्च, दालचीनी , अदरक, गुड़ या शक्कर और नींबू भी डाल सकते हैं I<br><br>

    2. नाश्ता / Breakfast (भोजन से ठीक पहले)ले मौसमी फल / सलाद, मात्रा <?php echo $dietPlan['weight']; ?>  x 10= <?php echo $dietPlan['weight'] * 10; ?> gram
प्लेट 1 - मौसमी फल / सलाद (Apple,Papaya, Guava, pear)
प्लेट 2 - Millets (उदाहरण के लिए 50 किलो के व्यक्ति के लिए नाश्ते में लगभग 500 gm मौसमी
फल / सलाद रहेगा )<br><br>
Diet: Millets as prescribed by Doctor / Consultant / Dietician दिन में 3 से 4 बार 32 जड़ी बूटियों
से बनी हर्बल चाय का सवेन करें।<br><br>
3. दोपहर के खाने से पहले :-<br>
3-4 प्रकार के सलाद, मात्रा <?php echo $dietPlan['weight']; ?>  x 5 = <?php echo $dietPlan['weight'] * 5; ?> gram<br>
(उदाहरण के लिए 50 किलो के व्यक्ति के लिए नाश्ते में लगभग 250 gm सलाद रहेगा )<br><br>
4. दोपहर का खाना :-<br>
मिलट आधारित पुलाव / खिचड़ी / बिरयानी /Millet से बनी रोटी / पुड़ा आदि खाना है -<br>
मात्रा <?php echo $dietPlan['weight']; ?>  x 5 = <?php echo $dietPlan['weight'] * 5; ?> gram<br> 
कुटकी (LITTLE MILLET)......<?php echo $dietPlan['little_millet']; ?>       <br>
सवांक (BARNYARD MILLET)......<?php echo $dietPlan['barnyard_millet']; ?>      <br>
कोधरा (KODO MILLET)    ......<?php echo $dietPlan['kodo_millet']; ?>      <br>
कंगनी (FOXTAIL MILLET)  ......<?php echo $dietPlan['foxtail_millet']; ?>     <br>
हरी कंगनी (BROWNTOP MILLET) ......<?php echo $dietPlan['browntop_millets']; ?> <br><br><br>
5. शाम को 5.00 बजे:-<br>
काढ़ा / हर्बल चाय (वही जो सुबह पीया था )<br>
ताजी हरी सब्जियों का सूप और जूस।<br>
यदि भूख लगी हो तो इन वस्तुओं में से कोई एक या दो खा सकते हैं स्प्रा उट्स (अंकुरित मूँगी / मोठ / काले चने कच्चे भी
खाए जा सकते हैं)हैं ।<br>
अंकुरित उपलब्ध ना हो तो भुने मखाने / मूंगफली / ज्वार आदि भी खाए जा सकते है।<br><br>
6. रात को खाने से पहले :<br>

3-4 प्रकार के सलाद मात्रा <?php echo $dietPlan['weight'] * 5; ?> x 5 =<?php echo $dietPlan['weight'] * 5; ?> gram<br><br>
7. रात का खाना :-<br><br>
Millet आधारित पुलाव / खिचड़ी / बिरयानी /Millet से बनी रोटी / पुड़ा आदि खाना है।<br><br>
काढ़ा कैसे बनाना है :<br>
काढ़ा / कषाय / हर्बल चाय तैयार करने के लिए तांबे के बर्तन में 150 से 200 मिली लीटर रखे हुए पानी को किसी
और दूसरे बर्तन में निकाल कर उबाले और आधा रहने पर काढ़ा बन कर तैयार हो जाएगा ।<br><br>
नोट: ( तांबे के बर्तन में भोजन पकाने और पानी उबालने से परहेज करना चाहिए )<br>
बीमारी अनुसार सुझाए पत्ते लेने हैं - यदि पत्ते बड़े हो तो 5-6 पत्ते और यदि छोटे हैं तो आधी मुठी पत्ते लें -
उबलते हुए पानी में मिलाओ और इसे 4 मिनट के लिए छोड़ दें और फिर आग / गैस को बंद कर दें और बर्तन को
2 मिनट के लिए किसी ढक्कन से बंद कर दो इस मिश्रण को छानले और हल्का गर्म / गुनगुना पीएं। एक दिन में
दो बार ऐसे काढ़ा का इस्तेमाल करें। काढ़ा आमतौर पर सुबह खाली पेट लेना चाहिए, दूसरी बार रात का भोजन
करने से एक घंटा पहले। एक प्रकार का काढ़ा दिन में दो बार (सुबह खाली पेट और रात को खाने से एक घंटा
पहले)ले ही लेना है। कि सीभी गंभीर बीमारी से पीड़ित व्यक्ति को एक दिन में दो प्रकार के काढ़े पीने है --
सभी प्रकार के काढ़े डॉक्टर के मतानुसार ही लेना है।<br><br>
काढ़ा नंबर -1 दिन में दो बार सुबह खाली पेट और रात के खाने से एक घंटा पहले (कम से कम 3 प्रकार के
हफ्ते-ते हफ्ते बदलता है)है<br><br>
देसी चाय बना ने की विधि :- एक गिला स पानी में 10 पत्ते तुलसी , दो छोटी इलायची , दो लौंग, थोड़ी अदरक,
आधा चम्मच सौंफ, एक चुटकी दालचीनी , 2-3 काली मिर्च को 5 मिनट उबाल कर गुड़ / शक्कर और नींबू
डालकर पीना है (जो लोग चाय पत्ती के आदि हैं वह चाय पत्ती भी डाल सकते है)।<br>
कुदरती अनाज / मिलिटस / शूकधा न्य / मूल अनाज कैसे पकाएं ?<br>
मिलिटस विशेष किस्म के अनाज है जि समेंफाइबर / रेशाअच्छी मात्रा में होता है। इस गुण में यह अन्य अनाजों से
बिल्कुल अलग है। मिल्लेट्स इन गुणों से कई बीमारियों में आराम देने वाले है।<br><br>
मिलिटस का उपयोग करने के लिए:<br>
1. एक बार धोना जिससे गंदगी निकल जाएगी ।<br>
2. 3-4 गुना पानी में 6-8 घंटे के लिए भि गोना (कम से कम 4 घंटे) (बहुत लंबा भिगो ने से खराब हो जाते हैं) ।<br>
3. चावलों की तरह हल्की आग पर उस पानी में पकाना है,हैजीरा और प्याज का तड़का लगा सकते है (सब्जियां
डा लकर बि रया नी / पुलाओ भी बनाया जा सकता है)हैसा धारण पतीले में पकने में केवल 15 मिनट लगते हैं -
आंच बंद करके थोड़ी देर ढके रहने देना है। एलुमिनि , नॉ नस्टिक, प्रेशर - कुकर और माइक्रोवेव का बर्तन प्रयोग
नहीं करना है,हैपीतल, स्टेनलेस स्टील या मिट्टी का बर्तन प्रयोग करना है।<br><br>
ph Diet<br>
शरीर के स्वस्थ रहने के लिए ph alkaline होना चाहिए ना की acidic, आइये जानते है कि सभो जन का क्या
क्या ph level है और कौन कौन सा भोजन शरीर के लिए स्वस्थ है। सभी acidic भोजन शरीर केलिए
हानिकारक है और सभी alkaline और neutral भो जन शरीर के लिए स्वास्थ्यवर्धक है।</p>


<span style="font-size: 13px; font-weight: bold;">Note- Stop intake of milk and milk products, packed food, coffee, tea.</span>
</body>
</html>