<?php 
$investigationRequired = [
        'LIVER FUNCTION TEST - LFT' => [
                'Total Bilirubin','Direct Binrubin,Indirect Bilirubin',
                'Total Protein', 'Albumin', 'SGOT (Serum Glutamic Oxalocetic Transaminase) Ast (Aspartate Transaminase)',
                'SGPT (Serum Glutamate Pyruvate Transaminase) Alt (Alanine Transaminase)','Alkaline Phosphates', 
                'GGT (Gamma Glutamyl Transferase)' 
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
            'UPT - URINE PREGENCY TEST' => []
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
$investigationRequiredRecord = $details;
$investigationRequiredRecordRamrk = $details;
$radioInvFill = $investigationRequiredRecord['radio-invFill']??'';
$investigationRequiredRecord = $investigationRequiredRecord['investigation_required']??[];
$investigationFullHistory = multipleJsonRecord($pastHistory);


?>

<div class='card'>
    <div class='card-body py-2' style='background: #10163A;'>
        <div class="form-check" style='top: 4px; margin-bottom: 8px;'>
            <label class="form-check-label text-light" for="gridCheck">
                Do you want to fill Investigation Form
            </label>
            <span class='mx-5' >
                    <input id="radio-1" class="radio-custom" name="radio-invFill" type="radio" value='yes' <?php (($radioInvFill == 'yes') && print('checked') ); ?> >
                    <label for="radio-1" class="radio-custom-label text-light">Yes</label>
                    <input id="radio-2" class="radio-custom" name="radio-invFill" type="radio" value='no' <?php (($radioInvFill == 'no') && print('checked') ); ?> >
                    <label for="radio-2" class="radio-custom-label text-light">No</label>
            </span>
        </div>
    </div>
</div>

<?php

if(isset($investigationFullHistory['investigation_required']) && $investigationFullHistory['investigation_required'] ){
    foreach($investigationFullHistory['investigation_required'] as $key => $value){ ?>
        <div class="container-initial position-relative w-100" style="background-color: rgba(0,0,0,.03); box-shadow: rgba(0, 0, 0, 0.02) 0px 1px 3px 0px, rgba(27, 31, 35, 0.15) 0px 0px 0px 1px; color: #222;">
            <div class="label-section d-flex" style='margin-left: 5px;'>
                <label class="w-100 p-1 m-0" ><b>Visit <?= $key ?></b></label>
                <div class="toggleIcon" style="position: absolute;top: 2px;right: 12px; cursor: pointer;">
                    <i class="fa fa-angle-right " style="font-size: 20px;" aria-hidden="true"></i>
                </div>
            </div>
            <div class="container d-none toggleContent">
                <?php 
                    foreach(array_chunk($investigationRequired, 4, true) as $investigationKey => $investigationValue ){
                        echo "<div class='row'>";
                        foreach($investigationValue as $chunkChild => $chunkValue){
                            echo "<div class='col border'>";
                                echo "<label><b>{$chunkChild}</b></label>";
                                foreach($chunkValue as $subChunkChild => $subChunkValue){
                                    echo "<ul class='p-1'>";
                                    if(is_string($subChunkValue)){
                                        $checkMark = "<i class='fa fa-times text-danger'></i>";

                                        $chunkChild = str_replace(' ','_',$chunkChild);
                                        if(isset($value[$chunkChild]) && in_array($subChunkValue, $value[$chunkChild]) ){
                                            $checkMark = "<i class='fa fa-check text-success'></i>";
                                        }
                                        echo "<li>{$subChunkValue} {$checkMark}</li>";
                                        
                                    }elseif(is_array($subChunkValue)){
                                        $checkMark = "<i class='fa fa-times text-danger'></i>";

                                        $subChunkChild_ = str_replace(' ','_',$subChunkChild);
                                        $chunkChild_ = str_replace(' ','_',$chunkChild);
                                        if(isset($value[$chunkChild_][$subChunkChild_]) && is_string($value[$chunkChild_][$subChunkChild_]) && $value[$chunkChild_][$subChunkChild_] == $subChunkChild ){
                                            $checkMark = "<i class='fa fa-check text-success'></i>";
                                        }

                                        echo "<li class='ml-2'><b>{$subChunkChild} {$checkMark}</b>";
                                        if($subChunkValue){
                                            echo "<ul>";
                                            foreach($subChunkValue as $lastChunkKey => $lastChunkValue){
                                                $checkMark = "<i class='fa fa-times text-danger'></i>";
                                                if(isset($value[$chunkChild_][$subChunkChild_]['child']) && in_array($lastChunkValue, $value[$chunkChild_][$subChunkChild_]['child'])  ){
                                                    $checkMark = "<i class='fa fa-check text-success'></i>";
                                                }
                                                echo "<li class='ml-2'>{$lastChunkValue} {$checkMark}</li>";
                                            }
                                            echo "</ul>";
                                        }
                                        
                                        echo "</li>";
                                    }
                                    echo "</ul>";

                                    

                                }
                                if( in_array($chunkChild, ['LIVER_FUNCTION_TEST_-_LFT', 'URINE EXAMINATION']) ){
                                        $remarkName = str_replace(' ','_',$chunkChild);
                                        echo "Remarks: <p>{$value[$remarkName]['remark']}</p>";
                                }
                            echo "</div>";    
                        }
                        echo "</div>";
                    }
                ?>
            </div>
        </div>

<?php
    }
}


?>

<div class="row m-0 <?= ($radioInvFill == 'no' || $radioInvFill == '' )?'d-none':'' ?>" id='investigateListRow'>
    <?php 
        foreach(array_chunk($investigationRequired, 4, true) as $key => $value){
            echo "<div class='col-md-4'>";
                foreach($value as $childKey => $childValue){
                      echo "<div class='investigationList'>";
                      echo "<h6>{$childKey}</h6>";
                      foreach($childValue as $subChild => $subValue){
                        if( is_array($subValue) ){
                        $forWithIdParent = str_replace([' '],['_'],$subChild);
                        $parentName = "investigation_required[".str_replace([' ',],['_'],$childKey)."][$forWithIdParent]";

                        $addRecord = $investigationRequiredRecord[str_replace([' '],['_'],$childKey)][$forWithIdParent]['child']??$investigationRequiredRecord[str_replace([' '],['_'],$childKey)][$forWithIdParent]??'';
                        
                        $findRecord = $investigationRequired[$childKey][$subChild];
                        
                        $parentChecked = "";
                        

                        if( is_array($addRecord) ){
                            $parentChecked = (count($addRecord) == count($findRecord) )?'checked':'';
                        }elseif( is_string($addRecord) ){
                          $parentChecked = in_array($addRecord, array_keys($investigationRequired[$childKey]) )?'checked':'';
                        }

                        echo "<div class='investigation-form-group'>
                                  <p> <label for='{$forWithIdParent}'><input type='checkbox' value='{$subChild}' name='{$parentName}' class='mr-2 multicheck' id='{$forWithIdParent}' {$parentChecked}> {$subChild}</label></p>";
                                  if( $subValue ){
                                    foreach($subValue as $parentChildKey => $parentChildValue ){
                                      $forWithIdChild = str_replace([' '],['_'],$parentChildValue);
                                      $childName = "{$parentName}[child][]";

                                      $checked = "";
                                      if($addRecord){
                                        $checked = (in_array($parentChildValue, $addRecord))?'checked':'';
                                      }
                                  
                                      echo "<div class='investigation-form-group-child' style='margin-left: 1.5rem'>
                                              
                                              <label for='{$forWithIdParent}__{$forWithIdChild}' > <input class='mr-2  {$forWithIdParent}' name='{$childName}' value='{$parentChildValue}' type='checkbox' id='{$forWithIdParent}__{$forWithIdChild}' {$checked} >{$parentChildValue}</label>
                                            </div>";
                                      
                                    }
                                  }
                        echo "</div>";
                        }else{
                          $forAndId = str_replace([' '],['_',],$subValue);
                          $name = str_replace([' '],['_'],$childKey);
                          $checked = '';
                          if( isset($investigationRequiredRecord[$name]) ){
                            $checked = ( in_array($subValue,$investigationRequiredRecord[$name]))?'checked':'';
                          }
                          echo "<div class='investigation-form-group fff'>
                                  <label for='{$name}{$forAndId}' > <input class='mr-2' name='investigation_required[{$name}][]' value='{$subValue}' type='checkbox' id='{$name}{$forAndId}' {$checked} >{$subValue}</label>
                                </div>";
                        }
                      }
                      echo "</div>";

                    if( in_array($childKey, ['LIVER FUNCTION TEST - LFT', 'URINE EXAMINATION']) ){
                            $remarkName = str_replace([' ',],['_'],$childKey);
                            echo "<textarea class='form-control mb-3' rows='3' name='investigation_required[{$remarkName}][remark]'>{$investigationRequiredRecord[$remarkName]['remark']}</textarea>";
                    }

                }
            echo '</div>';
        }
    ?>
</div>
<label class="col-md-12"><b>Remarks</b></label>
<div class="col-md-12">
    <textarea type='text' rows="6" name='investigationRequiredRecord[summary_remark]' rows="1" class='form-control m-0'><?= ($investigationRequiredRecordRamrk['investigationRequiredRecord']['summary_remark']?? '') ?></textarea>
</div>