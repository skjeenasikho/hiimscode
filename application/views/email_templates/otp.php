<!doctype html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="x-apple-disable-message-reformatting" />
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no" />
    <title>OTP Verification</title>
    <!--[if mso]>
      <noscript>
        <xml>
          <o:OfficeDocumentSettings>
            <o:PixelsPerInch>96</o:PixelsPerInch>
            <o:AllowPNG />
          </o:OfficeDocumentSettings>
        </xml>
      </noscript>
    <![endif]-->
    <style>
      html,
      body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background: #f4f6f8;
      }
      table,
      td {
        border-collapse: collapse !important;
      }
      img {
        border: 0;
        outline: none;
        text-decoration: none;
        -ms-interpolation-mode: bicubic;
        display: block;
      }
      a {
        text-decoration: none;
      }
      @media screen and (max-width: 600px) {
        .container {
          width: 100% !important;
        }
        .px {
          padding-left: 16px !important;
          padding-right: 16px !important;
        }
      }
    </style>
  </head>
  <body style="margin:0; padding:0; background:#f4f6f8;">
    <!-- Preheader (hidden) -->
   
    

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f4f6f8;">
      <tr>
        <td align="center" style="padding:24px 12px;">
          <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" class="container" style="width:600px; max-width:600px;">
            <tr>
              <td style="padding:0;">
                <!-- Header image -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                  <tr>
                    <td style="background:#0b2a2e; border-radius:14px 14px 0 0; overflow:hidden;">
                      <!--
                        Email clients require images to be hosted publicly.
                        Replace the src below with your hosted image URL.
                      -->
                      <img
    src="<?php echo base_url() . 'public/email-header-img.png'; ?>"
    width="600"
    alt="Jeena Sikho"
    style="width:100%; max-width:600px; height:auto;"
/>
                    </td>
                  </tr>
                </table>

                <!-- Body card -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#ffffff; border-radius:0 0 14px 14px; overflow:hidden;">
                  <tr>
                    <td class="px" style="padding:28px 28px 10px 28px; font-family:Arial, Helvetica, sans-serif; color:#1b1f24;">
                      <div style="font-size:16px; line-height:24px; margin:0 0 14px 0;">
                        Dear <strong>{{member_name}}</strong>,
                      </div>
                      <div style="font-size:16px; line-height:24px; margin:0 0 14px 0;">
                        Greetings from <strong>Jeena Sikho HiiMS</strong>. We are glad to have you as a valued Health Card Member.
                      </div>
                      <div style="font-size:16px; line-height:24px; margin:0 0 16px 0;">
                        Your One-Time Password (OTP) to redeem <strong>{{points}} points</strong> is:
                      </div>
                    </td>
                  </tr>

                  <!-- OTP block -->
                  <tr>
                    <td class="px" style="padding:0 28px 18px 28px;">
                      <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tr>
                          <td align="center" style="background:#f4f8ff; border:1px solid #d7e6ff; border-radius:12px; padding:16px;">
                            <div style="font-family:Arial, Helvetica, sans-serif; font-size:28px; line-height:34px; letter-spacing:6px; font-weight:700; color:#0b3b8c;">
                              {{otp}}
                            </div>
                            <div style="font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:18px; color:#5a6675; margin-top:8px;">
                              Valid for 10 minutes
                            </div>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>

                  <tr>
                    <td class="px" style="padding:0 28px 18px 28px; font-family:Arial, Helvetica, sans-serif; color:#1b1f24;">
                      <div style="font-size:14px; line-height:22px; margin:0 0 12px 0; color:#3a4653;">
                        This code is valid for 10 minutes. For your security, please do not share this code with anyone.
                      </div>
                      <div style="font-size:14px; line-height:22px; margin:0 0 12px 0; color:#3a4653;">
                        If you did not request this verification code, please ignore this email or contact our support team at
                        <a href="tel:{{support_phone}}" style="color:#0b3b8c; font-weight:700;">{{support_phone}}</a>.
                      </div>
                      <div style="font-size:14px; line-height:22px; margin:0 0 18px 0; color:#3a4653;">
                        Didn't request a code?<br />
                        If you received this email by mistake, please notify us immediately at <a href="mailto:{{support_email}}" style="color:#0b3b8c; font-weight:700;">{{support_email}}</a>.
                      </div>
                      <div style="font-size:14px; line-height:22px; margin:0 0 0 0; color:#3a4653;">
                        Warm regards,<br />
                        <strong>Team Jeena Sikho HiiMS</strong>
                      </div>
                    </td>
                  </tr>

                  <!-- Footer -->
                  <tr>
                    <td class="px" style="padding:18px 28px 26px 28px; border-top:1px solid #eef1f4; font-family:Arial, Helvetica, sans-serif;">
                      <div style="font-size:12px; line-height:18px; color:#6b7785;">
                        If you have any questions, contact support at <a href="tel:{{support_phone}}" style="color:#0b3b8c;">{{support_phone}}</a>.
                      </div>
                    </td>
                  </tr>
                </table>

                <div style="font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:18px; color:#8a95a3; text-align:center; padding:14px 6px 0 6px;">
                  © Jeena Sikho HiiMS
                </div>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
