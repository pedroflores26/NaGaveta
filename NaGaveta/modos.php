
<?php
require __DIR__ . '/inc/layout.php';
topo('Modo de jogo');
?>

<h2 style="text-align:center;margin:20px 0 30px">
    ESCOLHA UM MODO DE JOGO
</h2>

<div class="grid g2" style="max-width:800px;margin:auto">

    <div class="mode">
        <div style="font-size:60px">⚽</div>
        <h3>Modo Online</h3>

        <p class="mut">
            Monte o seu elenco, gerencie o seu time e dispute
            partidas contra outros jogadores.
        </p>

        <button class="btn" id="on" type="button">
            Acessar
        </button>
    </div>

    <div class="mode">
        <div style="font-size:60px">🏆</div>
        <h3>Modo Carreira</h3>

        <p class="mut">
            Assuma um clube, dispute o Brasileirão e a Copa do Brasil.
        </p>

        <a class="btn" href="carreira.php" style="display:inline-block">
            Acessar
        </a>
    </div>

</div>

<div id="painelOnline"
     style="display:none;max-width:650px;margin:30px auto;padding:20px;
     background:#fff;border-radius:12px;">

    <h2 style="text-align:center">MODO ONLINE</h2>

    <div style="margin:20px 0;text-align:center">
        <button class="btn" id="criarSala" type="button">
            Criar sala
        </button>
    </div>

    <hr>

    <h3>Entrar em uma sala</h3>

    <input
        type="text"
        id="codigoSala"
        maxlength="12"
        placeholder="Digite o código do convite"
        style="width:100%;padding:12px;margin:10px 0;"
    >

    <button class="btn" id="entrarSala" type="button">
        Entrar na sala
    </button>

    <div id="resultadoSala" style="display:none;margin-top:25px">

        <hr>

        <h3 style="text-align:center">SALA DE ESPERA</h3>

        <p>Código da sala:</p>

        <div style="display:flex;gap:8px;align-items:center">
            <input id="codigoGerado" readonly
                   style="flex:1;padding:12px;font-weight:bold;">
            <button class="btn" id="copiarCodigo" type="button">
                Copiar
            </button>
        </div>

        <p style="margin-top:15px">Link do convite:</p>

        <input id="linkConvite" readonly
               style="width:100%;padding:12px;">

        <button class="btn" id="copiarLink" type="button"
                style="margin-top:8px">
            Copiar convite
        </button>

        <h3 style="margin-top:25px">Jogadores</h3>

        <div id="listaJogadores"></div>

        <p id="statusSala" class="mut">
            Aguardando outro jogador...
        </p>

        <button class="btn" id="iniciarPartida"
                type="button" style="display:none">
            Iniciar partida
        </button>

    </div>

</div>

<p class="msg" id="mm" style="text-align:center"></p>

<script>
header();

const painel = document.getElementById('painelOnline');
const mensagem = document.getElementById('mm');

let salaAtual = null;
let souCriador = false;
let atualizacaoSala = null;







async function requisicao(url, metodo = 'GET', dados = null) {
    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    const texto = await resposta.text();

    console.log('URL:', url);
    console.log('STATUS:', resposta.status);
    console.log('RESPOSTA DO PHP:', texto);

    let resultado;

    try {
        resultado = JSON.parse(texto);
    } catch (e) {
        throw new Error(
            'Resposta inválida do servidor. Confira o Console (F12).'
        );
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(
            resultado.erro || 'Não foi possível realizar a operação.'
        );
    }

    return resultado;
}

    const opcoes = {
        method: metodo,
        credentials: 'same-origin',
        headers: {}
    };

    if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);

    let resultado;

    try {
        resultado = await resposta.json();
    } catch (e) {
        throw new Error('O servidor retornou uma resposta inválida.');
    }

    if (!resposta.ok || resultado.sucesso === false) {
        throw new Error(resultado.erro || 'Não foi possível realizar a operação.');
    }

    return resultado;
}

function mostrarErro(erro) {
    mensagem.textContent = erro.message;
    mensagem.style.color = 'red';
}

function mostrarMensagem(texto) {
    mensagem.textContent = texto;
    mensagem.style.color = 'green';
}

// Abre o painel online.
document.getElementById('on').addEventListener('click', function () {
    document.getElementById('painelOnline').style.display = 'block';

    document.getElementById('mm').textContent = '';

    document.getElementById('painelOnline').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
});

// Cria uma sala.
document.getElementById('criarSala').onclick = async () => {
    try {
        mensagem.textContent = 'Criando sala...';

        const dados = await requisicao('criar_sala.php', 'POST', {});

        salaAtual = dados.sala.id;
        souCriador = true;

        abrirSala(dados.sala);

        mostrarMensagem('Sala criada com sucesso!');

    } catch (erro) {
        mostrarErro(erro);
    }
};

// Entra em uma sala pelo código.
document.getElementById('entrarSala').onclick = async () => {
    try {
        const codigo = document.getElementById('codigoSala')
            .value.trim().toUpperCase();

        if (!codigo) {
            throw new Error('Digite o código da sala.');
        }

        mensagem.textContent = 'Entrando na sala...';

        const dados = await requisicao('entrar_sala.php', 'POST', {
            codigo: codigo
        });

        salaAtual = dados.sala.id;
        souCriador = false;

        abrirSala(dados.sala);

        mostrarMensagem('Você entrou na sala!');

    } catch (erro) {
        mostrarErro(erro);
    }
};

// Mostra os dados da sala.
function abrirSala(sala) {
    document.getElementById('resultadoSala').style.display = 'block';

    document.getElementById('codigoGerado').value = sala.codigo;

    const link = new URL(window.location.href);
    link.searchParams.set('sala', sala.codigo);

    document.getElementById('linkConvite').value = link.href;

    consultarSala();

    if (atualizacaoSala) {
        clearInterval(atualizacaoSala);
    }

    atualizacaoSala = setInterval(consultarSala, 3000);
}

// Copia o código.
document.getElementById('copiarCodigo').onclick = async () => {
    await navigator.clipboard.writeText(
        document.getElementById('codigoGerado').value
    );

    mostrarMensagem('Código copiado!');
};

// Copia o convite.
document.getElementById('copiarLink').onclick = async () => {
    await navigator.clipboard.writeText(
        document.getElementById('linkConvite').value
    );

    mostrarMensagem('Link copiado!');
};

// Atualiza os participantes.
async function consultarSala() {
    if (!salaAtual) return;

    try {
        const dados = await requisicao(
            'consultar_sala.php?sala_id=' + encodeURIComponent(salaAtual)
        );

        const sala = dados.sala;

        const lista = document.getElementById('listaJogadores');
        lista.innerHTML = '';

        sala.jogadores.forEach((jogador, indice) => {
            const item = document.createElement('p');

            item.textContent =
                (indice + 1) + '. ' + jogador.nome;

            lista.appendChild(item);
        });

        const status = document.getElementById('statusSala');
        const botaoIniciar = document.getElementById('iniciarPartida');

        if (sala.status === 'iniciada') {
            status.textContent = 'A partida foi iniciada!';
            botaoIniciar.style.display = 'none';

            clearInterval(atualizacaoSala);
            return;
        }

        if (sala.total_jogadores === 2) {
            status.textContent = 'Os dois jogadores estão na sala!';

            botaoIniciar.style.display =
                sala.sou_criador ? 'inline-block' : 'none';

        } else {
            status.textContent = 'Aguardando o segundo jogador...';
            botaoIniciar.style.display = 'none';
        }

    } catch (erro) {
        mostrarErro(erro);
    }
}

// Inicia a partida.
document.getElementById('iniciarPartida').onclick = async () => {
    try {
        const dados = await requisicao(
            'iniciar_partida.php',
            'POST',
            { sala_id: salaAtual }
        );

        mostrarMensagem(dados.mensagem);

        consultarSala();

    } catch (erro) {
        mostrarErro(erro);
    }
};

// Se a página foi aberta com um convite, preenche o código.
const parametros = new URLSearchParams(window.location.search);
const convite = parametros.get('sala');

if (convite) {
    painel.style.display = 'block';
    document.getElementById('codigoSala').value =
        convite.toUpperCase();

    painel.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}
</script>

<?php rodape(); ?>
