<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();

$name = trim((string)($_POST['name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    flash('error', 'Please provide a valid name and email address.');
    redirect('index.php');
}
if (empty($_POST['consent'])) {
    flash('error', 'Consent is required before uploading photos.');
    redirect('index.php');
}
if (empty($_FILES['photos']) || !is_array($_FILES['photos']['name'])) {
    flash('error', 'Please choose at least one photo.');
    redirect('index.php');
}
$files = $_FILES['photos'];
$count = count($files['name']);
if ($count < 1 || $count > 10) {
    flash('error', 'Choose between 1 and 10 photos per submission.');
    redirect('index.php');
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
    flash('error', 'Upload folder could not be created. Contact the administrator.');
    redirect('index.php');
}
$finfo = new finfo(FILEINFO_MIME_TYPE);
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$valid = [];
$errors = [];
for ($i = 0; $i < $count; $i++) {
    if ($files['error'][$i] !== UPLOAD_ERR_OK) {
        $errors[] = 'One file could not be uploaded.';
        continue;
    }
    if ($files['size'][$i] <= 0 || $files['size'][$i] > 5 * 1024 * 1024) {
        $errors[] = 'Each photo must be smaller than or equal to 5 MB.';
        continue;
    }
    $tmp = $files['tmp_name'][$i];
    $mime = $finfo->file($tmp);
    if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) {
        $errors[] = 'Only valid JPG, PNG and WEBP image files are accepted.';
        continue;
    }
    $valid[] = ['tmp' => $tmp, 'extension' => $allowed[$mime], 'original' => basename((string)$files['name'][$i])];
}
if ($errors || !$valid) {
    flash('error', $errors ? implode(' ', array_unique($errors)) : 'No valid images were selected.');
    redirect('index.php');
}

$moved = [];
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT id FROM visitors WHERE email = ? FOR UPDATE');
    $stmt->execute([$email]);
    $visitorId = $stmt->fetchColumn();
    if ($visitorId) {
        $visitorId = (int)$visitorId;
        $update = $pdo->prepare('UPDATE visitors SET name = ?, updated_at = NOW() WHERE id = ?');
        $update->execute([$name, $visitorId]);
    } else {
        $insert = $pdo->prepare('INSERT INTO visitors (name, email) VALUES (?, ?)');
        $insert->execute([$name, $email]);
        $visitorId = (int)$pdo->lastInsertId();
    }
    $consent = $pdo->prepare('INSERT INTO consent_logs (visitor_id, consent_text, ip_address, user_agent) VALUES (?, ?, ?, ?)');
    $consent->execute([$visitorId, 'I agree that submitted photos may be shown on the public visitor slideshow and confirm I have permission from people pictured.', substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45), substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255)]);
    $photoStmt = $pdo->prepare('INSERT INTO photos (visitor_id, file_name, original_name, mime_type, file_size, status) VALUES (?, ?, ?, ?, ?, "pending")');
    foreach ($valid as $item) {
        $fileName = bin2hex(random_bytes(18)) . '.' . $item['extension'];
        $destination = $uploadDir . '/' . $fileName;
        if (!move_uploaded_file($item['tmp'], $destination)) {
            throw new RuntimeException('Could not save an uploaded image.');
        }
        $moved[] = $destination;
        $mimeType = $finfo->file($destination);
        $photoStmt->execute([$visitorId, $fileName, $item['original'], $mimeType, filesize($destination)]);
    }
    $pdo->commit();
    flash('success', 'Thank you, ' . $name . '! Your photo(s) were uploaded and are waiting for administrator approval. Returning visitor photos remain linked to your email.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    foreach ($moved as $path) if (is_file($path)) unlink($path);
    flash('error', 'Upload could not be completed. Please try again or contact the administrator.');
}
redirect('index.php');
