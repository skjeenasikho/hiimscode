<!DOCTYPE html>
<html>
    <head>
        <style>
            .MsgBody-html pre {
                display: none !important;
            }
        </style>
    </head>
<body>
    <p>Dear Monika Goel,</p>

    <p>
        Please find the discount approval report for
        <strong><?= html_escape($reportDate) ?></strong>.
    </p>

    <p>
        <a href="<?= html_escape($shortLink) ?>">
            Download Discount Approval Report
        </a>
    </p>

    <p>
        Regards,<br>
        Jeena Sikho
    </p>
</body>
</html>