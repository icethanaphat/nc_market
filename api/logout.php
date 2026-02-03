<?php
session_set_cookie_params([
    'path' => '/nc-market',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
session_unset();
session_destroy();

echo json_encode(["success" => true]);
