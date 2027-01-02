<?php

/**
 * Convert the absolute vendor symlink created by Composer's path repository
 * into a relative symlink. Such a symlink works both inside DDEV and on the host.
 */

$themeRoot = dirname(__DIR__);
$link = $themeRoot . '/vendor/weblegko/ui';

if (! is_link($link)) {
    exit(0);
}

$target = readlink($link);

if (! is_string($target) || $target === '' || $target[0] !== '/') {
    exit(0);
}

$from = explode('/', trim(dirname($link), '/'));
$to = explode('/', trim($target, '/'));

$common = 0;

while (isset($from[$common], $to[$common]) && $from[$common] === $to[$common]) {
    $common++;
}

$up = count($from) - $common;
$relative = str_repeat('../', $up) . implode('/', array_slice($to, $common));

if ($relative === '') {
    exit(0);
}

if (! @unlink($link)) {
    exit(1);
}

if (! @symlink($relative, $link)) {
    exit(1);
}
