<?php
final class Mailer
{
    /** Envoie un e-mail via mail() et garde une trace dans storage/mail.log (utile en local). */
    public static function send(string $to, string $subject, string $body): bool
    {
        $from = config('mail_from');
        $headers = "From: $from\r\nContent-Type: text/plain; charset=UTF-8";
        $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
        $log = sprintf("[%s] TO:%s | %s | sent:%s\n%s\n----\n", date('c'), $to, $subject, $ok ? 'yes' : 'no', $body);
        @file_put_contents(ROOT . '/storage/mail.log', $log, FILE_APPEND);
        return $ok;
    }
}
