<?php

spl_autoload_register(function ($className) {
    if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $className)) return;
    $file = __DIR__ . '/' . $className . '.php';
    if (is_file($file)) require_once $file;
});
