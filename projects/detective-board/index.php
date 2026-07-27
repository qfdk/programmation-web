<?php
/**
 * Tableau d'enquête interactif — "La confiance numérique VS humaine"
 * Les données du tableau (cartes + solution suggérée) sont préparées côté PHP
 * puis transmises au script client sous forme de JSON.
 */

$nodes = [
    // --- Dossier central --------------------------------------------------
    ['id' => 'confiance', 'type' => 'hub', 'x' => 660, 'y' => 200, 'w' => 260, 'rotate' => -1,
        'title' => 'La confiance numérique VS humaine',
        'subtitle' => 'Dossier central',
        'detail' => "Comment la confiance se construit-elle différemment face à un être humain et face à un système automatisé ? Toutes les pistes de l'enquête convergent vers cette question.",
        'source' => 'Note de synthèse — enquête en cours'],
    ['id' => 'confiance_photo', 'type' => 'photo', 'x' => 945, 'y' => 195, 'w' => 90, 'rotate' => 3,
        'title' => 'Témoin anonyme',
        'detail' => "Un utilisateur ordinaire, confronté chaque jour à des dizaines de micro-décisions de confiance : cliquer, accepter, faire confiance à une note, à un avis, à une recommandation.",
        'source' => 'Portrait — témoin protégé'],

    // --- Cluster A : Croire / Savoir / Kahneman ---------------------------
    ['id' => 'croire_savoir', 'type' => 'newspaper', 'x' => 60, 'y' => 40, 'w' => 230, 'rotate' => -3,
        'title' => 'CROIRE vs SAVOIR',
        'subtitle' => 'Le Monde de la Philosophie',
        'detail' => "Croire, c'est tenir quelque chose pour vrai sans preuve suffisante ; savoir suppose une croyance vraie et justifiée. Dans le numérique, on « croit » souvent une interface avant de « savoir » si elle est fiable.",
        'source' => 'Le Monde de la Philosophie — dossier « Croire vs Savoir »'],
    ['id' => 'buste_croyance', 'type' => 'photo', 'x' => 70, 'y' => 235, 'w' => 100, 'rotate' => 2,
        'title' => 'Allégorie de la croyance',
        'detail' => "Buste classique retrouvé punaisé sur le tableau, sans légende — symbole muet de la croyance face au doute.",
        'source' => 'Pièce à conviction non identifiée'],
    ['id' => 'systeme12', 'type' => 'book', 'x' => 340, 'y' => 40, 'w' => 220, 'rotate' => 2,
        'title' => 'Système 1 / Système 2',
        'subtitle' => 'Daniel Kahneman — les deux vitesses de la pensée',
        'detail' => "Le Système 1 pense vite, par intuition et automatisme ; le Système 2 pense lentement, par effort et analyse. Les interfaces numériques sont conçues pour parler d'abord au Système 1.",
        'source' => 'D. Kahneman, Thinking, Fast and Slow (2011)'],
    ['id' => 'kahneman', 'type' => 'photo', 'x' => 350, 'y' => 235, 'w' => 100, 'rotate' => -2,
        'title' => 'D. Kahneman',
        'detail' => "Psychologue et économiste, prix « Nobel » d'économie 2002, pionnier de l'étude des biais cognitifs et de la prise de décision.",
        'source' => 'Fiche biographique'],
    ['id' => 'tversky', 'type' => 'photo', 'x' => 480, 'y' => 235, 'w' => 100, 'rotate' => 2,
        'title' => 'A. Tversky',
        'detail' => "Complice de recherche de Kahneman ; ensemble ils ont posé les bases de l'économie comportementale et de la théorie des biais de jugement.",
        'source' => 'Fiche biographique'],
    ['id' => 'biais_confirmation', 'type' => 'note', 'x' => 440, 'y' => 310, 'w' => 160, 'rotate' => -5,
        'title' => 'Biais de confirmation',
        'detail' => "Tendance à privilégier les informations qui confirment ce que l'on croit déjà — un algorithme de recommandation peut l'amplifier sans le vouloir.",
        'source' => 'Note manuscrite'],

    // --- Cluster B : Algorithmes / Filter Bubble ---------------------------
    ['id' => 'algorithmes', 'type' => 'newspaper', 'x' => 1040, 'y' => 40, 'w' => 220, 'rotate' => 2,
        'title' => 'Algorithmes',
        'subtitle' => 'The Word of Algo',
        'detail' => "Un algorithme sélectionne et hiérarchise ce qu'on voit. Cette sélection invisible façonne la confiance qu'on accorde à ce qui « remonte » en premier.",
        'source' => 'The Word of Algo — coupure de presse'],
    ['id' => 'filter_bubble', 'type' => 'book', 'x' => 1240, 'y' => 90, 'w' => 200, 'rotate' => -2,
        'title' => 'Filter Bubble',
        'subtitle' => 'Eli Pariser',
        'detail' => "En personnalisant nos résultats, les plateformes nous enferment dans une bulle d'informations qui nous ressemblent — au risque de confondre familiarité et vérité.",
        'source' => 'E. Pariser, The Filter Bubble (2011)'],
    ['id' => 'algo_photo', 'type' => 'photo', 'x' => 1040, 'y' => 235, 'w' => 100, 'rotate' => 1,
        'title' => 'Ingénieur anonyme',
        'detail' => "Un des innombrables développeurs qui règlent, sans grand débat public, les paramètres qui décident ce que des millions de gens verront en premier.",
        'source' => 'Portrait — source protégée'],

    // --- Cluster C : Choisir / Phénoménologie ------------------------------
    ['id' => 'choisir', 'type' => 'newspaper', 'x' => 1340, 'y' => 40, 'w' => 220, 'rotate' => 1,
        'title' => 'Choisir',
        'subtitle' => 'Le Monde de la Philosophie',
        'detail' => "Choisir suppose la liberté d'options réellement visibles. Quand une interface pré-sélectionne une option ou en cache une autre, choisit-on encore vraiment ?",
        'source' => 'Le Monde de la Philosophie — dossier « Choisir »'],
    ['id' => 'notes_choix', 'type' => 'note', 'x' => 1230, 'y' => 245, 'w' => 150, 'rotate' => -6,
        'title' => 'Notes de choix',
        'detail' => "« Architecture de choix » : la façon dont les options sont présentées influence la décision, même sans rien interdire.",
        'source' => 'Note manuscrite'],
    ['id' => 'choisir_photo', 'type' => 'photo', 'x' => 1265, 'y' => 335, 'w' => 100, 'rotate' => 2,
        'title' => 'Allégorie du choix',
        'detail' => "Buste anonyme associé au dossier « Choisir » — la liberté représentée sans visage précis.",
        'source' => 'Pièce à conviction non identifiée'],
    ['id' => 'phenomenologie', 'type' => 'book', 'x' => 1410, 'y' => 335, 'w' => 190, 'rotate' => 1,
        'title' => 'Phénoménologie de la perception',
        'subtitle' => 'Maurice Merleau-Ponty',
        'detail' => "Nous percevons le monde à travers un corps situé, jamais de façon neutre. Une interface aussi se perçoit avant de s'analyser — d'où l'importance du premier regard.",
        'source' => 'M. Merleau-Ponty, Phénoménologie de la perception (1945)'],

    // --- Cluster D : Recherche utilisateur / Notation -----------------------
    ['id' => 'recherche_utilisateur', 'type' => 'note-big', 'x' => 60, 'y' => 440, 'w' => 230, 'rotate' => -2,
        'title' => "Recherche d'utilisateur",
        'detail' => "Observer, interroger et tester avec de vrais utilisateurs avant de concevoir — pour fonder la confiance sur des besoins réels plutôt que sur des suppositions.",
        'source' => "Carnet d'enquête UX"],
    ['id' => 'notation_maps', 'type' => 'newspaper', 'x' => 60, 'y' => 565, 'w' => 230, 'rotate' => 2,
        'title' => 'Système de notation — Google Maps',
        'detail' => "Des étoiles et des avis agrégés remplacent le bouche-à-oreille traditionnel. On fait confiance à une moyenne calculée par des inconnus plutôt qu'à un proche.",
        'source' => 'Étude de cas — capture d\'écran annotée'],
    ['id' => 'ux_photo', 'type' => 'photo', 'x' => 95, 'y' => 695, 'w' => 100, 'rotate' => -1,
        'title' => "Salle d'observation",
        'detail' => "Lieu où les chercheurs UX observent, souvent derrière une vitre, comment un utilisateur interagit vraiment avec un service — loin de ce qu'il dit qu'il ferait.",
        'source' => 'Photographie de terrain'],

    // --- Cluster E : Dark patterns / Captologie / Design --------------------
    ['id' => 'commercial_word', 'type' => 'newspaper', 'x' => 615, 'y' => 440, 'w' => 230, 'rotate' => -2,
        'title' => 'Dark patterns or captologie',
        'subtitle' => 'Commercialisation',
        'detail' => "Des interfaces conçues pour orienter — voire piéger — la décision de l'utilisateur au bénéfice de l'entreprise plutôt que du bon sens de la personne.",
        'source' => 'Coupure de presse — enquête commerciale'],
    ['id' => 'dark_patterns_book', 'type' => 'book', 'x' => 605, 'y' => 565, 'w' => 190, 'rotate' => 2,
        'title' => 'Dark Patterns, Deceptive Design',
        'detail' => "Catalogue des ruses d'interface : faux comptes à rebours, cases précochées, boutons d'annulation cachés — autant de coups portés à la confiance.",
        'source' => 'Référence — Deceptive Design'],
    ['id' => 'darkpatterns_photo', 'type' => 'photo', 'x' => 625, 'y' => 685, 'w' => 100, 'rotate' => -2,
        'title' => 'B. J. Fogg',
        'detail' => "Chercheur à l'origine de la « captologie », l'étude des ordinateurs conçus comme technologies persuasives capables de changer nos attitudes et comportements.",
        'source' => 'Fiche biographique'],
    ['id' => 'design_confiance', 'type' => 'newspaper', 'x' => 890, 'y' => 440, 'w' => 230, 'rotate' => 2,
        'title' => "Design d'interface = sentiment de confiance",
        'detail' => "Un design soigné, cohérent et prévisible inspire confiance indépendamment de la fiabilité réelle du service — la forme précède le fond dans le jugement de l'utilisateur.",
        'source' => 'Coupure de presse — dossier design'],
    ['id' => 'design_everyday', 'type' => 'book', 'x' => 870, 'y' => 565, 'w' => 190, 'rotate' => -2,
        'title' => 'The Design of Everyday Things',
        'subtitle' => 'Don Norman',
        'detail' => "Un bon design rend les possibilités d'action visibles et compréhensibles. Quand un objet — ou une interface — « explique » son usage, on lui fait naturellement confiance.",
        'source' => 'D. Norman, The Design of Everyday Things (1988)'],
    ['id' => 'captologie_note', 'type' => 'note', 'x' => 870, 'y' => 690, 'w' => 150, 'rotate' => 3,
        'title' => 'Captologie',
        'detail' => "Contraction de « computers as persuasive technologies » : l'étude de la façon dont les systèmes numériques sont conçus pour influencer nos décisions.",
        'source' => 'Note manuscrite'],
    ['id' => 'norman_photo', 'type' => 'photo', 'x' => 1010, 'y' => 690, 'w' => 100, 'rotate' => 2,
        'title' => 'D. Norman',
        'detail' => "Ingénieur cognitif, professeur émérite, popularisateur du design centré sur l'humain.",
        'source' => 'Fiche biographique'],
];

$solution = [
    ['confiance', 'croire_savoir'],
    ['confiance', 'systeme12'],
    ['systeme12', 'biais_confirmation'],
    ['kahneman', 'tversky'],
    ['confiance', 'algorithmes'],
    ['algorithmes', 'filter_bubble'],
    ['confiance', 'choisir'],
    ['choisir', 'phenomenologie'],
    ['confiance', 'recherche_utilisateur'],
    ['recherche_utilisateur', 'notation_maps'],
    ['confiance', 'commercial_word'],
    ['commercial_word', 'dark_patterns_book'],
    ['dark_patterns_book', 'darkpatterns_photo'],
    ['confiance', 'design_confiance'],
    ['design_confiance', 'design_everyday'],
    ['design_everyday', 'captologie_note'],
];

$boardWidth = 1650;
$boardHeight = 950;
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enquête — La confiance numérique VS humaine</title>
    <style>
        :root {
            --cork: #b08e5c;
            --cork-dark: #8a6a3f;
            --wood: #3a2a1d;
            --paper: #f2e9d8;
            --ink: #2b2116;
            --pin-red: #b3261e;
            --string-red: #c0392b;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            background: radial-gradient(ellipse at 50% 0%, #4a3626 0%, #241a12 70%);
            color: var(--paper);
            font-family: "Georgia", "Times New Roman", serif;
        }

        header.case-title {
            text-align: center;
            padding: 22px 16px 8px;
        }

        header.case-title h1 {
            margin: 0;
            font-size: 1.6rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #f0d9a8;
            text-shadow: 0 2px 6px rgba(0,0,0,.6);
        }

        header.case-title p {
            margin: 6px 0 0;
            font-size: 0.85rem;
            color: #cbb896;
            font-style: italic;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 10px 0 18px;
            flex-wrap: wrap;
        }

        .toolbar button {
            font-family: inherit;
            font-size: 0.8rem;
            background: #2c2118;
            color: #f0d9a8;
            border: 1px solid #6b512f;
            border-radius: 4px;
            padding: 8px 14px;
            cursor: pointer;
            letter-spacing: 0.03em;
        }

        .toolbar button:hover { background: #40301f; }
        .toolbar .counter {
            font-size: 0.8rem;
            color: #cbb896;
            align-self: center;
        }

        .bulb-wrap {
            position: relative;
            height: 60px;
            display: flex;
            justify-content: center;
        }

        .bulb-glow {
            position: absolute;
            top: -10px;
            width: 420px;
            height: 260px;
            background: radial-gradient(ellipse at 50% 0%, rgba(255,224,150,0.35), rgba(255,224,150,0) 70%);
            pointer-events: none;
        }

        .bulb {
            width: 16px;
            height: 22px;
            border-radius: 50% 50% 45% 45%;
            background: radial-gradient(circle at 40% 30%, #fff6d8, #ffdc73 60%, #caa23a);
            box-shadow: 0 0 18px 6px rgba(255, 214, 120, 0.55);
            margin-top: 18px;
        }

        .board-outer {
            display: flex;
            justify-content: center;
            padding: 0 12px 30px;
            overflow-x: auto;
        }

        .board-frame {
            border: 14px solid var(--wood);
            border-radius: 6px;
            box-shadow: 0 20px 50px rgba(0,0,0,.55), inset 0 0 30px rgba(0,0,0,.4);
        }

        .board {
            position: relative;
            width: <?php echo $boardWidth; ?>px;
            height: <?php echo $boardHeight; ?>px;
            background-color: var(--cork);
            background-image:
                radial-gradient(circle, rgba(0,0,0,.10) 1px, transparent 1.4px),
                radial-gradient(circle, rgba(255,255,255,.06) 1px, transparent 1.4px);
            background-size: 7px 7px, 11px 11px;
            background-position: 0 0, 3px 4px;
            transform-origin: top left;
            overflow: hidden;
        }

        .strings-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .card {
            position: absolute;
            cursor: pointer;
            user-select: none;
            transition: transform .15s ease, box-shadow .15s ease;
            filter: drop-shadow(3px 6px 6px rgba(0,0,0,.45));
        }

        .card:hover { transform: scale(1.035) rotate(0deg) !important; z-index: 20; }

        .card-body {
            padding: 10px 12px;
            border-radius: 2px;
            font-size: 0.78rem;
            line-height: 1.25;
        }

        .card.newspaper .card-body {
            background: #efe6d0;
            color: #2b2116;
            border: 1px solid #cdbd94;
            font-family: "Georgia", serif;
        }
        .card.newspaper .kicker {
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #7a6a45;
            border-bottom: 1px solid #cdbd94;
            padding-bottom: 4px;
            margin-bottom: 4px;
        }
        .card.newspaper .headline {
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

        .card.book .card-body {
            background: linear-gradient(160deg, #6b3f2a, #4a2a1c);
            color: #f2e6c9;
            border: 1px solid #2c1810;
            box-shadow: inset 0 0 0 2px rgba(255,255,255,.06);
        }
        .card.book .headline { font-weight: 700; font-size: 0.95rem; }
        .card.book .kicker { font-size: 0.68rem; opacity: .85; margin-top: 4px; font-style: italic; }

        .card.note .card-body, .card.note-big .card-body {
            background: #fff4a3;
            color: #3a3210;
            font-family: "Comic Sans MS", "Segoe Print", cursive, sans-serif;
            box-shadow: 0 1px 0 rgba(0,0,0,.15);
        }
        .card.note-big .card-body { background: #f7f0dd; font-family: Georgia, serif; }
        .card.note .headline, .card.note-big .headline { font-weight: 700; }

        .card.hub .card-body {
            background: #fff9ea;
            color: #2b2116;
            border: 2px solid var(--pin-red);
            box-shadow: 0 0 0 3px rgba(179,38,30,.15);
        }
        .card.hub .headline { font-size: 1.05rem; font-weight: 700; }
        .card.hub .kicker { color: var(--pin-red); font-size: 0.65rem; text-transform: uppercase; letter-spacing: .08em; margin-top: 4px; }

        .card.photo .card-body {
            background: #e9dcc0;
            padding: 6px;
            text-align: center;
            border: 1px solid #b9a877;
        }
        .card.photo .avatar {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #d8c8a0, #8a7550 75%);
            filter: sepia(.5) contrast(1.05);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 700;
            color: #3a2e18;
            border: 2px solid #fff8e6;
        }
        .card.photo .caption {
            font-size: 0.68rem;
            margin-top: 4px;
            color: #4a3c22;
        }

        .pin {
            position: absolute;
            top: -7px;
            right: -7px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 30%, #ff6b5e, var(--pin-red) 70%);
            border: 2px solid #7a1510;
            box-shadow: 0 2px 3px rgba(0,0,0,.5);
            cursor: crosshair;
            z-index: 5;
        }
        .pin:hover { transform: scale(1.25); }
        .pin.active { box-shadow: 0 0 0 4px rgba(255,255,255,.6), 0 2px 3px rgba(0,0,0,.5); }

        .helper-note {
            position: absolute;
            background: #fff4a3;
            padding: 10px 12px;
            font-size: 0.72rem;
            line-height: 1.4;
            color: #3a3210;
            box-shadow: 3px 5px 8px rgba(0,0,0,.4);
            font-family: "Comic Sans MS", "Segoe Print", cursive, sans-serif;
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(10, 6, 3, .72);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 20px;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: #f2e9d8;
            color: #2b2116;
            max-width: 420px;
            width: 100%;
            border-radius: 3px;
            padding: 22px 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,.6);
            position: relative;
            font-family: Georgia, serif;
        }
        .modal .modal-kicker {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #8a6a3f;
        }
        .modal h2 { margin: 4px 0 10px; font-size: 1.15rem; }
        .modal p.detail { line-height: 1.5; font-size: 0.92rem; }
        .modal p.source {
            margin-top: 14px;
            font-size: 0.78rem;
            font-style: italic;
            color: #6b5a3c;
            border-top: 1px dashed #c9b98d;
            padding-top: 8px;
        }
        .modal button.close {
            position: absolute;
            top: 10px;
            right: 12px;
            background: none;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            color: #6b5a3c;
        }

        footer {
            text-align: center;
            padding: 6px 0 26px;
            font-size: 0.7rem;
            color: #8a7860;
        }
    </style>
</head>

<body>

    <header class="case-title">
        <h1>Dossier — La confiance numérique VS humaine</h1>
        <p>Cliquez sur une carte pour ouvrir le dossier. Tirez un fil depuis une punaise vers une autre pour relier deux indices.</p>
    </header>

    <div class="bulb-wrap">
        <div class="bulb-glow"></div>
        <div class="bulb"></div>
    </div>

    <div class="toolbar">
        <button id="btn-reset">Retirer mes fils</button>
        <button id="btn-solution">Afficher la piste suggérée</button>
        <span class="counter" id="counter">0 fil(s) tissé(s)</span>
    </div>

    <div class="board-outer">
        <div class="board-frame">
            <div class="board" id="board">
                <svg class="strings-layer" id="strings-layer"></svg>
                <div class="helper-note" style="left:1340px; top:610px; width:170px; transform: rotate(4deg);">
                    Punaise = point d'attache.<br>Cliquez-glissez d'une punaise à l'autre pour relier deux indices.
                </div>
                <!-- Cards injected by JS -->
            </div>
        </div>
    </div>

    <footer>Tableau d'enquête interactif — projet pédagogique, programmation-web</footer>

    <div class="modal-backdrop" id="modal-backdrop">
        <div class="modal">
            <button class="close" id="modal-close" aria-label="Fermer">✕</button>
            <div class="modal-kicker" id="modal-kicker"></div>
            <h2 id="modal-title"></h2>
            <p class="detail" id="modal-detail"></p>
            <p class="source" id="modal-source"></p>
        </div>
    </div>

<script>
const NODES = <?php echo json_encode($nodes, JSON_UNESCAPED_UNICODE); ?>;
const SOLUTION = <?php echo json_encode($solution, JSON_UNESCAPED_UNICODE); ?>;
const BOARD_W = <?php echo $boardWidth; ?>;
const BOARD_H = <?php echo $boardHeight; ?>;

const board = document.getElementById('board');
const boardFrame = document.querySelector('.board-frame');
const svg = document.getElementById('strings-layer');
svg.setAttribute('viewBox', `0 0 ${BOARD_W} ${BOARD_H}`);

const byId = {};
NODES.forEach(n => byId[n.id] = n);

function initials(title) {
    return title.split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
}

// --- Render cards --------------------------------------------------------
NODES.forEach(node => {
    const card = document.createElement('div');
    card.className = `card ${node.type}`;
    card.dataset.id = node.id;
    card.style.left = node.x + 'px';
    card.style.top = node.y + 'px';
    card.style.width = node.w + 'px';
    card.style.transform = `rotate(${node.rotate || 0}deg)`;

    const body = document.createElement('div');
    body.className = 'card-body';

    if (node.type === 'photo') {
        body.innerHTML = `
            <div class="avatar">${initials(node.title)}</div>
            <div class="caption">${node.title}</div>
        `;
    } else if (node.type === 'book') {
        body.innerHTML = `
            <div class="headline">${node.title}</div>
            ${node.subtitle ? `<div class="kicker">${node.subtitle}</div>` : ''}
        `;
    } else if (node.type === 'newspaper') {
        body.innerHTML = `
            <div class="kicker">${node.subtitle || 'Coupure de presse'}</div>
            <div class="headline">${node.title}</div>
        `;
    } else if (node.type === 'hub') {
        body.innerHTML = `
            <div class="headline">${node.title}</div>
            <div class="kicker">${node.subtitle || ''}</div>
        `;
    } else {
        body.innerHTML = `<div class="headline">${node.title}</div>`;
    }

    card.appendChild(body);

    const pin = document.createElement('div');
    pin.className = 'pin';
    pin.dataset.id = node.id;
    card.appendChild(pin);

    card.addEventListener('click', (e) => {
        if (e.target === pin) return;
        openModal(node);
    });

    board.appendChild(card);
});

// --- Modal -----------------------------------------------------------------
const backdrop = document.getElementById('modal-backdrop');
function openModal(node) {
    document.getElementById('modal-kicker').textContent = node.subtitle || node.type.toUpperCase();
    document.getElementById('modal-title').textContent = node.title;
    document.getElementById('modal-detail').textContent = node.detail || '';
    document.getElementById('modal-source').textContent = node.source ? 'Source : ' + node.source : '';
    backdrop.classList.add('open');
}
document.getElementById('modal-close').addEventListener('click', () => backdrop.classList.remove('open'));
backdrop.addEventListener('click', (e) => { if (e.target === backdrop) backdrop.classList.remove('open'); });

// --- String drawing ----------------------------------------------------
const NS = 'http://www.w3.org/2000/svg';
let userConnections = []; // [ [idA, idB], ... ]
let solutionVisible = false;
let dragging = null; // { fromId }
let tempLine = null;

function pinCenter(id) {
    const pin = board.querySelector(`.pin[data-id="${id}"]`);
    const r = pin.getBoundingClientRect();
    const bRect = board.getBoundingClientRect();
    const scaleX = BOARD_W / bRect.width;
    const scaleY = BOARD_H / bRect.height;
    return {
        x: (r.left + r.width / 2 - bRect.left) * scaleX,
        y: (r.top + r.height / 2 - bRect.top) * scaleY
    };
}

function stringPath(p1, p2, seedKey) {
    const mx = (p1.x + p2.x) / 2;
    const my = (p1.y + p2.y) / 2;
    const dx = p2.x - p1.x, dy = p2.y - p1.y;
    const len = Math.max(1, Math.hypot(dx, dy));
    // perpendicular offset for a bit of sag, deterministic per pair
    let seed = 0;
    for (const ch of seedKey) seed = (seed * 31 + ch.charCodeAt(0)) % 97;
    const sag = 18 + (seed % 25);
    const nx = -dy / len, ny = dx / len;
    const cx = mx + nx * sag;
    const cy = my + ny * sag + Math.min(40, len * 0.05);
    return `M ${p1.x} ${p1.y} Q ${cx} ${cy} ${p2.x} ${p2.y}`;
}

function makePath(cls) {
    const path = document.createElementNS(NS, 'path');
    path.setAttribute('class', cls);
    path.setAttribute('fill', 'none');
    return path;
}

function redraw() {
    svg.innerHTML = '';

    if (solutionVisible) {
        SOLUTION.forEach(([a, b]) => {
            const p1 = pinCenter(a), p2 = pinCenter(b);
            const path = makePath('solution-line');
            path.setAttribute('d', stringPath(p1, p2, a + b));
            path.setAttribute('stroke', '#7fa8c9');
            path.setAttribute('stroke-width', '2');
            path.setAttribute('stroke-dasharray', '6 5');
            path.setAttribute('opacity', '0.85');
            svg.appendChild(path);
        });
    }

    userConnections.forEach(([a, b]) => {
        const p1 = pinCenter(a), p2 = pinCenter(b);
        const path = makePath('user-line');
        path.setAttribute('d', stringPath(p1, p2, a + b));
        path.setAttribute('stroke', '#c0392b');
        path.setAttribute('stroke-width', '2.4');
        path.setAttribute('opacity', '0.92');
        svg.appendChild(path);
    });

    document.getElementById('counter').textContent = `${userConnections.length} fil(s) tissé(s)`;
}

function connectionExists(a, b) {
    return userConnections.some(([x, y]) => (x === a && y === b) || (x === b && y === a));
}

board.addEventListener('pointerdown', (e) => {
    const pin = e.target.closest('.pin');
    if (!pin) return;
    e.preventDefault();
    dragging = { fromId: pin.dataset.id };
    pin.classList.add('active');
    tempLine = makePath('temp-line');
    tempLine.setAttribute('stroke', '#c0392b');
    tempLine.setAttribute('stroke-width', '2');
    tempLine.setAttribute('stroke-dasharray', '4 4');
    tempLine.setAttribute('opacity', '0.7');
    svg.appendChild(tempLine);
    board.setPointerCapture(e.pointerId);
});

board.addEventListener('pointermove', (e) => {
    if (!dragging) return;
    const p1 = pinCenter(dragging.fromId);
    const bRect = board.getBoundingClientRect();
    const scaleX = BOARD_W / bRect.width;
    const scaleY = BOARD_H / bRect.height;
    const p2 = {
        x: (e.clientX - bRect.left) * scaleX,
        y: (e.clientY - bRect.top) * scaleY
    };
    tempLine.setAttribute('d', `M ${p1.x} ${p1.y} L ${p2.x} ${p2.y}`);
});

function endDrag(e) {
    if (!dragging) return;
    const fromPin = board.querySelector(`.pin[data-id="${dragging.fromId}"]`);
    fromPin.classList.remove('active');
    if (tempLine) { tempLine.remove(); tempLine = null; }

    const target = document.elementFromPoint(e.clientX, e.clientY);
    const toPin = target && target.closest && target.closest('.pin');
    if (toPin && toPin.dataset.id !== dragging.fromId) {
        const a = dragging.fromId, b = toPin.dataset.id;
        if (!connectionExists(a, b)) {
            userConnections.push([a, b]);
        }
    }
    dragging = null;
    redraw();
}

board.addEventListener('pointerup', endDrag);
board.addEventListener('pointercancel', endDrag);

document.getElementById('btn-reset').addEventListener('click', () => {
    userConnections = [];
    redraw();
});

document.getElementById('btn-solution').addEventListener('click', (e) => {
    solutionVisible = !solutionVisible;
    e.target.textContent = solutionVisible ? 'Masquer la piste suggérée' : 'Afficher la piste suggérée';
    redraw();
});

// --- Responsive scaling ---------------------------------------------------
function fitBoard() {
    const outer = document.querySelector('.board-outer');
    const available = outer.clientWidth - 20;
    const scale = Math.min(1, available / (BOARD_W + 28));
    boardFrame.style.transform = `scale(${scale})`;
    boardFrame.style.transformOrigin = 'top center';
    outer.style.height = (BOARD_H + 28) * scale + 20 + 'px';
    redraw();
}
window.addEventListener('resize', fitBoard);
window.addEventListener('load', fitBoard);
fitBoard();
</script>

</body>
</html>
