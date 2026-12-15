<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Lab Test Report</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Poppins:wght@200;300;400;500;600&display=swap');
    .top-header {
        font-family: 'Open Sans', sans-serif;
        font-family: 'Poppins', sans-serif;
    }
    .top-header h4 {
        width: 150px;
        text-align: center;
        border-bottom: 2px solid #000;
        margin: 0px auto;
    }
    table, th {
        border: 1px solid #000;
        border-collapse: collapse;
    }
    th {
        font-size: 12px;
        padding: 5px;
        text-align: center;
    }
    td {
        padding: 5px 0px;
        border-right: 1px solid #000;
        text-align: center;
        font-size: 11px;
    }
    table {
        width: 100%;
    }
    </style>
</head>
<body>
<htmlpageheader name="firstpage" class="hide"></htmlpageheader>
<htmlpageheader name="otherpages" class="hide">
    <span class="float_left"></span>
    <span class="padding_5"> &nbsp; &nbsp; &nbsp;</span>
    <span class="float_right"></span>
</htmlpageheader>
<sethtmlpageheader name="firstpage" value="on" show-this-page="1" />
<sethtmlpageheader name="otherpages" value="on" />
<htmlpagefooter name="myfooter" class="hide">
    <div align="center">
        <br><span class="padding_10">Page {PAGENO} of {nbpg}</span>
    </div>
</htmlpagefooter>
<sethtmlpagefooter name="myfooter" value="on" />

<div class="container">
    <div class="top-header" style="border:1px solid #000; padding:10px 30px 0px 0px; text-align:center;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h4 style="letter-spacing:.4px;"> LAB TEST RECEIPT</h4>
                    <table class="logo-table" style="border:none;" border="none">
                        <tr style="border:none">
                            <td style="border:none">
                                <img style="max-width: 130px; margin-left:20px; float:left;" src="public/uploads/logo11.png" alt="logo">
                            </td>
                            <td style="border:none">
                                <h2 style="line-height:10px; color:#120573; font-family:'Open Sans', sans-serif; margin-bottom:-10px;">
                                    <?= $branchDetail['firm_name'] ? $branchDetail['firm_name'] : "JEENA SIKHO LIFECARE LTD"; ?>
                                </h2>
                            </td>
                            <?php if(!empty($branchDetail['branch_logo'])) { ?>
                                <td style="border:none">
                                    <img style="max-width: 120px; height: 100px; margin-left:20px;" src="public/<?= $branchDetail['branch_logo']; ?>" alt="logo">
                                </td>
                            <?php } ?>
                        </tr>
                    </table>
                    <p style="padding-top: -30px; width:50%; text-align:center; color:#120573; margin-left:auto; margin-right:auto; font-size:12px; line-height:17px; font-family: 'Open Sans', sans-serif;">
                        <?= $branchDetail['address']; ?><br>
                        Tehsil-<?= $branchDetail['tehsil']; ?> Distt-<?= $branchDetail['district']; ?>, <?= $branchDetail['state']; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="row" style="border-left:1px solid #000; border-right:1px solid #000; line-height:25px;">
        <p style="text-align: center; margin: 0px auto;">
            <span style="font-size:12px; font-weight:600; color:#120573;">GSTIN/UIN: <strong><?php //echo $branchDetail['gst_number']; ?></strong></span>
        </p>
    </div> -->

    <div class="detail" width="100%" style="border:1px solid #000;">
        <div class="row">
            <div class="col-md-6" width="50%" style="padding:0px 15px; line-height:12px; float:left;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;">
                    Dated: <?= date("d-M-Y", strtotime($labTestDetail['created_at'])); ?>
                </p>
                <p style="line-height:20px; font-size:11px;">
                    Name: <?= $patientDetail['patient']; ?><br>
                    Phone No.: <?= $patientDetail['contact_number']; ?><br>
                    Father/Husband Name: <?= $patientDetail['parent_name']; ?><br>
                    Address: <?= $patientDetail['address'].', '.$patientDetail['area'].', '.$patientDetail['tehsil'].', '.$patientDetail['city'].', '.$patientDetail['state'].'('.$patientDetail['pin_code'].')'; ?>
                </p>
            </div>
            <div class="col-md-6" width="25%" style="font-size:12px; line-height:15px; float:right;">
                <p style="padding:-8px 0px 0px 0px; font-size:11px;">Report ID: <?= $labTestDetail['id']; ?></p>
                <p style="line-height:16px; font-size:11px;">Sex: <?= $patientDetail['gender']; ?></p>
                <p style="font-size:11px; line-height:16px; padding-top:-10px;">
                    Age: <?= $patientDetail['age']; ?><br>
                    UHID: <?= $patientDetail['uhid']; ?><br>
                    State Name: <?= $branchDetail['state']; ?>, Code: <?= $branchDetail['state_code']; ?><br>
                </p>
            </div>
        </div>
    </div>

    
    <table width="100%">
         <tr style="background: #c2fafc;">
             <th width="80%" class="column-header" style="text-align: left; padding-left:15px;">Test Name</th>
             <th width="20%" class="column-header">Amount</th>
         </tr>
         <tr style="border:1px solid #000;">
             <td style="font-size: 12.8px; border-right:1px solid #000; padding: 7px 15px; text-align: left; letter-spacing: .3px;"><?= $labTests['test_name']; ?></td>
             <td style="font-size: 12.8px; padding: 5px 10px; text-align: center;"> ₹ <?= $labTests['test_fee'] ? $labTests['test_fee'] : 'N/A'; ?></td>
           </tr>
            <tr>
                  <td style="font-size:16.2px; border-left: none; border-right:1px solid #000; text-align: right; padding:10px;"><strong>Total Amount: </strong></td>
                  <td style="text-align: center;"> ₹ <?= $labTests['test_fee'] ? $labTests['test_fee'] : 'N/A'; ?></td>    
                </tr>
       
    </table>                                    
    <table width="100%" style="border-collapse: collapse; margin-top:20px;">
        <tr>
            <td style="font-size:10px; padding:10px 15px 20px; line-height:15px; border-right: 1px solid #cccccc9c;">
                <p>THIS IS A COMPUTER GENERATED REPORT HENCE REQUIRES NO SIGNATURE.</p>
                <p style="line-height:35px;"><strong>Note: Incase of any queries kindly mail to care@jeenasikho.co.in</strong></p>
            </td>
            <td style="padding:15px 15px 0px 15px; text-align: end;">
                <p style="line-height:25px;"><strong>FOR JEENA SIKHO LIFE CARE LTD.</strong></p>
                <br><br><br>
            </td>
        </tr>
    </table>

</div>
</body>
</html>
