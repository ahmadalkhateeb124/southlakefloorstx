<?php
// ---------------------------------------------------------------------
// Minimal .env loader.
// Reads KEY=VALUE lines from <project-root>/.env and exposes them via
// getenv() / $_ENV / $_SERVER. Lines starting with # are ignored.
// Values already set in the real environment win — this lets the
// server override anything in .env at the ops level.
// ---------------------------------------------------------------------

if (!function_exists('env_load')) {
    function env_load($path) {
        if (!is_file($path) || !is_readable($path)) return false;
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) return false;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') continue;
            $eq = strpos($line, '=');
            if ($eq === false) continue;
            $key = trim(substr($line, 0, $eq));
            $val = trim(substr($line, $eq + 1));
            if ($key === '' || !preg_match('/^[A-Z_][A-Z0-9_]*$/i', $key)) continue;
            if ($val !== '' && ($val[0] === '"' || $val[0] === "'")
                && $val[strlen($val) - 1] === $val[0]) {
                $val = substr($val, 1, -1);
            }
            if (getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key]    = $val;
                $_SERVER[$key] = $val;
            }
        }
        return true;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null) {
        $v = getenv($key);
        if ($v === false || $v === '') return $default;
        return $v;
    }
}

// Load the repo-level .env once per request.
env_load(__DIR__ . '/../.env');
