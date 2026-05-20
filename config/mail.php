<?php
// Placeholder for mail config using PHPMailer
return [
    'host' => getEnvVar('MAIL_HOST', 'smtp.mailtrap.io'),
    'port' => getEnvVar('MAIL_PORT', 2525),
    'username' => getEnvVar('MAIL_USERNAME', ''),
    'password' => getEnvVar('MAIL_PASSWORD', ''),
    'from_address' => getEnvVar('MAIL_FROM_ADDRESS', 'hello@philiaevents.com'),
    'from_name' => getEnvVar('MAIL_FROM_NAME', 'Philia Events'),
];
