<?php
// Local command-line access only. Does not create a public admin endpoint.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$config = require dirname(__DIR__).'/config.php';
$file = $config['enquiry_dir'].'/enquiries.sqlite';
if (!is_file($file)) { echo "No enquiries yet.\n"; exit; }
$db = new PDO('sqlite:'.$file, null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
if (($argv[1] ?? '') === '--delete') {
    $id = $argv[2] ?? '';
    if (!ctype_digit($id) || (int)$id < 1) { fwrite(STDERR, "Usage: php tools/enquiries.php --delete NUMERIC_ID\n"); exit(1); }
    $query=$db->prepare('DELETE FROM enquiries WHERE id=?'); $query->execute([(int)$id]);
    echo $query->rowCount()." enquiry deleted.\n"; exit;
}
$rows = $db->query('SELECT * FROM enquiries ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
if (($argv[1] ?? '') === '--csv') {
    $output = fopen('php://stdout','w');
    fputcsv($output,['id','name','email','phone','service','budget','message','created_at']);
    foreach($rows as $row) { foreach ($row as &$value) { if (preg_match('/^[=+@\-\t\r\n]/', (string)$value)) $value = "'".$value; } unset($value); fputcsv($output,$row); }
    fclose($output);
} else { echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL; }
