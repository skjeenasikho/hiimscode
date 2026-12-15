<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Initial Form</title>
    <link rel="icon" href="<?= base_url() ?>public/riktheme/img/core-img/fav.jpg">
    <style>
        table th{
            font-size: 11px;
            text-align: start;
        }
        table td{
            font-size: 11px;
            text-align: start;
        }
    </style>
</head>
<body>
    <div class="top_header" style="padding:-20px; border-bottom: 1px solid black; padding-bottom: 0px;">
        <div class="leftDiv" style="width: 20%; float: left; padding-left:15px;">
            <?php if(!empty($details['branch_logo'])) { 
                    ?>
                    <img style="max-width: 200px; margin-left:-20px; margin-top:-30px;" src="<?php echo site_url().'public/'.$details['branch_logo']; ?>" alt="logo">
            <?php } else { ?>
                <img style="max-width: 130px; margin-left:0px; margin-top:0px;" src="<?= base_url('public/uploads/shuddhi_img.png') ?>" alt="logo">
            <?php
            }
            ?>
        </div>
        <div class="rightDiv" style="width: 70%; float: left; padding-left: 15px">
            <img style="max-width: 500px; " src="<?= base_url('public\uploads\jeenasikho_lifecare.jpeg') ?>" >
            <p style="text-align:center; padding-top:-20px; font-size: 14px; line-height: 20px; font-weight: 700; "><?php echo $details['branchAddress']; ?>, <?php echo $details['branchDistrict']; ?>
            <br>PH.<?php echo $details['branchPhone']; ?></p>
        </div>
    </div>
    <div>
        <h5 style="background: #003366; color: #fff; padding: 2px; width: 100%;">Patient Details</h5>
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>FullName</th>
                    <th>UHID</th>
                    <th>Age</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $details['patient']??'N/A'; ?></td>
                    <td><?= $details['uhid']??'N/A'; ?></td>
                    <td><?= $details['age']??'N/A'; ?></td>
                    <td><?= $details['gender']??'N/A'; ?></td>
                </tr>
            </tbody>
        </table>
        <div>
        <?php
            if(!$fullHistoryDetails){
                echo "<h4 style='color: red; text-align: center; margin-top: 50px;'>Form not filled yet by receptionist or doctor.</h4>";
            }
            function __printTableNutritional($args){
                extract($args);
                if(isset($fullHistoryDetails) && $fullHistoryDetails ){
                    if(isset($title)){
                        echo "<h6 style='background: #003366; color: #fff; padding: 2px; width: 100%;'>{$title}</h6>";    
                    }
                    foreach($fullHistoryDetails as $key => $value){
                        if (isset($sort)) {
                            $value = (array)($value);
                            uksort($value, function ($a, $b) use ($sort) {
                                return array_search($a, $sort) - array_search($b, $sort);
                            });
                        }
                        echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$key}</p>";

                        if(isset($statusCheck)){
                            $yesOrNo = reset(array_values($statusCheck));
                            if($yesOrNo == 'no'){
                                echo "<span>".ucfirst($yesOrNo)."</span>" ;
                                continue;
                            }
                        }

                        if(isset($image) && isset($value->tongue_image) && $value->tongue_image ){ 
                            $img = base_url($value->tongue_image);
                            echo "<img src='{$img}' height='200px' width='100%' />";
                        }

                        echo '<table style="width: 100%; border-collapse: collapse;">';
                        if(isset($column)){
                            $chunk = array_chunk((array)$value, $column, true);
                            foreach($chunk as $chunkValue){

                                echo "<tr>";
                                foreach($chunkValue as $chunkChildkey => $chunkChildValue){
                                    $chunkChildkey = str_replace(['_', 'bracketStart', 'bracketClose'], [' ','(', ')'], $chunkChildkey);
                                    echo  "<td style='border: 1px solid #000; padding: 5px;'>{$chunkChildkey} : {$chunkChildValue}</td>";
                                }
                                echo "</tr>";
                                    
                            }
                            
                        }else{
                            if(isset($axesType) && $axesType == 'x' ){
                                echo '<tr>';
                                
                                foreach($value as $childKey => $childValue){
                                    $childKey = str_replace('_', ' ', ucfirst($childKey));
                                    if(isset($label)){
                                        $childKey = $label[$childKey];
                                    }
                                    echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
                                }
                                echo '</tr>';
                                echo '<tr>';
                                foreach($value as $childKey => $childValue){

                                    if(isset($medicine)){
                                        $childValue = preg_replace('/^.*?__/', '', $childValue);
                                    }

                                    if(isset($childValue->dropdown)){
                                        $childValue->dropdown = ucfirst($childValue->dropdown);
                                    }
                                    if(isset($childValue->dropdown)){
                                        $childValue->dropdown = ucfirst($childValue->dropdown);
                                        if(!$childValue->dropdown){$childValue->dropdown = '---'; }
                                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
                                    }else{
                                        if(is_array($childValue) || is_object($childValue) ){
                                            if(isset($multiListType) ){
                                                $ul = "<ul>";
                                                foreach($childValue as $valueList){
                                                    $ul .= "<li>{$valueList}</li>";
                                                }
                                                $ul .= "</ul>";
                                                $childValue = $ul;
                                            }else{
                                                $childValue = implode('<br/>', $childValue);
                                            }
                                        }

                                        if(!$childValue){$childValue = '---'; }
                                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                                    }
                                }
                                echo '</tr>';
    
                            }else{
                                foreach($value as $childKey => $childValue){
                                    if(isset($image) && isset($childKey) && $childKey == 'tongue_image'){ 
                                        continue;
                                    }
                                    $childKey = str_replace('_', ' ', ucfirst($childKey));
                                    if(isset($childValue->dropdown)){
                                        $childValue->dropdown = ucfirst($childValue->dropdown);
                                    }
                                    echo '<tr>';
                                    if(isset($label)){
                                        $childKey = $label[$childKey];
                                    }
                                    echo "<td style='border: 1px solid #000; padding: 5px;'><strong>{$childKey}</strong></td>";
                                    if(isset($childValue->dropdown)){
                                        
                                        $childValue->dropdown = ucfirst($childValue->dropdown);
                                        if(!$childValue->dropdown){$childValue->dropdown = '---'; }
                                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->dropdown}</td>";
                                    }else{
                                        if(is_array($childValue) || is_object($childValue) ){
                                            if(isset($multiListType) ){
                                                $ul = "<ul>";
                                                foreach($childValue as $valueList){
                                                    $ul .= "<li>{$valueList}</li>";
                                                }
                                                $ul .= "</ul>";
                                                $childValue = $ul;
                                            }else{
                                                $childValue = implode('<br/>', $childValue);
                                            }
                                        }
                                        if(!$childValue){$childValue = '---'; }
                                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue}</td>";
                                    }
                                    if(isset($childValue->remark)){
                                        if(!$childValue->remark){$childValue->remark = '---'; }
                                        echo "<td style='border: 1px solid #000; padding: 5px;'>{$childValue->remark}</td>";
                                    }
                                    echo '</tr>';
                                }
    
                            }
    
                        }
                        echo '</table>';    
                        
                    }
                }    
            }
            if($fullHistoryDetails){

                __printTableNutritional([ 'title' => 'Diet History (आहार इतिहास)',  
                                        'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['diet_history']??[]]);
                                        
                __printTableNutritional([ 'title' => 'Medical History (please give full details)',  
                                        'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['Medical_History']??[]]);

                __printTableNutritional([ 'title' => 'Remarks',  
                                        'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['NutritionalAssessmentForm']??[]]);                        
                                        
                // __printTableNutritional([ 'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['medicalLabels']??[] ]);


                $medicalLabels = [
                    '• Are you allergic to any food or drink? <br> (क्या आपको किसी भोजन या पेय से एलर्जी है)?',
                    '• Do you take any vitamins, minerals and/or food supplements? <br> (क्या आप कोई विटामिन, खनिज और/या भोजन अनुपूरक लेते हैं)?',
                    '• Have you had any major injuries, hospitalizations, or operations? <br> (क्या आपको कोई बड़ी चोट लगी है, अस्पताल में भर्ती होना पड़ा है या ऑपरेशन हुआ है)?',
                    '• Do you have any chronic illnesses? <br> (क्या आपको कोई पुरानी बीमारी है)?',
                    '• Do you take any medications on a regular basis? <br> (क्या आप नियमित रूप से कोई दवा लेते हैं?)?',
                    '• Have you ever been diagnosed or do you suffer from anxiety? <br> (क्या आपको कभी इसका निदान हुआ है या आप चिंता से पीड़ित हैं)?',
                    '• Have you ever been diagnosed or do you suffer from depression? <br> (क्या आपको कभी इसका निदान हुआ है या आप अवसाद से पीड़ित हैं)?',
                    '• Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? <br> (क्या आपको कभी निदान हुआ है या आप खाने के विकार से पीड़ित हैं, जैसे एनोरेक्सिया, बुलिमिया, या अत्यधिक खाना)?'
                ]; 

                __printTableNutritional(['title' => 'General Question', 'fullHistoryDetails' => $fullHistoryDetails['General_Question']['general']??[], 'label' => $medicalLabels]);
                
                __printTableNutritional(['title' => 'General Question Remark', 'fullHistoryDetails' => $fullHistoryDetails['General_Question']['generalQuestion']??[]]);    
                
                __printTableNutritional([ 'fullHistoryDetails' => $fullHistoryDetails['General_Question']['about_patient']??[]]);


                // __printTableNutritional([ 'title' => 'Covid-19 Mandatory Self Declaration Form',  'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['covid19Mandatory']??[], 'axesType' => 'x' ]);
                // $covid19Travel =  [
                //     '• History of travel In the recent one month nationally and internationally? <br> हाल के एक महीने में राष्ट्रीय और अंतरराष्ट्रीय स्तर पर यात्रा का इतिहास?',
                //     '• Any contact history with a person who had returned from foreign country? If Yes, please specify. <br> विदेश से लौटे किसी व्यक्ति से कोई संपर्क इतिहास? यदि हां, तो कृपया निर्दिष्ट करें।',
                //     '• Purpose of your visit: For consultation, Patient attendant/other reason? <br> आपकी यात्रा का उद्देश्य: परामर्श, रोगी परिचारक/अन्य कारण के लिए?',
                //     '• Have you come in contact with the covid-19 positive patient in last one month? <br> क्या आप पिछले एक महीने में कोविड-19 पॉजिटिव मरीज के संपर्क में आए हैं?',
                //     '• Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify. <br> क्या आप पिछले 14 दिनों में किसी सभा में शामिल हुए हैं या किसी भीड़ भरे बाज़ार में गए हैं? यदि आप, कृपया निर्दिष्ट करें।',
                //     '• Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify. <br> क्या आप आने से पहले अपनी रोग प्रतिरोधक क्षमता बढ़ाने के लिए कोई एहतियाती कदम उठा रहे हैं? यदि आप, कृपया निर्दिष्ट करें।',
                //     '• Kindly share your status of Aarogya Setu app? Red/Orange/Green. I hereby assure that whatever information I have provided is correct and true to the best of my knowledge. <br> कृपया आरोग्य सेतु ऐप की अपनी स्थिति साझा करें? लाल/नारंगी/हरा। मैं इसके द्वारा आश्वस्त करता हूं कि मैंने जो भी जानकारी प्रदान की है वह मेरी सर्वोत्तम जानकारी के अनुसार सही और सत्य है।'
                // ];

                // __printTableNutritional([ 'title' => 'COVID 19 Travel History (कोविड 19 यात्रा इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Nutritional_Assessment_Form']['covid19Travel']??[], 'label' => $covid19Travel ]);

                __printTableNutritional([ 'title' => 'Tongue(जीभ)', 'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['tongueList']??[], 'image' => true ]);



                __printTableNutritional([ 'title' => 'Pulse(नाडी)',  'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['pulse']??[], 'axesType' => 'x' ]);

                __printTableNutritional([ 'title' => 'Tongue Pulse Remarks', 'fullHistoryDetails' => $fullHistoryDetails['Tongue_Pulse_Eyes_Nails']['Tongue']??[] ]);


                __printTableNutritional([ 'title' => 'Chief Complaints (मुख्य शिकायतें)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['Chief_Complaints']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
               
                __printTableNutritional([ 'title' => 'History of Present illness (वर्तमान बीमारी का इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['HistoryOfPresent']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);

                __printTableNutritional([ 'title' => 'Past Medical History (पिछला मेडिकल इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['PastMedicalHistory']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
               
                __printTableNutritional([ 'title' => 'Surgeries', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['Surgeries']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);

                __printTableNutritional([ 'title' => 'Allergies', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['Allergies']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
                
                //__printTableNutritional([ 'title' => 'Medication History (दवा का इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['MedicationHistory']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
                __printTableNutritional([ 'title' => 'Medication History (दवा का इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['MedicationHistory']??[], 'axesType' => 'x', 'multiListType' => 'ul','summary_remark' => $fullHistoryDetails['patientHistory']['summary_remark']??[] ]);
                
                __printTableNutritional([ 'title' => 'Previous Hospitalisation (पिछला अस्पताल में भर्ती)', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['PreviousHospitalisation']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
                
                __printTableNutritional([ 'title' => 'धरण/कोडी/Duration', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['Dharan']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);
                
                __printTableNutritional([ 'title' => ' Gynaec/OBS History(स्त्री रोग/ओबीएस इतिहास) ', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['gynaec_history']??[], 'axesType' => 'x', 'multiListType' => 'ul' ]);

                __printTableNutritional([ 'title' => ' Patient History Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Patient_Full_History']['patientHistory']??[] ]);

                __printTableNutritional([ 'title' => 'Garbh Sanskar History (गर्भ संस्कार इतिहास)', 'fullHistoryDetails' => $fullHistoryDetails['Garbh_Sanskar_History']['garbh_sanskar']??[], 'column' => 3, 'statusCheck' => $fullHistoryDetails['Garbh_Sanskar_History']['radio-grabhFill'] ]);

                /*  checkmarks  */

                $gastroenterology = [
                    'gastroenterology' => [
                        'label'       => 'Gastroenterology/Digestion/Excreatory System (गैस्ट्रोएंटरोलॉजी/पाचन/उत्सर्जन प्रणाली)',
                        'checkNames' => [
                            'hyperacidity' => 'Hyperacidity', 'heart_burn' => 'Heart burn', 'ulcer' => 'Ulcer', 'gerd' => 'GERD', 'gastritis' => 'Gastritis', 'ibs' => 'IBS', 'loss_of_appetite' => 'Loss of appetite', 'pain_abdomen' => 'Pain Abdomen Area', 'nausea' => 'Nausea', 'vomiting' => 'Vomiting', 'bloating' => 'Bloating', 'swollen_belly' => 'Swollen Belly', 'indigestion' => 'Indigestion', 'constipation' => 'Constipation', 'loose_stool' => 'Loose Stool'
                        ],
                        'remarks' => true
                    ],
                    'pulmonary_system' => [
                        'label'       => 'Pulmonary System(फुफ्फुसीय प्रणाली)',
                        'checkNames' => [
                            'shortness_of_breath' => 'Shortness of breath', 'fever' => 'Fever', 'cough' => 'Cough', 'chest_pain_dull' => 'Chest Pain Dull', 'fatigue' => 'Fatigue', 'asthma' => 'Asthma', 'pleural_effusion' => 'Pleural Effusion', 'crackles' => 'Crackles', 'wheeze' => 'Wheeze', 'rhonchi' => 'Rhonchi'
                        ],
                        'remarks' => true
                    ],
                    'cardiac_system' => [
                        'label'       => 'Cardiac System (हृदय प्रणाली)',
                        'checkNames' => [
                            'murmurs_gallops_arrhythmias_friction_rub' => 'Murmurs, Gallops, Arrhythmias, Friction Rub Sounds', 'chest_pain_discomfort' => 'Chest Pain & Discomfort', 'upper_back_neck_pain_stiffness' => 'Upper Back Pain & Neck Pain or Stiffness', 'dizziness' => 'Dizziness', 'sweating' => 'Sweating', 'cyanosis' => 'Cyanosis', 'palpitations' => 'Palpitations', 'trouble_breathing' => 'Trouble Breathing', 'weakness' => 'Weakness'
                        ],
                        'remarks' => true
                    ],
                    'dermatological' => [
                        'label'       => 'Dermatological Examination (त्वचाविज्ञान परीक्षण)',
                        'checkNames' => [
                            'color_of_skin' => 'Color of skin', 'itching' => 'Itching', 'discharge' => 'Discharge', 'lesion' => 'Leision', 'dry' => 'Dry', 'rashes' => 'Rashes', 'scales' => 'Scales', 'peeling_skin' => 'Peeling Skin'
                        ],
                        'remarks' => true
                    ],
            
                    'nervous_system' => [
                        'label'       => 'Nervous System Examination (तंत्रिका तंत्र परीक्षा)',
                        'checkNames' => [
                            'reflexes' => 'Reflexes', 'cn_anomaly' => 'CN Anomaly', 'any_hemiparesis' => 'Any Hemiparesis', 'motor_functions' => 'Motor Functions', 'anxiety' => 'Anxiety', 'depression' => 'Depression', 'headache' => 'Headache', 'sensory_dysfunction' => 'Sensory Dysfunction', 'conciousness' => 'Conciousness'
                        ],
                        'remarks' => true    
                    ],
            
                    'urinary_system' => [
                        'label'       => 'Urinary System   (मूत्र प्रणाली)',
                        'checkNames' => [
                            'uti' => 'UTI', 'burning_in_urine' => 'Burning In Urine', 'incontinence' => 'Incontinence', 'urine_output_low_or_nill' => 'Urine Output Low Or Nill', 'blood_in_urine' => 'Blood in Urine', 'lower_abdomen_pain_radiating_to_back' => 'Lower Abdomen Pain Radiating to back', 'edema' => 'Edema', 'puffy_eyes' => 'Puffy Eyes', 'nausea' => 'Nausea', 'anaemia' => 'Anaemia', 'frothy_urine' => 'Forthy Urine'
                        ],
                        'remarks' => true    
                    ]
                ]; 


                
                foreach($gastroenterology as $key => $value){
                    if(isset($fullHistoryDetails['Gastroenterology_Digestion'][$key])){
                        echo "<h6 style='background: #003366; color: #fff; padding: 2px; width: 100%;'>{$value['label']}</h6>";
                        foreach($fullHistoryDetails['Gastroenterology_Digestion'][$key] as $childKeys => $childValues ){
                            echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$childKeys}</p>";
                            echo '<table style="width: 100%; border-collapse: collapse;">';
                            foreach(array_chunk($value['checkNames'], 5, true) as $chunkKey => $chunkValue ){
                                echo '<tr>';
                                foreach($chunkValue as $childKey => $childValue){
                                    echo "<td style='border: 1px solid #222; padding: 5px;'>";
                                    $check = " <span style='color: #dc3545;'>&#10005;</span>";
                                    if(isset($childValues->$childKey)){
                                        $check = " <span style='color: #28a745;'>&#10004;</span>";
                                    }    
                                    echo "{$childValue} {$check}";
                                    echo "</td>";    
                                }
                                echo '</tr>';
                            }
                            echo '</table>';
    
                        }
                    }
                }

                __printTableNutritional([ 'title' => ' Gastroenterology Digestion Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Gastroenterology_Digestion']['Gastroenterology']??[] ]);

               $investigationRequired = [
                    'LIVER FUNCTION TEST - LFT' => [
                            'Total Bilirubin','Direct Binrubin,Indirect Bilirubin',
                            'Total Protein', 'Albumin', 'SGOT (Serum Glutamic Oxalocetic Transaminase) Ast (Aspartate Transaminase)',
                            'SGPT (Serum Glutamate Pyruvate Transaminase) Alt (Alanine Transaminase)','Alkaline Phosphates', 
                            'GGT (Gamma Glutamyl Transferase)' ,
                            'Remarks'
                        ],
                    'UPID PROFILE' => [
                        'S. Cholesterol', 'S. Triglycerides', 'HDL Cholesterol', 'LDL Cholesterol'
                    ],
                    'RENAL TEST' => [
                        'Renal Function Test - RFT' => [
                            'Creatinine', 'Blood Uria', 'Uric Acid', 'Albumin-Globulin  Ratio'
                        ],
                        'Serum Electrolytes' => [
                            'Sodium (Na)', 'Potassium (K)', 'Chloride (Cl)', 'Magnesium (Mg)', 'iPTH'
                        ],
                        'GFR' => [],
                        '24HR URINE PROTEIN' => [],
                        'MICRO ALBUMINURIA' => []
                    ],
                    'URINE EXAMINATION' => [
                        'Routine Examination' => [
                            'Colour', 'PH','Ketone Bodies','Glucose','Proteins','Blood','Epithelial Cells',
                            'Pus Cells', 'RBC (Red Blood Cells)','Crystals'
                        ],
                        'URINE CULTURE' => [],
                        'UPT - URINE PREGENCY TEST' => [],
                        'Remarks'
                    ],
                    'DIABETES' => [
                        'C-Peptide', 'FBS, PP,RBS', 'HbA,C', 'Fructosamine', 'Urine - (Sugar - Ketone Bodies)'
                    ],
                    'CARDIOLOGY' => [
                        'Apolipoprotein Al & B', 'HS-cRP', 'CPK-MB', 'Lipe Protein (a)', 'Troponine I& T', 'PTI','- S. Triglycerides - HDL - LDL',
                        'ECG', 'Echocardiography', 'TMT', 'Angiography'
                    ],
                    'RHEUMATOLOGY/AUTOIMMUNE DISORDER' => [
                        'Anti-CCP (Anti-Cyclic Citrullinated Peptide)','ANA (Anti Nuclear Antibody)','CRP C-Reactive Protein - Qualitative / Quantitative',
                        'ESR', 'HLAB27', 'Rheumatoid Factor (RF) - Qualitative I Qualitative', 'Uric Acid', 'C3 & C4 Complement'
                    ],
                    'Prostate' => [
                        'PSA', 'Uroflowmetry'
                    ],
                    'STOOL  EXAMINATION' => [
                        'Routine' => [
                            'Colour', 'Consistency', 'Odour', 'Presence Of Mucus', 'Stool For Occult Blood','Bile',
                            'WBC', 'PH', 'Ova Cyst'
                        ],
                        'Culture - Find Out Bacteria Immunology - IgM/gG' => [
                            'Torch - Toxoplasma - Rubella - CMV (Cytomegalovirus) - Herpes - Zika Virus',
                            'Chikunguniya gG I gM', 'Hepatitis NB/C/D/E', 'AFP (alpha-fetoprotein)', 'HIV',
            
                        ]
                    ],
                    'HORMONE PROFILE' => [
                        'LH', 'FSH','Prolactin', 'Estradiol','Testosterone', 'Progesterone', 'AMH',
                        'B-HCG'
                    ],
                    'ENDOCRINOLOGY' => [
                        'TSH,T3, T4', 'Anti TPO', 'Thyroglobulin', 'AMH','PTH'
                    ],
                    'RADIOLOGY' =>  [
                        'ISG - Whole Abdomen (TAS) - Transvaginal (TVS)', 'Follicular Study',
                        'Colour Doppler', 'Echocardiography', 'Biopsy (small / Large)', 'FNAC',
                        'Pap Smear', 'CT - Scan', 'MRI', 'Pet Scan', 'Colonoscopy', 'Sigmoidoscopy',
                        'AFP (alpha-fetoprotein)', 'EEG', 'MRCP', 'FIBROSCAN', 'DTPA Scan for Kidneys'
                    ]
            
            
            ];
            
            
            
            echo "<h6 style='background: #003366; color: #fff; padding: 2px; width: 100%;'>Investigation (Blood / Urine Culture) (जांच (रक्त/मूत्र संस्कृति)</h6>";
            
            foreach($fullHistoryDetails['Investigation']['investigation_required'] as $keyInvestigate => $valueInvestigate ){
                //pre($valueInvestigate->RENAL_TEST);
                echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$keyInvestigate}</p>";
                echo '<table style="width: 100%; border-collapse: collapse;">'; 
                foreach(array_chunk($investigationRequired, 3, true) as $key => $value){
                    echo "<tr>";
                    foreach($value as $childKey => $childValue){
                        $firstKeyName = str_replace(' ','_', $childKey);
                        echo "<td ><span style='color: #17a2b8;' >{$childKey}</span>";
                        echo "<div>";
                        foreach($childValue as $subchildKey => $subChildValue){
                            $secondKeyName = str_replace(' ','_', $subchildKey);
                            echo "<div>";
                            if(is_string($subChildValue)){
                                $check = " <span style='color: #dc3545;'>&#10005;</span>";
                                if(isset($valueInvestigate->$firstKeyName) && in_array($subChildValue,  $valueInvestigate->$firstKeyName) ){
                                    $check = " <span style='color: #28a745;'>&#10004;</span>";
                                }
                                if($subChildValue == 'Remarks'){
                                    echo "Remarks : <br />";
                                    if(isset($valueInvestigate->$firstKeyName->remark)){
                                        echo "<p>{$valueInvestigate->$firstKeyName->remark}</p>";
                                    }
                                }else{
                                    echo $subChildValue . " " . $check;
                                }
                            }else{
                                $check = " <span style='color: #dc3545;'>&#10005;</span>";
                                if(isset($valueInvestigate->$firstKeyName->$secondKeyName) && $valueInvestigate->$firstKeyName->$secondKeyName == $subchildKey ){
                                    $check = " <span style='color: #28a745;'>&#10004;</span>";
                                }
                                echo "<div style='color: blue;'>{$subchildKey} {$check}</div>";
                                echo "<div>";
                                foreach($subChildValue as $ulLi => $ulLiValue){
                                    
                                    $check = " <span style='color: #dc3545;'>&#10005;</span>";
                                    if(isset($valueInvestigate->$firstKeyName->$secondKeyName->child) && in_array($ulLiValue,  $valueInvestigate->$firstKeyName->$secondKeyName->child) ){
                                        $check = " <span style='color: #28a745;'>&#10004;</span>";
                                    }
            
                                    echo "<div>{$ulLiValue} {$check}</div>";
                                }
                                echo "</div>";
                            }
                            echo '</div>';
                        }
                        echo "</div>";
                        echo "</td>";
                        // echo '</tr>';
                    }
                    echo "</tr>";
                }
                echo "</table>";
            }

            __printTableNutritional([ 'title' => ' Investigation Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Investigation']['investigationRequiredRecord']??[] ]);    
            __printTableNutritional([ 'title' => ' Balance disorders (संतुलन विकार)', 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['Balance_disorders']??[], 'axesType' => 'x']);
            __printTableNutritional([ 'title' => ' Balance disorders Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['balanceDisorder']??[] ]);
            __printTableNutritional([ 'title' => 'Coordination (समन्वय) ', 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['coordinatien']??[], 'axesType' => 'x']);

            __printTableNutritional([ 'title' => ' Pain Scale' , 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['pain_scale']??[], 'axesType' => 'x']);

            echo "<h6 style='background: #003366; color: #fff; padding: 2px; width: 100%;'>Pain Scale</h6>";

            $painScales = [
                'no_pain' => [
                    'label' => 'No Pain (कोई दर्द नहीं)',
                    'range' => '0',
                ],
                'mild' => [
                    'label' => 'Mild (हल्का)',
                    'range' => '1-3',
                    'name' => 'mild'
                ],
                'moderate_severe' => [
                    'label' => 'Moderate Severe (मध्यम गंभीर)',
                    'range' => '4-6',
                    'name' => 'moderate_severe'
                ],
                'very_severe' => [
                    'label' => 'Very Severe (कड़ी से कड़ी)',
                    'range' => '7-9',
                    'name' => 'very_severe'
                ],
                'worst_possible' => [
                    'label' => 'Worst Possible (सबसे ख़राब संभव)',
                    'range' => '10',
                    'name' => 'worst_possible'
                ]
            ];

            foreach($fullHistoryDetails['Balance_disorders']['pain_scale'] as $key => $value){
                echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$key}</p>";
                echo '<table style="width: 100%; ">';
                echo     '<tbody>';
                            foreach ($painScales as $kewy => $painScale){
                                echo "<tr>";
                                echo     "<td style='border: 1px solid #000; width: 40%;'><b>{$painScale['label']}</b></td>";
                                echo     "<td style='border: 1px solid #000; text-align: center;'>{$painScale['range']}</td>";
                                
                                $check = " <span style='color: #dc3545;'>&#10005;</span>";
                                if(in_array($kewy, array_keys((array)$value)) ){
                                    
                                    $check = "<span style='color: #28a745;'>&#10004;</span>";
                                }
                                echo  "<td style='border: 1px solid #000; text-align: center;'>{$check}</td>";
                            }
                echo    '</tbody>';
                echo '</table>';
            }

            
            __printTableNutritional([ 'title' => 'Diagnosis' , 'fullHistoryDetails' => $fullHistoryDetails['Balance_disorders']['diagnisis']??[], 'axesType' => 'x', 'sort' => ['provisional_Diagnosis', 'final_Diagnosis', 'line_treatment']]);

            //__printTableNutritional([ 'title' => 'Treatment (इलाज)' , 'fullHistoryDetails' => multipleJsonRecord($fullHistoryDetails['Treatment'])??[], 'axesType' => 'x', 'medicine' => true, 'sort' => ['medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks'] ]);
            __printTableNutritional([ 'title' => 'Treatment (इलाज)' , 'fullHistoryDetails' => $fullHistoryDetails['Treatment']['Treatment_Medicine']?? [], 'axesType' => 'x', 'medicine' => true, 'sort' => ['medicine', 'qty', 'Dosage', 'Frequency', 'Days', 'Remarks'] ]);

            __printTableNutritional([ 'title' => ' Treatment Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Treatment']['Treatment']??[] ]);

            // __printTableNutritional([ 'title' => 'Panchkarma Therapies (पंचकर्म चिकित्सा)' , 'fullHistoryDetails' => multipleJsonRecord($fullHistoryDetails['Panchkarma_Therapies'])??[], 'axesType' => 'x', 'medicine' => true, 'sort' => ['Therapy', 'qty', 'Therapist'] ]);

            __printTableNutritional([ 'title' => 'Panchkarma Therapies (पंचकर्म चिकित्सा)' , 'fullHistoryDetails' => $fullHistoryDetails['Panchkarma_Therapies']['Panchkarma_Therapies']??[], 'axesType' => 'x', 'medicine' => true, 'sort' => ['Therapy', 'qty', 'Therapist'] ]);

            __printTableNutritional([ 'title' => ' Panchkarma Therapies Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Panchkarma_Therapies']['panchKarmaCurrent']??[] ]); 



            echo "<h6 style='background: #003366; color: #fff; padding: 2px; width: 100%;'>Ayurvedic Therapies (Panchkarmas & Upkarmas)</h6>";

            foreach($fullHistoryDetails['Ayurvedic_Therapies']['Ayurvedic_Therapies'] as $key => $value){
                echo "<p style='background: #36454F; color: #fff; padding: 2px; font-size: 10px;'>{$key}</p>";
                echo '<table style="width: 100%; ">';
                echo     '<tbody>';
                            foreach($value as $childKey => $childValue){
                                echo "<tr>";
                                $childKey = str_replace('_', ' ', ucfirst($childKey));
                                echo "<td  style='color: #17a2b8 ' ><b>{$childKey}</b></td>";
                                echo "</tr>";
                                foreach($childValue as $subChildKey => $subChildValue){
                                    $subChildKey = str_replace('_', ' ', ucfirst($subChildKey));
                                    echo "<tr>";
                                        echo "<td><span>{$subChildKey}</span></td>";
                                        echo "<td>:</td>";
                                        echo "<td><span>{$subChildValue}</span></td>";
                                    echo "</tr>";
                                }
                            }
                echo    '</tbody>';
                echo '</table>';
            }

            __printTableNutritional([ 'title' => ' Ayurvedic Therapies Remarks ', 'fullHistoryDetails' => $fullHistoryDetails['Ayurvedic_Therapies']['AyurvedicTherapies']??[] ]); 



        }


        
        ?>
            <div style="margin-top: 100px;"></div>
            <p style="font-size: 10px;" >I hereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge.
                "If I am an asymptomatic carrier or an undiagnosed patient with covid-19, Iknow it may endanger doctors and Hospital staff. It is my responsibility to take appropriate precaution and to follow the protocols prescribed by them. Ialso know that"
                I may get an infection from the clinic or form a doctor and Iwill take every precaution to prevent this from happening but
                Iwill not at all hold Doctors and clinic staff accountable if such infection occurs to me or my accompanying persons.
            </p>
            <div class="row">
                <h5 style="text-align: right;">Patient Signature</h5>
            </div>
            <div style="page-break-before: always;"></div>
            <div style='margin-top:10px;'>
                <div style='color: white; background: black; padding: .5px'>
                <h4 style='margin: 10px;'>Amount Sheet</h4>
                </div>
                <table style="width: 100%; text-align: center;">
                <tbody>
                    <tr>
                        <td style='height: 50px; text-transform: uppercase;'>Date</td>
                        <td style='height: 50px; text-transform: uppercase;'>Amount</td>
                        <td style='height: 50px; text-transform: uppercase;'> Discount (%age)</td>
                        <td style='height: 50px; text-transform: uppercase;'>REC Payment</td>
                        <td style='height: 50px; text-transform: uppercase;'>Payment Mode</td>
                    </tr>
                    <?php 
                        for($i = 0;$i < 10;$i++){
                            echo "<tr>";
                            for($j = 0;$j < 5;$j++){
                            echo "<td style='height: 50px; border: 1px solid #222;'></td>";
                            }

                            echo "</tr>";
                        }
                    ?> 
                </tbody>
                </table>
            </div>


        </div>
        
    </div>
</body>
</html>