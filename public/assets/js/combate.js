// Combate por turnos. Os valores "atuais" vivem só aqui no JavaScript: o banco nunca é alterado.
const ATAQUE_BASICO_CUSTO = 10;   // stamina
const STAMINA_APOS_ATAQUE = 5;    // stamina recuperada depois de um ataque básico
const MANA_POR_TURNO = 5;         // mana recuperada no começo de cada turno do personagem
const DESCANSO_STAMINA = 10;      // recuperação ao descansar
const DESCANSO_MANA = 15;

const personagens = JSON.parse(document.getElementById('dados-personagens').textContent);
const $ = (id) => document.getElementById(id);

let lutadores = [];   // [{...dados, vidaMax, staminaMax, manaMax}, ...]
let vez = 0;          // índice de quem joga
let acabou = false;

function criarLutador(p) {
    return { ...p, vidaMax: p.vida, staminaMax: p.stamina, manaMax: p.mana };
}

function corVida(percentual) {
    if (percentual > 50) return 'bg-success';
    if (percentual > 25) return 'bg-warning';
    return 'bg-danger';
}

function desenharBarra(prefixo, recurso, atual, max) {
    const percentual = max > 0 ? Math.round((atual / max) * 100) : 0;
    const barra = $(`${prefixo}-${recurso}-barra`);
    barra.style.width = `${percentual}%`;
    if (recurso === 'vida') {
        barra.classList.remove('bg-success', 'bg-warning', 'bg-danger');
        barra.classList.add(corVida(percentual));
    }
    $(`${prefixo}-${recurso}-texto`).textContent = `${atual}/${max}`;
}

function desenharLutador(i) {
    const l = lutadores[i];
    const prefixo = `p${i + 1}`;
    $(`${prefixo}-nome`).textContent = l.nome;
    desenharBarra(prefixo, 'vida', l.vida, l.vidaMax);
    desenharBarra(prefixo, 'stamina', l.stamina, l.staminaMax);
    desenharBarra(prefixo, 'mana', l.mana, l.manaMax);
    $(`card-${prefixo}`).classList.toggle('border-primary', !acabou && i === vez);
}

function registrar(texto) {
    const li = document.createElement('li');
    li.className = 'list-group-item small';
    li.textContent = texto;           // textContent: nome com "<" não vira HTML
    $('registro').prepend(li);        // o mais recente fica em cima
}

function desenharAcoes() {
    const area = $('acoes');
    area.replaceChildren();
    if (acabou) {
        $('titulo-acao').textContent = '';
        return;
    }
    const atual = lutadores[vez];
    $('titulo-acao').textContent = `Vez de ${atual.nome}: escolha sua ação`;

    const acoes = [
        { rotulo: `Ataque básico (${ATAQUE_BASICO_CUSTO} stamina)`, habilitado: atual.stamina >= ATAQUE_BASICO_CUSTO, executar: ataqueBasico },
        ...atual.poderes.map((poder) => ({
            rotulo: `${poder.nome} (${poder.custo} mana)`,
            habilitado: atual.mana >= poder.custo,
            executar: () => usarPoder(poder),
        })),
        { rotulo: 'Descansar', habilitado: true, executar: descansar },
    ];

    const molde = $('template-acao');
    for (const acao of acoes) {
        const botao = molde.content.cloneNode(true).querySelector('button');
        botao.textContent = acao.rotulo;
        botao.disabled = !acao.habilitado;
        botao.addEventListener('click', acao.executar);
        area.appendChild(botao);
    }
}

function causarDano(dano) {
    const alvo = lutadores[1 - vez];
    alvo.vida = Math.max(0, alvo.vida - dano);
}

function ataqueBasico() {
    const a = lutadores[vez];
    a.stamina -= ATAQUE_BASICO_CUSTO;
    causarDano(a.forca);
    a.stamina = Math.min(a.staminaMax, a.stamina + STAMINA_APOS_ATAQUE);
    registrar(`${a.nome} usou Ataque básico e causou ${a.forca} de dano.`);
    fimDoTurno();
}

function usarPoder(poder) {
    const a = lutadores[vez];
    a.mana -= poder.custo;
    causarDano(poder.dano);
    registrar(`${a.nome} usou ${poder.nome} e causou ${poder.dano} de dano.`);
    fimDoTurno();
}

function descansar() {
    const a = lutadores[vez];
    a.stamina = Math.min(a.staminaMax, a.stamina + DESCANSO_STAMINA);
    a.mana = Math.min(a.manaMax, a.mana + DESCANSO_MANA);
    registrar(`${a.nome} descansou e recuperou ${DESCANSO_STAMINA} de stamina e ${DESCANSO_MANA} de mana.`);
    fimDoTurno();
}

function fimDoTurno() {
    const alvo = lutadores[1 - vez];
    if (alvo.vida <= 0) {
        acabou = true;
        registrar(`${alvo.nome} foi derrotado!`);
        $('resultado-texto').textContent = `${lutadores[vez].nome} venceu o combate!`;
        $('resultado').classList.remove('d-none');
    } else {
        vez = 1 - vez;
        // Recuperação de mana: quem vai jogar ganha um pouco de mana no início do turno
        const novo = lutadores[vez];
        const antes = novo.mana;
        novo.mana = Math.min(novo.manaMax, novo.mana + MANA_POR_TURNO);
        if (novo.mana > antes) {
            registrar(`${novo.nome} recuperou ${novo.mana - antes} de mana.`);
        }
    }
    desenharLutador(0);
    desenharLutador(1);
    desenharAcoes();
}

function iniciar() {
    const id1 = Number($('sel-p1').value);
    const id2 = Number($('sel-p2').value);
    if (id1 === id2) {
        $('erro-selecao').textContent = 'Escolha dois personagens diferentes.';
        return;
    }
    lutadores = [id1, id2].map((id) => criarLutador(personagens.find((p) => p.id === id)));

    // Quem tem mais velocidade começa; empate: o personagem 1
    vez = lutadores[1].velocidade > lutadores[0].velocidade ? 1 : 0;
    acabou = false;

    $('registro').replaceChildren();
    $('resultado').classList.add('d-none');
    $('selecao').classList.add('d-none');
    $('arena').classList.remove('d-none');
    registrar(`${lutadores[vez].nome} é mais rápido e começa.`);

    desenharLutador(0);
    desenharLutador(1);
    desenharAcoes();
}

const botaoIniciar = $('btn-iniciar');
if (botaoIniciar) {
    botaoIniciar.addEventListener('click', iniciar);
}
