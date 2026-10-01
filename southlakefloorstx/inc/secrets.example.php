<?php
// Copy to inc/secrets.php on the server and fill in. inc/secrets.php is in .gitignore.
return [
    // Hostinger (live) database
    'live_db' => [
        'host' => 'localhost',
        'name' => 'YOUR_DB_NAME',
        'user' => 'YOUR_DB_USER',
        'pass' => 'YOUR_DB_PASSWORD',
    ],
    // Key for running run.php from a browser on the live site:
    //   https://southlakefloors.com/run.php?key=<migrate_key>
    // Any long random string (16+ characters).
    'migrate_key' => 'CHANGE_ME_TO_A_LONG_RANDOM_STRING',
];
