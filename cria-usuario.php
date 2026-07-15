<?php

require_once __DIR__ . '/vendor/autoload.php';

/** @var \Psr\Container\ContainerInterface $diContainer */
$diContainer = require_once __DIR__ . '/config/dependencies.php';
$pdo = $diContainer->get(PDO::class);

$email = $argv[1];
$senha = $argv[2];
$hash = password_hash($senha, PASSWORD_ARGON2ID);

$sql = 'INSERT INTO usuarios (email, senha) VALUES (:email, :senha);';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':email', $email);
$stmt->bindValue(':senha', $hash);

$stmt->execute();
