<?php
// Mở http://localhost/finance-tracker/setup_check.php để kiểm tra môi trường.
// XÓA file này trước khi nộp bài.
require_once __DIR__ . '/core/bootstrap.php';
if (!APP_DEBUG) { http_response_code(404); exit; }

$checks = [];
$checks['PHP >= 8.1 (hiện tại ' . PHP_VERSION . ')'] = version_compare(PHP_VERSION, '8.1', '>=');
foreach (['pdo_mysql', 'mbstring', 'gd', 'zip', 'fileinfo'] as $ext) {
    $checks["Extension $ext"] = extension_loaded($ext);
}
try {
    $n = (int)Database::get()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    $checks["Kết nối MySQL OK (có $n danh mục mặc định)"] = $n > 0;
} catch (Throwable $t) {
    $checks['Kết nối MySQL: ' . $t->getMessage()] = false;
}
$checks['Thư mục public/uploads ghi được'] = is_writable(UPLOAD_DIR);
$checks['Composer vendor/ đã cài (Excel/PDF)'] = is_file(BASE_PATH . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="vi"><head><meta charset="UTF-8"><title>Setup check</title>
<style>body{font-family:sans-serif;max-width:640px;margin:40px auto}li{margin:6px 0}</style></head>
<body><h2>Kiểm tra môi trường</h2><ul>
<?php foreach ($checks as $label => $ok): ?>
  <li><?= $ok ? '✅' : '❌' ?> <?= e($label) ?></li>
<?php endforeach; ?>
</ul></body></html>
