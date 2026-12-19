<?php
declare(strict_types=1);
require_once __DIR__ . '/../backend/src/bootstrap.php';

startAppSession('Strict');

$name=basename((string)($_GET['file']??''));
if(!preg_match('/^[a-f0-9]{40}\.(jpg|png|webp)$/',$name)) {http_response_code(404);exit;}
$url='/media.php?file='.rawurlencode($name);
$pdo=db();
$public=$pdo->prepare('SELECT 1 FROM tenda WHERE gambar_utama_url=? UNION SELECT 1 FROM galeri_tenda WHERE url_foto=? LIMIT 1');
$public->execute([$url,$url]);
$isPublic=(bool)$public->fetchColumn();
if(!$isPublic) {
    $user=$_SESSION['user']??null;
    if(!$user||($user['role']??'')!=='mitra') {http_response_code(404);exit;}
    $private=$pdo->prepare('SELECT 1 FROM pembayaran pb JOIN pemesanan p ON p.id_pemesanan=pb.id_pemesanan WHERE pb.bukti_transfer_url=? AND p.id_admin=? LIMIT 1');
    $private->execute([$url,(int)$user['id']]);
    if(!$private->fetchColumn()) {http_response_code(404);exit;}
}

$serveBytes = static function (string $mime, string $bytes) use ($isPublic): never {
    header('Content-Type: '.$mime);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: '.($isPublic?'public, max-age=86400':'private, no-store'));
    echo $bytes;
    exit;
};

if (useDatabaseMedia()) {
    $media=$pdo->prepare('SELECT mime_type, content FROM app_media WHERE file_name=? LIMIT 1');
    $media->execute([$name]);
    $row=$media->fetch();
    if($row) $serveBytes((string)$row['mime_type'], (string)$row['content']);
}

$path=PROJECT_ROOT.'storage/uploads/'.$name;
if(is_file($path)){
    $type=match(pathinfo($path,PATHINFO_EXTENSION)){'jpg'=>'image/jpeg','png'=>'image/png',default=>'image/webp'};
    header('Content-Type: '.$type);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: '.($isPublic?'public, max-age=86400':'private, no-store'));
    readfile($path);
    exit;
}

if (!useDatabaseMedia()) {
    try {
        $media=$pdo->prepare('SELECT mime_type, content FROM app_media WHERE file_name=? LIMIT 1');
        $media->execute([$name]);
        $row=$media->fetch();
        if($row) $serveBytes((string)$row['mime_type'], (string)$row['content']);
    } catch (Throwable $ignore) {}
}

http_response_code(404);
