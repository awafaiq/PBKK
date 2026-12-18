<?php

$jalur = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($jalur !== '/' && ! preg_match('#^/(application|system|vendor|storage|database)/#', $jalur) && is_file(__DIR__.$jalur))
{
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/index.php';
