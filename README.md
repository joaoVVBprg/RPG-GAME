# Crônicas do herói

Aplicação web de RPG: crie personagens com atributos e poderes, gerencie sua lista e coloque dois deles para lutar por turnos. Port para a web de um projeto que rodava no terminal (JavaScript).

## Funcionalidades

- Cadastro, login e logout (senha com `password_hash`, proteção CSRF)
- Criar, listar, editar e excluir personagens (cada usuário vê só os seus)
- Poderes dinâmicos por personagem (nome, dano, custo de mana, descrição)
- Combate por turnos entre dois personagens, com barras de vida, stamina e mana

### Regras do combate

- Começa quem tem mais **velocidade** (empate: personagem 1)
- Ataque básico: custa 10 de stamina e causa dano igual à **força**
- Poder: custa mana e causa o dano do poder
- Recupera +5 de mana no início de cada turno e +5 de stamina após o ataque básico
- Descansar: +10 stamina e +15 mana, passa a vez
- Os valores mudam só na tela; o banco não é alterado

## Tecnologias

PHP 8 (PDO) · MySQL · Bootstrap 5.3 (tema medieval em SCSS) · JavaScript

## Como rodar

1. Suba um MySQL (por exemplo, com Docker) e execute `schema.sql` (DBeaver ou terminal).
2. Copie `config.example.php` para `public/config.php` e preencha host, porta, banco, usuário e senha.
3. Coloque a pasta no servidor PHP (ex.: XAMPP em `htdocs/projetoNOvo`) e acesse `http://localhost/projetoNOvo/public/`.
4. Clique em **Cadastre-se** e crie sua conta.

> Use `127.0.0.1` como host quando o MySQL roda no Docker.

## Estrutura

```
public/
  index.php, login.php, cadastro.php, logout.php, menu.php
  criar.php, editar.php, listar.php, combate.php
  salvar_personagem.php, atualizar_personagem.php, excluir.php
  auth.php, layout.php, validacao.php, form_personagem.php
  assets/js/   (form_personagem.js, combate.js)
schema.sql
config.example.php
```

## Autor

João Victor Vieira Betanzo — [@joaoVVBprg](https://github.com/joaoVVBprg)
