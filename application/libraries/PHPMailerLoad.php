<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class PHPMailerLoad {
    public function __construct() {
        log_message('Debug', 'PHPMailer class is loaded.');
    }

    public function load() {
        // Include PHPMailer library files
        require_once(APPPATH.'libraries/PHPMailer/src/Exception.php');
        require_once(APPPATH.'libraries/PHPMailer/src/PHPMailer.php');
        require_once(APPPATH.'libraries/PHPMailer/src/SMTP.php');

        $mail = new PHPMailer(true);
        return $mail;
    }
}