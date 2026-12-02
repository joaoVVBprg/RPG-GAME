<?php
// Lê e valida o formulário de personagem (usado por salvar_personagem.php e atualizar_personagem.php).

function inteiroValido($valor): ?int
{
    // Devolve o inteiro (>= 0) ou null se for inválido
    $numero = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    return $numero === false ? null : $numero;
}

/**
 * @return array{0: array, 1: array, 2: string[]}  [atributos, poderes, erros]
 */
function lerPersonagemDoPost(): array
{
    $erros = [];

    $dados = ['nome' => trim((string) ($_POST['nome'] ?? ''))];
    if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 100) {
        $erros[] = 'Nome inválido (obrigatório, até 100 caracteres).';
    }

    foreach (['vida', 'forca', 'stamina', 'mana', 'velocidade'] as $campo) {
        $valor = inteiroValido($_POST[$campo] ?? null);
        if ($valor === null) {
            $erros[] = "Valor inválido no campo $campo.";
        }
        $dados[$campo] = $valor;
    }

    $poderes = [];
    $recebidos = $_POST['poderes'] ?? [];
    if (!is_array($recebidos)) {
        $recebidos = [];
    }
    foreach ($recebidos as $poder) {
        if (!is_array($poder)) {
            continue;
        }
        $nome  = trim((string) ($poder['nome'] ?? ''));
        $dano  = inteiroValido($poder['dano'] ?? null);
        $custo = inteiroValido($poder['custo'] ?? null);
        $desc  = trim((string) ($poder['descricao'] ?? ''));

        if ($nome === '' || mb_strlen($nome) > 50) {
            $erros[] = 'Nome de poder inválido (obrigatório, até 50 caracteres).';
        }
        if ($dano === null || $custo === null) {
            $erros[] = "Dano ou custo inválido no poder \"$nome\".";
        }
        if (mb_strlen($desc) > 100) {
            $erros[] = "Descrição muito longa no poder \"$nome\" (máximo 100 caracteres).";
        }
        $poderes[] = ['nome' => $nome, 'dano' => $dano, 'custo' => $custo, 'descricao' => $desc];
    }

    return [$dados, $poderes, array_values(array_unique($erros))];
}

// Se der erro de validação, guardamos o que a pessoa digitou para reabrir o formulário preenchido
function guardarAntigo(array $dados, array $poderes): void
{
    $_SESSION['antigo'] = ['dados' => $dados, 'poderes' => $poderes];
}

function pegarAntigo(): ?array
{
    $antigo = $_SESSION['antigo'] ?? null;
    unset($_SESSION['antigo']);
    return $antigo;
}

// Grava os poderes de um personagem (a transação é controlada por quem chama)
function inserirPoderes(PDO $pdo, int $idPersonagem, array $poderes): void
{
    $stmt = $pdo->prepare('INSERT INTO Poder (id_Personagem, nome, dano, Descricao, custo) VALUES (?, ?, ?, ?, ?)');
    foreach ($poderes as $p) {
        $stmt->execute([$idPersonagem, $p['nome'], $p['dano'], $p['descricao'], $p['custo']]);
    }
}
