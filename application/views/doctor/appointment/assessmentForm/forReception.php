
<h5>Nutritional Assessment Form</h5>
<div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'diet_history', 'Diet History (आहार इतिहास)','', 1); ?>
    <div class="p-2">
    <label for="poorav_karma" class="col-md-8 control-label"><b>Diet History (आहार इतिहास)</b></label>
        <div id="ragiology_finding">
        <?php $dietHistory = isset($initialPatientRecord->diet_history)?multipleJsonRecord($initialPatientRecord->diet_history):[];  ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Diet Detail</th>
                        <th></th>
                    </tr>    
                </thead>
                <tbody>
                    <?php
                        $x = 0;
                        do { ?>
                        <tr>
                            <td><input type="date" name="diet_history[Date][]" value="<?= $dietHistory[$x]['Date']??'' ?>" class="form-control" ></td>
                            <td><textarea name="diet_history[Diet-Detail][]"  class="form-control"><?= $dietHistory[$x]['Diet-Detail']??'' ?></textarea></td>
                            <?php 
                                if( $x > 0 ){
                                    echo "<td><a href='javascript:;' class='action-icon deleteCurrentAdd'><i class='fa fa-solid fa-trash fa-bounce ' role='button' aria-hidden='true'></i></a></td>";
                                }
                            ?>
                        </tr>
                        <?php
                        $x++;
                        } while ($x < count($dietHistory)); 
                    ?>
                    
                </tbody>   
            </table>
            <input type="button" class="addMoreTr mt-3 text-info font-weight-bold" style="border: none; background: none; " value=" + Add"/>
        </div>
    </div>
</div>
<div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'medical_history','Medical History (please give full details)', '', 1); ?>
    <div class="p-2">
        <label for="medical_history" class="col-md-6 control-label"><b> Medical History (please give full details)</b></label>
        <?php $medicalHistory = isset($initialPatientRecord->medical_history)?json_decode($initialPatientRecord->medical_history,true):[];
        ?>
        <table class="table">
            <tr>
                <td>Diabetes (मधुमेह):</td>
                <td>
                    <select  name="medical_history[diabetes][]" class="form-control">
                        <option value="">--select--</option>
                        <option value="Yes" <?= (($medicalHistory['diabetes'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                        <option value="no" <?= (($medicalHistory['diabetes'][0]??'') == 'no')?'selected':'' ?> >No</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="medical_history[diabetes][]" placeholder = "Remarks"   rows="1"><?= ($medicalHistory['diabetes'][1]??'') ?></textarea>
                </td>
            </tr>
            <tr>
                <td>HTN (hypertension - उच्च रक्तचाप):</td>
                <td>
                    <select  name="medical_history[Hypertension][]" class="form-control">
                        <option value="">--select--</option>
                        <option value="Yes" <?= (($medicalHistory['Hypertension'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                        <option value="no" <?= (($medicalHistory['Hypertension'][0]??'') == 'no')?'selected':'' ?> >No</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="medical_history[Hypertension][]"  placeholder = "Remarks" rows="1"><?= ($medicalHistory['Hypertension'][1]??'') ?></textarea>
                </td>
            </tr>
            <tr>
                <td>CAD (Coronary Artery Disease - दिल की धमनी का रोग):</td>
                <td>
                    <select name="medical_history[Coronary_Artery_Disease][]" class="form-control">
                        <option value="">--select--</option>
                        <option value="Yes" <?= (($medicalHistory['Coronary_Artery_Disease'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                        <option value="no" <?= (($medicalHistory['Coronary_Artery_Disease'][0]??'') == 'no')?'selected':'' ?> >No</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="medical_history[Coronary_Artery_Disease][]"  placeholder = "Remarks" rows="1"><?= ($medicalHistory['Coronary_Artery_Disease'][1]??'') ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Thyroid (थाइरोइड):</td>
                <td>
                    <select name="medical_history[thyroid][]" class="form-control">
                        <option value="">--select--</option>
                        <option value="Yes" <?= (($medicalHistory['thyroid'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                        <option value="no" <?= (($medicalHistory['thyroid'][0]??'') == 'no')?'selected':'' ?> >No</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="medical_history[thyroid][]" placeholder = "Remarks"  rows="1"><?= ($medicalHistory['thyroid'][1]??'') ?></textarea>
                </td>
            </tr>
            <tr>
                <td>Menstrual (मासिक):</td>
                <td>
                    <select name="medical_history[Menstrual][]" class="form-control">
                        <option value="">--select--</option>
                        <option value="Yes" <?= (($medicalHistory['Menstrual'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                        <option value="no" <?= (($medicalHistory['Menstrual'][0]??'') == 'no')?'selected':'' ?> >No</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" name="medical_history[Menstrual][]" placeholder = "Remarks"  rows="1"><?= ($medicalHistory['Menstrual'][1]??'') ?></textarea>
                </td>
            </tr>
        </table>
    </div>
</div>
<div class="form-group background-design">
        <?php 
            $list = array_column($initialAllRecords, 'about_patient');
            if( $list ){
                echo "<div class='init-list card'>";
                echo "<div class='accordion_head parentAccordionHead'>About Details<span class='plusminus'>+</span></div>";
                echo '<div class="accordion_body " style="display:none">';
                foreach( $list as $key => $value ){
                        $key = $key + 1;
                        echo "<div class='accordion_head childAccordionHead'>{$key} Visit Details<span class='plusminus'>+</span></div>";
                        $points = json_decode($value);
                        $arrayLabels  = [
                            'Are you allergic to any food or drink? <br /> (क्या आपको किसी भोजन या पेय से एलर्जी है)? ' =>   ucfirst($points->allergic[0]) . (($points->allergic[1])?" <br /> Remarks <br /> {$points->allergic[1]}": ''),

                            'Do you take any vitamins, minerals and/or food supplements? <br /> (क्या आप कोई विटामिन, खनिज और/या भोजन अनुपूरक लेते हैं)? ' => ucfirst($points->vitamins[0]) . (($points->vitamins[1])?" <br /> Remarks <br /> {$points->vitamins[1]}": ''),

                            'Have you had any major injuries, hospitalizations, or operations? <br /> (क्या आपको कोई बड़ी चोट लगी है, अस्पताल में भर्ती होना पड़ा है या ऑपरेशन हुआ है)?' => ucfirst($points->injuries[0]) . (($points->injuries[1])?" <br /> Remarks <br /> {$points->injuries[1]}": ''),

                            ' Do you have any chronic illnesses? <br /> (क्या आपको कोई पुरानी बीमारी है)? ' => ucfirst($points->chronic_illnesses[0]) . (($points->chronic_illnesses[1])?" <br /> Remarks <br /> {$points->chronic_illnesses[1]}": ''),

                            'Do you take any medications on a regular basis? <br /> (क्या आप नियमित रूप से कोई दवा लेते हैं)? ' => ucfirst($points->medications[0]) . (($points->medications[1])?" <br /> Remarks <br /> {$points->medications[1]}": ''),

                            'Are you suffering from anxiety or have you ever been diagnosed? <br /> (क्या आपको कभी इसका निदान हुआ है या आप चिंता से पीड़ित हैं)? ' => ucfirst($points->anxiety[0]) . (($points->anxiety[1])?" <br /> Remarks <br /> {$points->anxiety[1]}": ''),

                            'Are you suffering from depression or have you ever been diagnosed? <br /> (क्या आपको कभी इसका निदान हुआ है या आप अवसाद से पीड़ित हैं)? ' => ucfirst($points->depression[0]) . (($points->depression[1])?" <br /> Remarks <br /> {$points->depression[1]}": ''),

                            'Are you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating or have you ever been diagnosed? <br /> (क्या आपको कभी निदान हुआ है या आप खाने के विकार से पीड़ित हैं, जैसे एनोरेक्सिया, बुलिमिया, या अत्यधिक खाना)?' => ucfirst($points->binge_eating[0]) . (($points->binge_eating[1])?" <br /> Remarks <br /> {$points->binge_eating[1]}": '')
                        ];
                    ?>
                    <div class="accordion_body p-3" style="display: none;">
                        <?php 
                        foreach($arrayLabels as $key => $value  ){
                            if( $value ){
                                echo    "<div class='init-points'>
                                            <label>{$key}  <b class='alert-success p-1'>{$value}</b></label>
                                        </div>";
                            }
                        }
                        $Pleaseexplainabout = ['Appetite (भूख):' => ucfirst($points->appetite), 
                                                'Food habits (भोजन की आदतें):' => ucfirst($points->food_habits),
                                                'Daily working hours (दैनिक कार्य के घंटे):' => ucfirst($points->daily_working_hours), 
                                                'Exercise:' => ucfirst($points->exercise), 
                                                'Job Profile:' => ucfirst($points->job_profile), 
                                                'Height:' => ( is_object($points->height) && !empty($points->height) && is_array(get_object_vars($points->height))) ? implode('.', array_values(get_object_vars($points->height))). " Feet" : 'N/A',
                                                'Weight (kg):' => ucfirst($points->weight)." Kg", 
                                            ];
                        
                        ?>
                        <div class="init-points mt-3 mb-3">
                        <?= ( (!array_filter($Pleaseexplainabout) && !array_filter($arrayLabels) )?"N/A":'' )  ?>
                            <?= ( (array_filter($Pleaseexplainabout) )?"<h6>Please explain about</h6>":'' )  ?>
                            <div class="init-child-point d-flex">
                                <?php 
                                        foreach( $Pleaseexplainabout as $key => $value ){
                                            if($value){
                                                echo    "<div class='init-child-list ml-2'>
                                                        <label>{$key} </label>
                                                        <label> <b class='alert-success p-1'>{$value}</b></label>
                                                    </div>";
                                            }
                                            
                                        }
                                ?>
                                
                            </div>
                        </div>
                    </div>
            <?php }
                echo "</div>";
                echo "</div>";
            }
            
        ?>
    <div class="row">
        <div class="form-group col-md-12 control-label">
        <?php $aboutPatient = isset($initialPatientRecord->about_patient)?json_decode($initialPatientRecord->about_patient,true):[];
        ?>  
            <div class='p-2'>
                <table class="table">
                    <tbody>
                        <tr>
                            <td style="height:35px;">• Are you allergic to any food or drink? <br /> (क्या आपको किसी भोजन या पेय से एलर्जी है)?</td>
                            <td>
                                <select name="about_patient[allergic][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['allergic'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['allergic'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[allergic][]"  class="form-control"><?= $aboutPatient['allergic'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Do you take any vitamins, minerals and/or food supplements? <br /> (क्या आप कोई विटामिन, खनिज और/या भोजन अनुपूरक लेते हैं)?</td>
                            <td>
                                <select name="about_patient[vitamins][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['vitamins'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['vitamins'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[vitamins][]"  class="form-control"><?= $aboutPatient['vitamins'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Have you had any major injuries, hospitalizations, or operations? <br /> (क्या आपको कोई बड़ी चोट लगी है, अस्पताल में भर्ती होना पड़ा है या ऑपरेशन हुआ है)?</td>
                            <td>
                                <select name="about_patient[injuries][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['injuries'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['injuries'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[injuries][]"  class="form-control"><?= $aboutPatient['injuries'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Do you have any chronic illnesses? <br /> (क्या आपको कोई पुरानी बीमारी है)?</td>
                            <td>
                                <select name="about_patient[chronic_illnesses][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['chronic_illnesses'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['chronic_illnesses'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[chronic_illnesses][]"  class="form-control"><?= $aboutPatient['chronic_illnesses'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Do you take any medications on a regular basis? <br /> (क्या आप नियमित रूप से कोई दवा लेते हैं?)?</td>
                            <td>
                                <select name="about_patient[medications][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['medications'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['medications'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[medications][]"  class="form-control"><?= $aboutPatient['medications'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Have you ever been diagnosed or do you suffer from anxiety? <br /> (क्या आपको कभी इसका निदान हुआ है या आप चिंता से पीड़ित हैं)?</td>
                            <td>
                                <select name="about_patient[anxiety][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['anxiety'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['anxiety'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[anxiety][]"  class="form-control"><?= $aboutPatient['anxiety'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Have you ever been diagnosed or do you suffer from depression? <br /> (क्या आपको कभी इसका निदान हुआ है या आप अवसाद से पीड़ित हैं)?</td>
                            <td>
                                <select name="about_patient[depression][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['depression'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['depression'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[depression][]"  class="form-control"><?= $aboutPatient['depression'][1]??'' ?></textarea></td>
                        </tr>
                        <tr>
                            <td style="height:35px;">• Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? <br /> (क्या आपको कभी निदान हुआ है या आप खाने के विकार से पीड़ित हैं, जैसे एनोरेक्सिया, बुलिमिया, या अत्यधिक खाना)?</td>
                            <td>
                                <select name="about_patient[binge_eating][]" class="form-control">
                                    <option value="">--select--</option>
                                    <option value="Yes" <?= (($aboutPatient['binge_eating'][0]??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                    <option value="no" <?= (($aboutPatient['binge_eating'][0]??'') == 'no')?'selected':'' ?> >No</option>
                                </select>
                            </td>
                            <td><textarea rows='1' name="about_patient[binge_eating][]"  class="form-control"><?= $aboutPatient['binge_eating'][1]??'' ?></textarea></td>
                        </tr>
                    </tbody>
                </table>
            
                
                <table class="table">
                    <tr>
                        <th>Please explain about</th>
                    </tr>
                    <tr>
                        <?php 
                            $PleaseexplainKeys = [
                                    'Appetite <br /> (भूख):', 
                                    'Food habits <br /> (भोजन की आदतें):',
                                    'Daily working hours <br /> (दैनिक कार्य के घंटे):', 
                                    'Exercise:', 
                                    'Job Profile:', 
                                    'Height:', 
                                    'Weight (kgs):', 
                            ];
                            foreach($PleaseexplainKeys as $value){
                                echo "<td>{$value}</td>"; 
                            }
                        ?>
                    </tr>
                    <tr>
                        <td><input type="text" value="<?= ($aboutPatient['appetite']??'') ?>" name="about_patient[appetite]" class="form-control" /></td>
                        <td><input type="text" value="<?= ($aboutPatient['food_habits']??'') ?>" name="about_patient[food_habits]"  class="form-control"/></td>
                        <td><input type="text" value="<?= ($aboutPatient['daily_working_hours']??'') ?>" name="about_patient[daily_working_hours]"  class="form-control"/></td>
                        <td><input type="text" value="<?= ($aboutPatient['exercise']??'') ?>" name="about_patient[exercise]" class="form-control"/></td>
                        <td><input type="text" value="<?= ($aboutPatient['job_profile']??'') ?>" name="about_patient[job_profile]" class="form-control"/></td>
                        <td>
                            <div class="d-flex">
                                <input type="text" style="width: 70px;" value="<?= ($aboutPatient['height']['feet']??'') ?>" name="about_patient[height][feet]" class="form-control p-1" placeholder="Feet" onkeyup="return isNumber(event, 15)" onkeypress="return isNumber(event)"/>
                                &nbsp;
                                <input type="text" style="width: 70px;" placeholder="Inch" value="<?= ($aboutPatient['height']['inch']??'') ?>" name="about_patient[height][inch]" class="form-control p-1" onkeypress="return isNumber(event)" onkeyup="return isNumber(event)" />
                            </div>
                        </td>
                        <td><input type="text" value="<?= ($aboutPatient['weight']??'') ?>" name="about_patient[weight]" class="form-control" onkeyup="return isNumber(event, 200)" onkeypress="return isNumber(event)" /></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="form-group background-design">
            <?php 
                $list = array_filter(array_column($initialAllRecords, 'feedback_form'));
                $doctorFillup = array_column($initialAllRecords,'doctor_fillup');
                if( $list ){
                    echo "<div class='init-list card' style='box-shadow: rgba(0, 0, 0, 0.15) 0px 2.5px 0px;'>";
                    echo "<div class='accordion_head parentAccordionHead'>Feedback Form (प्रतिपुष्टी फ़ार्म)<span class='plusminus'>+</span></div>";
                    echo "<div class='accordion_body' style='display: none;'>";
                    foreach( $list as $key => $value ){
                            if( isset($doctorFillup[$key]) && !empty($doctorFillup[$key]) ){
                                $key = $key + 1;
                                echo "<div class='accordion_head childAccordionHead'>{$key} Visit Details<span class='plusminus'>+</span></div>";
                                $points = json_decode($value);
                                $arrayLabels  = [
                                    'Do you found,Time period spent on your assessment is sufficient or not? ---
                                    क्या आपने पाया कि आपके मूल्यांकन पर खर्च किया गया समय पर्याप्त है या नहीं?	' => ucfirst($points->time_period),
                                    'Explained about diagnosis and treatment? ---
                                    निदान और उपचार के बारे में बताया?' => ucfirst($points->diagnosis_treatment),
                                    'How is work experience of staff? ---
                                    स्टाफ का कार्य अनुभव कैसा है? ---	' => ucfirst($points->experience),
                                    'During your problem did employee or staff respond you on time or not? ---
                                    आपकी समस्या के दौरान कर्मचारी या स्टाफ ने आपको समय पर जवाब दिया या नहीं?' => ucfirst($points->problem),
                                    'Did staff treat you with dignity and respect? ---
                                    क्या स्टाफ ने आपके साथ गरिमा और सम्मान के साथ व्यवहार किया?' => ucfirst($points->respect),
                                    'How would you feel during treatment? ---
                                    इलाज के दौरान आपको कैसा महसूस होगा?	' => ucfirst($points->feel_during),
                                    'Did you have confidence and trust in the staff? ---
                                    क्या आपको कर्मचारियों पर भरोसा और भरोसा था?' => ucfirst($points->confidence),
                                    'What one thing would you change about the department? ---
                                    आप विभाग के बारे में कौन सी एक चीज़ बदलेंगे?' => ucfirst($points->change_dep)
                                ];
                                ?>
                                <div class="accordion_body p-3" style="display: none;">
                                    <?= (!array_filter($arrayLabels)?'N/A':'' ) ?>
                                    <?php 
                                    foreach($arrayLabels as $key => $value  ){
                                        if(  $value ){
                                            $key = str_replace('---', '<br />', $key);
                                            echo    "<div class='init-points'>
                                                        <label>{$key}  </label>
                                                        <label><b class='alert-success p-1'>{$value}</b></label>
                                                    </div>";
                                        }
                                        
                                    } ?>
                                </div>

                <?php }
                    }
                    echo "</div>";
                    echo "</div>";
                }    
            ?>
            <div class="p-3">
                <label for="feedback_form" class="col-md-8 control-label"><b>Feedback Form (प्रतिपुष्टी फ़ार्म)</b></label>
                <?php $feedbackForm = isset($initialPatientRecord->feedback_form)?
                            json_decode($initialPatientRecord->feedback_form,true):[]; ?>
                <table class="table">
                    <tr>
                        <td>Do you found,Time period spent on your assessment is sufficient or not?<br>
                            क्या आपने पाया कि आपके मूल्यांकन पर खर्च किया गया समय पर्याप्त है या नहीं?
                        </td>
                        <td>
                            <select name="feedback_form[time_period]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['time_period']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['time_period']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Explained about diagnosis and treatment?<br>
                            निदान और उपचार के बारे में बताया?
                        </td>
                        <td>
                            <select name="feedback_form[diagnosis_treatment]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['diagnosis_treatment']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['diagnosis_treatment']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>How is work experience of staff?<br>
                            स्टाफ का कार्य अनुभव कैसा है?
                        </td>
                        <td>
                            <select name="feedback_form[experience]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['experience']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['experience']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>During your problem did employee or staff respond you on time or not?<br>
                            आपकी समस्या के दौरान कर्मचारी या स्टाफ ने आपको समय पर जवाब दिया या नहीं?
                        </td>
                        <td>
                            <select name="feedback_form[problem]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['problem']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['problem']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Did staff treat you with dignity and respect?<br>
                            क्या स्टाफ ने आपके साथ गरिमा और सम्मान के साथ व्यवहार किया?
                        </td>
                        <td>
                            <select name="feedback_form[respect]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['respect']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['respect']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>How would you feel during treatment?<br>
                            इलाज के दौरान आपको कैसा महसूस होगा?
                        </td>
                        <td>
                            <select name="feedback_form[feel_during]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['feel_during']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['feel_during']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Did you have confidence and trust in the staff?<br>
                            क्या आपको कर्मचारियों पर भरोसा और भरोसा था?
                        </td>
                        <td>
                            <select name="feedback_form[confidence]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Good/Yes" <?= (($feedbackForm['confidence']??'') == 'Good/Yes' )?'selected':'' ?> >Good/Yes</option>
                                <option value="Not Good/No" <?= (($feedbackForm['confidence']??'') == 'Not Good/No' )?'selected':'' ?> >Not Good/No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>What one thing would you change about the department?<br>
                            आप विभाग के बारे में कौन सी एक चीज़ बदलेंगे?
                        </td>
                        <td>
                            <input name="feedback_form[change_dep]" value="<?= ($feedbackForm['change_dep']??'') ?>" class="form-control" />
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="form-group background-design">
            <?= arrayFields($initialAllRecords, 'covid_self_declaration', 'Covid-19 Mandatory Self Declaration Form'); ?>
            <div class='p-3'>
                <label for="mandatory_self" class="col-md-8 control-label"><b>Covid-19 Mandatory Self Declaration Form
                </b></label>
                <label for="flu_like" class="col-md-8 control-label"><b>Do you have any of the following flu-like symptoms ?
                </b></label>
                <?php $covidSelfDeclaration = isset($initialPatientRecord->covid_self_declaration)?json_decode($initialPatientRecord->covid_self_declaration,true):[];
                ?>
                <table class="table">
                    <tr>
                        <td style="height:35px;">Fever(बुखार)</td>
                        <td>
                            <select name="covid_self_declaration[fever]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['fever']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['fever']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Dry Cough(सूखी खाँसी)</td>
                        <td>
                            <select name="covid_self_declaration[cough]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['cough']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['cough']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Sore diarrhea(गला खराब होना)</td>
                        <td>
                            <select name="covid_self_declaration[throat]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['throat']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['throat']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Diarrhea(दस्त)</td>
                        <td>
                            <select name="covid_self_declaration[diarrhea]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['diarrhea']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['diarrhea']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Breathlessness(सांस फूलना)</td>
                        <td>
                            <select name="covid_self_declaration[breathlessness]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['breathlessness']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['breathlessness']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Asthma(दमा)</td>
                        <td>
                            <select name="covid_self_declaration[astha]" class="form-control">
                                <option value="">--select--</option>
                                <option value="Yes" <?= (($covidSelfDeclaration['astha']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                                <option value="no" <?= (($covidSelfDeclaration['astha']??'') == 'no')?'selected':'' ?> >No</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:35px;">Remarks</td>
                        <td>
                            <textarea class="form-control" name="covid_self_declaration[other]" ><?= $covidSelfDeclaration['other']??'' ?></textarea>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="form-group background-design">
                <?php 
                    $list = array_filter(array_column($initialAllRecords, 'diet_history_declaration'));
                    if( $list && $initialAllRecords ){
                        echo "<div class='init-list card' style='box-shadow: rgba(0, 0, 0, 0.15) 0px 2.5px 0px;'>";
                        echo "<div class='accordion_head parentAccordionHead'>COVID 19 Travel History (कोविड 19 यात्रा इतिहास)<span class='plusminus'>+</span></div>";
                        echo "<div class='accordion_body' style='display: none;'>";
                        foreach( $list as $key => $value ){
                                $key = $key + 1;
                                echo "<div class='accordion_head childAccordionHead'>{$key} Visit Details<span class='plusminus'>+</span></div>";
                                $points = json_decode($value);
                                $arrayLabels  = [
                                    'History of travel In the recent one month nationally and internationally? हाल के एक महीने में राष्ट्रीय और अंतरराष्ट्रीय स्तर पर यात्रा का इतिहास?' => ucfirst($points->internationally),
                                    'Any contact history with a person who had returned from foreign country? If Yes, please specify. विदेश से लौटे किसी व्यक्ति से कोई संपर्क इतिहास? यदि हां, तो कृपया निर्दिष्ट करें।' => ucfirst($points->contact_history),
                                    'Purpose of your visit: For consultation,Patient attendant/other reason? आपकी यात्रा का उद्देश्य: परामर्श, रोगी परिचारक/अन्य कारण के लिए?' => ucfirst($points->visit_perpose),
                                    ' Have you come in contact with the covid-19 positive patient in last one month? क्या आप पिछले एक महीने में कोविड-19 पॉजिटिव मरीज के संपर्क में आए हैं?' => ucfirst($points->positive_patient),


                                    'Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify. क्या आप पिछले 14 दिनों में किसी सभा में शामिल हुए हैं या किसी भीड़ भरे बाज़ार में गए हैं? यदि आप, कृपया निर्दिष्ट करें।' => ucfirst($points->crowded_market),

                                    'Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify. क्या आप आने से पहले अपनी रोग प्रतिरोधक क्षमता बढ़ाने के लिए कोई एहतियाती कदम उठा रहे हैं? यदि आप, कृपया निर्दिष्ट करें.' => ucfirst($points->immunity),
                                    'Kindly share your status of Aarogya Setu app? Red/Orange/Green. Ihereby assure that whatever informat ion I have provided is correct and true to the best of my knowledge. कृपया आरोग्य सेतु ऐप की अपनी स्थिति साझा करें? लाल/नारंगी/हरा। मैं इसके द्वारा आश्वस्त करता हूं कि मैंने जो भी जानकारी प्रदान की है वह मेरी सर्वोत्तम जानकारी के अनुसार सही और सत्य है।' => ucfirst($points->aarogya_setu),
                                ];
                            ?>
                            <div class="accordion_body p-3" style="display: none;">
                                <?= (!array_filter($arrayLabels)?'N/A':'' ) ?>
                                <?php
                                foreach($arrayLabels as $key => $value  ){
                                    if( $value ){
                                        echo    "<div class='init-points mt-3'>
                                                <div>{$key}</div>
                                                <div><b class='alert-success p-1'>{$value}</b></div>
                                            </div>";
                                    }
                                    
                                } ?>
                            </div>    
                    <?php }
                    echo "</div>";
                    echo "</div>";
                    }
                    
                ?>
            <div class='p-3'>
                <label for="diet_history" class="col-md-8 control-label"><b>COVID 19 Travel History (कोविड 19 यात्रा इतिहास)</b></label>
                    <?php $dietHistoryDeclaration = isset($initialPatientRecord->diet_history_declaration)?json_decode($initialPatientRecord->diet_history_declaration,true):[]; ?>
                <div class="diet-history">
                    <p class="mb-0">• History of travel In the recent one month nationally and internationally? </br> हाल के एक महीने में राष्ट्रीय और अंतरराष्ट्रीय स्तर पर यात्रा का इतिहास? </p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[internationally]" class="form-control"><?= $dietHistoryDeclaration['internationally']??'' ?></textarea>
                    <p class="mb-0">• Any contact history with a person who had returned from foreign country? If Yes, please specify. </br> विदेश से लौटे किसी व्यक्ति से कोई संपर्क इतिहास? यदि हां, तो कृपया निर्दिष्ट करें।</p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[contact_history]" class="form-control"><?= $dietHistoryDeclaration['contact_history']??'' ?></textarea>
                    <p class="mb-0">• Purpose of your visit: For consultation,Patient attendant/other reason? </br> आपकी यात्रा का उद्देश्य: परामर्श, रोगी परिचारक/अन्य कारण के लिए?</p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[visit_perpose]" class="form-control"><?= $dietHistoryDeclaration['visit_perpose']??'' ?></textarea>
                    <p class="mb-0">• Have you come in contact with the covid-19 positive patient in last one month? </br> क्या आप पिछले एक महीने में कोविड-19 पॉजिटिव मरीज के संपर्क में आए हैं?</p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[positive_patient]" class="form-control"><?= $dietHistoryDeclaration['positive_patient']??'' ?></textarea>
                    <p class="mb-0">• Have you attend any gathering or visited any crowded market place in the last 14 days? If you ,please specify. </br> क्या आप पिछले 14 दिनों में किसी सभा में शामिल हुए हैं या किसी भीड़ भरे बाज़ार में गए हैं? यदि आप, कृपया निर्दिष्ट करें।
                    </p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[crowded_market]" class="form-control"><?= $dietHistoryDeclaration['crowded_market']??'' ?></textarea>
                    <p class="mb-0">• Are you taking any precautionary measures for boosting your immunity prior to coming? If you, please specify. </br> क्या आप आने से पहले अपनी रोग प्रतिरोधक क्षमता बढ़ाने के लिए कोई एहतियाती कदम उठा रहे हैं? यदि आप, कृपया निर्दिष्ट करें.</p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[immunity]" class="form-control"><?= $dietHistoryDeclaration['immunity']??'' ?></textarea>
                    <p class="mb-0">• Kindly share your status of Aarogya Setu app? Red/Orange/Green. I hereby assure that whatever information I have provided is correct and true to the best of my knowledge. </br> कृपया आरोग्य सेतु ऐप की अपनी स्थिति साझा करें? लाल/नारंगी/हरा। मैं इसके द्वारा आश्वस्त करता हूं कि मैंने जो भी जानकारी प्रदान की है वह मेरी सर्वोत्तम जानकारी के अनुसार सही और सत्य है।</p>
                    <textarea rows="1" cols="100" name="diet_history_declaration[aarogya_setu]" class="form-control"><?= $dietHistoryDeclaration['aarogya_setu']??'' ?></textarea>
                </div>
            </div>
        </div>

