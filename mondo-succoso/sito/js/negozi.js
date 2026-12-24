'use strict';
// Negozio immagini, video, distributore di snack e pulsante panico.

/* ---------- NEGOZIO IMMAGINI ---------- */
const PERSONAGGI = ['foto', 'foto1', 'foto2', 'foto3', 'foto4', 'foto5', 'foto7'];
const sbloccati = PERSONAGGI.map((_, i) => i === 0);
let indice = 0;

const costoPersonaggio = i => (sbloccati[i] ? 0 : i === 6 ? 3210 : i * 500);

function mostraPersonaggio() {
    $('anteprima').src = `img/personaggi/${PERSONAGGI[indice]}.webp`;
    $('costoImmagine').textContent =
        indice === 0 ? 'MainThread' :
        sbloccati[indice] ? 'Thread' + indice :
        'Costo: ' + costoPersonaggio(indice);
}

function sfoglia(direzione) {
    indice = (indice + direzione + PERSONAGGI.length) % PERSONAGGI.length;
    mostraPersonaggio();
}
$('precedente').addEventListener('click', () => sfoglia(-1));
$('successiva').addEventListener('click', () => sfoglia(1));

$('seleziona').addEventListener('click', () => {
    const costo = costoPersonaggio(indice);
    if (costo && !paga(costo, 'Non hai abbastanza punti!')) return;
    sbloccati[indice] = true;
    personaggio = PERSONAGGI[indice];
    aggiornaMarco();
    aggiornaMoltiplicatore();
    mostraPersonaggio();
    alert(`Hai selezionato: ${personaggio}.webp`);
});

/* ---------- VIDEO ---------- */
$('sbloccaVideo').textContent = `Sblocca Video per: ${CONFIG.costoVideo} punti`;
$('sbloccaVideo').dataset.costo = CONFIG.costoVideo;
$('filmato').defaultPlaybackRate = $('filmato').playbackRate = 2;

$('sbloccaVideo').addEventListener('click', () => {
    if (!paga(CONFIG.costoVideo)) return;
    $('lucchettoVideo').hidden = true;
    $('video').classList.remove('bloccato');
    suona($('filmato'));
    alert('🎬 Video sbloccato! Buona visione!');
});

/* ---------- DISTRIBUTORE ---------- */
const suonoDistributore = new Audio('audio/effetti/vending.mp3');
let timerSnack;

$('sbloccaDistributore').textContent = `Sblocca per: ${CONFIG.costoDistributore} punti`;
$('sbloccaDistributore').dataset.costo = CONFIG.costoDistributore;
$('compraSnack').textContent = `Acquista Snack (${CONFIG.costoSnack} punti)`;

$('sbloccaDistributore').addEventListener('click', () => {
    const messaggio = `❌ Non hai abbastanza punti per sbloccare la Vending Machine! Ti servono ${CONFIG.costoDistributore} punti.`;
    if (!paga(CONFIG.costoDistributore, messaggio)) return;
    $('lucchettoDistributore').hidden = true;
    $('compraSnack').hidden = false;
    $('distributore').classList.remove('bloccato');
    alert('🎉 Vending Machine sbloccata! Ora puoi acquistare snack! 🎉');
});

$('compraSnack').addEventListener('click', () => {
    const scuoti = trasformazione => $('compraSnack').animate({ transform: [trasformazione, trasformazione] }, 200);
    const messaggio = `Non hai abbastanza punti! Ti servono ${CONFIG.costoSnack} punti. Hai ${punti} punti.`;
    if (!paga(CONFIG.costoSnack, messaggio)) { scuoti('translateX(5px)'); return; }
    suonoDistributore.currentTime = 0;
    suona(suonoDistributore);            // suona anche con la musica spenta
    avviaSnack(1 + Math.floor(Math.random() * 6));
    scuoti('scale(0.95)');
});

// Lo snack numero N moltiplica per N.
function avviaSnack(numero) {
    const fine = Date.now() + CONFIG.secondiSnack * 1000;
    const tic = () => {
        const restano = Math.max(0, Math.ceil((fine - Date.now()) / 1000));
        $('tempoSnack').textContent = restano + 's';
        if (restano > 0) return;
        clearInterval(timerSnack);
        moltSnack = 1;
        $('snack').hidden = true;
        aggiornaMoltiplicatore();
    };
    clearInterval(timerSnack);
    moltSnack = numero;
    aggiornaMoltiplicatore();
    $('immagineSnack').src = `img/snack/snack${numero}.webp`;
    $('snack').hidden = false;
    tic();
    timerSnack = setInterval(tic, 200);
}

/* ---------- PULSANTE PANICO ---------- */
$('sbloccaPanico').textContent = `Sblocca (${CONFIG.costoPanico} pti)`;
$('sbloccaPanico').dataset.costo = CONFIG.costoPanico;

$('sbloccaPanico').addEventListener('click', () => {
    if (!paga(CONFIG.costoPanico)) return;
    $('lucchettoPanico').remove();
    $('pulsantePanico').disabled = false;
    $('pulsantePanico').title = 'Premi per suonare NANA.mp3';
    $('attenzione').hidden = false;
    alert('🔓 Pulsante anti‑panico sbloccato!');
});

$('pulsantePanico').addEventListener('pointerdown', e => {
    const tasto = $('pulsantePanico');
    if (tasto.disabled) return;
    e.preventDefault();
    const audio = new Audio('audio/effetti/NANA.mp3');
    suona(audio);
    tasto.disabled = true;
    tasto.classList.add('premuto');
    setTimeout(() => {
        audio.pause();
        tasto.disabled = false;
        tasto.classList.remove('premuto');
    }, CONFIG.secondiPanico * 1000);
});

/* ---------- AVVIO ---------- */
$('banner').firstElementChild.style.animationDuration = CONFIG.secondiBanner + 's';
aggiornaMarco();
aggiornaPunti();
