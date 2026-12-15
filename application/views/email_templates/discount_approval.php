<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <title>Discount Approval Required</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="margin:0; padding:0; background:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background:#f4f6f8; padding:30px 10px;">

        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:600px; width:100%; background:#ffffff; border-radius:8px; overflow:hidden;">

                    <!-- Header -->

                    <tr>
                        <td style="background:#0b6c4b; padding:25px; text-align:center;">

                            <h2 style="margin:0; color:#ffffff; font-size:24px;">
                                Discount Approval Required
                            </h2>

                            <p style="margin:8px 0 0; color:#e8f5ef; font-size:14px;">
                                <?= htmlspecialchars($details['approval_level']) ?>
                            </p>

                        </td>
                    </tr>


                    <!-- Content -->

                    <tr>
                        <td style="padding:30px;">

                            <p style="font-size:16px; color:#333333; margin-top:0;">
                                Dear
                                <strong>
                                    <?= htmlspecialchars($details['approver_name']) ?>
                                </strong>,
                            </p>

                            <p style="font-size:14px; line-height:1.6; color:#555555;">
                                A discount request has been submitted and requires your approval.
                                Please review the details below and take the appropriate action.
                            </p>


                            <!-- Patient Details -->

                            <table width="100%" cellpadding="8" cellspacing="0"
                                style="border-collapse:collapse; margin-top:20px;">

                                <tr style="background:#f5f7f8;">
                                    <td width="40%" style="font-size:14px; font-weight:bold; color:#444;">
                                        Patient
                                    </td>

                                    <td style="font-size:14px; color:#555;">
                                        <?= htmlspecialchars($details['patient_name']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="font-size:14px; font-weight:bold; color:#444;">
                                        UHID
                                    </td>

                                    <td style="font-size:14px; color:#555;">
                                        <?= htmlspecialchars($details['uhid']) ?>
                                    </td>
                                </tr>

                                <tr style="background:#f5f7f8;">
                                    <td style="font-size:14px; font-weight:bold; color:#444;">
                                        Discount On
                                    </td>

                                    <td style="font-size:14px; color:#555;">
                                        <?= htmlspecialchars($details['discount_type']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="font-size:14px; font-weight:bold; color:#444;">
                                        Bill Amount
                                    </td>

                                    <td style="font-size:14px; color:#555;">
                                        &#8377;<?= number_format((float)$details['total_amount'], 2) ?>
                                    </td>
                                </tr>

                                <tr style="background:#f5f7f8;">
                                    <td style="font-size:14px; font-weight:bold; color:#444;">
                                        Requested Discount
                                    </td>

                                    <td style="font-size:14px; color:#d35400; font-weight:bold;">

                                        <?php if (!empty($details['discount_percentage'])): ?>

                                            <?php
                                                $percentageAmount = ((float)$details['total_amount'] * (float)$details['discount_percentage']) / 100;
                                            ?>

                                            <?= htmlspecialchars($details['discount_percentage']) ?>% (&#8377;<?= number_format($percentageAmount, 2) ?>)

                                        <?php elseif (!empty($details['discount_fixed'])): ?>

                                            &#8377;<?= number_format((float)$details['discount_fixed'], 2) ?>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>
                                </tr>

                            </table>


                            <!-- Approval Button -->

                            <div style="text-align:center; margin:30px 0;">

                                <a href="<?= htmlspecialchars($details['approval_link']) ?>"
                                    style="
                                        display:inline-block;
                                        padding:13px 28px;
                                        background:#0b6c4b;
                                        color:#ffffff;
                                        text-decoration:none;
                                        border-radius:5px;
                                        font-size:15px;
                                        font-weight:bold;
                                    ">
                                    Review &amp; Approve Discount
                                </a>

                            </div>


                            <p style="font-size:12px; color:#888888; line-height:1.5;">
                                If the button above does not work, copy and paste the following
                                link into your browser:
                            </p>

                            <p style="font-size:12px; word-break:break-all;">
                                <a href="<?= htmlspecialchars($details['approval_link']) ?>"
                                    style="color:#0b6c4b;">
                                    <?= htmlspecialchars($details['approval_link']) ?>
                                </a>
                            </p>

                        </td>
                    </tr>


                    <!-- Footer -->

                    <tr>
                        <td style="background:#f5f7f8; padding:20px; text-align:center;">

                            <p style="margin:0 0 8px; font-size:13px; color:#666;">
                                Need help?
                            </p>

                            <p style="margin:0; font-size:13px; color:#666;">

                                <?= htmlspecialchars($details['support_phone']) ?>

                                &nbsp; | &nbsp;

                                <?= htmlspecialchars($details['support_email']) ?>

                            </p>

                            <p style="margin:15px 0 0; font-size:11px; color:#999;">
                                This is an automated email. Please do not reply directly to this email.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>

</html>