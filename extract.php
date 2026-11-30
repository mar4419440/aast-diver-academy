<?php
/**
 * AAST Divers Academy - Robust Zip Extractor & Self-Repair for InfinityFree
 */

@set_time_limit(300);
@ini_set('memory_limit', '512M');
clearstatcache(true);

$dir = __DIR__;
$zipFile = null;

// Search for deploy.zip or any .zip in current directory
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
    $scanned = @scandir($dir) ?: [];
    foreach ($scanned as $item) {
        if (str_ends_with(strtolower($item), '.zip')) {
            $zipFile = $dir . '/' . $item;
            break;
        }
    }
}

// Function to recursively copy and move files
function recursiveCopyAndClean($src, $dst) {
    if (!is_dir($src)) return;
    $dir = opendir($src);
    @mkdir($dst, 0777, true);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                recursiveCopyAndClean($src . '/' . $file, $dst . '/' . $file);
            } else {
                @copy($src . '/' . $file, $dst . '/' . $file);
                @unlink($src . '/' . $file);
            }
        }
    }
    closedir($dir);
    @rmdir($src);
}

// Fix .env file credentials if needed
function fixEnvCredentials($dir) {
    $envPath = $dir . '/.env';
    if (file_exists($envPath)) {
        $content = file_get_contents($envPath);
        $updated = false;
        
        // Fix username typo if0_4355842 -> if0_43558429
        if (strpos($content, 'DB_USERNAME=if0_4355842') !== false && strpos($content, 'DB_USERNAME=if0_43558429') === false) {
            $content = str_replace('DB_USERNAME=if0_4355842', 'DB_USERNAME=if0_43558429', $content);
            $updated = true;
        }
        
        if ($updated) {
            @file_put_contents($envPath, $content);
        }
    }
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
        
        // Remove zip file after successful extraction to save disk quota
        @unlink($zipFile);

        // Check if extracted into subfolder
        $subfolders = ['AAST DIver Program', 'aast-diver-academy', 'AAST_DIver_Program'];
        foreach ($subfolders as $sub) {
            if (is_dir($dir . '/' . $sub)) {
                recursiveCopyAndClean($dir . '/' . $sub, $dir);
            }
        }

        // Fix .env credentials
        fixEnvCredentials($dir);

        // Ensure storage permissions
        $storageDirs = [
            $dir . '/storage/framework/cache/data',
            $dir . '/storage/framework/sessions',
            $dir . '/storage/framework/views',
            $dir . '/storage/logs',
            $dir . '/bootstrap/cache',
        ];
        foreach ($storageDirs as $sd) {
            @mkdir($sd, 0777, true);
            @chmod($sd, 0777);
        }

        echo '<!DOCTYPE html>';
        echo '<html lang="ar" dir="rtl">';
        echo '<head><meta charset="utf-8"><title>تم الاستخراج بنجاح</title></head>';
        echo '<body style="margin:0;padding:40px;background:#090d16;color:#f8fafc;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;">';
        echo '<div style="background:#0f172a;border:1px solid #0284c7;border-radius:24px;padding:40px;max-width:580px;text-align:center;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">';
        echo '<div style="font-size:48px;margin-bottom:12px;">🎉</div>';
        echo '<h1 style="color:#38bdf8;margin:0 0 10px 0;font-size:24px;">تم فك وتثبيت كافة الملفات بنجاح!</h1>';
        echo '<p style="color:#94a3b8;font-size:14px;line-height:1.6;margin:0 0 24px 0;">تم استخراج ' . $numFiles . ' ملفاً بنجاح في مجلد <code>htdocs</code> وتم ضبط الإعدادات ومجلدات التخزين.</p>';
        echo '<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">';
        echo '<a href="/" style="display:inline-block;padding:12px 28px;background:linear-gradient(to right, #0284c7, #2563eb);color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;font-size:15px;box-shadow:0 10px 20px -5px rgba(2,132,199,0.4);">الانتقال إلى الصفحة الرئيسية للمنصة &larr;</a>';
        echo '<a href="/check.php" style="display:inline-block;padding:12px 24px;background:#334155;color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;font-size:14px;">فحص حالة الخادم (check.php)</a>';
        echo '</div>';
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

// If no zip file found
fixEnvCredentials($dir);

echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>حالة الخادم</title></head>';
echo '<body style="margin:0;padding:40px;background:#090d16;color:#f8fafc;font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;">';
echo '<div style="background:#0f172a;border:1px solid #334155;border-radius:24px;padding:40px;max-width:620px;text-align:right;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">';

if (file_exists($dir . '/vendor') && file_exists($dir . '/app')) {
    echo '<div style="font-size:44px;text-align:center;margin-bottom:12px;">✅</div>';
    echo '<h2 style="color:#22c55e;text-align:center;margin:0 0 10px 0;">الملفات ومجلد vendor موجودان بالفعل!</h2>';
    echo '<p style="color:#94a3b8;font-size:14px;line-height:1.6;text-align:center;">تم فك الملفات سابقاً بنجاح ومجلدات المنظومة الأساسية موجودة.</p>';
    echo '<div style="text-align:center;margin-top:20px;display:flex;gap:12px;justify-content:center;">';
    echo '<a href="/" style="display:inline-block;padding:12px 28px;background:#0284c7;color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;">افتح الصفحة الرئيسية للمنصة &larr;</a>';
    echo '<a href="/check.php" style="display:inline-block;padding:12px 24px;background:#334155;color:#fff;text-decoration:none;border-radius:14px;font-weight:bold;">تقرير الفحص check.php</a>';
    echo '</div>';
} else {
    echo '<h3 style="color:#f59e0b;margin-top:0;">تنبيه: لم يتم العثور على ملف deploy.zip</h3>';
    echo '<p style="color:#94a3b8;font-size:13px;">المسار الحالي: <code>' . htmlspecialchars($dir) . '</code></p>';
    echo '<pre style="background:#1e293b;color:#38bdf8;padding:15px;border-radius:10px;font-size:12px;max-height:200px;overflow:auto;direction:ltr;text-align:left;">';
    print_r(@scandir($dir));
    echo '</pre>';
}

echo '</div></body></html>';
