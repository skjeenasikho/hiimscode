<?php 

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
                'uti' => 'UTI', 'burning_in_urine' => 'Burning In Urine', 'incontinence' => 'Incontinence', 'urine_output_low_or_nill' => 'Urine Output Low Or Nill', 'blood_in_urine' => 'Blood in Urine', 'lower_abdomen_pain_radiating_to_back' => 'Lower Abdomen Pain Radiating to back', 'edema' => 'Edema', 'puffy_eyes' => 'Puffy Eyes', 'nausea' => 'Nausea', 'anaemia' => 'Anaemia', 'frothy_urine' => 'Forthy Urine', 'High_Frequency' => 'High Frequency'
            ],
            'remarks' => true    
        ]
    ];
    $Gastroenterology = $details; 
    $gastroPastHistory = $pastHistory;    
    visitHistory(['visitHistory' => $pastHistory, 'allCheckBox' => true, 'allLabels' => $gastroenterology ]);
    ?>
    <section>
    <?php 
        foreach($gastroenterology as $key => $value){ ?>
            <label class="w-100"><b><?= $value['label'] ?></b></label>
            <div class="row border-bottom mb-2 m-0">
                <?php 
                     $checkname = array_chunk($value['checkNames'], 3, true);
                     foreach($checkname as $keyCheck =>  $valueCheck) { ?>
                        <div class="col">
                            <?php foreach($valueCheck as $keylabel => $valueName){ 
                                    $checked = isset($Gastroenterology[$key][$keylabel])?'checked':''; ?>
                                    <div class="m-1">
                                        <input type="checkbox" name="<?= "{$key}[{$keylabel}]" ?>" id="<?= $key.'-'.$keylabel ?>" value="Yes" <?= $checked ?> />
                                        <label for="<?= $key.'-'.$keylabel ?>"><?= $valueName ?></label>
                                    </div>
                            <?php } ?>
                        </div>
                <?php } ?>

            </div>
        <?php } ?>
         <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='Gastroenterology[summary_remark]' rows="1" class='form-control m-0'><?= ($Gastroenterology['Gastroenterology']['summary_remark']?? '') ?></textarea>
    </div>
    </section>


