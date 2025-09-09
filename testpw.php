<?php
$hash = '$2y$10$h9lMc4iAqjZJmQIsS6k1gO9Mvw2m8O5ZXh.Vi6E.kht8Yp44OdPZy';
$input = 'lalala'; // ganti dengan password yang kamu mau tes
var_dump(password_verify($input, $hash));
