<?php
$s = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
$r = socket_bind($s, '127.0.0.1', 8000);
echo $r ? "bind OK on 127.0.0.1:8000\n" : "bind FAILED: " . socket_strerror(socket_last_error($s)) . "\n";
socket_close($s);

$s2 = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
$r2 = socket_bind($s2, '0.0.0.0', 8000);
echo $r2 ? "bind OK on 0.0.0.0:8000\n" : "bind FAILED: " . socket_strerror(socket_last_error($s2)) . "\n";
socket_close($s2);
