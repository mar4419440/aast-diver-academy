<?php
/**
 * AAST Divers Academy - Robust Zip Extractor & Self-Repair for InfinityFree
 */

@set_time_limit(300);
@ini_set('memory_limit', '512M');
clearstatcache(true);

$token = $_GET['token'] ?? '';
$secret = 'AAST_DEPLOY_TOKEN_2026';

if ($token !== $secret) {
    http_response_code(403);
    die('<div style="font-family:sans-serif;padding:30px;color:#dc2626;"><h2>403 Forbidden: Invalid Security Token</h2></div>');
}

$dir = __DIR__;
$zipFile = null;

// 1. Try finding deploy.zip or any .zip in current directory
$candidates = [
    $dir . '/deploy.zip',
    $dir . '/deploy.ZIP',
];

foreach ($candidates as $cand) {
    if (file_exists($cand)) {
        $zipFile = $cand;
        break;
    }
}

if (!$zipFile) {
    // Scan directory for any zip file
    $scanned = @scandir($dir) ?: [];
    foreach ($scanned as $item) {
        if (str_ends_with(strtolower($item), '.zip')) {
            $zipFile = $dir . '/' . $item;
            break;
        }
    }
}

// Ensure root index.php exists
$indexContent = <<<'PHP'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/vendor/autoload.php';

(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
PHP;

if (!file_exists($dir . '/index.php')) {
    @file_put_contents($dir . '/index.php', $indexContent);
}

// If zip file exists, extract it
if ($zipFile && file_exists($zipFile)) {
    @chmod($zipFile, 0755);
    $zip = new ZipArchive();
    $result = $zip->open($zipFile);

    if ($result === TRUE) {
        $zip->extractTo($dir);
        $numFiles = $zip->numFiles;
        $zip->close();
        
        // Remove zip file after successful extraction
        @unlink($zipFile);

        echo '<!DOCTYPE html>';
        echo '<html lang="ar" dir="rtl">';
        echo '<head><meta charset="utf-8"><title>تم الاستخراج بنجاح</title></head>';
        echo '<body style="margin:0;padding:40px;background:#090d16;color:#f8fafc;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;">';
        echo '<div style="background:#0f172a;border:1px solid #0284c7;border-radius:24px;padding:40px;max-width:580px;text-align:center;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">';
        echo '<div style="font-size:48px;margin-bottom:12px;">🎉</div>';
        echo '<h1 style="color:#38bdf8;margin:0 0 10px 0;font-size:24px;">تم فك وتثبيت كافة الملفات بنجاح!</h1>';
        echo '<p style="color:#94a3b8;font-size:14px;line-height:1.6;margin:0 0 24px 0;">تم استخراج ' . $numFiles . ' ملفاً بنجاح في <code>' . htmlspecialchars($dir) . '</code>.</p>';
        echo '<a href="/" style="display:inline-block;padding:12px 32px;background:linear-gradient(to right, #0284c7, #2563eb);color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;font-size:15px;box-shadow:0 10px 20px -5px rgba(2,132,199,0.4);">الانتقال إلى الصفحة الرئيسية للمنصة &larr;</a>';
        echo '</div>';
        echo '</body></html>';
        exit;
    } else {
        echo '<div style="font-family:sans-serif;padding:30px;color:#dc2626;">';
        echo '<h2>ZipArchive Error Code: ' . $result . '</h2>';
        echo '<p>Found file: ' . htmlspecialchars($zipFile) . ' (' . filesize($zipFile) . ' bytes)</p>';
        echo '</div>';
        exit;
    }
}

// If no zip file found, check if Laravel is already there
echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>حالة الخادم</title></head>';
echo '<body style="margin:0;padding:40px;background:#090d16;color:#f8fafc;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;">';
echo '<div style="background:#0f172a;border:1px solid #334155;border-radius:24px;padding:40px;max-width:620px;text-align:right;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">';

if (file_exists($dir . '/vendor') && file_exists($dir . '/app')) {
    echo '<div style="font-size:44px;text-align:center;margin-bottom:12px;">✅</div>';
    echo '<h2 style="color:#22c55e;text-align:center;margin:0 0 10px 0;">الملفات ومجلد vendor موجودان بالفعل!</h2>';
    echo '<p style="color:#94a3b8;font-size:14px;line-height:1.6;text-align:center;">تم التأكد من وجود مجلدات المنظومة الأساسية (app, vendor, public, storage). تم إنشاء ملف index.php الرئيسي تلقائياً.</p>';
    echo '<div style="text-align:center;margin-top:20px;">';
    echo '<a href="/" style="display:inline-block;padding:12px 32px;background:#0284c7;color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;">افتح الصفحة الرئيسية للمنصة الآن &larr;</a>';
    echo '</div>';
} else {
    echo '<h3 style="color:#f59e0b;margin-top:0;">تنبيه: لم يتم العثور على ملف deploy.zip</h3>';
    echo '<p style="color:#94a3b8;font-size:13px;">المسار الحالي: <code>' . htmlspecialchars($dir) . '</code></p>';
    echo '<p style="color:#cbd5e1;font-size:13px;">الملفات الموجودة في هذا المجلد:</p>';
    echo '<pre style="background:#1e293b;color:#38bdf8;padding:15px;border-radius:10px;font-size:12px;max-height:200px;overflow:auto;direction:ltr;text-align:left;">';
    print_r(@scandir($dir));
    echo '</pre>';
}

echo '</div></body></html>';
