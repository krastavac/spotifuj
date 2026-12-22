<?php
// Spotifuj „Pošalji muziku“: prima formu sa sajta i šalje je mejlom.
// Adresa primaoca je samo u config.php na serveru (vidi config.sample.php) i ne sme u repozitorijum.
const ORIGINS = ['https://spotifuj.in.co.rs', 'http://spotifuj.in.co.rs', 'https://krastavac.github.io'];
const DB_FILE = __DIR__ . '/data/muzika.sqlite';
const LICENSES = ['CC BY-SA 4.0', 'CC BY 4.0', 'Drugo (napiši u poruci)'];
const PER_IP_HOUR = 5, GLOBAL_PER_HOUR = 40;

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, ORIGINS, true)) {
  header('Access-Control-Allow-Origin: ' . $origin);
  header('Vary: Origin');
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function out($code, $data) { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['error' => 'Nije dozvoljeno.']);
if (!in_array($origin, ORIGINS, true)) out(403, ['error' => 'Nije dozvoljeno.']);
if (trim((string)($_POST['website'] ?? '')) !== '') out(200, ['ok' => true]); // zamka za botove

$conf = is_file(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
if (empty($conf['to']) || empty($conf['salt'])) out(500, ['error' => 'Slanje trenutno ne radi. Pokušaj kasnije.']);

function field($key, $max, $lines = false) {
  $s = $_POST[$key] ?? '';
  if (!is_string($s) || !mb_check_encoding($s, 'UTF-8')) return '';
  $s = str_replace(["\r\n", "\r"], "\n", $s);
  $s = preg_replace($lines ? '/[^\P{C}\n\t]/u' : '/\p{C}+/u', $lines ? '' : ' ', $s); // bez kontrolnih znakova
  return mb_substr(trim($s), 0, $max);
}
$name = field('name', 120);
$link = field('link', 500);
$lic = field('license', 60);
$mail = field('email', 200);
$note = field('note', 3000, true);

if ($name === '') out(400, ['error' => 'Upiši ime izvođača.']);
if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $link)) out(400, ['error' => 'Link ka muzici nije ispravan.']);
if (!in_array($lic, LICENSES, true)) out(400, ['error' => 'Izaberi licencu.']);
if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) out(400, ['error' => 'Email nije ispravan.']);
if (($_POST['ok'] ?? '') !== '1') out(400, ['error' => 'Potvrdi da je muzika tvoja.']);

try {
  $db = new PDO('sqlite:' . DB_FILE, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  $db->exec('CREATE TABLE IF NOT EXISTS sent (ip TEXT NOT NULL, ts INTEGER NOT NULL)');
  $ip = hash('sha256', $conf['salt'] . ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''));
  $now = time();
  $db->prepare('DELETE FROM sent WHERE ts<?')->execute([$now - 3600]);
  $st = $db->prepare('SELECT COUNT(*), COALESCE(SUM(ip=?), 0) FROM sent');
  $st->execute([$ip]);
  [$all, $own] = $st->fetch(PDO::FETCH_NUM);
  if ($own >= PER_IP_HOUR || $all >= GLOBAL_PER_HOUR) out(429, ['error' => 'Previše poruka za sada. Pokušaj za sat vremena.']);
  $db->prepare('INSERT INTO sent (ip, ts) VALUES (?, ?)')->execute([$ip, $now]);
} catch (Throwable $e) { out(500, ['error' => 'Slanje trenutno ne radi. Pokušaj kasnije.']); }

$body = "Izvođač: $name\nLink: $link\nLicenca: $lic\nEmail: $mail\n\n$note\n\nPošiljalac je potvrdio da je autor i vlasnik snimka i da muziku pušta pod navedenom licencom.\n";
$from = $conf['from'] ?? 'spotifuj@in.co.rs';
$headers = [
  'From' => "Spotifuj <$from>",
  'Reply-To' => $mail,
  'MIME-Version' => '1.0',
  'Content-Type' => 'text/plain; charset=utf-8',
  'Content-Transfer-Encoding' => 'base64',
];
// -f: pošiljalac na koverti mora biti sa in.co.rs, inače SPF ne prolazi i Gmail odbije poruku
$subject = '=?UTF-8?B?' . base64_encode('Muzika za Spotifuj: ' . mb_substr($name, 0, 40)) . '?=';
if (!@mail($conf['to'], $subject, chunk_split(base64_encode($body)), $headers, '-f' . $from)) out(502, ['error' => 'Poruka nije poslata. Pokušaj kasnije.']);
out(200, ['ok' => true]);
