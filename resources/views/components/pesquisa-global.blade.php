<style>
    .mk-search {
        position: relative;
        width: 245px;
        max-width: 100%;
        z-index: 100;
        font-family: Arial, sans-serif;
    }

    .mk-search-form {
        display: flex;
        align-items: center;
        background: #191719;
        border: 1px solid #3c3033;
        transition: .2s;
    }

    .mk-search-form:focus-within {
        border-color: #b8323b;
    }

    .mk-search-input {
        width: 100%;
        min-width: 0;
        padding: 12px;
        background: transparent;
        border: none;
        outline: none;
        color: #f1eee9;
        font-size: 12px;
    }

    .mk-search-submit {
        background: transparent;
        border: none;
        color: #b8323b;
        padding: 10px 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .mk-search-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 350px;
        max-width: 90vw;
        max-height: 420px;
        overflow-y: auto;
        background: #151416;
        border: 1px solid #493236;
        box-shadow: 0 15px 40px rgba(0,0,0,.5);
    }

    .mk-search-dropdown[hidden] {
        display: none;
    }

    .mk-search-result {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px;
        border-bottom: 1px solid #30282b;
        color: #f1eee9;
        text-decoration: none;
        transition: .2s;
    }

    .mk-search-result:hover,
    .mk-search-result:focus-visible {
        background: #282023;
    }

    .mk-search-thumb {
        width: 42px;
        height: 48px;
        object-fit: cover;
        background: #252124;
        flex-shrink: 0;
    }

    .mk-search-placeholder {
        width: 42px;
        height: 48px;
        background: #252124;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b8323b;
        font-size: 18px;
        flex-shrink: 0;
    }

    .mk-search-result-info {
        flex: 1;
        min-width: 0;
    }

    .mk-search-result-info strong {
        display: block;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .mk-search-result-info small {
        display: block;
        color: #a19a95;
        font-size: 11px;
        line-height: 1.5;
    }

    .mk-search-type {
        color: #d64a52;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .mk-search-message {
        padding: 20px;
        color: #aaa;
        font-size: 13px;
    }

    .mk-search-all {
        display: block;
        padding: 16px;
        text-align: center;
        color: #e14b55;
        font-size: 11px;
        font-weight: bold;
        text-decoration: none;
        letter-spacing: 1px;
    }

    .mk-search-all:hover {
        background: #282023;
    }

    @media (max-width: 1000px) {
        header:has(.mk-search) {
            flex-wrap: wrap;
            padding-top: 18px;
            padding-bottom: 18px;
        }
    }

    @media (max-width: 700px) {
        .mk-search {
            width: 100%;
        }

        .mk-search-dropdown {
            width: 100%;
            max-width: 100%;
        }
    }
</style>

<div class="mk-search"
     data-suggestions="{{ route('pesquisa.sugestoes') }}"
     data-results="{{ route('pesquisa.index') }}">

    <form class="mk-search-form"
          action="{{ route('pesquisa.index') }}"
          method="GET">

        <input
            class="mk-search-input"
            type="search"
            name="q"
            placeholder="Pesquisar na Wiki..."
            aria-label="Pesquisar na Wiki"
            aria-expanded="false"
            autocomplete="off"
            maxlength="100"
            minlength="2"
            required
        >

        <button type="submit"
                class="mk-search-submit"
                aria-label="Pesquisar">

            <svg width="17" height="17"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>

        </button>

    </form>

    <div class="mk-search-dropdown"
         aria-live="polite"
         hidden>
    </div>

</div>

<script>
    (() => {
        const root = document.currentScript.previousElementSibling;

        if (!root || !root.classList.contains('mk-search')) return;

        const input = root.querySelector('.mk-search-input');
        const dropdown = root.querySelector('.mk-search-dropdown');

        let timer;
        let controller;
        let sequence = 0;

        function fechar() {
            clearTimeout(timer);
            sequence++;

            if (controller) controller.abort();

            dropdown.hidden = true;
            input.setAttribute('aria-expanded', 'false');
        }

        function abrir() {
            dropdown.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        }

        function mensagem(texto) {
            dropdown.replaceChildren();

            const elemento = document.createElement('div');

            elemento.className = 'mk-search-message';
            elemento.textContent = texto;

            dropdown.appendChild(elemento);
            abrir();
        }

        function renderizar(itens, busca) {
            dropdown.replaceChildren();

            if (!itens.length) {
                mensagem('Nenhum resultado encontrado.');
                return;
            }

            itens.forEach(item => {
                const link = document.createElement('a');

                link.className = 'mk-search-result';
                link.href = item.url;

                if (item.imagem) {
                    const img = document.createElement('img');

                    img.className = 'mk-search-thumb';
                    img.src = item.imagem;
                    img.alt = '';
                    img.loading = 'lazy';

                    img.addEventListener('error', () => {
                        img.remove();
                    });

                    link.appendChild(img);
                } else {
                    const placeholder = document.createElement('span');

                    placeholder.className = 'mk-search-placeholder';
                    placeholder.textContent = 'MK';

                    link.appendChild(placeholder);
                }

                const info = document.createElement('div');
                info.className = 'mk-search-result-info';

                const nome = document.createElement('strong');
                nome.textContent = item.nome;

                const descricao = document.createElement('small');
                descricao.textContent = item.descricao || '';

                const tipo = document.createElement('span');
                tipo.className = 'mk-search-type';
                tipo.textContent = item.tipo;

                info.append(nome, descricao);
                link.append(info, tipo);

                dropdown.appendChild(link);
            });

            const todos = document.createElement('a');
            const url = new URL(root.dataset.results);

            url.searchParams.set('q', busca);

            todos.className = 'mk-search-all';
            todos.href = url.toString();
            todos.textContent = 'VER TODOS OS RESULTADOS';

            dropdown.appendChild(todos);
            abrir();
        }

        async function pesquisar(busca, id) {
            controller = new AbortController();

            const url = new URL(root.dataset.suggestions);

            url.searchParams.set('q', busca);

            mensagem('Pesquisando...');

            try {
                const resposta = await fetch(url, {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!resposta.ok) {
                    throw new Error('Falha na pesquisa');
                }

                const itens = await resposta.json();

                if (id !== sequence) return;

                renderizar(itens, busca);

            } catch (erro) {
                if (erro.name !== 'AbortError' && id === sequence) {
                    mensagem('Não foi possível pesquisar.');
                }
            }
        }

        input.addEventListener('input', () => {
            fechar();

            const busca = input.value.trim();

            if (busca.length < 2) return;

            const id = sequence;

            timer = setTimeout(() => pesquisar(busca, id), 300);
        });

        input.addEventListener('keydown', evento => {
            if (evento.key === 'Escape') fechar();
        });

        document.addEventListener('click', evento => {
            if (!root.contains(evento.target)) fechar();
        });
    })();
</script>