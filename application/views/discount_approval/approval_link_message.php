
<?php
$title = $title ?? 'Approval Link Unavailable';
$message = $message ?? 'This approval link is no longer available.';
$type = $type ?? 'warning';

$isSuccess = ($type === 'success');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= html_escape($title) ?> | HIIMS</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #263238;
        }

        .approval-card {
            width: 100%;
            max-width: 480px;
            padding: 40px 30px;
            background: #fff;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        .approval-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .approval-icon.success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .approval-icon.warning {
            background: #fff3e0;
            color: #ef6c00;
        }

        h2 {
            font-size: 23px;
            margin: 0 0 15px;
        }

        p {
            color: #667085;
            font-size: 15px;
            line-height: 1.7;
            margin: 0;
        }

        .footer-note {
            border-top: 1px solid #eef0f3;
            margin-top: 28px;
            padding-top: 20px;
            font-size: 12px;
            color: #98a2b3;
        }
    </style>
</head>

<body>

<div class="approval-card">

    <div class="approval-icon <?= $isSuccess ? 'success' : 'warning' ?>">
        <i class="fa <?= $isSuccess ? 'fa-check-circle' : 'fa-info-circle' ?>"></i>
    </div>

    <h2><?= html_escape($title) ?></h2>

    <p><?= html_escape($message) ?></p>

    <div class="footer-note">
        HIIMS Discount Approval System
    </div>

</div>

</body>
</html>
