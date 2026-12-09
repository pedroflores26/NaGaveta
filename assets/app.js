async function api(path, { method = 'GET', body, query } = {}) {
    const q = query ? '?' + new URLSearchParams(query) : '';

    const r = await fetch(path + q, {
        method,
        credentials: 'same-origin',
        headers: body ? { 'Content-Type': 'application/json' } : {},
        body: body ? JSON.stringify(body) : undefined
    });

    let d = {};
    try {
        d = await r.json();
    } catch (e) {}

    if (r.status === 401 && document.body.dataset.auth !== 'public') {
        location.href = 'index.php';
        throw new Error('Não autenticado.');
    }

    if (!r.ok || d.sucesso === false) {
        const e = new Error(d.erro || 'Erro inesperado.');
        e.status = r.status;
        throw e;
    }

    return d;
}

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];

const brl = v => 'R$ ' + Number(v).toLocaleString('pt-BR', {
    minimumFractionDigits: 2
});

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

async function header() {
    try {
        const m = await api('me.php');

        const a = $('#av');
        if (a) {
            a.textContent = m.usuario.nome
                .split(' ')
                .map(p => p[0])
                .slice(0, 2)
                .join('')
                .toUpperCase();
        }

        try {
            const c = (await api('carreira/atual.php')).carreira;
            window.EQUIPE = {
                id: c.equipe_id,
                saldo: c.saldo
            };
        } catch (e) {
            window.EQUIPE = null;
        }

        const sd = $('#saldo');
        if (sd) {
            sd.textContent = brl(window.EQUIPE ? window.EQUIPE.saldo : 0);
        }

        return m.usuario;
    } catch (err) {}
}

async function carreira() {
    try {
        return (await api('carreira/atual.php')).carreira;
    } catch (e) {
        const m = $('#main-msg') || $('main');

        if (m) {
            m.insertAdjacentHTML(
                'afterbegin',
                '<div class="card msg">' + esc(e.message) + '</div>'
            );
        }

        return null;
    }
}

async function sair() {
    await api('logout.php', { method: 'POST' });
    location.href = 'index.php';
}

/* =========================
   MODO ONLINE
========================= */

async function salvarConfiguracaoOnline({
    codigo,
    nomeTime,
    formacaoId,
    logoPath = '',
    pronto = false
}) {
    return await api('online/configurar.php', {
        method: 'POST',
        body: {
            codigo: String(codigo || '').trim(),
            nome_time: String(nomeTime || '').trim(),
            formacao_id: Number(formacaoId),
            logo_path: String(logoPath || ''),
            pronto: Boolean(pronto)
        }
    });
}

async function marcarProntoOnline({
    codigo,
    nomeTime,
    formacaoId,
    logoPath = ''
}) {
    return await salvarConfiguracaoOnline({
        codigo,
        nomeTime,
        formacaoId,
        logoPath,
        pronto: true
    });
}

async function iniciarPartidaOnline(codigo) {
    return await api('online/iniciar.php', {
        method: 'POST',
        body: {
            codigo: String(codigo || '').trim()
        }
    });
}

/* =========================
   CONECTAR BOTÕES DA SALA
========================= */

function configurarTelaOnline() {
    const formulario = $('#form-configuracao-online');
    const btnSalvar = $('#btn-salvar-time');
    const btnPronto = $('#btn-pronto');
    const btnIniciar = $('#btn-iniciar-partida');
    const mensagem = $('#online-msg');

    function mostrarMensagem(texto, erro = false) {
        if (!mensagem) return;

        mensagem.textContent = texto;
        mensagem.style.color = erro ? '#e74c3c' : '';
    }

    function obterConfiguracao() {
        return {
            codigo: $('#codigo-sala')?.value.trim(),
            nomeTime: $('#nome-time')?.value.trim(),
            formacaoId: $('#formacao')?.value,
            logoPath: $('#logo-time')?.value.trim() || ''
        };
    }

    async function executarBotao(botao, callback) {
        if (botao) botao.disabled = true;

        try {
            await callback();
        } catch (e) {
            mostrarMensagem(e.message || 'Ocorreu um erro.', true);
        } finally {
            if (botao) botao.disabled = false;
        }
    }

    if (formulario) {
        formulario.addEventListener('submit', event => {
            event.preventDefault();

            executarBotao(btnSalvar, async () => {
                const config = obterConfiguracao();

                if (!config.codigo || !config.nomeTime || !config.formacaoId) {
                    throw new Error('Preencha o código da sala, nome do time e formação.');
                }

                await salvarConfiguracaoOnline(config);

                mostrarMensagem('Configuração do time salva!');
            });
        });
    }

    if (btnSalvar) {
        btnSalvar.addEventListener('click', event => {
            if (formulario) return;

            event.preventDefault();

            executarBotao(btnSalvar, async () => {
                const config = obterConfiguracao();

                if (!config.codigo || !config.nomeTime || !config.formacaoId) {
                    throw new Error('Preencha o código da sala, nome do time e formação.');
                }

                await salvarConfiguracaoOnline(config);

                mostrarMensagem('Configuração do time salva!');
            });
        });
    }

    if (btnPronto) {
        btnPronto.addEventListener('click', event => {
            event.preventDefault();

            executarBotao(btnPronto, async () => {
                const config = obterConfiguracao();

                if (!config.codigo || !config.nomeTime || !config.formacaoId) {
                    throw new Error('Preencha o código da sala, nome do time e formação.');
                }

                await marcarProntoOnline(config);

                mostrarMensagem('Você está pronto! Aguarde o outro participante.');
            });
        });
    }

    if (btnIniciar) {
        btnIniciar.addEventListener('click', event => {
            event.preventDefault();

            executarBotao(btnIniciar, async () => {
                const codigo = $('#codigo-sala')?.value.trim();

                if (!codigo) {
                    throw new Error('Informe o código da sala.');
                }

                await iniciarPartidaOnline(codigo);

                mostrarMensagem('Partida iniciada!');

                // Redirecionar para a tela do leilão quando ela estiver pronta.
                // location.href = 'leilao.php?codigo=' + encodeURIComponent(codigo);
            });
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    configurarTelaOnline();
});