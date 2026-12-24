'use strict';
// Punti e clic, personaggio centrale, pulsanti in alto, Blud e finale.
const $ = id => document.getElementById(id);

let clic = 0;
let punti = 0;
let personaggio = 'foto';     // immagine scelta nel negozio
let bludScambiato = false;    // vero durante i secondi di Blud
let moltSnack = 1;
let timerBlud;

const bludScelto = () => personaggio === 'foto7';
const formaBlud = () => bludScelto() && bludScambiato;
const moltiplicatore = () => (formaBlud() ? 3 : 1) * moltSnack;
const puntiPerClic = () => (!bludScelto() ? 10 : bludScambiato ? 30 : 0) * moltSnack;
const immagineInGioco = () => (formaBlud() ? 'foto7_2' : personaggio);

/* ---------- PUNTI ---------- */
function aggiornaPunti() {
    $('barraPunti').textContent = 'Punti: ' + punti;
    for (const b of document.querySelectorAll('[data-costo]')) {
        b.classList.toggle('caro', punti < Number(b.dataset.costo));
    }
}

// Toglie i punti se bastano, altrimenti mostra il messaggio.
function paga(costo, messaggio = `❌ Non hai abbastanza punti! Ti servono ${costo} punti.`) {
    if (punti < costo) { alert(messaggio); return false; }
    punti -= costo;
    aggiornaPunti();
    return true;
}

function aggiornaMoltiplicatore() {
    const m = moltiplicatore();
    $('moltiplicatore').textContent = 'x' + m;
    $('moltiplicatore').hidden = m <= 1;
}

function aggiornaMarco() {
    $('marco').style.backgroundImage = `url('img/personaggi/${immagineInGioco()}.webp')`;
    $('marco').classList.toggle('blud', bludScelto());
}

/* ---------- BLUD ---------- */
function attivaBlud() {
    if (!bludScelto() || bludScambiato) return;
    impostaBlud(true);
    timerBlud = setTimeout(() => impostaBlud(false), CONFIG.secondiBlud * 1000);
}

function impostaBlud(acceso) {
    bludScambiato = acceso;
    $('vignetta').classList.toggle('attiva', acceso);
    aggiornaMarco();
    aggiornaMoltiplicatore();
    musicaBlud(acceso);
}

/* ---------- CLIC SUL PERSONAGGIO ---------- */
$('marco').addEventListener('click', () => {
    if (clic >= CONFIG.clicBanner) $('banner').hidden = false;

    const passo = moltiplicatore();
    punti += puntiPerClic();
    clic += passo;
    $('contatore').textContent = clic + ' clic';
    aggiornaPunti();

    const compaiono = !bludScelto() || bludScambiato;
    const copie = formaBlud() ? 3 : 1;
    if (compaiono) for (let i = 0; i < copie; i++) Rimbalzi.piccolo(immagineInGioco());
    if (clic % 50 === 0) {
        if (compaiono) for (let i = 0; i < copie; i++) Rimbalzi.mega(immagineInGioco());
        attivaBlud();
    }

    if (clic >= CONFIG.clicMetodo && $('metodo').hidden) {
        $('metodo').hidden = false;
        alert("Hai sbloccato 'Metodo di noi altri'!");
    }
    if (clic >= CONFIG.clicSpeciale && $('speciale').hidden) {
        $('speciale').hidden = false;
        new Image().src = 'img/ThreadAssolutoFinale.webp';   // pronta per il finale
        alert('Hai sbloccato il pulsante speciale!');
    }
});

/* ---------- PULSANTI IN ALTO ---------- */
$('pisolino').addEventListener('click', () => Rimbalzi.svuota());

$('wait').addEventListener('click', () => {
    Rimbalzi.attesa($('wait').classList.toggle('attivo'));
});

// Notify All: agisce finché il pulsante è premuto (mouse o dito).
$('notify').addEventListener('pointerdown', e => {
    $('notify').setPointerCapture(e.pointerId);
    $('notify').classList.add('attivo');
    Rimbalzi.scossa(true);
});
$('notify').addEventListener('lostpointercapture', () => {
    $('notify').classList.remove('attivo');
    Rimbalzi.scossa(false);
});

$('metodo').addEventListener('click', () => {
    const tasto = $('metodo');
    if (tasto.classList.contains('ricarica')) return;
    tasto.classList.add('ricarica');
    tasto.textContent = 'Strada piena...';

    clic += 200;
    punti += CONFIG.puntiMetodo;
    $('contatore').textContent = clic + ' clic';
    aggiornaPunti();
    Rimbalzi.valanga('KISMET_pierluigi', 50);
    if (clic % 50 === 0) attivaBlud();

    setTimeout(() => {
        tasto.classList.remove('ricarica');
        tasto.textContent = 'Metodo di noi altri';
    }, CONFIG.ricaricaMetodo * 1000);
});

/* ---------- FINALE ---------- */
$('speciale').addEventListener('click', () => {
    clearTimeout(timerBlud);
    clearInterval(timerSnack);
    fermaTuttiISuoni();
    suonoDistributore.pause();
    $('filmato').pause();
    Rimbalzi.svuota();

    new Audio('audio/musica/musica1.mp3').play().catch(() => {});

    const immagine = new Image();
    immagine.src = 'img/ThreadAssolutoFinale.webp';
    immagine.className = 'finale-immagine';
    const testo = document.createElement('div');
    testo.textContent = 'GRAZIE PER AVER GIOCATO!';
    testo.className = 'finale-testo';
    document.body.replaceChildren(immagine, testo);
});
