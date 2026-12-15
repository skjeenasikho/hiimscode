<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EmailTemplate {

    private $CI;
    private $templatePath;

    public function __construct() {
        $this->CI =& get_instance();
        $this->templatePath = APPPATH . 'views/email_templates/';
    }

    /**
     * Render a template file with variable substitution
     * Supports both {{variable}} and $variable placeholders
     */
    public function render($template, $vars = []) {
        $filePath = $this->templatePath . $template . '.php';

        if (!file_exists($filePath)) {
            show_error("Email template not found: {$filePath}");
        }

        $html = file_get_contents($filePath);

        // Replace {{variable}} placeholders
        foreach ($vars as $key => $value) {
            $html = str_replace('{{' . $key . '}}', $value, $html);
        }

        return $html;
    }

    /**
     * Send email using a template
     */
    public function send($args = []) {
        $defaults = [
            'fromMail'    => 'hiims.reporting@jeenasikho.com',
            'fromName'    => 'Jeena Sikho HiiMS',
            'toMail'      => '',
            'toName'      => '',
            'subject'     => 'No Subject',
            'template'    => '',   // template file name (without .html)
            'body'        => '',   // raw HTML body (used if no template)
            'vars'        => [],   // template variables
            'cc'          => [],   // array of ['mail' => '', 'name' => '']
            'bcc'         => [],
            'attachments' => [],   // array of file paths
        ];

        $data = array_merge($defaults, $args);

        // Build body from template or raw
        if (!empty($data['template'])) {
            $data['body'] = $this->render($data['template'], $data['vars']);
        }

        return $this->_send($data);
    }

    /**
     * Core send logic (PHPMailer)
     */
    private function _send($data) {
        $this->CI->load->library('PHPMailerLoad');
        $mail = $this->CI->phpmailerload->load();

        try {
            $mail->isSMTP();
            $mail->Host       = 'mail.jeenasikho.co.in';
            $mail->SMTPAuth   = true;
            $mail->AuthType   = 'LOGIN';
            $mail->Username   = 'hiims.reporting@jeenasikho.com';
            $mail->Password   = 'H!!ms@8888';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ]
            ];

            $mail->setFrom($data['fromMail'], $data['fromName']);
            $mail->addAddress($data['toMail'], $data['toName']);

            // CC
            foreach ($data['cc'] as $cc) {
                $mail->addCC($cc['mail'], $cc['name'] ?? '');
            }

            // BCC
            foreach ($data['bcc'] as $bcc) {
                $mail->addBCC($bcc['mail'], $bcc['name'] ?? '');
            }

            // Attachments
            foreach ($data['attachments'] as $file) {
                if (file_exists($file)) {
                    $mail->addAttachment($file);
                }
            }

            $mail->isHTML(true);
            $mail->Subject = $data['subject'];
            $mail->Body    = $data['body'];
            $mail->AltBody = strip_tags($data['body']); // plain text fallback

            return $mail->send();

        } catch (Exception $e) {
            log_message('error', 'EmailTemplate send failed: ' . $mail->ErrorInfo);
            return false;
        }
    }
}