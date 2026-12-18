<?php
/*
 * PHP Mailer Utils
 *
 * @author BR
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';

/**
 * Send email
 * 
 * @param string|array $to
 * @param string $subject
 * @param string $message
 * @param array $attachments
 * @param array $cc
 * @param array $bcc
 * @return boolean
 * @throws Exception
 */
function send_mail($to, $subject, $message, $attachments = [], $cc = [], $bcc = []) {
    global $config;
    
    $mail = new PHPMailer(true);
    
    try {
        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_user'];
        $mail->Password = $config['smtp_pass'];
        $mail->SMTPSecure = $config['smtp_crypto'];
        $mail->Port = $config['smtp_port'];
        
        // Nuevas configuraciones
        $mail->CharSet = $config['smtp_charset'];
        $mail->SMTPDebug = $config['smtp_debug'];
        $mail->Timeout = $config['smtp_timeout'];
        $mail->SMTPKeepAlive = $config['smtp_keep_alive'];
        $mail->Priority = $config['smtp_priority'];
        $mail->WordWrap = $config['smtp_wordwrap'];
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => $config['smtp_verify_peer'],
                'verify_peer_name' => $config['smtp_verify_peer']
            ]
        ];
        
        // Remitente
        $mail->setFrom($config['smtp_from_email'], $config['smtp_from_name']);
        
        // Destinatarios
        if (is_array($to)) {
            foreach ($to as $email) {
                $mail->addAddress($email);
            }
        } else {
            $mail->addAddress($to);
        }
        
        // CC
        if (!empty($cc)) {
            foreach ($cc as $email) {
                $mail->addCC($email);
            }
        }
        
        // BCC
        if (!empty($bcc)) {
            foreach ($bcc as $email) {
                $mail->addBCC($email);
            }
        }
        
        // Adjuntos
        if (!empty($attachments)) {
            foreach ($attachments as $file) {
                $mail->addAttachment($file);
            }
        }
        
        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message); // Versión texto plano del mensaje

        if (empty($message) && !$config['smtp_allow_empty']) {
            throw new Exception('El mensaje no puede estar vacío');
        }
        
        $result = $mail->send();
        
        if ($config['smtp_keep_alive'] === false) {
            $mail->smtpClose();
        }
        
        return $result;

    } catch (Exception $e) {
        if ($config['smtp_debug'] > 0) {
            error_log('Error PHPMailer: ' . $mail->ErrorInfo);
        }
        throw new Exception('Error al enviar email: ' . $e->getMessage());
    }
}