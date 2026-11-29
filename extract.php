<?php
/**
 * AAST Divers Academy - High-Speed Zip Extractor for InfinityFree
 */

@set_time_limit(300);
@ini_set('memory_limit', '512M');

$token = $_GET['token'] ?? '';
$secret = 'AAST_DEPLOY_TOKEN_2026';

if ($token !== $secret) {
    http_response_code(403);
    die('<div style="font-family:sans-serif;padding:30px;color:#dc2626;"><h2>403 Forbidden: Invalid Security Token</h2></div>');
}

$zipFile = __DIR__ . '/deploy.zip';

if (!file_exists($zipFile)) {
    die('<div style="font-family:sans-serif;padding:30px;color:#d97706;"><h2>Notice: deploy.zip was not found in ' . htmlspecialchars(__DIR__) . '</h2></div>');
}

$zip = new ZipArchive();
$result = $zip->open($zipFile);

if ($result === TRUE) {
    $zip->extractTo(__DIR__);
    $zip->close();
    
    // Safely delete deploy.zip and this extractor
    @unlink($zipFile);
    @unlink(__FILE__);
    
    echo '<!DOCTYPE html>';
    echo '<html lang="ar" dir="rtl">';
    echo '<head><meta charset="utf-8"><title>تم الرفع بنجاح</title></head>';
    echo '<body style="margin:0;padding:40px;background:#090d16;color:#f8fafc;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;">';
    echo '<div style="background:#0f172a;border:1px solid #0284c7;border-radius:24px;padding:40px;max-width:560px;text-align:center;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">';
    echo '<div style="font-size:48px;margin-bottom:12px;">🎉</div>';
    echo '<h1 style="color:#38bdf8;margin:0 0 10px 0;font-size:24px;">تم فك وتثبيت كافة الملفات بنجاح!</h1>';
    echo '<p style="color:#94a3b8;font-size:14px;line-height:1.6;margin:0 0 24px 0;">تم استخراج جميع ملفات المنظومة ومجلد <code>vendor</code> بالكامل في <code>/htdocs/</code> وحذف الملفات المؤقتة بأمان.</p>';
    echo '<a href="/" style="display:inline-block;padding:12px 32px;background:linear-gradient(to right, #0284c7, #2563eb);color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;font-size:15px;box-shadow:0 10px 20px -5px rgba(2,132,199,0.4);">الانتقال إلى الصفحة الرئيسية للمنصة &larr;</a>';
    echo '</div>';
    echo '</body></html>';
} else {
    http_response_code(500);
    die('<div style="font-family:sans-serif;padding:30px;color:#dc2626;"><h2>Failed to open deploy.zip (Error Code: ' . $result . ')</h2></div>');
}
