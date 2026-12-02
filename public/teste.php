<?php

require_once 'conexao.php';

$result = $pdo->query('SHOW TABLES');

print_r($result->fetchAll(PDO::FETCH_COLUMN));