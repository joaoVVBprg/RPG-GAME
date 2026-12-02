<?php
// Copie este arquivo para config.php e preencha com os dados do seu MySQL no Docker.
// config.php NÃO deve ir para o GitHub (está no .gitignore).

return [
    'host'    => '127.0.0.1',   // se o PHP também rodar em container, use o nome do serviço do MySQL
    'porta'   => 3306,          // a porta da esquerda do mapeamento do docker (ex.: "3307:3306" -> 3307)
    'banco'   => 'base_rpg',     // nome do database onde você rodou o schema
    'usuario' => 'root',
    'senha'   => 'sua_senha',
];
