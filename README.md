# Crônicas do herói

Aplicação web de RPG: crie personagens com atributos e poderes, gerencie sua lista e coloque dois deles para lutar por turnos. É a versão web de um projeto que rodava no terminal (JavaScript).

## Funcionalidades

- Cadastro, login e logout (senha com `password_hash`, proteção CSRF)
- Criar, listar, editar e excluir personagens (cada usuário vê só os seus)
- Poderes dinâmicos por personagem (nome, dano, custo de mana, descrição)
- Combate por turnos entre dois personagens, com barras de vida, stamina e mana

### Regras do combate

- Começa quem tem mais **velocidade** (empate: personagem 1)
- Ataque básico: custa 10 de stamina e causa dano igual à **força**
- Poder: custa mana e causa o dano do poder
- Recuperação: +5 de mana no início de cada turno e +5 de stamina após o ataque básico
- Descansar: +10 de stamina e +15 de mana, e passa a vez
- Os valores mudam só na tela; o banco não é alterado

## Tecnologias

- PHP 8 (PDO) e MySQL
- Bootstrap 5.3 com tema medieval em SCSS
- JavaScript
- Ferramentas de desenvolvimento: Sass e Prettier (plugin PHP)

## Como rodar

1. Suba um MySQL (por exemplo, com Docker) e execute `database/schema.sql` (DBeaver ou terminal).
2. Copie `config.example.php` para `public/config.php` e preencha host, porta, banco, usuário e senha.
3. Instale as dependências e gere o CSS:

   ```bash
   npm install
   npm run build-css
   ```

4. Coloque a pasta em um servidor PHP (ex.: XAMPP, em `htdocs/projetoNOvo`) e acesse `http://localhost/projetoNOvo/public/`.
5. Clique em **Cadastre-se** e crie sua conta.

> Use `127.0.0.1` como host quando o MySQL roda no Docker.

## Estrutura

```
database/
  schema.sql              # criação do banco e das tabelas
scss/
  custom.scss             # paleta medieval sobre o Bootstrap 5.3
public/
  index.php, login.php, cadastro.php, logout.php, menu.php
  criar.php, editar.php, listar.php, combate.php
  salvar_personagem.php, atualizar_personagem.php, excluir.php
  auth.php, layout.php, validacao.php, form_personagem.php, conexao.php
  assets/
    css/style.css         # gerado pelo Sass (npm run build-css)
    js/                   # form_personagem.js, combate.js
    img/                  # ícones
config.example.php        # modelo do config.php (que não vai para o Git)
package.json
```

## Autor

João Victor Vieira Betanzo — [@joaoVVBprg](https://github.com/joaoVVBprg)
