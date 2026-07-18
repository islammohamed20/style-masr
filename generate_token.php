<?php
require 'vendor/autoload.php';
\ = require_once 'bootstrap/app.php';
\ = \->make(Illuminate\Contracts\Console\Kernel::class);
\->bootstrap();

\ = \App\Models\User::first();
if (\) {
    \ = \->createToken('shein-extension');
    echo \->plainText . PHP_EOL;
} else {
    echo 'No user found in database' . PHP_EOL;
}
