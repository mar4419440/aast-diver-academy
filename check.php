<?php
/**
 * AAST Divers Academy - Diagnostics & Auto-Repair for InfinityFree
 */

header('Content-Type: text/html; charset=utf-8');
clearstatcache(true);

$dir = __DIR__;
$action = $_GET['action'] ?? '';

echo '<!DOCTYPE html>';
echo '<html lang="ar" dir="rtl">';
echo '<head><meta charset="utf-8"><title>تشخيص وإصلاح المنظومة</title>';
echo '<style>
    body { font-family: system-ui, sans-serif; background: #0b1120; color: #f8fafc; padding: 30px; margin: 0; line-height: 1.6; }
    .card { background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 24px; max-width: 750px; margin: 0 auto; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5); }
    .btn { display: inline-block; padding: 10px 20px; background: #0284c7; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 5px 0; }
    .btn-green { background: #16a34a; }
    .badge { display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: bold; }
    .badge-ok { background: #166534; color: #bbf7d0; }
    .badge-err { background: #991b1b; color: #fecaca; }
    pre { background: #0f172a; padding: 12px; border-radius: 8px; direction: ltr; text-align: left; overflow: auto; max-height: 250px; font-size: 13px; color: #38bdf8; }
</style>';
echo '</head><body>';
echo '<div class="card">';
echo '<h2 style="color:#38bdf8;margin-top:0;">🔍 تقرير تشخيص وحالة المجلد على InfinityFree</h2>';
echo '<p style="color:#94a3b8;font-size:13px;">المسار الفعلي الحالي: <code>' . htmlspecialchars($dir) . '</code></p>';

// Handle Action: Move files from subfolder if needed
if ($action === 'move' && !empty($_GET['folder'])) {
    $sub = $dir . '/' . basename($_GET['folder']);
    if (is_dir($sub)) {
        $subFiles = scandir($sub);
        $moved = 0;
        foreach ($subFiles as $f) {
            if ($f === '.' || $f === '..') continue;
            @rename($sub . '/' . $f, $dir . '/' . $f);
            $moved++;
        }
        @rmdir($sub);
        echo '<div style="background:#166534;padding:12px;border-radius:8px;margin-bottom:15px;">✅ تم نقل ' . $moved . ' عنصراً من المجلد الفرعي إلى htdocs الرئيسي بنجاح!</div>';
        clearstatcache(true);
    }
}

// Handle Action: Unzip deploy.zip if present
if ($action === 'unzip') {
    $zipFiles = glob($dir . '/*.zip');
    if (!empty($zipFiles)) {
        $zip = new ZipArchive();
        if ($zip->open($zipFiles[0]) === TRUE) {
            $zip->extractTo($dir);
            $count = $zip->numFiles;
            $zip->close();
            echo '<div style="background:#166534;padding:12px;border-radius:8px;margin-bottom:15px;">✅ تم فك ' . $count . ' ملفاً من ' . basename($zipFiles[0]) . ' بنجاح!</div>';
            clearstatcache(true);
        } else {
            echo '<div style="background:#991b1b;padding:12px;border-radius:8px;margin-bottom:15px;">❌ فشل في فك ملف zip</div>';
        }
    }
}

// Auto Repair: create index.php and .htaccess if missing
$indexFile = $dir . '/index.php';
if (!file_exists($indexFile)) {
    $indexContent = <<<'PHP'
<?php
use Illuminate\Http\Request;
define('LARAVEL_START', microtime(true));
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}
require __DIR__.'/vendor/autoload.php';
(require_once __DIR__.'/bootstrap/app.php')->handleRequest(Request::capture());
PHP;
    file_put_contents($indexFile, $indexContent);
    echo '<div style="background:#1e3a8a;padding:10px;border-radius:8px;font-size:13px;margin-bottom:10px;">ℹ️ تم إنشاء ملف index.php الرئيسي تلقائياً في htdocs.</div>';
}

$envFile = $dir . '/.env';
if (!file_exists($envFile)) {
    if (file_exists($dir . '/.env.production')) {
        copy($dir . '/.env.production', $envFile);
    } else {
        $envContent = <<<'ENV'
APP_NAME="AAST Divers Academy"
APP_ENV=production
APP_KEY=base64:JI1dYhu0iX21b1wyMHdRs7GVgX4KsF4SBBpf0gqfBOY=
APP_DEBUG=false
APP_URL=https://divers-academy-aast.gamer.gd

APP_LOCALE=ar
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=ar_SA

APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=sql110.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_43558429_diving
DB_USERNAME=if0_43558429
DB_PASSWORD=GPmrZpsAZIBQ

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
CACHE_STORE=file
BROADCAST_CONNECTION=log
MAIL_MAILER=log
ENV;
        file_put_contents($envFile, $envContent);
    }
    echo '<div style="background:#166534;padding:10px;border-radius:8px;font-size:13px;margin-bottom:10px;">✅ تم إنشاء ملف .env وضبط بيانات قاعدة البيانات تلقائياً.</div>';
}

$htFile = $dir . '/.htaccess';
if (!file_exists($htFile)) {
    $htContent = <<<'HT'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>
    RewriteEngine On
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteCond %{DOCUMENT_ROOT}/public/$1 -f [OR]
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{DOCUMENT_ROOT}/public/%{REQUEST_URI} -f
    RewriteRule ^(.*)$ public/$1 [L]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HT;
    file_put_contents($htFile, $htContent);
    echo '<div style="background:#1e3a8a;padding:10px;border-radius:8px;font-size:13px;margin-bottom:10px;">ℹ️ تم إنشاء ملف .htaccess الرئيسي تلقائياً.</div>';
}

// Status Table
echo '<table style="width:100%;border-collapse:collapse;margin:15px 0;">';
$checks = [
    'ملف index.php الرئيسي' => file_exists($dir . '/index.php'),
    'ملف .htaccess للتوجيه' => file_exists($dir . '/.htaccess'),
    'ملف .env للإعدادات' => file_exists($dir . '/.env'),
    'مجلد vendor' => is_dir($dir . '/vendor'),
    'مجلد app' => is_dir($dir . '/app'),
    'مجلد bootstrap' => is_dir($dir . '/bootstrap'),
    'مجلد public' => is_dir($dir . '/public'),
];

foreach ($checks as $name => $ok) {
    echo '<tr style="border-bottom:1px solid #334155;">';
    echo '<td style="padding:8px 0;">' . $name . '</td>';
    echo '<td style="padding:8px 0;text-align:left;">' . ($ok ? '<span class="badge badge-ok">موجود ✓</span>' : '<span class="badge badge-err">مفقود ✗</span>') . '</td>';
    echo '</tr>';
}
echo '</table>';

// Detect Subfolders (e.g. if unzipped into a subfolder)
$subfolders = [];
$items = scandir($dir);
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    if (is_dir($dir . '/' . $item) && file_exists($dir . '/' . $item . '/artisan')) {
        $subfolders[] = $item;
    }
}

if (!empty($subfolders)) {
    echo '<div style="background:#78350f;padding:15px;border-radius:10px;margin:15px 0;border:1px solid #d97706;">';
    echo '<strong>⚠️ تنبيه: تم العثور على مشروع Laravel داخل مجلد فرعي: <code>' . htmlspecialchars($subfolders[0]) . '</code></strong>';
    echo '<p style="margin:5px 0 10px 0;font-size:13px;">هذا هو سبب ظهور خطأ 403 Forbidden! يجب نقل الملفات إلى htdocs مباشرة.</p>';
    echo '<a href="?action=move&folder=' . urlencode($subfolders[0]) . '" class="btn btn-green">اضغط هنا لنقل الملفات إلى htdocs بضغطة زر واحدة &rarr;</a>';
    echo '</div>';
}

// Detect any ZIP files in htdocs
$zips = glob($dir . '/*.zip');
if (!empty($zips) && (!is_dir($dir . '/vendor') || !is_dir($dir . '/app'))) {
    echo '<div style="background:#1e3a8a;padding:15px;border-radius:10px;margin:15px 0;">';
    echo '<strong>📦 ملف مضغوط جاهز للفك: <code>' . htmlspecialchars(basename($zips[0])) . '</code> (' . round(filesize($zips[0])/(1024*1024), 1) . ' MB)</strong><br>';
    echo '<a href="?action=unzip" class="btn" style="margin-top:10px;">اضغط هنا لفك الملف المضغوط الآن &rarr;</a>';
    echo '</div>';
}

// Display all files in directory
echo '<h4 style="margin:20px 0 5px 0;color:#94a3b8;">قائمة الملفات والمجلدات الموجودة في htdocs حالياً:</h4>';
echo '<pre>';
print_r(scandir($dir));
echo '</pre>';

// Test Homepage Link
echo '<div style="text-align:center;margin-top:25px;">';
echo '<a href="/" class="btn btn-green" style="font-size:16px;padding:12px 28px;">🚀 فتح الصفحة الرئيسية للمنصة (Home Page)</a>';
echo '</div>';

echo '</div></body></html>';
