<?php

error_log("[Vercel-Diagnostic] Stage A: api/index.php starts");

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';

// Prepare writable directories in /tmp for Vercel serverless environment
$directories = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Sanitize and guarantee valid non-empty driver configurations for Vercel serverless runtime
$envDefaults = [
    'DB_CONNECTION' => 'sqlite',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'CACHE_DRIVER' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'LOG_STACK' => 'stderr',
    'QUEUE_CONNECTION' => 'sync',
    'FILESYSTEM_DISK' => 'local',
    'MAIL_MAILER' => 'log',
];

foreach ($envDefaults as $key => $defaultVal) {
    $val = getenv($key);
    if ($val === false || trim((string)$val) === '') {
        putenv("{$key}={$defaultVal}");
        $_ENV[$key] = $defaultVal;
        $_SERVER[$key] = $defaultVal;
    }
}

putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/storage/framework/views';

putenv('APP_SERVICES_CACHE=/tmp/bootstrap/cache/services.php');
putenv('APP_PACKAGES_CACHE=/tmp/bootstrap/cache/packages.php');
putenv('APP_CONFIG_CACHE=/tmp/bootstrap/cache/config.php');
putenv('APP_ROUTES_CACHE=/tmp/bootstrap/cache/routes.php');
putenv('APP_EVENTS_CACHE=/tmp/bootstrap/cache/events.php');

// SQLite DB Fallback in /tmp if sqlite driver is used
if (getenv('DB_CONNECTION') === 'sqlite') {
    $tmpDb = '/tmp/database.sqlite';
    if (!file_exists($tmpDb)) {
        $sourceDb = __DIR__ . '/../database/database.sqlite';
        if (file_exists($sourceDb)) {
            @copy($sourceDb, $tmpDb);
        } else {
            @touch($tmpDb);
        }
    }
    putenv("DB_DATABASE={$tmpDb}");
    $_ENV['DB_DATABASE'] = $tmpDb;
    $_SERVER['DB_DATABASE'] = $tmpDb;
}

// Safe check for APP_KEY runtime presence without logging secret key values
$appKeyVal = getenv('APP_KEY') ?: ($_ENV['APP_KEY'] ?? ($_SERVER['APP_KEY'] ?? null));
$keyPresent = !empty($appKeyVal);
$keyLength = $keyPresent ? strlen((string)$appKeyVal) : 0;
$hasBase64Prefix = $keyPresent && (strpos((string)$appKeyVal, 'base64:') === 0);

error_log(sprintf(
    "[Vercel-Diagnostic] APP_KEY_RUNTIME_PRESENT=%s | APP_KEY_LENGTH=%d | APP_KEY_BASE64_PREFIX=%s",
    $keyPresent ? 'true' : 'false',
    $keyLength,
    $hasBase64Prefix ? 'true' : 'false'
));

define('LARAVEL_START', microtime(true));

error_log("[Vercel-Diagnostic] Stage B: Loading bootstrap/app.php");
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

error_log("[Vercel-Diagnostic] Stage C: Laravel application created successfully");
$app->useStoragePath('/tmp/storage');

error_log("[Vercel-Diagnostic] Stage D: HttpKernel handle() starts");
try {
    $request = \Illuminate\Http\Request::capture();
    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle($request);
    
    $statusCode = $response->getStatusCode();
    $contentLen = strlen($response->getContent());
    error_log(sprintf("[Vercel-Diagnostic] Stage E: HttpKernel handle() completed with Status Code: %d, Content-Length: %d bytes", $statusCode, $contentLen));
    
    // Log a short sanitized snippet of response if error status
    if ($statusCode >= 400) {
        $snippet = substr(strip_tags($response->getContent()), 0, 200);
        error_log(sprintf("[Vercel-Diagnostic] Response Error Snippet: %s", str_replace(["\r", "\n"], ' ', $snippet)));
    }
    
    $response->send();
    $kernel->terminate($request, $response);
} catch (\Throwable $e) {
    $relFile = str_replace(dirname(__DIR__), '', $e->getFile());
    error_log(sprintf(
        "[Vercel-Diagnostic] EXCEPTION in Stage D/E: [%s] %s in %s:%d",
        get_class($e),
        $e->getMessage(),
        $relFile,
        $e->getLine()
    ));
    throw $e;
}
