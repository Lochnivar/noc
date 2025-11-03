<?php

use Kovacorp\Noc\Helpers\mailer;
use PHPMailer\PHPMailer\PHPMailer;

class mailerAdapter{

public $mailer;

    public function __construct(){
        $mailer = new PHPMailer();

        return $mailer;
    }
}