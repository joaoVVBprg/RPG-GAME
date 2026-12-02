// Formulário de personagem: adiciona/remove blocos de poder.
const template = document.getElementById('template-poder');
const lista = document.getElementById('lista-poderes');
let poderCount = 0;

function adicionarPoder(valores = {}) {
    const bloco = template.content.cloneNode(true);
    const index = poderCount++;
    const wrapper = bloco.querySelector('.poder-bloco');

    const campos = {
        nome: bloco.querySelector('.campo-nome'),
        dano: bloco.querySelector('.campo-dano'),
        custo: bloco.querySelector('.campo-custo'),
        descricao: bloco.querySelector('.campo-descricao'),
    };
    for (const [chave, campo] of Object.entries(campos)) {
        campo.name = `poderes[${index}][${chave}]`;
        campo.value = valores[chave] ?? '';
    }

    bloco.querySelector('.btn-remover-poder').addEventListener('click', () => wrapper.remove());
    lista.appendChild(bloco);
}

document.getElementById('btn-adicionar-poder').addEventListener('click', () => adicionarPoder());

const iniciais = JSON.parse(document.getElementById('poderes-iniciais').textContent);
iniciais.forEach(adicionarPoder);
