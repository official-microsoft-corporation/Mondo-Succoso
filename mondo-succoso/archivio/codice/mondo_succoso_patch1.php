<?php $immagine = "ille.jpg"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>lenzi thread notifyAll</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #222;
    color: white;
    margin: 0;
    padding: 0;
    overflow: hidden;
}

/* BARRA PUNTI */
#scoreBar {
    position: fixed;
    top: 10px;
    left: 240px; /* spostata per non sovrapporsi al negozio */
    padding: 12px 20px;
    background: rgba(0,0,0,0.5);
    border-radius: 10px;
    font-size: 24px;
    z-index: 2000;
    user-select: none;
}

/stile
#topRow {
    display: flex;
    flex-direction: row;
    gap: 10px; /* distanza orizzontale tra i pulsanti */
}


/* BOTTONI TOP */
.topButton {
    padding: 12px 20px;
    background: #444;
    border-radius: 10px;
    font-size: 20px;
    cursor: pointer;
    border: 2px solid #777;
    transition: background .2s;
    user-select: none;
}
.topButton:hover { background: #666; }
.topButton.active { 
    background: #007bff; 
    border-color: #0056b3;
}

/* CONTENITORE BOTTONI */
#btnContainer {
    position: fixed;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 3000;
}

/* AREA DI GIOCO */
#counterContainer {
    text-align: center;
    margin-top: 80px;
}

/* MARCO PRINCIPALE */
#marco {
    width: 300px;
    height: 300px;
    border-radius: 20px;
    background-image: url('<?php echo $immagine; ?>');
    background-size: cover;
    background-position: center;
    display: inline-block;
    cursor: pointer;
    user-select: none;
    touch-action: manipulation;
    transition: transform 0.1s ease;
    z-index: 1000;
}
#marco:active { transform: scale(0.9); }

/* BOUNCER E MEGA */
.bouncer, .mega {
    position: fixed;
    background-image: url('<?php echo $immagine; ?>');
    background-size: cover;
    background-position: center;
    user-select: none;
    pointer-events: none;
    touch-action: none;
    -webkit-user-drag: none;
}
.bouncer { width: 100px; height: 100px; border-radius: 20px; }
.mega { width: 400px; height: 400px; border-radius: 30px; z-index: 999; }

/* ANIMAZIONI */
@keyframes shake {
    0%,100% { transform: translate(0,0); }
    20% { transform: translate(-20px, 0); }
    40% { transform: translate(20px, 0); }
    60% { transform: translate(0, -20px); }
    80% { transform: translate(0, 20px); }
}
.shake { animation: shake 0.5s linear; }
@keyframes shakeSmall {
    0%,100% { transform: translate(0,0); }
    25% { transform: translate(-3px, -3px); }
    50% { transform: translate(3px, 3px); }
    75% { transform: translate(-3px, 3px); }
}
.shakeSmall { animation: shakeSmall 0.3s infinite; filter: brightness(0.8); }

/* NEGOZIO IMMAGINI */
#shopContainer {
    position: fixed;
    top: 10px;
    left: 10px;
    width: 220px;
    background: rgba(50,50,50,0.9);
    padding: 10px;
    border-radius: 10px;
    color: white;
    font-family: Arial, sans-serif;
    z-index: 4000;
    max-height: 90vh;
    overflow-y: auto;
    text-align: center;
}
#imageSlider {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
#imageSlider img {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
}
#imageSlider button {
    background: #007bff;
    border: none;
    color: white;
    font-size: 20px;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 5px;
}
#imageSlider button:hover { background: #0056b3; }
#selectImage {
    background: #28a745;
    border: none;
    color: white;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 5px;
    margin-bottom: 5px;
}
#selectImage:hover { background: #1e7e34; }
</style>
</head>
<body>

<!-- NEGOZIO -->
<div id="shopContainer">
    <h2>Negozio Immagini</h2>
    <div id="imageSlider">
        <button id="prevImg">&lt;</button>
        <img id="currentImage" src="ille.jpg" alt="Immagine" />
        <button id="nextImg">&gt;</button>
    </div>
    <button id="selectImage">Seleziona</button>
    <span id="imageCost"></span>
</div>

<!-- BARRA PUNTI E BOTTONI -->
<div id="scoreBar">Punti: 0</div>
<div id="btnContainer">
    <div class="topButton" id="musicButton">Orchestratore</div>
    <div class="topButton" id="napButton">Fai un pisolino</div>
    <div class="topButton" id="notifyButton">Notify All</div>
    <div class="topButton" id="waitButton">Wait</div>
</div>

<!-- AREA DI GIOCO -->
<div id="counterContainer">
    <h1>lenzi thread notifyAll</h1>
    <div id="marco"></div>
    <div id="counter">0 clic</div>
</div>

<!-- AUDIO SOTTOFONDO -->
<audio id="bgMusic" loop>
    <source src="./musica.mp3" type="audio/mpeg">
</audio>

<script>
// -------------------- GIOCO --------------------
let count = 0;
let score = 0;
let bouncers = [];
let megaList = [];
let waitMode = false;
let notifyBoost = false;
let currentGameImage = "<?php echo $immagine; ?>";

const gravityDefault = { bouncer: 0.4, mega: 0.6 };

function updateScore() {
    document.getElementById("scoreBar").innerText = "Punti: " + score;
}

// click su marco
document.getElementById("marco").addEventListener("click", function () {
    count++;
    document.getElementById("counter").innerText = count + " clic";
    score += 10;
    updateScore();
    createBouncer();
    if(count % 50 === 0) createMegaBouncer();
});

// CREA BOUNCER
function createBouncer() {
    const el = document.createElement("div");
    el.classList.add("bouncer");
    el.style.backgroundImage = `url('${currentGameImage}')`;
    document.body.appendChild(el);

    let size = 100;
    let vxOrig = (Math.random() * 4) + 2;

    let obj = {
        el: el,
        x: Math.random() * (window.innerWidth - size),
        y: -50,
        vx: notifyBoost ? vxOrig * 5 : vxOrig,
        vy: notifyBoost ? -15 - Math.random() * 10 : 0,
        gravity: gravityDefault.bouncer,
        size: size,
        origVX: vxOrig,
        isWaiting: waitMode
    };

    el.style.left = obj.x + "px";
    el.style.top = obj.y + "px";

    if(waitMode) {
        obj.vx = 0;
        obj.vy = 0;
        el.classList.add("shakeSmall");
    }

    bouncers.push(obj);
}

// CREA MEGA
function createMegaBouncer() {
    const el = document.createElement("div");
    el.classList.add("mega");
    el.style.backgroundImage = `url('${currentGameImage}')`;
    document.body.appendChild(el);

    let vxOrig = (Math.random()*4)+4;
    let obj = {
        el: el,
        x: Math.random() * (window.innerWidth - 400),
        y: -400,
        vx: notifyBoost ? vxOrig * 5 : vxOrig,
        vy: notifyBoost ? -10 - Math.random() * 5 : 0,
        gravity: gravityDefault.mega,
        size: 400,
        origVX: vxOrig,
        isWaiting: waitMode
    };

    el.style.left = obj.x + "px";
    el.style.top = obj.y + "px";

    if(waitMode) {
        obj.vx = 0;
        obj.vy = 0;
        el.classList.add("shakeSmall");
    }

    megaList.push(obj);
}

// FAI UN PISOLINO
document.getElementById("napButton").addEventListener("click", () => {
    bouncers.forEach(b => b.el.remove());
    bouncers = [];
    megaList.forEach(m => m.el.remove());
    megaList = [];
});

//NOTIFY
let notifyActive = false;
const notifyButton = document.getElementById("notifyButton");

notifyButton.addEventListener("mousedown", () => {
    notifyActive = true;
    notifyButton.classList.add("active");
});

notifyButton.addEventListener("mouseup", () => {
    notifyActive = false;
    notifyButton.classList.remove("active");
    [...bouncers, ...megaList].forEach(o => o.el.classList.remove("shake"));
});

// supporto touch
notifyButton.addEventListener("touchstart", (e) => {
    e.preventDefault();
    notifyButton.dispatchEvent(new Event("mousedown"));
});
notifyButton.addEventListener("touchend", (e) => {
    e.preventDefault();
    notifyButton.dispatchEvent(new Event("mouseup"));
});

// WAIT
document.getElementById("waitButton").addEventListener("click", () => {
    waitMode = !waitMode;
    document.getElementById("waitButton").classList.toggle("active", waitMode);

    [...bouncers, ...megaList].forEach(o => {
        o.isWaiting = waitMode;
        if(waitMode) {
            o.savedVX = o.vx;
            o.savedVY = o.vy;
            o.vx = 0;
            o.vy = 0;
            o.el.classList.add("shakeSmall");
        } else {
            o.vx = notifyBoost ? o.origVX * 5 : o.origVX;
            o.vy = 0;
            o.el.classList.remove("shakeSmall");
        }
    });
});

function animate() {
    const W = window.innerWidth;
    const H = window.innerHeight;

    bouncers.forEach(o => {
if (notifyActive) {
    [...bouncers, ...megaList].forEach(o => {
        if (!o.isWaiting) {
            o.vx += Math.random() * 20 - 10; // aggiunge velocità casuale
            o.vy += Math.random() * 20 - 10;
            o.el.classList.add("shake");
        }
    });
}

        if(!o.isWaiting){
            o.x += o.vx;
            o.y += o.vy;
            o.vy += o.gravity;

            if(o.x <= 0){ o.x = 0; o.vx*=-1; }
            if(o.x + o.size >= W){ o.x = W - o.size; o.vx*=-1; }

            if(o.y + o.size >= H){
                o.y = H - o.size;
                let minBounce = H / 8;
                let maxBounce = H / 2.2;
                let bounceHeight = minBounce + Math.random()*(maxBounce - minBounce);
                o.vy = -Math.sqrt(2 * o.gravity * bounceHeight);
                o.vx += (Math.random() - 0.5) * 2;
                const maxVX = 8;
                o.vx = Math.max(Math.min(o.vx, maxVX), -maxVX);
            }

            if(o.y <= 0){
                o.y = 0;
                o.vy = Math.abs(o.vy) * 0.8;
                o.vx += (Math.random() - 0.5) * 1;
            }
        }
        o.el.style.left = o.x+"px";
        o.el.style.top = o.y+"px";
    });

    megaList.forEach(m => {
        if(!m.isWaiting){
            m.x += m.vx;
            m.y += m.vy;
            m.vy += m.gravity;

            if(m.x <= 0){ m.x = 0; m.vx*=-1; }
            if(m.x + m.size >= W){ m.x = W - m.size; m.vx*=-1; }

            if(m.y + m.size >= H){
                m.y = H - m.size;
                let minBounce = H / 8;
                let maxBounce = H / 2.2;
                let bounceHeight = minBounce + Math.random()*(maxBounce - minBounce);
                m.vy = -Math.sqrt(2 * m.gravity * bounceHeight);
                m.vx += (Math.random() - 0.5) * 2;
                const maxVX = 8;
                m.vx = Math.max(Math.min(m.vx, maxVX), -maxVX);
            }

            if(m.y <= 0){
                m.y = 0;
                m.vy = Math.abs(m.vy) * 0.8;
                m.vx += (Math.random() - 0.5) * 1;
            }
        }
        m.el.style.left = m.x+"px";
        m.el.style.top = m.y+"px";
    });

    requestAnimationFrame(animate);
}

animate();

// -------------------- NEGOZIO --------------------
// LISTA IMMAGINI
const images = [
    "ille.jpg", "ille1.jpg", "ille2.jpg", "ille3.jpg",
    "ille4.jpg", "ille5.jpg", "ille6.jpg"
];

let currentIndex = 0;

// immagini sbloccate
let unlockedImages = [true, false, false, false, false, false, false];

// COSTO DINAMICO
function getImageCost(index) {
    if (index === 0) return 0; // ille.jpg gratis
    if (unlockedImages[index]) return 0; // già sbloccata
    return index * 500; // costo crescente
}

// ELEMENTI
const currentImageEl = document.getElementById("currentImage");
const imageCostEl = document.getElementById("imageCost");

// aggiorna slider
function updateSlider() {
    currentImageEl.src = images[currentIndex];

    // ille.jpg gratis
    if (currentIndex === 0) {
        imageCostEl.innerText = "MainThread";
        return;
    }

    // sbloccata
    if (unlockedImages[currentIndex]) {
        imageCostEl.innerText = "Thread" + currentIndex;
        return;
    }

    // bloccata — mostra solo costo
    const cost = getImageCost(currentIndex);
    imageCostEl.innerText = "Costo: " + cost;
}

// FRECCE
document.getElementById("prevImg").addEventListener("click", () => {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateSlider();
});

document.getElementById("nextImg").addEventListener("click", () => {
    currentIndex = (currentIndex + 1) % images.length;
    updateSlider();
});

// cambia immagine gioco
function changeImage(newImg) {
    document.getElementById("marco").style.backgroundImage = `url('${newImg}')`;
}

// bottone seleziona
document.getElementById("selectImage").addEventListener("click", () => {
    const cost = getImageCost(currentIndex);

    if (!unlockedImages[currentIndex] && score < cost) {
        alert("Non hai abbastanza punti!");
        return;
    }

    // acquisto
    if (!unlockedImages[currentIndex] && cost > 0) {
        score -= cost;
        unlockedImages[currentIndex] = true;
        document.getElementById("scoreBar").innerText = "Punti: " + score;
    }

    // imposta nuova immagine di gioco
    currentGameImage = images[currentIndex];
    changeImage(currentGameImage);

    // aggiorna slider
    updateSlider();

    alert("Hai selezionato: " + currentGameImage);
});

// --- ORCHESTRATORE (MUSICA DI SOTTOFONDO) ---
const bgMusic = document.getElementById("bgMusic");
const musicButton = document.getElementById("musicButton");

let musicEnabled = false;

musicButton.addEventListener("click", () => {
    if (!musicEnabled) {
        bgMusic.volume = 0.35;
        // riproduci subito, senza ritardo
        bgMusic.play().catch(e => {
            console.log("Autoplay bloccato, attendi interazione utente", e);
        });
        musicEnabled = true;
        musicButton.classList.add("active");
    } else {
        bgMusic.pause(); // mette in pausa senza riavviare
        musicEnabled = false;
        musicButton.classList.remove("active");
    }
});

</script>
</body>
</html>
