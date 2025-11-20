<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail = '';
    public $fromName = '';
    public $recipients = [];
    public $userAgent = 'CodeIgniter';
    public $protocol = 'smtp';
    public $SMTPHost = '';
    public $SMTPUser = '';
    public $SMTPPass = '';
    public $SMTPPort = 587;
    public $SMTPTimeout = 5;
    public $SMTPKeepAlive = true;
    public $SMTPCrypto = 'tls';
    public $wordWrap = true;
    public $wrapChars = 76;
    public $mailType = 'html';
    public $charset = 'UTF-8';
    public $validate = false;
    public $priority = 3;
    public $CRLF = "\r\n";
    public $newline = "\r\n";
    public $BCCBatchMode = false;
    public $BCCBatchSize = 200;
    public $DSN = false;

    public function __construct()
    {
        parent::__construct();

        // Load from environment variables
        $this->fromEmail = getenv('MAIL_FROM_ADDRESS') ?: 'noreply@ecommerce.com';
        $this->fromName = getenv('MAIL_FROM_NAME') ?: 'Ecommerce Store';
        $this->SMTPHost = getenv('MAIL_HOST') ?: 'smtp.mailtrap.io';
        $this->SMTPUser = getenv('MAIL_USERNAME') ?: '';
        $this->SMTPPass = getenv('MAIL_PASSWORD') ?: '';
        $this->SMTPPort = getenv('MAIL_PORT') ?: 587;
    }
}
