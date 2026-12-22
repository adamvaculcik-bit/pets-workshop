<?php
// Odeslání poptávky z formuláře na webu e-mailem (PHP mail() na hostingu Wedos).
declare(strict_types=1);

// Kam chodí poptávky. Až budeš mít e-mail na doméně, změň na kontakt@adamvaculcik.cz.
const TO = 'adam.vaculcik@gmail.com';
// Odesílatel musí být adresa na tvé doméně, jinak e-mail často skončí ve spamu.
const FROM = 'web@adamvaculcik.cz';

function back(string $page): void {
    header('Location: ' . $page, true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back('index.html#kontakt');
}

// Ochrana proti robotům: skryté pole musí zůstat prázdné.
if (!empty($_POST['web'])) {
    back('dekujeme.html');
}

function field(string $name, int $max): string {
    $v = trim((string)($_POST[$name] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}
function line(string $v): string {
    return str_replace("\n", ' ', $v);
}

$jmeno    = line(field('jmeno', 100));
$firma    = line(field('firma', 100));
$email    = line(field('email', 150));
$telefon  = line(field('telefon', 30));
$sluzba   = line(field('sluzba', 60));
$podklady = line(field('podklady', 60));
$zprava   = field('zprava', 5000);
$souhlas  = !empty($_POST['souhlas']);

if ($jmeno === '' || $zprava === '' || $sluzba === '' || !$souhlas
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back('chyba.html');
}

$body = "Nová poptávka z webu adamvaculcik.cz\n\n"
      . "Jméno:    $jmeno\n"
      . "Firma:    " . ($firma ?: '-') . "\n"
      . "E-mail:   $email\n"
      . "Telefon:  " . ($telefon ?: '-') . "\n"
      . "Služba:   $sluzba\n"
      . "Podklady: " . ($podklady ?: '-') . "\n\n"
      . "Zpráva:\n$zprava\n";

$subject = '=?UTF-8?B?' . base64_encode("Poptávka z webu: $sluzba – $jmeno") . '?=';
$headers = [
    'From: =?UTF-8?B?' . base64_encode('Web adamvaculcik.cz') . '?= <' . FROM . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];

$ok = mail(TO, $subject, $body, implode("\r\n", $headers), '-f' . FROM);
back($ok ? 'dekujeme.html' : 'chyba.html');
