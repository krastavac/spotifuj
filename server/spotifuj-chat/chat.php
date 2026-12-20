<?php
// Spotifuj chat: anonimne poruke slušalaca. Čuva poruke u SQLite bazi u ./data.
// Brisanje poruke: chat.php?admin=ADMIN_KEY&del=ID   (vraćanje: &undel=ID)
const ADMIN_KEY = 'PROMENITE-OVO';
const SALT = 'PROMENITE-OVO';
const ORIGINS = ['https://spotifuj.in.co.rs', 'http://spotifuj.in.co.rs', 'https://krastavac.github.io'];
const DB_FILE = __DIR__ . '/data/chat.sqlite';
const MAX_LEN = 500, MAX_NAME = 30, PER_IP_SECONDS = 15, GLOBAL_PER_MIN = 40, PAGE = 60;

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, ORIGINS, true)) {
  header('Access-Control-Allow-Origin: ' . $origin);
  header('Vary: Origin');
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function out($code, $data) { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') out(204, null);

try {
  $db = new PDO('sqlite:' . DB_FILE, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  $db->exec('PRAGMA journal_mode=WAL');
  $db->exec('CREATE TABLE IF NOT EXISTS msgs (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, text TEXT NOT NULL, ts INTEGER NOT NULL, ip TEXT NOT NULL, hidden INTEGER NOT NULL DEFAULT 0)');
  $db->exec('CREATE INDEX IF NOT EXISTS msgs_ip_ts ON msgs(ip, ts)');
} catch (Throwable $e) { out(500, ['error' => 'Baza trenutno ne radi.']); }

function clean($s, $max) {
  $s = (string)$s;
  if (!mb_check_encoding($s, 'UTF-8')) $s = '';
  $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F\x{200B}-\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u', '', $s);
  $s = preg_replace("/\r\n?/", "\n", $s);
  $s = preg_replace("/\n{3,}/", "\n\n", $s);
  return mb_substr(trim($s), 0, $max);
}

// Moderacija
if (isset($_GET['admin'])) {
  if (!hash_equals(ADMIN_KEY, (string)$_GET['admin'])) out(403, ['error' => 'Pogrešan ključ.']);
  if (isset($_GET['del'])) { $db->prepare('UPDATE msgs SET hidden=1 WHERE id=?')->execute([(int)$_GET['del']]); out(200, ['ok' => true, 'hidden' => (int)$_GET['del']]); }
  if (isset($_GET['undel'])) { $db->prepare('UPDATE msgs SET hidden=0 WHERE id=?')->execute([(int)$_GET['undel']]); out(200, ['ok' => true, 'shown' => (int)$_GET['undel']]); }
  $rows = $db->query('SELECT id, name, text, ts, hidden FROM msgs ORDER BY id DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
  out(200, ['messages' => $rows]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $after = max(0, (int)($_GET['after'] ?? 0));
  $st = $db->prepare('SELECT id, name, text, ts FROM (SELECT * FROM msgs WHERE hidden=0 AND id>? ORDER BY id DESC LIMIT ' . PAGE . ') ORDER BY id ASC');
  $st->execute([$after]);
  $rows = $st->fetchAll(PDO::FETCH_ASSOC);
  foreach ($rows as &$r) { $r['id'] = (int)$r['id']; $r['ts'] = (int)$r['ts']; }
  // Spisak skrivenih, da ih klijent ukloni ako ih već prikazuje
  $hid = $db->query('SELECT id FROM msgs WHERE hidden=1 ORDER BY id DESC LIMIT 100')->fetchAll(PDO::FETCH_COLUMN);
  out(200, ['messages' => $rows, 'hidden' => array_map('intval', $hid)]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(405, ['error' => 'Nije dozvoljeno.']);
if ($origin !== '' && !in_array($origin, ORIGINS, true)) out(403, ['error' => 'Nije dozvoljeno.']);
if (trim((string)($_POST['website'] ?? '')) !== '') out(200, ['ok' => true]); // zamka za botove

$name = clean($_POST['name'] ?? '', MAX_NAME);
if ($name === '') $name = 'Anonimni slušalac';
$text = clean($_POST['text'] ?? '', MAX_LEN);
if (mb_strlen($text) < 2) out(400, ['error' => 'Poruka je prazna.']);
if (preg_match_all('~https?://|www\.~i', $text) > 2) out(400, ['error' => 'Najviše dva linka po poruci.']);

$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
$iph = hash('sha256', SALT . $ip);
$now = time();
$st = $db->prepare('SELECT COUNT(*) FROM msgs WHERE ip=? AND ts>?'); $st->execute([$iph, $now - PER_IP_SECONDS]);
if ($st->fetchColumn() > 0) out(429, ['error' => 'Polako, sačekajte par sekundi pre sledeće poruke.']);
$st = $db->prepare('SELECT COUNT(*) FROM msgs WHERE ts>?'); $st->execute([$now - 60]);
if ($st->fetchColumn() >= GLOBAL_PER_MIN) out(429, ['error' => 'Previše poruka trenutno, probajte za minut.']);
$st = $db->prepare('SELECT text FROM msgs WHERE ip=? ORDER BY id DESC LIMIT 1'); $st->execute([$iph]);
if ($st->fetchColumn() === $text) out(400, ['error' => 'Ista poruka je već poslata.']);

$db->prepare('INSERT INTO msgs (name, text, ts, ip) VALUES (?, ?, ?, ?)')->execute([$name, $text, $now, $iph]);
out(200, ['ok' => true, 'message' => ['id' => (int)$db->lastInsertId(), 'name' => $name, 'text' => $text, 'ts' => $now]]);
