'use strict';
// Personaggi che rimbalzano, disegnati su un solo <canvas>:
// molto più veloce di un elemento HTML per ognuno.
const Rimbalzi = (() => {
    const tela = document.getElementById('rimbalzi');
    const ctx = tela.getContext('2d');
    const TIPI = {
        piccolo: { lato: 100, raggio: 15, gravita: 0.4 },
        mega:    { lato: 300, raggio: 25, gravita: 0.6 },
    };
    const TREMITO = [[0, 0], [-3, -3], [3, 3], [-3, 3], [0, 0]];                 // Wait
    const SCOSSA = [[0, 0], [-20, 0], [20, 0], [0, -20], [0, 20], [0, 0]];       // Notify All

    let piccoli = [], mega = [];
    let inAttesa = false, scuoti = false, inMoto = false;
    let scala = 1;
    const immagini = new Map(), sagome = new Map();

    function ridimensiona() {
        scala = Math.min(window.devicePixelRatio || 1, 2);
        tela.width = innerWidth * scala;
        tela.height = innerHeight * scala;
        tela.style.width = innerWidth + 'px';
        tela.style.height = innerHeight + 'px';
    }
    addEventListener('resize', ridimensiona);
    ridimensiona();

    // Immagine ritagliata (angoli, ombra, effetto) preparata una sola volta.
    function sagoma(nome, tipo, effetto) {
        const chiave = `${nome} ${tipo.lato} ${effetto} ${scala}`;
        if (sagome.has(chiave)) return sagome.get(chiave);

        let img = immagini.get(nome);
        if (!img) {
            img = new Image();
            img.src = `img/personaggi/${nome}.webp`;
            immagini.set(nome, img);
        }
        if (!img.complete || !img.naturalWidth) return null;

        const { lato, raggio } = tipo;
        const oro = effetto === 'oro';
        const margine = oro ? 30 : 16;
        const c = document.createElement('canvas');
        c.width = c.height = (lato + 2 * margine) * scala;
        const x = c.getContext('2d');
        x.scale(scala, scala);
        x.translate(margine, margine);
        x.imageSmoothingQuality = 'high';
        x.beginPath();
        x.roundRect(0, 0, lato, lato, raggio);

        x.shadowColor = oro ? 'gold' : 'rgba(0,0,0,.3)';
        x.shadowBlur = (oro ? 24 : 10) * scala;
        x.shadowOffsetY = (oro ? 0 : 3) * scala;
        x.fill();
        x.shadowColor = 'transparent';
        x.clip();

        const k = Math.max(lato / img.naturalWidth, lato / img.naturalHeight);
        const w = img.naturalWidth * k, h = img.naturalHeight * k;
        const disegna = () => x.drawImage(img, (lato - w) / 2, (lato - h) / 2, w, h);
        disegna();
        if (oro) {                       // più luminosa
            x.globalCompositeOperation = 'lighter';
            x.globalAlpha = 0.4;
            disegna();
        }
        if (effetto === 'scuro') {       // più scura durante Wait
            x.fillStyle = 'rgba(0,0,0,.2)';
            x.fillRect(0, 0, lato, lato);
        }
        const risultato = { c, margine };
        sagome.set(chiave, risultato);
        return risultato;
    }

    function crea(nome, tipo, y, vy, velocita, fermo) {
        return {
            nome, tipo, y, fermo,
            x: Math.random() * (innerWidth - tipo.lato),
            vx: fermo ? 0 : velocita,
            vy: fermo ? 0 : vy,
            vxIniziale: velocita,
            scossaDa: null,
            oroFino: 0,
        };
    }

    function muovi(o) {
        if (o.fermo) return;
        const { lato, gravita } = o.tipo;
        const W = innerWidth, H = innerHeight;
        o.x += o.vx;
        o.y += o.vy;
        o.vy += gravita;
        if (o.x <= 0) { o.x = 0; o.vx *= -1; }
        if (o.x + lato >= W) { o.x = W - lato; o.vx *= -1; }
        if (o.y + lato >= H) {
            o.y = H - lato;
            const altezza = H / 8 + Math.random() * (H / 2.2 - H / 8);
            o.vy = -Math.sqrt(2 * gravita * altezza);
            o.vx = limita(o.vx + (Math.random() - 0.5) * 2, 8);
        }
        if (o.y <= 0) {
            o.y = 0;
            o.vy = Math.abs(o.vy) * 0.8;
            o.vx += Math.random() - 0.5;
        }
    }

    const limita = (v, max) => Math.max(-max, Math.min(max, v));

    // Spostamento a un certo punto (0-1) di una sequenza di posizioni.
    function passo(punti, avanzamento) {
        const i = avanzamento * (punti.length - 1);
        const a = Math.floor(i), f = i - a;
        return [0, 1].map(n => punti[a][n] + (punti[a + 1][n] - punti[a][n]) * f);
    }

    function disegna(o, ora) {
        const effetto = o.fermo ? 'scuro' : ora < o.oroFino ? 'oro' : '';
        const s = sagoma(o.nome, o.tipo, effetto);
        if (!s) return;
        let dx = 0, dy = 0;
        if (o.fermo) {
            [dx, dy] = passo(TREMITO, (ora % 300) / 300);
        } else if (o.scossaDa !== null) {
            const t = ora - o.scossaDa;
            if (t >= 0 && t < 500) [dx, dy] = passo(SCOSSA, t / 500);
        }
        const lato = o.tipo.lato + 2 * s.margine;
        ctx.drawImage(s.c, o.x + dx - s.margine, o.y + dy - s.margine, lato, lato);
    }

    function fotogramma(ora) {
        const tutti = piccoli.concat(mega);          // i mega sopra gli altri
        if (scuoti) {
            for (const o of tutti) {
                if (o.fermo) continue;
                const angolo = Math.random() * Math.PI * 2;
                const forza = 15 + Math.random() * 25;
                o.vx = limita(o.vx + Math.cos(angolo) * forza, 100);
                o.vy = limita(o.vy + Math.sin(angolo) * forza, 100);
                o.scossaDa ??= ora;
            }
        }
        ctx.setTransform(scala, 0, 0, scala, 0, 0);
        ctx.clearRect(0, 0, innerWidth, innerHeight);
        for (const o of tutti) { muovi(o); disegna(o, ora); }

        if (tutti.length) requestAnimationFrame(fotogramma);
        else inMoto = false;                          // niente da disegnare: ci si ferma
    }

    function avvia() {
        if (!inMoto) { inMoto = true; requestAnimationFrame(fotogramma); }
    }

    return {
        piccolo(nome) {
            piccoli.push(crea(nome, TIPI.piccolo, -100, 0, Math.random() * 4 + 2, inAttesa));
            avvia();
        },
        mega(nome) {
            mega.push(crea(nome, TIPI.mega, -400, 0, Math.random() * 4 + 4, inAttesa));
            avvia();
        },
        // Metodo di noi altri: tanti insieme, lanciati e dorati per 4 secondi.
        valanga(nome, quanti) {
            for (let i = 0; i < quanti; i++) {
                const o = crea(nome, TIPI.piccolo, -50, 0, Math.random() * 4 + 2, false);
                o.vy = -10 - Math.random() * 10;
                o.oroFino = performance.now() + 4000;
                piccoli.push(o);
            }
            avvia();
        },
        attesa(si) {
            inAttesa = si;
            for (const o of piccoli.concat(mega)) {
                o.fermo = si;
                o.vx = si ? 0 : o.vxIniziale;
                o.vy = 0;
            }
        },
        scossa(si) {
            scuoti = si;
            if (!si) for (const o of piccoli.concat(mega)) o.scossaDa = null;
        },
        svuota() {
            piccoli = [];
            mega = [];
        },
        get quanti() { return { piccoli: piccoli.length, mega: mega.length }; },
    };
})();
