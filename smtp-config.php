<?php

/**
 * Plugin Name: SMTP Config
 * Description: Force WordPress to send emails via SMTP using wp-config constants.
 * Author: Lawal Yusuf
 * Version: 1.0
 */

/**
 * Configure WordPress PHPMailer for SMTP
 *
 * @param PHPMailer $phpmailer
 */

add_action('phpmailer_init', function ($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = SMTP_HOST;
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Port       = SMTP_PORT;
    $phpmailer->Username   = SMTP_USER;
    $phpmailer->Password   = SMTP_PASS;
    $phpmailer->SMTPSecure = SMTP_SECURE ?: '';  // allow empty
    $phpmailer->From       = SMTP_FROM_EMAIL;
    $phpmailer->FromName   = SMTP_FROM_NAME;

    // Debugging
    $phpmailer->SMTPDebug  = 2;
    $phpmailer->Debugoutput = 'error_log';
});
