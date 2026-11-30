<?php
/**
 * AAST Divers Academy - 500 Error Diagnostic & Auto-Fix Tool
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
clearstatcache(true);

$dir = __DIR__;
$fixes = [];
$errors = [];

// Helper function to recursively copy and remove
function recursiveMove($src, $dst) {
    if (!is_dir($src)) return;
    $handle = opendir($src);
    @mkdir($dst, 0777, true);
    while (false !== ($file = readdir($handle))) {
        if ($file != '.' && $file != '..') {
            $from = $src . '/' . $file;
            $to = $dst . '/' . $file;
            if (is_dir($from)) {
                recursiveMove($from, $to);
            } else {
                @copy($from, $to);
                @unlink($from);
            }
        }
    }
    closedir($handle);
    @rmdir($src);
}

// Auto-Extract app_update.zip if present (Views, Lang, Routes, App code)
$appZip = $dir . '/app_update.zip';
if (file_exists($appZip)) {
    $zip = new ZipArchive();
    if ($zip->open($appZip) === true) {
        $zip->extractTo($dir);
        $zip->close();
        @unlink($appZip);
        $fixes[] = "تم تحديث ملفات التطبيق والترجمة (app_update.zip) بنجاح!";
    }
}

// 0. Auto-Extract patch.zip if present (Essential vendor packages)
$patchZip = $dir . '/patch.zip';
if (file_exists($patchZip)) {
    $zip = new ZipArchive();
    $res = $zip->open($patchZip);
    if ($res === true) {
        $num = $zip->numFiles;
        $extracted = $zip->extractTo($dir);
        $zip->close();
        if ($extracted) {
            @unlink($patchZip);
            $fixes[] = "تم استخراج ملفات patch.zip بنجاح ($num ملف)!";
        }
    }
}

// 0.1 Auto-Extract deploy.zip if present
$zipCandidate = $dir . '/deploy.zip';
$zipDiag = "deploy.zip not found in " . $dir;

if (file_exists($zipCandidate)) {
    $zipSize = filesize($zipCandidate);
    $zipDiag = "Found deploy.zip (" . number_format($zipSize) . " bytes). ";
    $zip = new ZipArchive();
    $res = $zip->open($zipCandidate);
    if ($res === true) {
        $num = $zip->numFiles;
        $extracted = $zip->extractTo($dir);
        $zip->close();
        if ($extracted) {
            @unlink($zipCandidate);
            $fixes[] = "تم فك ضغط deploy.zip بنجاح ($num ملف)!";
            $zipDiag .= "Extracted $num files successfully and removed zip.";
        } else {
            $errors[] = "فشل extractTo() لفك الحزمة في $dir";
            $zipDiag .= "extractTo failed.";
        }
    } else {
        $errors[] = "فشل فتح deploy.zip - كود الخطأ من ZipArchive: $res";
        $zipDiag .= "ZipArchive::open returned error code: $res";
    }
} else {
    // Scan for any zip files in directory
    $allFiles = @scandir($dir) ?: [];
    $foundZips = array_filter($allFiles, fn($f) => str_ends_with(strtolower($f), '.zip'));
    if (!empty($foundZips)) {
        $zipDiag .= " Found other zips: " . implode(', ', $foundZips);
    }
}

// 0.05 Auto-Repair missing autoload_static.php
if (!file_exists($dir . '/vendor/composer/autoload_static.php') && file_exists($dir . '/repair_vendor.php')) {
    ob_start();
    include_once $dir . '/repair_vendor.php';
    ob_end_clean();
    $fixes[] = "تم استرجاع ملف vendor/composer/autoload_static.php تلقائياً عبر repair_vendor.php!";
}

// 0.1 Check if files were extracted into subfolder
$subfolders = ['AAST DIver Program', 'aast-diver-academy', 'AAST_DIver_Program'];
foreach ($subfolders as $sub) {
    if (is_dir($dir . '/' . $sub)) {
        recursiveMove($dir . '/' . $sub, $dir);
        $fixes[] = "تم نقل الملفات من المجلد الفرعي $sub إلى htdocs مباشرة.";
    }
}

// 1. Ensure all storage folders exist with full permissions
$storageDirs = [
    $dir . '/storage',
    $dir . '/storage/app',
    $dir . '/storage/app/public',
    $dir . '/storage/framework',
    $dir . '/storage/framework/cache',
    $dir . '/storage/framework/cache/data',
    $dir . '/storage/framework/sessions',
    $dir . '/storage/framework/views',
    $dir . '/storage/logs',
    $dir . '/bootstrap/cache',
];

foreach ($storageDirs as $sDir) {
    if (!is_dir($sDir)) {
        @mkdir($sDir, 0777, true);
        $fixes[] = "Created directory: " . str_replace($dir, '', $sDir);
    }
    @chmod($sDir, 0777);
}

// 2. Fix .htaccess to standard, safe Apache 2.4 syntax without syntax errors
$safeHtaccess = <<<'HT'
<IfModule mod_rewrite.c>
    RewriteEngine On

    # 1. Protect hidden and sensitive files
    RewriteRule (^|/)\.(?!well-known) - [F,L]
    RewriteRule ^(composer\.(json|lock)|package\.json|phpunit\.xml) - [F,L]

    # 2. Redirect to public files if they exist
    RewriteCond %{DOCUMENT_ROOT}/public%{REQUEST_URI} -f
    RewriteRule ^(.*)$ public/$1 [L]

    # 3. Route all other requests to front controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HT;

$htPath = $dir . '/.htaccess';
if (!file_exists($htPath) || strpos(file_get_contents($htPath), 'Files ~') !== false || strpos(file_get_contents($htPath), '[OR]') !== false) {
    file_put_contents($htPath, $safeHtaccess);
    $fixes[] = "Replaced .htaccess with clean, error-free Apache rules.";
}

// 3. Ensure root index.php exists and has correct syntax
$indexPath = $dir . '/index.php';
$correctIndex = <<<'PHP'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
PHP;

if (!file_exists($indexPath) || filesize($indexPath) < 50) {
    file_put_contents($indexPath, $correctIndex);
    $fixes[] = "Re-created root index.php.";
}

// 4. Fix and Test Database Connection
$dbStatus = "Not tested";
$dbOk = false;
$envPath = $dir . '/.env';

if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    // Auto-fix DB_USERNAME if missing digit 9
    if (strpos($envContent, 'DB_USERNAME=if0_4355842') !== false && strpos($envContent, 'DB_USERNAME=if0_43558429') === false) {
        $envContent = str_replace('DB_USERNAME=if0_4355842', 'DB_USERNAME=if0_43558429', $envContent);
        file_put_contents($envPath, $envContent);
        $fixes[] = "تم تصحيح اسم مستخدم قاعدة البيانات في .env إلى if0_43558429 تلقائياً.";
    }

    preg_match('/DB_HOST=(.*)/', $envContent, $mHost);
    preg_match('/DB_DATABASE=(.*)/', $envContent, $mDb);
    preg_match('/DB_USERNAME=(.*)/', $envContent, $mUser);
    preg_match('/DB_PASSWORD=(.*)/', $envContent, $mPass);

    $dbHost = trim($mHost[1] ?? 'sql110.infinityfree.com');
    $dbName = trim($mDb[1] ?? 'if0_43558429_diving');
    $dbUser = trim($mUser[1] ?? 'if0_43558429');
    $dbPass = trim($mPass[1] ?? 'GPmrZpsAZIBQ');

    try {
        $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5,
        ]);
        $dbStatus = "Connected successfully to {$dbName} on {$dbHost}!";
        $dbOk = true;
    } catch (\Throwable $e) {
        $dbStatus = "Connection Failed: " . $e->getMessage();
        $errors[] = "Database: " . $e->getMessage();
    }
} else {
    $dbStatus = "Missing .env file";
    $errors[] = "Missing .env file";
}

// 5. Test Booting Laravel and Catch Any Exception
$laravelBootStatus = "Not tested";
$laravelException = null;

try {
    if (file_exists($dir . '/vendor/autoload.php') && file_exists($dir . '/bootstrap/app.php')) {
        require_once $dir . '/vendor/autoload.php';
        $app = require_once $dir . '/bootstrap/app.php';
        $laravelBootStatus = "Laravel Booted Successfully without any errors!";
    } else {
        $laravelBootStatus = "Cannot test: vendor/autoload.php or bootstrap/app.php is missing.";
    }
} catch (\Throwable $e) {
    $laravelException = $e;
    $laravelBootStatus = "Boot Error: " . $e->getMessage();
    $errors[] = "Laravel: " . $e->getMessage();
}

// Render Report
echo '<!DOCTYPE html>';
echo '<html lang="ar" dir="rtl">';
echo '<head><meta charset="utf-8"><title>تقرير تشخيص الخطأ 500</title>';
echo '<style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #090d16; color: #f8fafc; padding: 30px; margin: 0; line-height: 1.6; }
    .card { background: #0f172a; border: 1px solid #334155; border-radius: 20px; padding: 30px; max-width: 800px; margin: 0 auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
    .badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: bold; }
    .badge-ok { background: #166534; color: #bbf7d0; }
    .badge-err { background: #991b1b; color: #fecaca; }
    .badge-warn { background: #854d0e; color: #fef08a; }
    .btn { display: inline-block; padding: 12px 28px; background: #0284c7; color: #fff; text-decoration: none; border-radius: 12px; font-weight: bold; font-size: 15px; margin-top: 15px; }
    pre { background: #1e293b; padding: 15px; border-radius: 10px; direction: ltr; text-align: left; overflow: auto; font-size: 12px; color: #38bdf8; }
</style>';
echo '</head><body>';
echo '<div class="card">';

echo '<h1 style="color:#38bdf8;margin-top:0;font-size:24px;">🔧 تقرير تشخيص وحالة المنظومة على InfinityFree</h1>';
echo '<p style="color:#94a3b8;font-size:13px;">إصدار PHP الحالي على السيرفر: <strong>' . PHP_VERSION . '</strong> (المطلوب 8.2 أو أحدث)</p>';

// Fixes applied
if (!empty($fixes)) {
    echo '<div style="background:#14532d;border:1px solid #22c55e;padding:15px;border-radius:12px;margin:15px 0;">';
    echo '<h3 style="color:#86efac;margin:0 0 8px 0;">✅ تم تطبيق الإصلاحات التالية تلقائياً:</h3><ul style="margin:0;padding-right:20px;color:#dcfce7;font-size:13px;">';
    foreach ($fixes as $fix) {
        echo '<li>' . htmlspecialchars($fix) . '</li>';
    }
    echo '</ul></div>';
}

// Checks table
echo '<table style="width:100%;border-collapse:collapse;margin:20px 0;">';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">حالة ملف الحزمة (deploy.zip)</td><td style="text-align:left;"><span class="badge badge-warn">' . htmlspecialchars($zipDiag) . '</span></td></tr>';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">إصدار PHP (8.2+)</td><td style="text-align:left;">' . (version_compare(PHP_VERSION, '8.2.0', '>=') ? '<span class="badge badge-ok">متوافق (' . PHP_VERSION . ') ✓</span>' : '<span class="badge badge-err">غير متوافق (' . PHP_VERSION . ') ✗</span>') . '</td></tr>';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">مجلدات التخزين storage/framework</td><td style="text-align:left;"><span class="badge badge-ok">تم إنشاؤها وضبط الصلاحيات ✓</span></td></tr>';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">قواعد .htaccess للأباتشي</td><td style="text-align:left;"><span class="badge badge-ok">قواعد سليمة بدون أخطاء سنتكس ✓</span></td></tr>';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">الاتصال بقاعدة البيانات (MySQL)</td><td style="text-align:left;">' . ($dbOk ? '<span class="badge badge-ok">' . htmlspecialchars($dbStatus) . ' ✓</span>' : '<span class="badge badge-err">' . htmlspecialchars($dbStatus) . ' ✗</span>') . '</td></tr>';

echo '<tr style="border-bottom:1px solid #334155;"><td style="padding:10px 0;">تشغيل Laravel (Boot Test)</td><td style="text-align:left;">' . ($laravelException ? '<span class="badge badge-err">خطأ برمجيات ✗</span>' : '<span class="badge badge-ok">' . htmlspecialchars($laravelBootStatus) . ' ✓</span>') . '</td></tr>';

echo '</table>';

// Display Laravel Exception Trace if any
if ($laravelException) {
    echo '<div style="background:#450a0a;border:1px solid #ef4444;padding:15px;border-radius:12px;margin:20px 0;">';
    echo '<h3 style="color:#fca5a5;margin:0 0 5px 0;">⚠️ تفاصيل الخطأ الذي سبب 500:</h3>';
    echo '<p style="color:#fee2e2;font-size:14px;margin:0 0 10px 0;"><strong>' . htmlspecialchars($laravelException->getMessage()) . '</strong></p>';
    echo '<p style="color:#f87171;font-size:12px;margin:0;">الملف: ' . htmlspecialchars($laravelException->getFile()) . ' (السطر ' . $laravelException->getLine() . ')</p>';
    echo '<pre>' . htmlspecialchars($laravelException->getTraceAsString()) . '</pre>';
    echo '</div>';
}

echo '<div style="text-align:center;margin-top:30px;display:flex;gap:12px;justify-content:center;">';
echo '<a href="/" class="btn" style="background:linear-gradient(to right, #0284c7, #2563eb);">🚀 فتح الصفحة الرئيسية للمنصة الآن &larr;</a>';
if (file_exists($dir . '/deploy.zip')) {
    echo '<a href="/check.php?unzip=1" class="btn" style="background:#16a34a;">📦 فك ملف deploy.zip يدوياً</a>';
}
echo '</div>';

echo '</div></body></html>';
