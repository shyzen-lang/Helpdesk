<?php

$password = 'MotDePasseTest123!';

$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

echo $hash;