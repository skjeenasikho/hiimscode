
<?php 
    $fields = [
        'Agent_Name' => [
            'type' => 'text', 'label' => 'Agent Name', 'required' => false 
        ],
        'Enquiry_No' => [
            'type' => 'text', 'label' => 'Enquiry No', 'required' => false 
        ],
        'Patient_Name' => [
            'type' => 'text', 'label' => 'Patient Name', 'required' => false 
        ],
        'Patient_Age' => [
            'type' => 'text', 'label' => 'Patient Age', 'required' => false 
        ],
        'Weight' => [
            'type' => 'text', 'label' => 'Weight', 'required' => false 
        ],
        'Height' => [
            'type' => 'text', 'label' => 'Height', 'required' => false  
        ],
        'Marital_Status' => [
            'type' => 'radio', 'label' => 'Marital Status', 'required' => false,
            'radio_name' => ['Married', 'Unmarried']
        ],
        'Duration_of_Marriage' => [
                'type' => 'text', 'label' => 'Duration of Marriage', 'required' => false
        ],
        'Addiction' => [
            'type' => 'radio', 'label' => 'Addiction', 'required' => false,
            'radio_name' => ['Tea', 'Coffee', 'Alcohol', 'Tobacco', 'Other:']
        ],
        'Menarche_bracketStartMenses_StartbracketClose' => [
            'type' => 'text', 'label' => 'Menarche (Menses Start)', 'required' => false
        ],
        'L_M_P_bracketStartLast_Menses_DatebracketClose' => [
            'type' => 'date', 'label' => 'L.M.P. (Last Menses Date)', 'required' => false
        ],
        'Period_cycle' => [
            'type' => 'text', 'label' => 'Period cycle', 'required' => false
        ],
        'Duration_of_Bleeding' => [
            'type' => 'text', 'label' => 'Duration of Bleeding', 'required' => false
        ],
        'Frequency' => [
            'type' => 'radio', 'label' => 'Frequency', 'required' => false,
            'radio_name' => ['Mild', 'Moderate', 'Heavy', 'Very Heavy', 'Clots', 'Other:']
        ],
        'Infertility' => [
            'type' => 'radio', 'label' => 'Infertility', 'required' => false,
            'radio_name' => ['Primary', 'Secondary', 'Other:']
        ],
        'Marital_History' => [
            'type' => 'text', 'label' => 'Marital History', 'required' => false
        ],
        'How_long_couple_trying_for' => [
            'type' => 'text', 'label' => 'How long couple trying for?', 'required' => false
        ],
        'Contraceptive' => [
            'type' => 'text', 'label' => 'Contraceptive', 'required' => false
        ],
        'Sexual_History' => [
            'type' => 'radio', 'label' => 'Sexual History', 'required' => false,
            'radio_name' => ['Active', 'Inactive', 'Other:']
        ],
        'Physical_bracketStartIntimation_frequencybracketClose' => [
            'type' => 'text', 'label' => 'Physical Intimation(frequency)', 'required' => false
        ],
        'Pain_during_intercourse_bracketStartstart/endbracketClose_Yes/No_with_remarks' => [
            'type' => 'text', 'label' => 'Pain during intercourse (start/end) Yes/No with remarks', 'required' => false
        ],
        'Early_Discharge' => [
            'type' => 'radio', 'label' => 'Early Discharge', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Partner_satisfaction' => [
            'type' => 'radio', 'label' => 'Partner satisfaction', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Lubricants' => [
            'type' => 'radio', 'label' => 'Lubricants', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Burning/Irritation_during' => [
            'type' => 'radio', 'label' => 'Burning/Irritation during', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'G-Gravida' => [
            'type' => 'text', 'label' => 'G-Gravida', 'required' => false, 'p' => 'Ab tak mahila kitni baar pregnant hui'
        ],
        'P-Para' => [
            'type' => 'text', 'label' => 'P-Para', 'required' => false, 'p' => 'Ab tak mahila ne kitni baar 37 week ke baad baby ko janam dia'
        ],
        'L-Living_children' => [
            'type' => 'text', 'label' => 'L-Living children', 'required' => false, 'p' => 'Ab tak mahila ke kitne baby jivit hai is dunia mai'
        ],
        'A-Abortion' => [
            'type' => 'text', 'label' => 'A-Abortion', 'required' => false, 'p' => 'Ab tak kitni baar mahila ko garbhpaat 20 week se pehle ho gaya'
        ],
        'Bp/Sugar/f_tube/thryoid/Sexaul_Disease/Others' => [
            'type' => 'text', 'label' => 'Bp/Sugar/f.tube/thryoid/Sexaul Disease/Others', 'required' => false
        ],
        'Past_Surgical_History' => [
            'type' => 'text', 'label' => 'Past Surgical History', 'required' => false
        ],
        'Past_Medicial_History' => [
            'type' => 'text', 'label' => 'Past Medicial History', 'required' => false
        ],
        'Treatment' => [
            'type' => 'radio', 'label' => 'Treatment', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'IVF' => [
            'type' => 'radio', 'label' => 'IVF', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'IUI' => [
            'type' => 'radio', 'label' => 'IUI', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Current_Medication' => [
            'type' => 'text', 'label' => 'Current Medication', 'required' => false
        ],
        'Family_History' => [
            'type' => 'text', 'label' => 'Family History', 'required' => false
        ],
        'Male_History' => [
            'type' => 'text', 'label' => 'Male History', 'required' => false
        ],
        'Name' => [
            'type' => 'text', 'label' => 'Name', 'required' => false
        ],
        'Age' => [
            'type' => 'text', 'label' => 'Age', 'required' => false
        ],
        'Occupation' => [
            'type' => 'text', 'label' => 'Occupation', 'required' => false
        ],
        'Addiction_bracketStartSurgical_HistorybracketClose' => [
            'type' => 'text', 'label' => 'Addiction (Surgical History)', 'required' => false
        ],
        'Past_Medical_History' => [
            'type' => 'text', 'label' => 'Past Medical History', 'required' => false
        ],
        'Family_history' => [
            'type' => 'text', 'label' => 'Family history', 'required' => false
        ],
        'Frequency_Of_Sex' => [
            'type' => 'text', 'label' => 'Frequency Of Sex', 'required' => false
        ],
        'Erection' => [
            'type' => 'radio', 'label' => 'Erection', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Ejaculation' => [
            'type' => 'radio', 'label' => 'Ejaculation', 'required' => false,
            'radio_name' => ['Yes', 'No', 'Other:']
        ],
        'Lubrication' => [
            'type' => 'text', 'label' => 'Lubrication', 'required' => false
        ],
        'Male_investigation/Female_investigation' => [
            'type' => 'text', 'label' => 'Male investigation/Female investigation', 'required' => false
        ],
        'Report_Remarks' => [
            'type' => 'text', 'label' => 'Report Remarks', 'required' => false
        ],
        'Agent_Remarks' => [
            'type' => 'text', 'label' => 'Agent Remarks', 'required' => false
        ],
        'Diagnose' => [
            'type' => 'text', 'label' => 'Diagnose', 'required' => false
        ],
        'Line_of_Treatment' => [
            'type' => 'text', 'label' => 'Line of Treatment', 'required' => false
        ],
    ];


    $radioGrabhFill = $details['radio-grabhFill'];
    $garbhSanskar   = $details['garbh_sanskar']??[];

    $garbhSanskarFullHistory = multipleJsonRecord($pastHistory);
    ?>
    <div class='card'>
        <div class='card-body py-2' style='background: #10163A;'>
            <div class="form-check" style='top: 4px; margin-bottom: 8px;'>
                <label class="form-check-label text-light" for="gridCheck">
                    Do you want to fill Garbh Sanskar Form
                </label>
                <span class='mx-5' >
                    <input id="radio-grabhFill-1" class="radio-custom" name="radio-grabhFill" type="radio" value='yes' <?php (($radioGrabhFill == 'yes') && print('checked') ); ?> >
                    <label for="radio-grabhFill-1" class="radio-custom-label text-light">Yes</label>
                    <input id="radio-grabhFill-2" class="radio-custom" name="radio-grabhFill" type="radio" value='no' <?php (($radioGrabhFill == 'no') && print('checked') ); ?> >
                    <label for="radio-grabhFill-2" class="radio-custom-label text-light">No</label>
                </span>
            </div>
        </div>
    </div>
    <?php
    if (isset($garbhSanskarFullHistory['garbh_sanskar']) && array_filter($garbhSanskarFullHistory['garbh_sanskar']) && $garbhSanskarFullHistory['garbh_sanskar'] ) {
        foreach ($garbhSanskarFullHistory['garbh_sanskar'] as $dietHistoryKey => $dietHistoryValue) { ?>
            <div class="container-initial position-relative w-100"
                    style="background-color: rgba(0,0,0,.03); box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px; color: #222;">
                <div class="label-section d-flex" style='margin-left: 5px;'>
                    <label class="w-100 p-1 m-0"><b>Visit <?= $dietHistoryKey ?></b></label>
                    <div class="toggleIcon" style="position: absolute;top: 2px;right: 12px; cursor: pointer;">
                        <i class="fa fa-angle-right " style="font-size: 20px;" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="container d-none toggleContent">
                    <div class="row">
                        <?php 
                            foreach($dietHistoryValue as $key => $value){
                                $key = str_replace(['_', 'bracketStart', 'bracketClose'], [' ','(', ')'], $key);
                                echo "<div class='col-md-3 border' style='word-wrap: break-word; overflow-wrap: break-word;'>
                                        <label style='word-wrap: break-word; overflow-wrap: break-word;'>{$key}</label>
                                        <p>{$value}</p>
                                </div>";
                            }
                        ?>
                    </div>
                </div>
            </div>
<?php
        }
    }

    $dNone = ($radioGrabhFill == 'no' || $radioGrabhFill == '' )?'d-none':''; 
    echo "<div class='row m-0 {$dNone}' id='grabhListRow'>";
    foreach($fields as $fieldKey => $fieldValue){
        echo "<div class='col-md-4 border p-3'>";
            echo "<div class='form-group'>";
                echo "<div class='inputLabel'>";
                    echo "<label>{$fieldValue['label']}</label>";
                    if($fieldValue['required']){
                        echo "<span class='error text-danger'>*</span>";
                    }
                    if( isset($fieldValue["p"])){
                        echo "<p>{$fieldValue["p"]}</p>";
                    }
                    echo "<div class='inputField'>";
                        $required = '';
                        if($fieldValue["required"]){
                            $required = 'required';
                        }
                        $inputValue = $garbhSanskar[$fieldKey]??'';
                        if( in_array($fieldValue["type"], ['text','date'])){
                            echo "<input type='{$fieldValue["type"]}' name='garbh_sanskar[{$fieldKey}]' class='form-control' value='{$inputValue}' {$required}> ";
                        }
                        if($fieldValue["type"] == 'radio'){
                            echo "<div class='radioButton'>";
                                foreach($fieldValue["radio_name"]??[] as $radioNameoption){
                                    $forLabel = str_replace(' ','', $radioNameoption);
                                    $inputName = "garbh_sanskar[{$fieldKey}]";
                                    $inputM = $labelM = $dFlex = '';
                                    if( $radioNameoption == 'Other:' ){
                                        $dFlex = 'd-flex';
                                        $inputM = 'margin-top: -6px;';
                                        $inputML = 'margin-left: 2rem;';
                                    }
                                    $otherValue = $checked = '';
                                    if( $inputValue == $radioNameoption ){
                                        $checked = 'checked';
                                    }elseif(!empty($inputValue) && !in_array($inputValue,$fieldValue["radio_name"]??[]) && $inputName == ''){
                                        $checked = 'checked';
                                    }
                                    echo "<div class='radio-group {$dFlex}'>";
                                        echo "<input type='{$fieldValue["type"]}' name='{$inputName}' id='{$forLabel}' $checked class='radioOptions' value='{$radioNameoption}' style='{$inputM}'>";
                                        echo "<label for='{$forLabel}' class='ml-2'>{$radioNameoption}</label>";

                                        if( $radioNameoption == 'Other:' ){
                                            $inputName = "garbh_sanskar[{$fieldKey}_other]";
                                            $otherValue = $garbhSanskar[$fieldKey.'_other']??'';
                                            echo "<input type='text' name='{$inputName}' class='form-control' value='{$otherValue}' style='{$inputML}'>";
                                        }
                                    echo "</div>";

                                }
                            echo "</div>";
                        }
                    echo "</div>";
                echo "</div>";
            echo "</div>";
        echo "</div>";
    }
?>
</div>
