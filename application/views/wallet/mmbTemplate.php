<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
</head>
<body style="
background-color: #F8F8F8;
margin: 0;
padding: 0;">
    <div class="container" style=" background-color: #FFFFFF;
    max-width: 600px;
    margin: 20px auto;
    border: 1px solid #E0E0E0;
    border-radius: 10px;
    overflow: hidden;">
        <div class="header" style="background-color: #FFFFFF;
        padding: 10px 20px;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        background-image: linear-gradient(darkgreen, lightblue);
        height: 150px; margin: auto;">
            <img src="<?= base_url('public/uploads/shuddhi_logo.png') ?>" alt="Company Logo" style="width: 200px;">
         
        </div>
        <div class="content" style=" padding: 20px;
        text-align: center;
        height: 400px;">
            <h3 style="    color: black;
            font-weight: 400;
            font-size: 24px;
            margin-bottom: 10px;
            font-family: cursive;"> <b> New MMB Enrolment</b></h3>
            <table style="color: black;
            font-size: 15px;
            line-height: 1.5;
            margin-top: 60px;
            list-style: none; margin: auto;">
            <tr><td style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">UHID No.  </td><td style="text-align: left; border: 1px solid #dee2e6; padding: 10px;"><?= $partnerSystemPrimaryId ?></td></tr>
            <tr><td style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">Patient Name   </td><td style="text-align: left; border: 1px solid #dee2e6; padding: 10px;"><?=  "{$firstName} {$lastName}" ?></td></tr>
            <tr><td style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">Location (Booked Location)  </td><td style="text-align: left; border: 1px solid #dee2e6; padding: 10px;"> <?= $clinicInfo['clinicName'] ?></td></tr>
            <tr><td style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">Booked By (Doctor Name)  </td><td style="text-align: left; border: 1px solid #dee2e6; padding: 10px;"> <?= $doctorName ?></td></tr>
            <tr ><td style="text-align: right; border: 1px solid #dee2e6; padding: 10px;">Amount Received  </td><td style="text-align: left; border: 1px solid #dee2e6; padding: 10px;"> <?= "Rs.". $amount ?></td></tr>
                
                
                
                
            </tr>
            
             </table>       
         
        </div>
       
    </div>
</body>
</html>