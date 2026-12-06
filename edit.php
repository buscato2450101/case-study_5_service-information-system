<?php
require_once 'config.php';
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function valid_id($v) { return filter_var($v, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) !== false; }

$id = $_GET['id'] ?? $_POST['id'] ?? '';
if (!valid_id($id)) exit('Record not found. <a href="index.php">Back</a>');
$s=$pdo->prepare("SELECT * FROM services WHERE id=:id"); $s->execute(['id'=>$id]); $existing=$s->fetch();
if (!$existing) exit('Record not found. <a href="index.php">Back</a>');
$data=[]; foreach (["service_name", "category", "fee", "available_slots"] as $field) $data[$field]=$existing[$field];
$errors=[];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!valid_id($_POST['id'] ?? '') || (int)$_POST['id'] !== (int)$id) $errors[] = 'Invalid record ID.';
    $data['service_name'] = trim((string)($_POST['service_name'] ?? ''));
    if ($data['service_name'] === '') $errors[] = 'Service Name is required.';
    if (mb_strlen($data['service_name']) > 100) $errors[] = 'Service Name must not exceed 100 characters.';
    $data['category'] = trim((string)($_POST['category'] ?? ''));
    if ($data['category'] === '') $errors[] = 'Category is required.';
    if (mb_strlen($data['category']) > 50) $errors[] = 'Category must not exceed 50 characters.';
    $data['fee'] = trim((string)($_POST['fee'] ?? ''));
    if ($data['fee'] === '') $errors[] = 'Fee is required.';
    if ($data['fee'] !== '' && !preg_match('/^(0|[1-9][0-9]*)(\.[0-9]{1,2})?$/', $data['fee'])) $errors[] = 'Fee must be nonnegative with at most two decimal places.';
    $data['available_slots'] = trim((string)($_POST['available_slots'] ?? ''));
    if ($data['available_slots'] === '') $errors[] = 'Available Slots is required.';
    if ($data['available_slots'] !== '' && !preg_match('/^(0|[1-9][0-9]*)$/', $data['available_slots'])) $errors[] = 'Available Slots must be a whole number greater than or equal to zero.';
    if (!$errors) {
        $s=$pdo->prepare("UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id=:id");
        $data['id']=$id; $s->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Edit Record</title></head><body>
<h1>Edit Record</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><p><label>Service Name: <input type="text" name="service_name" value="<?= h($data['service_name'] ?? '') ?>" maxlength="100" required></label></p>
<p><label>Category: <input type="text" name="category" value="<?= h($data['category'] ?? '') ?>" maxlength="50" required></label></p>
<p><label>Fee: <input type="number" name="fee" value="<?= h($data['fee'] ?? '') ?>" min="0" step="0.01" required></label></p>
<p><label>Available Slots: <input type="number" name="available_slots" value="<?= h($data['available_slots'] ?? '') ?>" min="0" step="1" required></label></p><button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back to List</a></p></body></html>
