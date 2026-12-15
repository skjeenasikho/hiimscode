

<h5>For Receptionist</h5>
<div class="form-group background-design">
    <?= arrayFields($initialAllRecords, 'diet_history'); ?>
    <label for="poorav_karma" class="col-md-8 control-label"><b>Diet History</b></label>
    <div id="ragiology_finding">
    <?php $dietHistory = isset($initialPatientRecord->diet_history)?multipleJsonRecord($initialPatientRecord->diet_history):[]; 
    ?>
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
                        <td><input type="date" name="diet_history[Date][]" value="<?= $dietHistory[$x]['Date'] ?>" class="form-control" ></td>
                        <td><textarea name="diet_history[Diet-Detail][]"  class="form-control"><?= $dietHistory[$x]['Diet-Detail'] ?></textarea></td>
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
<div class="form-group background-design">
<?= arrayFields($initialAllRecords, 'medical_history'); ?>
    <label for="medical_history" class="col-md-6 control-label"><b> Medical History (please give full details)</b></label>
    <?php $medicalHistory = isset($initialPatientRecord->medical_history)?json_decode($initialPatientRecord->medical_history,true):[];
    ?>
    <table class="table">
        <tr>
            <td>Diabetes:</td>
            <td>
                <select  name="medical_history[diabetes]" class="form-control">
                    <option value="">--select--</option>
                    <option value="Yes" <?= (($medicalHistory['diabetes']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                    <option value="no" <?= (($medicalHistory['diabetes']??'') == 'no')?'selected':'' ?> >No</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>HTN:</td>
            <td>
                <select  name="medical_history[htn]" class="form-control">
                    <option value="">--select--</option>
                    <option value="Yes" <?= (($medicalHistory['htn']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                    <option value="no" <?= (($medicalHistory['htn']??'') == 'no')?'selected':'' ?> >No</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>CAD:</td>
            <td>
                <select name="medical_history[cad]" class="form-control">
                    <option value="">--select--</option>
                    <option value="Yes" <?= (($medicalHistory['cad']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                    <option value="no" <?= (($medicalHistory['cad']??'') == 'no')?'selected':'' ?> >No</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>THYROID:</td>
            <td>
                <select name="medical_history[thyroid]" class="form-control">
                    <option value="">--select--</option>
                    <option value="Yes" <?= (($medicalHistory['thyroid']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                    <option value="no" <?= (($medicalHistory['thyroid']??'') == 'no')?'selected':'' ?> >No</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Menstrual:</td>
            <td>
                <select name="medical_history[MENTRUAL]" class="form-control">
                    <option value="">--select--</option>
                    <option value="Yes" <?= (($medicalHistory['MENTRUAL']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                    <option value="no" <?= (($medicalHistory['MENTRUAL']??'') == 'no')?'selected':'' ?> >No</option>
                </select>
            </td>
        </tr>
    </table>
</div>
<div class="form-group background-design">
        <?php 
            $list = array_column($initialAllRecords, 'about_patient');
            if( $list ){
                echo "<div class='init-list card p-3'>";
                foreach( $list as $key => $value ){
                        $key = $key + 1;
                        echo "<div class='accordion_head'>{$key} Visit Details<span class='plusminus'>+</span></div>";
                        $points = json_decode($value);
                        $arrayLabels  = [
                            'Are you allergic to any food or drink? Yes or No' => ucfirst($points->allergic),
                            'Do you take any vitamins, minerals and/or food supplements? Yes or No' => ucfirst($points->vitamins),
                            'Have you had any major injuries, hospitalizations, or operations? Yes or No' => ucfirst($points->vitamins),
                            ' Do you have any chronic illnesses? Yes or No' => ucfirst($points->chronic_illnesses),
                            'Do you take any medications on a regular basis? Yes or No' => ucfirst($points->medications),
                            'Have you ever been diagnosed or do you suffer from anxiety? Yes or No' => ucfirst($points->anxiety),
                            'Have you ever been diagnosed or do you suffer from depression? Yes or No' => ucfirst($points->depression),
                            'Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? Yes or No' => ucfirst($points->binge_eating)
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
                        
                        $Pleaseexplainabout = ['Appetite' => ucfirst($points->appetite), 
                                                'Food habits' => ucfirst($points->food_habits),
                                                'Daily working hours' => ucfirst($points->daily_working_hours), 
                                                'Exercise' => ucfirst($points->exercise), 
                                                'Job Profile' => ucfirst($points->job_profile), 
                                                'Height' => ucfirst($points->height), 
                                                'Weight' => ucfirst($points->weight), 
                                            ];
                        
                        ?>
                        <div class="init-points mt-3 mb-3">
                        <?= ( (!array_filter($Pleaseexplainabout) && !array_filter($arrayLabels) )?"N/A":'' )  ?>
                            <?= ( (array_filter($Pleaseexplainabout) )?"<h6>Please explain about</h6>":'' )  ?>
                            <div class="init-child-point d-flex">
                                <?php 
                                        foreach( $Pleaseexplainabout as $key => $value ){
                                            if( $value ){
                                                echo    "<div class='init-child-list ml-2'>
                                                        <label>{$key} :</label>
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
            }
            
        ?>
    <div class="row">
        <div class="form-group col-md-12 control-label">
        <?php $aboutPatient = isset($initialPatientRecord->about_patient)?json_decode($initialPatientRecord->about_patient,true):[];
        ?>
            <table class="table">
                <tr>
                    <td style="height:35px;">• Are you allergic to any food or drink? Yes or No</td>
                    <td>
                        <select name="about_patient[allergic]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['allergic']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['allergic']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Do you take any vitamins, minerals and/or food supplements? Yes or No</td>
                    <td>
                        <select name="about_patient[vitamins]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['vitamins']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['vitamins']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Have you had any major injuries, hospitalizations, or operations? Yes or No</td>
                    <td>
                        <select name="about_patient[injuries]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['injuries']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['injuries']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Do you have any chronic illnesses? Yes or No</td>
                    <td>
                        <select name="about_patient[chronic_illnesses]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['chronic_illnesses']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['chronic_illnesses']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Do you take any medications on a regular basis? Yes or No</td>
                    <td>
                        <select name="about_patient[medications]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['medications']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['medications']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
            </table>
            <table class="table">
                <tr>
                    <th>Please explain about</th>
                </tr>
                <tr>
                    <td>Appetite:</td>
                    <td>Food habits:</td>
                    <td>Daily working hours:</td>
                    <td>Exercise:</td>
                    <td>Job profile:</td>
                    <td>Height:</td>
                    <td>Weight:</td>
                </tr>
                <tr>
                    <td><input type="text" value="<?= ($aboutPatient['appetite']??'') ?>" name="about_patient[appetite]" class="form-control" /></td>
                    <td><input type="text" value="<?= ($aboutPatient['food_habits']??'') ?>" name="about_patient[food_habits]"  class="form-control"/></td>
                    <td><input type="text" value="<?= ($aboutPatient['daily_working_hours']??'') ?>" name="about_patient[daily_working_hours]"  class="form-control"/></td
                    <td><input type="text" value="<?= ($aboutPatient['exercise']??'') ?>" name="about_patient[exercise]" class="form-control"/></td>
                    <td><input type="text" value="<?= ($aboutPatient['job_profile']??'') ?>" name="about_patient[job_profile]" class="form-control"/></td>
                    <td><input type="text" value="<?= ($aboutPatient['height']??'') ?>" name="about_patient[height]" class="form-control"/></td>
                    <td><input type="text" value="<?= ($aboutPatient['weight']??'') ?>" name="about_patient[weight]" class="form-control"/></td>
                </tr>
            </table>
            <table class="table">
                <tr>
                    <td style="height:35px;">• Have you ever been diagnosed or do you suffer from anxiety? Yes or No</td>
                    <td>
                        <select name="about_patient[anxiety]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['anxiety']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['anxiety']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Have you ever been diagnosed or do you suffer from depression? Yes or No</td>
                    <td>
                        <select name="about_patient[depression]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['depression']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['depression']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td style="height:35px;">• Have you ever been diagnosed or do you suffer from an eating disorder, such as, anorexia, bulimia, or binge eating? Yes or No</td>
                    <td>
                        <select name="about_patient[binge_eating]" class="form-control">
                            <option value="">--select--</option>
                            <option value="Yes" <?= (($aboutPatient['binge_eating']??'') == 'Yes')?'selected':'' ?> >Yes</option>
                            <option value="no" <?= (($aboutPatient['binge_eating']??'') == 'no')?'selected':'' ?> >No</option>
                        </select>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
<!--  <div class="form-group background-design">
    <label for="chief_complaint" class="col-md-8 control-label"><b>PATIENT CONSENT FORM FOR CASE REPORTS
    </b></label>
    </div> -->
    

<div class="form-group background-design">
    <?php 
        $list = array_column($initialAllRecords, 'feedback_form');
        if( $list ){
            echo "<div class='init-list card p-3'>";
            foreach( $list as $key => $value ){
                    $key = $key + 1;
                    echo "<div class='accordion_head'>{$key} Visit Details<span class='plusminus'>+</span></div>";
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
            echo "</div>";
        }
        
    ?>
    <label for="feedback_form" class="col-md-8 control-label"><b>Feedback Form</b></label>
    <label for="service" class="col-md-8 control-label"><b>Services/सेवाए</b></label>
    <div class="row">
        <div class="form-group col-md-9 control-label">
        <?php $feedbackForm = isset($initialPatientRecord->feedback_form)?
                    json_decode($initialPatientRecord->feedback_form,true):[];
            ?>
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
</div>