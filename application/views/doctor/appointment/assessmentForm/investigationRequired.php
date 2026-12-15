<style>
  .investigation-form-group {
      margin-left: 1rem;
  }
  .investigation-form-group-child {
    margin-left: 1.5rem;
  }
  .investigation-form-group p {
      margin: 0;
      color: #434343;
  }
  .investigationList input, .investigationList label{
    cursor: pointer;
  }
</style>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Investigation Required</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="investigateRequired">
        <?php 

          $investigationRequiredRecord = (isset($initialPatientRecord->investigation_required))?json_decode($initialPatientRecord->investigation_required, true):[];

          //pre($investigationRequiredRecord);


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
        ?>
        <div class="row">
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
                        }
                    echo '</div>';
                }
            ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary text-light" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary text-light" id='downloadjsPDF' onclick="printDiv()">Preview</button>
      </div>
    </div>
  </div>
</div>
<script>

  $(document).on('change', '#investigateRequired input[type=checkbox]', function(){
      let childClass = $(this).attr('id');
      if($(this).is(':checked')){
        $(this).attr('checked', 'checked');
        $(`.${childClass}`).attr('checked', 'checked');

      }else{
        $(this).removeAttr('checked');
        $(`.${childClass}`).removeAttr('checked');
      }
  });


function printDiv() {
  var divToPrint = document.getElementById('investigateRequired');

  var anotherWindow = window.open('', 'Print-Window');
  anotherWindow.document.open();
  anotherWindow.document.write(`<html><body onload="window.print()">` + divToPrint.innerHTML + </body></html>');
  anotherWindow.document.close();

  setTimeout(function () {
        anotherWindow.close();
  }, 10);
}

</script>
