
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>História | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #0b0909;
            color: #e8e0d5;
            font-family: Arial, Helvetica, sans-serif;
        }

        header {
            min-height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15, 15, 17, 0.97);
            border-bottom: 1px solid #342126;
            position: relative;
            z-index: 10;
        }

        .logo {
            color: #c99a58;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: #b8323b;
        }

        nav {
            display: flex;
            gap: 35px;
        }

        nav a {
            color: #c9c5c0;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        nav a:hover {
            color: #d6a45e;
        }

        .hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            padding: 80px 10%;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 80% 50%, rgba(119, 39, 24, .24), transparent 55%),
                linear-gradient(90deg, #080606, #160d0b 65%, #0b0909);
            border-bottom: 1px solid rgba(190,145,85,.25);
        }

        .hero::after {
            content: "龍";
            position: absolute;
            right: 8%;
            top: 50%;
            transform: translateY(-50%);
            font-size: clamp(250px, 35vw, 480px);
            color: rgba(190, 145, 85, .045);
            font-family: Georgia, serif;
            pointer-events: none;
        }

        .hero-content {
            max-width: 720px;
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            color: #c99a58;
            font-size: 12px;
            letter-spacing: 5px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(48px, 7vw, 82px);
            line-height: 1.05;
            color: #f1e8dc;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #bd8c4b;
        }

        .hero p {
            color: #c5b9ac;
            font-size: 17px;
            line-height: 1.9;
            max-width: 620px;
        }

        .hero-line {
            width: 75px;
            height: 3px;
            background: #b88a4d;
            margin-top: 30px;
        }

        .intro {
            max-width: 1050px;
            margin: auto;
            padding: 100px 30px 75px;
            text-align: center;
        }

        .section-label {
            color: #bd8c4b;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .intro h2,
        .section-title {
            font-family: Georgia, serif;
            font-size: 38px;
            color: #eadcc9;
            margin-bottom: 25px;
        }

        .intro p {
            color: #aaa098;
            font-size: 16px;
            line-height: 2;
        }

        .content-section {
            max-width: 1100px;
            margin: auto;
            padding: 70px 30px;
        }

        .section-heading {
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-family: Georgia, serif;
            font-size: 34px;
            color: #eadcc9;
            margin-bottom: 16px;
        }

        .section-heading p {
            color: #aaa098;
            line-height: 1.9;
            max-width: 850px;
        }

        .history-block {
            padding: 35px 0;
            border-bottom: 1px solid rgba(190,145,85,.17);
        }

        .history-block:last-child {
            border-bottom: none;
        }

        .history-block h3 {
            color: #d9b47e;
            font-family: Georgia, serif;
            font-size: 25px;
            margin-bottom: 17px;
        }

        .history-block p {
            color: #aaa098;
            font-size: 15px;
            line-height: 2;
            margin-bottom: 15px;
        }

        .history-block p:last-child {
            margin-bottom: 0;
        }

        .history-block strong {
            color: #d8c3a5;
        }

        .timeline {
            max-width: 1100px;
            margin: auto;
            padding: 75px 30px 100px;
        }

        .timeline-heading {
            text-align: center;
            margin-bottom: 65px;
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
            margin-bottom: 100px;
        }

        .timeline-image {
            height: 310px;
            overflow: hidden;
            border: 1px solid rgba(190,145,85,.25);
            background: #171111;
        }

        .timeline-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s;
        }

        .timeline-image:hover img {
            transform: scale(1.05);
        }

        .timeline-text .number {
            color: #bd8c4b;
            font-size: 13px;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .timeline-text h3 {
            font-family: Georgia, serif;
            color: #e8d7c1;
            font-size: 30px;
            margin-bottom: 20px;
        }

        .timeline-text p {
            color: #aaa098;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .timeline-text p:last-child {
            margin-bottom: 0;
        }

        .era-label {
            display: inline-block;
            margin-top: 18px;
            padding: 8px 13px;
            border: 1px solid rgba(189,140,75,.35);
            color: #c9a36f;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .quote {
            padding: 90px 25px;
            text-align: center;
            background: linear-gradient(135deg, #1a1010, #0d0909);
            border-top: 1px solid rgba(190,145,85,.2);
            border-bottom: 1px solid rgba(190,145,85,.2);
        }

        .quote p {
            max-width: 850px;
            margin: auto;
            font-family: Georgia, serif;
            font-size: 30px;
            line-height: 1.6;
            color: #d8c5aa;
        }

        .quote span {
            display: block;
            margin-top: 25px;
            color: #bd8c4b;
            font-size: 12px;
            letter-spacing: 3px;
        }

        .realms {
            max-width: 1100px;
            margin: auto;
            padding: 100px 30px;
        }

        .realms-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .realm {
            padding: 28px 0;
            border-bottom: 1px solid rgba(190,145,85,.18);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .realm h3 {
            color: #d9b47e;
            font-family: Georgia, serif;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .realm p {
            color: #a69b90;
            font-size: 14px;
            line-height: 1.8;
            max-width: 800px;
        }

        .realm-number {
            color: rgba(189,140,75,.5);
            font-family: Georgia, serif;
            font-size: 32px;
        }

        .characters-section {
            background: linear-gradient(135deg, #160e0d, #0c0909);
            border-top: 1px solid rgba(190,145,85,.18);
            border-bottom: 1px solid rgba(190,145,85,.18);
        }

        .characters-inner {
            max-width: 1100px;
            margin: auto;
            padding: 85px 30px;
        }

        .character-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .character-item {
            padding: 25px;
            background: rgba(255,255,255,.025);
            border-left: 2px solid #987044;
        }

        .character-item h3 {
            font-family: Georgia, serif;
            color: #d9b47e;
            font-size: 21px;
            margin-bottom: 12px;
        }

        .character-item p {
            color: #a99e93;
            font-size: 14px;
            line-height: 1.8;
        }

        .sources {
            max-width: 1100px;
            margin: auto;
            padding: 75px 30px;
        }

        .sources h2 {
            font-family: Georgia, serif;
            font-size: 29px;
            color: #eadcc9;
            margin-bottom: 20px;
        }

        .sources p {
            color: #a69b90;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 18px;
        }

        .sources a {
            color: #c99a58;
            text-decoration: none;
        }

        .sources a:hover {
            text-decoration: underline;
        }

        footer {
            padding: 35px 20px;
            text-align: center;
            color: #766b61;
            background: #090707;
            border-top: 1px solid rgba(190,145,85,.15);
            font-size: 13px;
        }

        @media (max-width: 750px) {
            header {
                padding: 25px 6%;
                flex-direction: column;
                gap: 22px;
            }

            nav {
                gap: 18px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 11px;
            }

            .hero {
                min-height: 470px;
                padding: 60px 25px;
            }

            .hero::after {
                right: -20%;
                opacity: .6;
            }

            .intro h2,
            .section-title {
                font-size: 30px;
            }

            .timeline-item {
                grid-template-columns: 1fr;
                gap: 25px;
                margin-bottom: 70px;
            }

            .timeline-image {
                height: 240px;
            }

            .timeline-text h3 {
                font-size: 26px;
            }

            .quote p {
                font-size: 23px;
            }

            .realm {
                align-items: flex-start;
            }

            .character-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

<x-wiki-header />

<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">Os registros dos reinos</div>

        <h1>A história de <span>Mortal Kombat</span></h1>

        <p>
            Deuses ancestrais, impérios conquistadores, guerreiros lendários
            e batalhas que determinaram o destino de inúmeras realidades.
            Conheça os acontecimentos que moldaram o universo de Mortal Kombat.
        </p>

        <div class="hero-line"></div>
    </div>
</section>

<section class="intro">
    <div class="section-label">Antes dos torneios</div>

    <h2>O início de tudo</h2>

    <p>
        O universo de Mortal Kombat é formado por diferentes reinos,
        dimensões e civilizações. Ao longo de eras incontáveis, forças
        divinas disputaram o controle da realidade, enquanto guerreiros
        mortais passaram a decidir o destino de mundos inteiros.
        Entre profecias, conquistas e traições, surgiu o Mortal Kombat:
        um torneio cuja importância ultrapassa qualquer batalha individual.
    </p>
</section>

<section class="content-section">

    <div class="section-heading">
        <div class="section-label">A origem da existência</div>
        <h2>Os Deuses Anciões e a criação dos reinos</h2>
        <p>
            Antes dos grandes impérios e dos torneios, a própria existência
            passou por um conflito que estabeleceu a estrutura do universo.
        </p>
    </div>

    <article class="history-block">
        <h3>O Ser e os Deuses Anciões</h3>

        <p>
            Na mitologia apresentada na cronologia clássica da franquia,
            existia uma entidade primordial conhecida como <strong>O Ser
            (The One Being)</strong>. Seu poder ameaçava os próprios
            Deuses Anciões, entidades responsáveis por manter o equilíbrio
            da existência.
        </p>

        <p>
            Para impedir que essa entidade dominasse tudo, os Deuses
            Anciões a dividiram em partes. Dessa separação surgiram
            diferentes reinos, enquanto os fragmentos de sua essência
            ficaram associados aos Kamidogu, artefatos de grande poder.
        </p>

        <p>
            Essa origem ajuda a explicar por que a união dos reinos
            representa uma ameaça tão importante em determinadas partes
            da história. A separação entre eles não é apenas geográfica:
            está ligada à própria estrutura da realidade.
        </p>
    </article>

    <article class="history-block">
        <h3>O papel dos Deuses Anciões</h3>

        <p>
            Os Deuses Anciões observam e regulam os acontecimentos
            que envolvem os reinos. Sua responsabilidade está relacionada
            ao equilíbrio universal e às regras que impedem conquistas
            indiscriminadas entre dimensões.
        </p>

        <p>
            Entretanto, sua intervenção nem sempre acontece da maneira
            que os habitantes dos reinos esperam. Em diferentes momentos,
            os deuses permitem que conflitos avancem até que determinadas
            regras sejam violadas.
        </p>

        <p>
            Essa postura se torna especialmente importante quando
            Shao Kahn tenta conquistar o Plano Terreno sem respeitar
            as condições estabelecidas pelo Mortal Kombat.
        </p>
    </article>

    <article class="history-block">
        <h3>A queda de Shinnok</h3>

        <p>
            Shinnok era um dos Deuses Anciões, mas sua ambição o levou
            a desafiar a ordem estabelecida. Interessado em conquistar
            o Plano Terreno, ele entrou em conflito com Raiden,
            o Deus do Trovão e protetor daquele reino.
        </p>

        <p>
            Após sua derrota, Shinnok foi banido para o Submundo.
            Seu amuleto, um artefato de grande poder, foi escondido
            no Plano Terreno e passou a ser protegido para impedir
            seu retorno.
        </p>

        <p>
            Mesmo aprisionado, Shinnok continuou representando uma
            ameaça. Sua influência sobre feiticeiros e outras forças
            sombrias teria consequências muito depois de sua queda.
        </p>
    </article>

    <article class="history-block">
        <h3>O surgimento dos grandes reinos</h3>

        <p>
            Com o desenvolvimento das diferentes dimensões, surgiram
            civilizações com culturas, governos e poderes próprios.
            Entre elas estavam o Plano Terreno, Exoterra, Edenia
            e o Submundo.
        </p>

        <p>
            Outros territórios também possuem importância na cosmologia
            da franquia, como o Reino da Ordem e o Reino do Caos.
            Cada dimensão apresenta suas próprias características
            e conflitos.
        </p>
    </article>

</section>

<section class="quote">
    <p>
        O equilíbrio entre os reinos sempre foi frágil.
        Uma única conquista poderia mudar o destino de todos.
    </p>

    <span>REGISTROS DOS REINOS</span>
</section>

<section class="content-section">

    <div class="section-heading">
        <div class="section-label">A história dos impérios</div>
        <h2>Onaga e a ascensão de Shao Kahn</h2>
        <p>
            Antes de se tornar o grande conquistador conhecido pelos
            guerreiros do Plano Terreno, Exoterra já havia passado
            por um período de expansão e disputas pelo poder.
        </p>
    </div>

    <article class="history-block">
        <h3>O reinado do Rei Dragão</h3>

        <p>
            Onaga, conhecido como o Rei Dragão, foi um dos primeiros
            grandes governantes de Exoterra. Seu império buscava
            expandir seus domínios e submeter outros territórios.
        </p>

        <p>
            Seu exército era temido por sua capacidade de continuar
            lutando mesmo após a morte de seus soldados. Onaga também
            buscava alcançar uma forma de imortalidade que garantisse
            a continuidade de seu domínio.
        </p>
    </article>

    <article class="history-block">
        <h3>A traição de Shao Kahn</h3>

        <p>
            Shao Kahn, que ocupava uma posição de confiança no governo
            de Onaga, acabou se voltando contra o próprio imperador.
            Por meio de uma conspiração, conseguiu tomar o trono
            e assumir o controle de Exoterra.
        </p>

        <p>
            Sob seu comando, o reino continuou sua política de expansão.
            Entretanto, Shao Kahn não se contentava em governar apenas
            Exoterra: seu objetivo era ampliar o império por meio
            da conquista de outros reinos.
        </p>
    </article>

    <article class="history-block">
        <h3>A conquista de Edenia</h3>

        <p>
            Edenia era um reino conhecido por sua beleza, longevidade
            e desenvolvimento. Seu governante, Jerrod, foi derrotado
            durante a campanha de conquista de Shao Kahn.
        </p>

        <p>
            Após a queda de Edenia, Shao Kahn tomou Sindel como esposa
            e adotou Kitana como filha. O reino passou a integrar
            seu império, enquanto parte de sua população ficou
            submetida ao domínio de Exoterra.
        </p>

        <p>
            A conquista também deixou marcas profundas na história
            de personagens como Kitana, Jade e Sindel, cujas trajetórias
            estão diretamente ligadas à queda de Edenia.
        </p>
    </article>

</section>

<section class="timeline">

    <div class="timeline-heading">
        <div class="section-label">A trajetória dos reinos</div>
        <h2 class="section-title">Os grandes acontecimentos</h2>
    </div>

    <article class="timeline-item">
        <div class="timeline-image">
            <img
                src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/307780/header.jpg"
                alt="Arte oficial de Mortal Kombat X"
                loading="lazy"
                decoding="async">
        </div>

        <div class="timeline-text">
            <div class="number">01 — O TORNEIO</div>

            <h3>O nascimento do Mortal Kombat</h3>

            <p>
                Para regulamentar os conflitos entre os reinos,
                os Deuses Anciões estabeleceram o torneio Mortal Kombat.
                Por meio dele, um reino poderia desafiar outro
                utilizando seus melhores guerreiros.
            </p>

            <p>
                As regras tradicionais estabeleciam que um reino
                precisava vencer dez torneios consecutivos para
                conquistar o direito de invadir o adversário.
                Essa condição deu ao torneio uma importância
                decisiva para a sobrevivência dos mundos.
            </p>

            <span class="era-label">Era dos torneios</span>
        </div>
    </article>

    <article class="timeline-item">
        <div class="timeline-image">
            <img
                src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/976310/header.jpg"
                alt="Arte oficial de Mortal Kombat 11"
                loading="lazy"
                decoding="async">
        </div>

        <div class="timeline-text">
            <div class="number">02 — A QUEDA DE EDENIA</div>

            <h3>A expansão de Shao Kahn</h3>

            <p>
                Após conquistar Edenia, Shao Kahn passou a representar
                uma ameaça ainda maior aos outros reinos. Sua ambição
                não se limitava a manter territórios conquistados:
                ele pretendia ampliar seu império continuamente.
            </p>

            <p>
                Com a ajuda de Shang Tsung e de seus exércitos,
                o imperador passou a concentrar seus esforços
                na conquista do Plano Terreno.
            </p>

            <span class="era-label">Expansão de Exoterra</span>
        </div>
    </article>

    <article class="timeline-item">
        <div class="timeline-image">
            <img
                src="https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1971870/header.jpg"
                alt="Arte oficial de Mortal Kombat 1"
                loading="lazy"
                decoding="async">
        </div>

        <div class="timeline-text">
            <div class="number">03 — A NOVA ERA</div>

            <h3>O renascimento da realidade</h3>

            <p>
                Depois dos acontecimentos envolvendo Kronika
                e o controle do tempo, Liu Kang passou a ocupar
                uma posição central na organização da realidade.
                Seu poder como Deus do Fogo permitiu estabelecer
                uma nova linha do tempo.
            </p>

            <p>
                Em Mortal Kombat 1, personagens conhecidos surgem
                com novas origens, relações e destinos.
                Entretanto, a promessa de uma era de paz
                não elimina os conflitos que continuam surgindo.
            </p>

            <span class="era-label">Nova Era</span>
        </div>
    </article>

</section>

<section class="content-section">

    <div class="section-heading">
        <div class="section-label">A guerra pelo poder</div>
        <h2>Os grandes conflitos da cronologia clássica</h2>
        <p>
            A história original de Mortal Kombat apresenta uma sequência
            de guerras e alianças que transformaram completamente
            o equilíbrio entre os reinos.
        </p>
    </div>

    <article class="history-block">
        <h3>O Grande Kung Lao e a ameaça de Shang Tsung</h3>

        <p>
            Antes dos acontecimentos do primeiro jogo, o Plano Terreno
            já havia enfrentado os guerreiros de Exoterra em torneios.
            O Grande Kung Lao foi um dos campeões mais importantes
            dessa época.
        </p>

        <p>
            Sua vitória foi interrompida quando Goro, o guerreiro
            de quatro braços de Exoterra, o derrotou. A partir daí,
            Goro permaneceu como campeão durante uma longa sequência
            de torneios, aproximando Exoterra de seu objetivo
            de conquistar o Plano Terreno.
        </p>
    </article>

    <article class="history-block">
        <h3>O torneio de Mortal Kombat</h3>

        <p>
            No primeiro Mortal Kombat, Liu Kang, monge shaolin,
            participou do torneio para defender seu reino.
            Com a ajuda de outros guerreiros, enfrentou os campeões
            de Shang Tsung e conseguiu derrotar Goro.
        </p>

        <p>
            Na batalha final, Liu Kang também derrotou Shang Tsung,
            impedindo que Exoterra alcançasse a vitória decisiva.
            Esse resultado marcou o início de uma nova fase
            na resistência do Plano Terreno.
        </p>
    </article>

    <article class="history-block">
        <h3>A invasão de Exoterra</h3>

        <p>
            Após a derrota no torneio, Shao Kahn encontrou outras
            maneiras de ameaçar o Plano Terreno. A situação se agravou
            quando ele utilizou a ligação entre Sindel e o reino
            dos vivos para iniciar sua tentativa de invasão.
        </p>

        <p>
            Os defensores do Plano Terreno precisaram enfrentar
            os exércitos de Exoterra e impedir a fusão dos dois reinos.
            Liu Kang e seus aliados tiveram papel fundamental
            nessa resistência.
        </p>
    </article>

    <article class="history-block">
        <h3>A queda de Shinnok e a guerra contra o Submundo</h3>

        <p>
            Shinnok voltou a ameaçar os reinos com o auxílio
            de Quan Chi. Seu objetivo era recuperar o poder perdido
            e conquistar dimensões que estavam fora de seu controle.
        </p>

        <p>
            Liu Kang e outros defensores do Plano Terreno enfrentaram
            essa ameaça. A derrota de Shinnok impediu que seus planos
            fossem concluídos naquele momento, mas o conflito
            revelou que o Submundo continuava sendo uma força
            perigosa para todos os reinos.
        </p>
    </article>

    <article class="history-block">
        <h3>A Aliança Mortal</h3>

        <p>
            Quan Chi e Shang Tsung perceberam que poderiam alcançar
            seus objetivos trabalhando juntos. A união dos dois
            feiticeiros ficou conhecida como Aliança Mortal.
        </p>

        <p>
            Seus planos envolveram a utilização de almas e a tentativa
            de reconstruir um exército extremamente poderoso.
            Liu Kang foi uma das principais vítimas da conspiração,
            e os guerreiros do Plano Terreno enfrentaram uma ameaça
            que parecia estar além de suas capacidades.
        </p>

        <p>
            A aliança demonstrou que até mesmo inimigos tradicionais
            poderiam se unir quando existia um objetivo maior:
            conquistar os reinos e acumular poder.
        </p>
    </article>

    <article class="history-block">
        <h3>O retorno de Onaga e a Decepção</h3>

        <p>
            A derrota de Onaga não havia encerrado completamente
            sua influência sobre Exoterra. O Rei Dragão retornou
            e passou a representar uma ameaça aos diferentes reinos.
        </p>

        <p>
            Em Mortal Kombat: Deception, Shujinko tem papel central
            nos acontecimentos que envolvem o retorno de Onaga.
            Manipulado durante parte de sua jornada, ele acaba
            contribuindo para a recuperação do poder do antigo imperador.
        </p>

        <p>
            A ameaça exigiu a união de guerreiros que anteriormente
            estavam em lados opostos. O conflito mostrou que
            a disputa pelo domínio dos reinos ainda estava longe
            de terminar.
        </p>
    </article>

    <article class="history-block">
        <h3>O Armageddon</h3>

        <p>
            Com o passar das eras, a quantidade de guerreiros
            poderosos e conflitos acumulados passou a ameaçar
            a existência dos próprios reinos.
        </p>

        <p>
            A profecia do Armageddon envolvia o poder de Blaze
            e uma batalha que decidiria o destino de todos.
            Taven e Daegon, filhos de Argus e Delia, foram envolvidos
            em uma missão relacionada a essa profecia.
        </p>

        <p>
            O conflito culminou em uma disputa gigantesca.
            A vitória de Shao Kahn sobre Blaze desencadeou
            uma catástrofe que levou Raiden a enviar uma mensagem
            ao seu próprio passado, tentando impedir aquele futuro.
        </p>
    </article>

</section>

<section class="quote">
    <p>
        Uma vitória pode salvar um reino.
        Uma derrota pode condenar uma realidade inteira.
    </p>

    <span>O DESTINO DOS REINOS</span>
</section>

<section class="content-section">

    <div class="section-heading">
        <div class="section-label">A linha do tempo reiniciada</div>
        <h2>MK9, MKX e MK11</h2>
        <p>
            A mensagem enviada por Raiden deu origem a uma nova
            sequência de acontecimentos. A partir dela, a franquia
            apresentou uma cronologia revisada.
        </p>
    </div>

    <article class="history-block">
        <h3>Mortal Kombat (2011) — O recomeço</h3>

        <p>
            A mensagem de Raiden chega ao seu eu do passado durante
            os acontecimentos de Armageddon. Com lembranças
            fragmentadas do futuro, o Deus do Trovão tenta alterar
            os acontecimentos para impedir a destruição dos reinos.
        </p>

        <p>
            Os eventos dos primeiros torneios passam a ocorrer
            de maneira diferente. Embora algumas vitórias sejam
            alcançadas, as mudanças provocadas por Raiden também
            geram consequências inesperadas.
        </p>

        <p>
            A tentativa de impedir a conquista do Plano Terreno
            acaba envolvendo a morte de importantes guerreiros
            e a transformação de antigos aliados em servos
            do Submundo.
        </p>

        <p>
            No fim, a ameaça de Shinnok e Quan Chi permanece,
            preparando o caminho para os acontecimentos seguintes.
        </p>
    </article>

    <article class="history-block">
        <h3>Mortal Kombat X — A ameaça de Shinnok</h3>

        <p>
            A história avança para um período posterior à invasão
            de Shao Kahn. O Plano Terreno ainda enfrenta as consequências
            da guerra, enquanto novos guerreiros assumem posições
            importantes na defesa do reino.
        </p>

        <p>
            Cassie Cage, Jacqui Briggs, Takeda Takahashi e Kung Jin
            representam uma nova geração de defensores. Ao mesmo tempo,
            antigos conflitos continuam influenciando as relações
            entre personagens e reinos.
        </p>

        <p>
            Shinnok retorna com o objetivo de utilizar o poder
            do amuleto para corromper o Plano Terreno. Sua ameaça
            exige a união de antigos e novos guerreiros.
        </p>

        <p>
            Após a derrota de Shinnok, o equilíbrio não é completamente
            restaurado. A corrupção e os conflitos políticos
            continuam afetando o futuro dos reinos.
        </p>
    </article>

    <article class="history-block">
        <h3>Mortal Kombat 11 — O controle do tempo</h3>

        <p>
            A derrota de Shinnok provoca a intervenção de Kronika,
            uma entidade conhecida como Guardiã do Tempo.
            Insatisfeita com o equilíbrio estabelecido, ela deseja
            reorganizar a história e construir uma realidade
            sob seu próprio controle.
        </p>

        <p>
            Para alcançar seu objetivo, Kronika reúne diferentes
            versões de personagens de épocas distintas.
            A presença dessas versões cria encontros inesperados
            e conflitos entre guerreiros que possuem histórias
            diferentes.
        </p>

        <p>
            Raiden, Liu Kang e seus aliados precisam enfrentar
            a manipulação temporal e impedir que Kronika
            reescreva a existência.
        </p>

        <p>
            Os acontecimentos de Mortal Kombat 11: Aftermath
            ampliam esse conflito e apresentam consequências
            adicionais para o controle da Ampulheta.
            O resultado abre caminho para uma nova realidade.
        </p>
    </article>

</section>

<section class="content-section">

    <div class="section-heading">
        <div class="section-label">Uma realidade diferente</div>
        <h2>A Nova Era — Mortal Kombat 1</h2>
        <p>
            A cronologia apresentada em Mortal Kombat 1 não é apenas
            uma continuação dos acontecimentos anteriores.
            Ela representa uma realidade reconstruída.
        </p>
    </div>

    <article class="history-block">
        <h3>Liu Kang, o Deus do Fogo</h3>

        <p>
            Depois de conquistar o controle da Ampulheta, Liu Kang
            estabelece uma nova linha do tempo. Como Deus do Fogo,
            ele busca criar uma realidade em que os reinos possam
            conviver com menos conflitos.
        </p>

        <p>
            Entretanto, reconstruir a realidade não significa
            apagar completamente as ambições, rivalidades
            e escolhas individuais. Personagens conhecidos
            passam a ter origens diferentes, e antigos inimigos
            podem assumir novos papéis.
        </p>
    </article>

    <article class="history-block">
        <h3>Novas origens e antigas rivalidades</h3>

        <p>
            Na Nova Era, Scorpion e Sub-Zero possuem uma relação
            diferente da apresentada em outras cronologias.
            Liu Kang também reorganiza as trajetórias de diversos
            personagens, criando novas oportunidades e conflitos.
        </p>

        <p>
            Kitana e Mileena continuam ligadas à política de Edenia,
            enquanto personagens como Raiden, Kung Lao e Johnny Cage
            apresentam novas posições dentro da realidade.
        </p>

        <p>
            A mudança de passado não elimina a essência de todos
            os personagens: muitas rivalidades e características
            continuam presentes, mas assumem novos significados.
        </p>
    </article>

    <article class="history-block">
        <h3>A ameaça de outras linhas do tempo</h3>

        <p>
            A Nova Era também precisa lidar com a existência
            de outras realidades. A expansão Khaos Reigns
            aprofunda esse conceito ao apresentar uma ameaça
            relacionada a uma linha do tempo alternativa.
        </p>

        <p>
            Havik, em uma versão ligada ao caos, busca impor
            sua própria visão de realidade. Liu Kang precisa
            reunir aliados e enfrentar uma ameaça que ultrapassa
            os limites de seu próprio universo.
        </p>
    </article>

</section>

<section class="realms">

    <div class="realms-heading">
        <div class="section-label">A estrutura do universo</div>
        <h2 class="section-title">Os reinos conhecidos</h2>
    </div>

    @foreach ($reinos as $reino)
        <div id="reino-{{ $reino->id }}" class="realm">
            <div>
                <h3>{{ $reino->nome }}@if ($reino->nome_original && $reino->nome_original !== $reino->nome) ({{ $reino->nome_original }})@endif</h3>

                <p>{{ $reino->descricao }}</p>
            </div>

            <div class="realm-number">
                {{ sprintf('%02d', $reino->numero) }}
            </div>
        </div>
    @endforeach

</section>

<section class="characters-section">

    <div class="characters-inner">

        <div class="section-heading">
            <div class="section-label">Figuras fundamentais</div>
            <h2>Personagens que moldaram a história</h2>
            <p>
                Ao longo das diferentes cronologias, alguns indivíduos
                tiveram influência direta sobre o destino dos reinos.
            </p>
        </div>

        <div class="character-list">

            <article class="character-item">
                <h3>Liu Kang</h3>
                <p>
                    Um dos maiores defensores do Plano Terreno.
                    Sua trajetória vai de campeão mortal a Deus do Fogo
                    e criador da Nova Era.
                </p>
            </article>

            <article class="character-item">
                <h3>Raiden</h3>
                <p>
                    Deus do Trovão e protetor do Plano Terreno.
                    Suas decisões influenciaram diretamente
                    diferentes linhas do tempo.
                </p>
            </article>

            <article class="character-item">
                <h3>Shao Kahn</h3>
                <p>
                    Imperador de Exoterra e um dos maiores
                    conquistadores da história da franquia.
                </p>
            </article>

            <article class="character-item">
                <h3>Shang Tsung</h3>
                <p>
                    Feiticeiro responsável por manipulações,
                    conspirações e alianças que ameaçaram
                    o equilíbrio dos reinos.
                </p>
            </article>

            <article class="character-item">
                <h3>Quan Chi</h3>
                <p>
                    Feiticeiro do Submundo, envolvido em conspirações
                    e na formação de alianças que mudaram
                    o destino de diversos guerreiros.
                </p>
            </article>

            <article class="character-item">
                <h3>Shinnok</h3>
                <p>
                    Deus Ancião caído que buscou recuperar
                    seu poder e conquistar os reinos.
                </p>
            </article>

            <article class="character-item">
                <h3>Onaga</h3>
                <p>
                    O Rei Dragão, antigo governante de Exoterra
                    que retornou para ameaçar os reinos.
                </p>
            </article>

            <article class="character-item">
                <h3>Kronika</h3>
                <p>
                    Guardiã do Tempo que tentou reorganizar
                    a existência por meio do controle
                    da Ampulheta.
                </p>
            </article>

            <article class="character-item">
                <h3>Kitana</h3>
                <p>
                    Princesa de Edenia e figura central
                    nas disputas políticas e militares
                    envolvendo seu reino.
                </p>
            </article>

        </div>

    </div>

</section>

<section class="sources">

    <h2>Fontes e referências</h2>

    <p>
        Esta página reúne acontecimentos de diferentes jogos
        e cronologias da franquia. Alguns detalhes variam
        conforme a continuidade apresentada.
    </p>

    <p>
        <a href="https://www.gamespot.com/articles/mortal-kombat-11-heres-the-story-of-the-entire-series-so-far/1100-6466381/"
           target="_blank" rel="noopener noreferrer">
            GameSpot — História da franquia até Mortal Kombat 11
        </a>
    </p>

    <p>
        <a href="https://www.gamespot.com/articles/the-story-so-far-mortal-kombat-x/1100-6426573/"
           target="_blank" rel="noopener noreferrer">
            GameSpot — A história de Mortal Kombat X
        </a>
    </p>

    <p>
        <a href="https://warnerbrosgames.com/index.php/article/mk1"
           target="_blank" rel="noopener noreferrer">
            Warner Bros. Games — Apresentação oficial de Mortal Kombat 1
        </a>
    </p>

    <p>
        <a href="https://store.steampowered.com/app/307780/"
           target="_blank" rel="noopener noreferrer">
            Steam — Mortal Kombat X
        </a>
        |
        <a href="https://store.steampowered.com/app/976310/"
           target="_blank" rel="noopener noreferrer">
            Steam — Mortal Kombat 11
        </a>
        |
        <a href="https://store.steampowered.com/app/1971870/"
           target="_blank" rel="noopener noreferrer">
            Steam — Mortal Kombat 1
        </a>
    </p>

</section>

<footer>
    Mortal Kombat Wiki — História e universo da franquia.
</footer>

</body>
</html>
