<?php 
    $patientHistoryHtml = [ 
                            'Chief_Complaints' => [
                                'label' => 'Chief Complaints (मुख्य शिकायतें)',
                                'cols'  => [ 'Symptoms' => 'Symptoms(लक्षण)', 'Days_Duration' => 'Days Duration(अवधि)']
                                // 'Initial_Scoring' => 'Initial Scoring', 'Improvement_Scoring' => 'Improvement Scoring(सुधार स्कोरिंग)'
                            ],
                            'HistoryOfPresent' => [
                                'label' => 'History of Present illness (वर्तमान बीमारी का इतिहास)',
                                'cols'  => ["Disease" => "Disease(बीमारी)", "Treatment" => "Treatment / Pathy / Indication(उपचार / पैथी / संकेत)"]
                            ],
                            'PastMedicalHistory' => [
                                'label' => 'Past Medical History (पिछला मेडिकल इतिहास)',
                                'cols'  => [  "What" => "What?", "When" => "When?", "Medication" => "Medication?"]
                            ],
                            'Surgeries' => [
                                'label' => 'Surgeries',
                                'cols'  => ["Surgeries" => "Surgeries", "When" => "When?", "Remarks" => "Remarks"]
                            ],
                            'Allergies' => [
                                'label' => 'Allergies',
                                'cols'  => ["Allergies" => "Allergies", "When" => "When?", "Why" => "Why?"]
                            ],
                            'MedicationHistory' => [
                                'label' => 'Medication History (दवा का इतिहास)',
                                'cols'  => ["Routine_Medication" => "Routine Medication", "Dosage" => "Dosage"]
                            ],
                            'PreviousHospitalisation' => [
                                'label' => 'Previous Hospitalisation (पिछला अस्पताल में भर्ती)',
                                'cols'  => ["Any_trauma" => "Any trauma (कोई आघात)"]
                            ],
                            'Dharan' => [
                                'label' => 'धरण/कोडी/Duration',
                                'cols'  => ["dharan" => "धरण/कोडी", "Duration" => "Duration"]
                            ]
                        ];
                        
$patientHistory = $details;
$patientFullHistory = multipleJsonRecord($pastHistory);



foreach($patientHistoryHtml as $key => $value){
        $fillPatientHistory = isset($patientHistory[$key])? multipleJsonRecord($patientHistory[$key]):[];
        if(isset($patientFullHistory[$key])){
            visitHistory(['visitHistory' => $patientFullHistory[$key], 'type' => 'col']);
        }
    ?>

    <section class="form-group" style="border-bottom: 1px solid #c6c8ca; border-radius: 7px;">

        <?php 
            $x = 0;
           
            do{ ?>
                <div class="row mb-1 m-0 ">
                    <?php 
                        if(!$x){ 
                            echo "<label class='col-md-12'><b>{$value['label']}</b></label>";
                        }
                     $y = 0;
                    foreach($value['cols'] as $keyChild => $cols){ $y++; ?>
                    <div class='col <?= $x?'d-flex':''; ?>'>
                        <?php if(!$x){ 
                            echo "<label>{$cols}</label>";
                         } ?>
                        <input name='<?= "{$key}[{$keyChild}][]" ?>' value="<?= $fillPatientHistory[$x][$keyChild]??'' ?>" class='form-control' id='' />
                        <?php if($x && $y == count($value['cols']) ){
                            echo '<div class="trash-col bg-danger p-1 removeClone rounded-right"><i class="fa fa-trash  text-light" aria-hidden="true"></i></div>';
                        } ?>
                    </div>
                <?php } ?>
                </div>
        <?php $x++; 
            }while($x < count($fillPatientHistory) ) ?>
        <button type="button" class="addMoreTr text-info font-weight-bold mb-2" style="border: none; background: none;" >+ Add</button>
    </section>    
<?php } 

if ($patientDetails->gender == 'Female') {
$gynaecHistory = isset($patientHistory['gynaec_history'])? multipleJsonRecord($patientHistory['gynaec_history']):[]; ?>
<section>
    <?php 
        $gynaec = ['Menstruation_cycle' => 'Menstruation cycle', 'Discharge' => 'Discharge','LMP' => 'LMP', 
                    'Miscarriage' => 'Miscarriage', 'Conception' => 'Conception' ];
    ?>
    <label class='gray w-100'><b>Gynaec/OBS History(स्त्री रोग/ओबीएस इतिहास)</b></label>
    <?php  visitHistory(['visitHistory' => $patientFullHistory['gynaec_history']??[], 'type' => 'col']); ?>
    <div class="row mb-1 m-0">
        <label class="col-md-6 text-black text-center">Gynaec</label>
        <label class="col-md-6 text-black text-center">OBS History</label>
    </div>
    <div class='row mb-1 m-0'>
        <?php 
            $x = 0;
            
            do{
                foreach($gynaec as $key => $value){
                    $textValue = $gynaecHistory[$x][$key]??'';
                    
                    echo "<div class='col'>";
                    echo "<label>{$value}</label>";
                    if($key == 'LMP'){
                        $date = ($textValue)?$textValue: date('d/m/Y');
                        echo "<input type='date' style='height: 49px;' name='gynaec_history[{$key}][]' class='form-control' value='{$date}' >"; 
                    }else{
                        echo "<textarea name='gynaec_history[{$key}][]' class='form-control' >{$textValue}</textarea>"; 
                    }
                    echo  "</div>";
                }
                $x++;
            }while($x < count($gynaecHistory));
        ?>
    </div>
</section>
<?php } ?>
<label class="col-md-12"><b>Remarks</b></label>
<div class="col-md-12">
    <textarea type='text' rows="6" name='patientHistory[summary_remark]' rows="1" class='form-control m-0'><?= ($patientHistory['patientHistory']['summary_remark']?? '') ?></textarea>
</div>
