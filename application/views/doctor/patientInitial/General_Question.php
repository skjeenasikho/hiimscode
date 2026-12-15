<section>
    <label for="poorav_karma" class="control-label gray w-100"><b>General Question</b></label>
    <?php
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
    $general = $details;
    $GeneralQuestion = multipleJsonRecord($pastHistory);

    visitHistory(['visitHistory' => $GeneralQuestion['general']??[], 'type' => 'table', 'keyName' => $medicalLabels ]);

    ?>
    <div class="row m-0 my-3 ">
        <?php
        foreach ($medicalLabels as $key => $value) {
            echo "<div class='col-md-7'>
                            {$value}
                        </div>"; ?>
        <div class='col-md-2'>
            <select name='general[<?= $key ?>][dropdown]' class='form-control'>
                <option value=''>--select--</option>
                <option value='Yes'
                    <?= (isset($general['general'][$key]['dropdown']) && $general['general'][$key]['dropdown'] == 'Yes' )? 'selected' : '' ?>>
                    Yes
                </option>
                <option value='no'
                <?= (isset($general['general'][$key]['dropdown']) && $general['general'][$key]['dropdown'] == 'no' )? 'selected' : '' ?>>
                    No</option>
            </select>
        </div>
        <div class='col-md-3'>
            <textarea rows='1' name='general[<?= $key ?>][remark]'
                class='form-control'><?= $general['general'][$key]['remark'] ?? '' ?></textarea>
        </div>
        <?php } ?>
    </div>

    <?php visitHistory(['visitHistory' => $GeneralQuestion['about_patient']??[], 'type' => 'table' ]); ?>
    <table class="table table-borderless">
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
            foreach ($PleaseexplainKeys as $value) {
                echo "<td>{$value}</td>";
            }
            ?>
        </tr>
        <tr>
            <td><input type="text"
                    value="<?= $general['about_patient']['appetite'] ?? '' ?>"
                    name="about_patient[appetite]" class="form-control" /></td>
            <td><input type="text"
                    value="<?= ($general['about_patient']['food_habits'] ?? '') ?>"
                    name="about_patient[food_habits]" class="form-control" /></td>
            <td><input type="text"
                    value="<?= ($general['about_patient']['daily_working_hours'] ?? '') ?>"
                    name="about_patient[daily_working_hours]" class="form-control" /></td>
            <td><input type="text"
                    value="<?= ($general['about_patient']['exercise'] ?? '') ?>"
                    name="about_patient[exercise]" class="form-control" /></td>
            <td><input type="text"
                    value="<?= ($general['about_patient']['job_profile'] ?? '') ?>"
                    name="about_patient[job_profile]" class="form-control" /></td>
            <td>
                <div class="d-flex">
                    <input type="text" style="width: 70px;"
                        value="<?= ($general['about_patient']['height']['feet'] ?? '') ?>"
                        name="about_patient[height][feet]" class="form-control p-1" placeholder="Feet"
                        onkeyup="return isNumber(event, 15)" onkeypress="return isNumber(event)" />
                    &nbsp;
                    <input type="text" style="width: 70px;" placeholder="Inch"
                        value="<?= ($general['about_patient']['height']['inch'] ?? '') ?>"
                        name="about_patient[height][inch]" class="form-control p-1" onkeypress="return isNumber(event)"
                        onkeyup="return isNumber(event)" />
                </div>
            </td>
            <td><input type="text"
                    value="<?= ($general['about_patient']['weight'] ?? '') ?>"
                    name="about_patient[weight]" class="form-control" onkeyup="return isNumber(event, 200)"
                    onkeypress="return isNumber(event)" /></td>
        </tr>
    </table>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='generalQuestion[summary_remark]' rows="1" class='form-control m-0'><?= ($general['generalQuestion']['summary_remark']?? '') ?></textarea>
    </div>
</section>