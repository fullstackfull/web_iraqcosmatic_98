<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
$f = __DIR__ . '/vendor/composer/autoload_real.php';
echo "PHP version: " . PHP_VERSION . "<br>";
echo "User: " . get_current_user() . " / " . (function_exists('posix_geteuid') ? posix_getpwuid(posix_geteuid())['name'] : '?') . "<br>";
echo "file_exists: "; var_dump(file_exists($f)); echo "<br>";
echo "is_readable: "; var_dump(is_readable($f)); echo "<br>";
echo "open_basedir: " . ini_get('open_basedir') . "<br>";
echo "opcache: " . (function_exists('opcache_get_status') && opcache_get_status(false) ? 'ON' : 'OFF') . "<br>";
if (function_exists('opcache_reset')) { opcache_reset(); echo "opcache reset done<br>"; }
clearstatcache(true);
echo "Loading autoload...<br>";
require __DIR__ . '/vendor/autoload.php';
echo "AUTOLOAD OK";
