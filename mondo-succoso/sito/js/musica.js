'use strict';
// Musica di sottofondo e negozio OST.
// I brani vengono scaricati solo quando si ascoltano.

const OST = CONFIG.prezziOst.map((costo, i) => ({
    nome: i === 0 ? 'OST Originale' : `OST ${i + 1}`,
    file: `audio/musica/musicaO${i + 1}.mp3`,
    costo,
    mia: costo === 0,
}));
let ostScelta = OST[0];
let musicaAccesa = false;

function nuovoBrano(file) {
    const audio = new Audio();
    audio.preload = 'none';
    audio.loop = true;
    audio.volume = 0.5;
    if (file) audio.src = file;
    return audio;
}
const sottofondo = nuovoBrano();
const musicaDiBlud = nuovoBrano('audio/musica/BludMusic.mp3');

const suona = audio => audio.play().catch(e => console.log('Riproduzione bloccata:', e));

// Fa partire da capo l'OST scelta.
function suonaOst() {
    sottofondo.src = ostScelta.file;
    suona(sottofondo);
}

// Chiamata quando Blud inizia e finisce.
function musicaBlud(inizio) {
    if (inizio) {
        sottofondo.pause();
        if (musicaAccesa) {
            musicaDiBlud.currentTime = 0;
            suona(musicaDiBlud);
        }
    } else {
        musicaDiBlud.pause();
        musicaDiBlud.currentTime = 0;
        if (musicaAccesa) {
            if (!sottofondo.getAttribute('src')) sottofondo.src = ostScelta.file;
            suona(sottofondo);           // riprende da dove era
        }
    }
}

function fermaTuttiISuoni() {
    sottofondo.pause();
    musicaDiBlud.pause();
}

$('interruttore').addEventListener('click', () => {
    musicaAccesa = !musicaAccesa;
    $('interruttore').classList.toggle('acceso', musicaAccesa);
    if (!musicaAccesa) fermaTuttiISuoni();
    else if (bludScambiato) suona(musicaDiBlud);
    else suonaOst();
});

$('volume').addEventListener('input', () => {
    sottofondo.volume = musicaDiBlud.volume = Number($('volume').value);
});

/* ---------- NEGOZIO OST ---------- */
function disegnaOst() {
    $('listaOst').replaceChildren(...OST.map(ost => {
        const voce = document.createElement('div');
        voce.className = 'ost' + (ost === ostScelta ? ' scelta' : '');
        voce.innerHTML = `<b>${ost.nome}</b>` + (ost.mia
            ? '<span class="mia">✓ Sbloccata</span>'
            : `<span class="prezzo">💰 ${ost.costo} punti</span>`);
        voce.addEventListener('click', e => {
            e.stopPropagation();         // il negozio resta aperto
            scegliOst(ost);
        });
        return voce;
    }));
}

function scegliOst(ost) {
    const nuova = !ost.mia;
    if (nuova && !paga(ost.costo)) return;
    ost.mia = true;
    ostScelta = ost;
    sottofondo.src = ost.file;
    if (musicaAccesa && !bludScambiato) suona(sottofondo);
    disegnaOst();
    alert(nuova ? `🎵 Hai sbloccato ${ost.nome}!` : `🎵 Ora stai ascoltando: ${ost.nome}!`);
}

const negozioOst = $('negozioOst');     // tenuto da parte: serve anche dopo il finale

$('orchestratore').addEventListener('click', () => {
    if (negozioOst.hidden) disegnaOst();
    negozioOst.hidden = !negozioOst.hidden;
});

// Un clic fuori dal negozio lo chiude.
document.addEventListener('click', e => {
    if (!negozioOst.contains(e.target) && e.target.id !== 'orchestratore') {
        negozioOst.hidden = true;
    }
});
