<?php

use Illuminate\Support\Facades\Process;

test('plugin WordPress lulus ujinya', function () {
    $r = Process::run([PHP_BINARY, base_path('tests/wordpress/uji.php')]);
    expect($r->output().$r->errorOutput())->toContain('selesai 10')->and($r->exitCode())->toBe(0);
});
