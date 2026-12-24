<?php $immagine = "foto.jpg"; ?>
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

/* BARRA PUNTI E MOLTIPLICATORE */
#scoreContainer {
    position: fixed;
    top: 10px;
    left: 310px;
    display: flex;
    gap: 15px;
    background: rgba(0,0,0,0.8);
    border-radius: 10px;
    padding: 12px 20px;
    z-index: 500;
    user-select: none;
    border: 2px solid gold;
    box-shadow: 0 0 15px rgba(255,215,0,0.5);
}
#scoreBar {
    font-size: 24px;
    font-weight: bold;
    color: gold;
}
#multiplierDisplay {
    font-size: 24px;
    color: gold;
    font-weight: bold;
}
#multiplierDisplay.hidden {
    display: none;
}

/* Pulsante Metodo di noi altri nascosto */
#methodButton {
    display: none;
    opacity: 0;
    transition: opacity 1s;
}
#methodButton.show { opacity: 1; }
#methodButton.active {
    background: #884400;
    border-color: #553300;
    opacity: 0.6;
    pointer-events: none;
}
.metodoGlow {
    filter: drop-shadow(0 0 12px gold) brightness(1.4);
    transition: filter 0.3s ease;
}
#methodButton.cooldown {
    opacity: 0.6 !important;
    pointer-events: none;
}

/* Pulsante "Cambio di passo" */
#specialButton {
    display: none;
    opacity: 0;
    transition: opacity 2s;
    position: fixed;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    padding: 15px 25px;
    font-size: 20px;
    background: #880000;
    color: white;
    border: 2px solid #550000;
    border-radius: 10px;
    cursor: pointer;
    z-index: 5000;
}
#specialButton.show { display: block; opacity: 1; }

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
.topButton.active { background: #007bff; border-color: #0056b3; }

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

/* NEGOZIO OST */
#ostShopContainer {
    position: fixed;
    top: 330px;
    right: 10px;
    width: 260px;
    background: rgba(50,50,50,0.95);
    padding: 12px;
    border-radius: 10px;
    color: white;
    font-family: Arial, sans-serif;
    z-index: 4000;
    text-align: center;
    border: 1px solid #ff69b4;
    display: none;
}
#ostShopContainer.show { display: block; }
#ostShopTitle {
    font-size: 16px;
    margin-bottom: 10px;
    color: #ff69b4;
}
#ostToggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(0,0,0,0.6);
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}
#ostToggleButton {
    width: 50px;
    height: 24px;
    background: #555;
    border-radius: 12px;
    cursor: pointer;
    position: relative;
    transition: all 0.3s;
}
#ostToggleButton.on { background: #ff69b4; }
#ostToggleButton::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    top: 2px;
    left: 3px;
    transition: all 0.3s;
}
#ostToggleButton.on::after { left: 27px; }

/* Barra del volume */
#volumeControl {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(0,0,0,0.6);
    padding: 8px 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}
#volumeLabel {
    font-size: 14px;
    color: #ddd;
}
#volumeSlider {
    width: 140px;
    height: 5px;
    -webkit-appearance: none;
    background: #555;
    border-radius: 5px;
    outline: none;
}
#volumeSlider::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    background: #ff69b4;
    border-radius: 50%;
    cursor: pointer;
    border: 2px solid white;
}
#volumeSlider::-moz-range-thumb {
    width: 16px;
    height: 16px;
    background: #ff69b4;
    border-radius: 50%;
    cursor: pointer;
    border: 2px solid white;
}

#ostList {
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 300px;
    overflow-y: auto;
}
.ost-item {
    background: rgba(0,0,0,0.6);
    padding: 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ost-item:hover {
    background: rgba(0,0,0,0.8);
    transform: translateX(-3px);
}
.ost-item.selected {
    border: 2px solid #ff69b4;
    background: rgba(255,105,180,0.3);
}
.ost-name { font-size: 14px; font-weight: bold; }
.ost-price { font-size: 12px; color: #ff69b4; }
.ost-owned { font-size: 12px; color: #00ff00; }

/* AREA DI GIOCO */
#counterContainer { text-align: center; margin-top: 80px; }

/* MARCO PRINCIPALE - forma normale */
#marco {
    width: 300px;
    height: 300px;
    border-radius: 20px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: inline-block;
    cursor: pointer;
    user-select: none;
    touch-action: manipulation;
    transition: transform 0.1s ease;
    z-index: 1000;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
#marco:active { transform: scale(0.9); }
/* SOLO BLUD ha forma speciale (SOLO IL MARCO) */
#marco.blud-shape {
    width: 250px;
    height: 350px;
    border-radius: 25px;
}

/* BOUNCER E MEGA - TUTTI UGUALI */
.bouncer, .mega {
    position: fixed;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    user-select: none;
    pointer-events: none;
    touch-action: none;
    -webkit-user-drag: none;
    box-shadow: 0 3px 10px rgba(0,0,0,0.3);
}
.bouncer { width: 100px; height: 100px; border-radius: 15px; }
.mega { width: 300px; height: 300px; border-radius: 25px; z-index: 999; }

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
    width: 260px;
    background: rgba(50,50,50,0.95);
    padding: 12px;
    border-radius: 10px;
    color: white;
    font-family: Arial, sans-serif;
    z-index: 4000;
    text-align: center;
    border: 1px solid gold;
}
#imageSlider {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}
#imageSlider img {
    width: 110px;
    height: 130px;
    border-radius: 10px;
    object-fit: contain;
    background: #333;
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
    width: 100%;
}
#selectImage:hover { background: #1e7e34; }
#imageCost { font-size: 12px; color: gold; }

/* VENDING MACHINE */
#vendingMachineContainer {
    position: fixed;
    top: 340px;
    left: 10px;
    width: 500px;
    background: rgba(0,0,0,0.92);
    border-radius: 25px;
    padding: 25px;
    text-align: center;
    z-index: 4000;
    border: 4px solid gold;
    box-shadow: 0 0 35px rgba(255,215,0,0.4);
    transition: all 0.3s ease;
}
#vendingMachineContainer.locked {
    filter: grayscale(0.5);
    border-color: #888;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}
#vendingMachineImage {
    width: 100%;
    height: auto;
    border-radius: 20px;
    cursor: pointer;
    transition: transform 0.2s;
    border: 2px solid rgba(255,215,0,0.5);
    object-fit: cover;
    object-position: center 30%;
    max-height: 400px;
}
#vendingMachineImage:hover { transform: scale(1.02); }
#vendingLockOverlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    border-radius: 25px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    z-index: 10;
}
#vendingLockOverlay.hidden {
    display: none;
}
#vendingLockIcon {
    font-size: 64px;
    filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));
}
#vendingUnlockButton {
    padding: 12px 24px;
    background: linear-gradient(135deg, #ffd700 0%, #ffaa00 100%);
    color: #333;
    border: none;
    border-radius: 12px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
}
#vendingUnlockButton:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(255,215,0,0.5);
}
#vendingUnlockButton:active {
    transform: scale(0.95);
}
#vendingButton {
    margin-top: 20px;
    padding: 18px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 15px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
    text-transform: uppercase;
    letter-spacing: 2px;
}
#vendingButton:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}
#vendingButton:active {
    transform: translateY(0);
}
#vendingButton.hidden {
    display: none;
}
#vendingPrice {
    font-size: 18px;
    color: gold;
    margin-top: 12px;
    display: block;
    font-weight: bold;
}
#vendingPrice.hidden {
    display: none;
}

/* SNACK ACTIVE DISPLAY */
#snackActiveDisplay {
    position: fixed;
    bottom: 80px;
    left: 20px;
    background: rgba(0,0,0,0.9);
    border-radius: 20px;
    padding: 20px;
    z-index: 4500;
    min-width: 250px;
    text-align: center;
    border: 3px solid gold;
    box-shadow: 0 0 25px rgba(255,215,0,0.3);
    display: none;
}
#snackActiveDisplay.active { display: block; }
#snackActiveTitle {
    font-size: 18px;
    color: gold;
    margin-bottom: 15px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
}
#snackActiveContent {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
}
#snackActiveImage {
    width: 120px;
    height: 120px;
    border-radius: 15px;
    object-fit: cover;
    border: 2px solid gold;
}
#snackTimer {
    font-size: 36px;
    font-weight: bold;
    color: gold;
}
#snackTimerLabel {
    font-size: 12px;
    color: #ccc;
    margin-top: 8px;
    letter-spacing: 1px;
}

/* OVERLAY EFFETTI */
#blackOverlay {
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:black;
    opacity:0;
    transition: opacity 3s;
    z-index: 4999;
}
#finalImage {
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:4998;
}
#vignetteOverlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 5000;
    opacity: 0;
    transition: opacity 0.5s ease;
    background: radial-gradient(circle, transparent 30%, rgba(0,0,0,0.8) 80%, black 100%);
    box-shadow: inset 0 0 100px rgba(0,0,0,0.9);
}
#vignetteOverlay.active { opacity: 1; }

/* --- VIDEO PLAYER (SPOSTATO A DESTRA) --- */
#videoContainer {
    position: fixed;
    top: 60px;
    left: calc(25% + 1000px);      /* spostato a destra */
    width: 350px;
    max-width: 400px;
    background: rgba(0,0,0,0.7);
    border-radius: 15px;
    padding: 15px;
    z-index: 3500;
    border: 2px solid #228B22;
    box-shadow: 0 0 20px rgba(34, 139, 34, 0.3);
    transition: all 0.3s ease;
}

#videoContainer.locked {
    filter: grayscale(0.8);
    border-color: #888;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

#videoLockOverlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.85);
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    z-index: 10;
}

#videoLockOverlay.hidden {
    display: none;
}

#videoLockIcon {
    font-size: 48px;
    filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));
}

#videoUnlockButton {
    padding: 10px 20px;
    background: linear-gradient(135deg, #228B22 0%, #1a6b1a 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

#videoUnlockButton:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(34, 139, 34, 0.5);
}

#videoUnlockButton:active {
    transform: scale(0.95);
}

#gameVideo {
    width: 100%;
    height: auto;
    min-width: 280px;
    min-height: 280px;
    max-width: 100%;
    border-radius: 10px;
    display: block;
    background: #000;
    object-fit: contain;
}

.video-caption {
    color: #228B22;
    font-size: 12px;
    text-align: center;
    margin-top: 5px;
}
</style>
</head>
<body>

<!-- NEGOZIO IMMAGINI -->
<div id="shopContainer">
    <h2>Negozio Immagini</h2>
    <div id="imageSlider">
        <button id="prevImg">&lt;</button>
        <img id="currentImage" src="foto.jpg" alt="Immagine" />
        <button id="nextImg">&gt;</button>
    </div>
    <button id="selectImage">Seleziona</button>
    <span id="imageCost"></span>
</div>

<!-- VIDEO PLAYER -->
<div id="videoContainer" class="locked">
    <div id="videoLockOverlay">
        <div id="videoLockIcon">🔒</div>
        <button id="videoUnlockButton">Sblocca Video per: 4000 punti</button>
    </div>
    <video id="gameVideo" autoplay loop muted playsinline>
        <source src="gameplay.mp4" type="video/mp4">
        Il tuo browser non supporta il tag video.
    </video>
</div>

<!-- VENDING MACHINE -->
<div id="vendingMachineContainer" class="locked">
    <div id="vendingLockOverlay">
        <div id="vendingLockIcon">🔒</div>
        <button id="vendingUnlockButton">Sblocca per: 5000 punti</button>
    </div>
    <img id="vendingMachineImage" src="VendingKismet.jpg" alt="Vending Machine">
    <button id="vendingButton" class="hidden">Acquista Snack (2000 punti)</button>
    <span id="vendingPrice" class="hidden"></span>
</div>

<!-- BARRA PUNTI -->
<div id="scoreContainer">
    <div id="scoreBar">Punti: 0</div>
    <div id="multiplierDisplay" class="hidden">x1</div>
</div>

<div id="btnContainer">
    <div class="topButton" id="musicButton">Orchestratore</div>
    <div class="topButton" id="napButton">Fai un pisolino</div>
    <div class="topButton" id="notifyButton">Notify All</div>
    <div class="topButton" id="waitButton">Wait</div>
    <div class="topButton" id="methodButton">Metodo di noi altri</div>
</div>

<!-- NEGOZIO OST -->
<div id="ostShopContainer">
    <div id="ostShopTitle">🎵 NEGOZIO OST 🎵</div>
    <div id="ostToggle">
        <span id="ostToggleLabel">🎚️ MUSICA</span>
        <div id="ostToggleButton"></div>
    </div>
    <!-- BARRA DEL VOLUME -->
    <div id="volumeControl">
        <span id="volumeLabel">🔊 Volume</span>
        <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="0.5">
    </div>
    <div id="ostList"></div>
</div>

<!-- SNACK ACTIVE DISPLAY -->
<div id="snackActiveDisplay">
    <div id="snackActiveTitle">🍬 SNACK ATTIVO 🍬</div>
    <div id="snackActiveContent">
        <img id="snackActiveImage" src="" alt="Snack Attivo">
        <div>
            <div id="snackTimer">30s</div>
            <div id="snackTimerLabel">tempo rimanente</div>
        </div>
    </div>
</div>

<!-- PULSANTE SPECIALE -->
<button id="specialButton">Cambio di passo - estremo disappunto e delusione</button>

<!-- AREA DI GIOCO -->
<div id="counterContainer">
    <h1>lenzi thread notifyAll</h1>
    <div id="marco"></div>
    <div id="counter">0 clic</div>
</div>

<!-- AUDIO -->
<audio id="bgMusic" loop><source src="musicaO1.mp3" type="audio/mpeg"></audio>
<audio id="bludMusic" loop><source src="BludMusic.mp3" type="audio/mpeg"></audio>
<audio id="musica1" src="musica1.mp3"></audio>
<audio id="vendingSound" src="vending.mp3"></audio>

<!-- OVERLAY -->
<div id="blackOverlay"></div>
<img id="finalImage" src="ThreadAssolutoFinale.jpeg">
<div id="vignetteOverlay"></div>

<script>
// -------------------- GIOCO --------------------
let count = 0;
let score = 0;
let bouncers = [];
let megaList = [];
let waitMode = false;
let notifyBoost = false;
let currentGameImage = "foto.jpg";
const gravityDefault = { bouncer: 0.4, mega: 0.6 };

// --- VENDING MACHINE UNLOCK SYSTEM ---
let vendingUnlocked = false;
const VENDING_UNLOCK_COST = 5000;

function checkVendingUnlock() {
    const lockOverlay = document.getElementById("vendingLockOverlay");
    const vendingButton = document.getElementById("vendingButton");
    const vendingPrice = document.getElementById("vendingPrice");
    const vendingContainer = document.getElementById("vendingMachineContainer");
    const unlockButton = document.getElementById("vendingUnlockButton");
    
    if (!vendingUnlocked && score >= VENDING_UNLOCK_COST) {
        unlockButton.style.opacity = "1";
        unlockButton.style.cursor = "pointer";
    } else if (!vendingUnlocked && score < VENDING_UNLOCK_COST) {
        unlockButton.style.opacity = "0.6";
        unlockButton.style.cursor = "not-allowed";
    }
}

function unlockVendingMachine() {
    if (!vendingUnlocked && score >= VENDING_UNLOCK_COST) {
        score -= VENDING_UNLOCK_COST;
        vendingUnlocked = true;
        updateScore();
        
        const lockOverlay = document.getElementById("vendingLockOverlay");
        const vendingButton = document.getElementById("vendingButton");
        const vendingPrice = document.getElementById("vendingPrice");
        const vendingContainer = document.getElementById("vendingMachineContainer");
        
        lockOverlay.classList.add("hidden");
        vendingButton.classList.remove("hidden");
        vendingPrice.classList.remove("hidden");
        vendingContainer.classList.remove("locked");
        
        alert("🎉 Vending Machine sbloccata! Ora puoi acquistare snack! 🎉");
    } else if (score < VENDING_UNLOCK_COST) {
        alert(`❌ Non hai abbastanza punti per sbloccare la Vending Machine! Ti servono ${VENDING_UNLOCK_COST} punti.`);
    } else {
        alert("Vending Machine già sbloccata!");
    }
}

// --- OST SYSTEM ---
const ostList = [
    { id: 1, name: "OST Originale", file: "musicaO1.mp3", cost: 0, owned: true },
    { id: 2, name: "OST 2", file: "musicaO2.mp3", cost: 500, owned: false },
    { id: 3, name: "OST 3", file: "musicaO3.mp3", cost: 1000, owned: false },
    { id: 4, name: "OST 4", file: "musicaO4.mp3", cost: 1500, owned: false },
    { id: 5, name: "OST 5", file: "musicaO5.mp3", cost: 2000, owned: false },
    { id: 6, name: "OST 6", file: "musicaO6.mp3", cost: 2500, owned: false },
    { id: 7, name: "OST 7", file: "musicaO7.mp3", cost: 3000, owned: false },
    { id: 8, name: "OST 8", file: "musicaO8.mp3", cost: 3210, owned: false },
    { id: 9, name: "OST 9", file: "musicaO9.mp3", cost: 3500, owned: false },
    { id: 10, name: "OST 10", file: "musicaO10.mp3", cost: 4000, owned: false }
];
let selectedOstId = 1;
let ostShopVisible = false;
let musicEnabled = false;

// Riferimenti audio
const bgMusic = document.getElementById("bgMusic");
const bludMusicElem = document.getElementById("bludMusic");

// Volume slider
const volumeSlider = document.getElementById("volumeSlider");
volumeSlider.addEventListener("input", (e) => {
    const vol = parseFloat(e.target.value);
    bgMusic.volume = vol;
    bludMusicElem.volume = vol;
});
// Imposta volume iniziale
bgMusic.volume = 0.5;
bludMusicElem.volume = 0.5;

// ---------- FUNZIONE TOGGLE MUSIC (AGGIUNTA PER FIX) ----------
function toggleMusic() {
    musicEnabled = !musicEnabled;
    const toggleBtn = document.getElementById("ostToggleButton");
    
    if (musicEnabled) {
        toggleBtn.classList.add("on");
        // Avvia la musica appropriata in base allo stato di bludSwap
        if (bludIsSwapped) {
            bludMusicElem.volume = parseFloat(volumeSlider.value);
            bludMusicElem.play().catch(e => console.log("Blud play bloccato:", e));
        } else {
            const selectedOst = ostList.find(ost => ost.id === selectedOstId);
            if (selectedOst && selectedOst.owned) {
                bgMusic.src = selectedOst.file;
                bgMusic.load();
                bgMusic.volume = parseFloat(volumeSlider.value);
                bgMusic.play().catch(e => console.log("BgMusic play bloccato:", e));
            }
        }
    } else {
        toggleBtn.classList.remove("on");
        // Ferma entrambe le musiche
        bgMusic.pause();
        bludMusicElem.pause();
    }
}
// ------------------------------------------------------------

function changeOrchestratorMusic(ostId) {
    const selectedOst = ostList.find(ost => ost.id === ostId);
    if (selectedOst && selectedOst.owned) {
        bgMusic.src = selectedOst.file;
        bgMusic.load();
        bgMusic.volume = parseFloat(volumeSlider.value);
        if (musicEnabled && !bludIsSwapped) {
            bgMusic.play().catch(e => console.log("Errore riproduzione", e));
        }
    }
}

function updateOstShop() {
    const ostListContainer = document.getElementById("ostList");
    ostListContainer.innerHTML = "";
    ostList.forEach(ost => {
        const ostItem = document.createElement("div");
        ostItem.className = "ost-item";
        if (selectedOstId === ost.id) ostItem.classList.add("selected");
        let statusHtml = ost.owned ? '<span class="ost-owned">✓ Sbloccata</span>' : `<span class="ost-price">💰 ${ost.cost} punti</span>`;
        ostItem.innerHTML = `<span class="ost-name">${ost.name}</span>${statusHtml}`;
        ostItem.onclick = (e) => {
            e.stopPropagation();
            if (ost.owned) {
                selectedOstId = ost.id;
                changeOrchestratorMusic(ost.id);
                updateOstShop();
                alert(`🎵 Ora stai ascoltando: ${ost.name}!`);
            } else {
                if (score >= ost.cost) {
                    score -= ost.cost;
                    ost.owned = true;
                    selectedOstId = ost.id;
                    updateScore();
                    changeOrchestratorMusic(ost.id);
                    updateOstShop();
                    alert(`🎵 Hai sbloccato ${ost.name}!`);
                } else {
                    alert(`❌ Non hai abbastanza punti! Ti servono ${ost.cost} punti.`);
                }
            }
        };
        ostListContainer.appendChild(ostItem);
    });
}

// -------------------- VIDEO PLAYER (CON SBLOCCO) --------------------
let videoUnlocked = false;
const VIDEO_UNLOCK_COST = 3000;
const videoContainer = document.getElementById('videoContainer');
const videoLockOverlay = document.getElementById('videoLockOverlay');
const videoUnlockButton = document.getElementById('videoUnlockButton');
const gameVideo = document.getElementById('gameVideo');

if (gameVideo) {
    gameVideo.playbackRate = 2.0;
    gameVideo.pause();
    
    gameVideo.addEventListener('loadedmetadata', () => {
        gameVideo.playbackRate = 2.0;
    });
}

function checkVideoUnlock() {
    if (!videoUnlocked && score >= VIDEO_UNLOCK_COST) {
        videoUnlockButton.style.opacity = "1";
        videoUnlockButton.style.cursor = "pointer";
    } else if (!videoUnlocked && score < VIDEO_UNLOCK_COST) {
        videoUnlockButton.style.opacity = "0.6";
        videoUnlockButton.style.cursor = "not-allowed";
    }
}

function unlockVideo() {
    if (!videoUnlocked && score >= VIDEO_UNLOCK_COST) {
        score -= VIDEO_UNLOCK_COST;
        videoUnlocked = true;
        updateScore();
        
        videoLockOverlay.classList.add('hidden');
        videoContainer.classList.remove('locked');
        
        gameVideo.playbackRate = 2.0;
        gameVideo.play().catch(e => console.log('Play bloccato:', e));
        
        alert("🎬 Video sbloccato! Buona visione!");
    } else if (score < VIDEO_UNLOCK_COST) {
        alert(`❌ Non hai abbastanza punti! Ti servono ${VIDEO_UNLOCK_COST} punti.`);
    } else {
        alert("Video già sbloccato!");
    }
}

videoUnlockButton.addEventListener('click', unlockVideo);
checkVideoUnlock();

// --- SNACK SYSTEM ---
let activeSnackMultiplier = 1;
let snackTimerInterval = null;
let snackTimeout = null;

const snackMultipliers = { 1: 1, 2: 2, 3: 3, 4: 4, 5: 5, 6: 6 };

// *** CORREZIONE: mostra il moltiplicatore totale (Blud * Snack) ***
function updateMultiplierDisplay() {
    const multiplierDisplay = document.getElementById("multiplierDisplay");
    const total = getMultiplier();     // combina blud e snack
    if (total > 1) {
        multiplierDisplay.innerText = `x${total}`;
        multiplierDisplay.classList.remove("hidden");
    } else {
        multiplierDisplay.classList.add("hidden");
    }
}

function startSnackEffect(snackNumber) {
    if (snackTimerInterval) clearInterval(snackTimerInterval);
    if (snackTimeout) clearTimeout(snackTimeout);
    activeSnackMultiplier = snackMultipliers[snackNumber];
    updateMultiplierDisplay();
    const snackDisplay = document.getElementById("snackActiveDisplay");
    const snackActiveImage = document.getElementById("snackActiveImage");
    snackActiveImage.src = `snack${snackNumber}.jpeg?t=${Date.now()}`;
    snackDisplay.classList.add("active");
    let timeLeft = 30;
    const timerSpan = document.getElementById("snackTimer");
    timerSpan.innerText = `${timeLeft}s`;
    snackTimerInterval = setInterval(() => {
        timeLeft--;
        timerSpan.innerText = `${timeLeft}s`;
        if (timeLeft <= 0) clearInterval(snackTimerInterval);
    }, 1000);
    snackTimeout = setTimeout(() => {
        activeSnackMultiplier = 1;
        updateMultiplierDisplay();
        document.getElementById("snackActiveDisplay").classList.remove("active");
    }, 30000);
}

// PUBBLICITÀ SCORREVOLE KISMET – velocità e pausa indipendenti
(function() {
    // ---------- PARAMETRI DA MODIFICARE ----------
    const CLICKS_PER_AVVISO = 69;       // dopo quanti click appare il banner
    const VELOCITA_SCORRIMENTO_SEC = 60; // secondi per far scorrere TUTTO il testo
    const PAUSA_SEC = 0;                // secondi di pausa prima che ricompaia
    // -------------------------------------------

    const TOTALE_SEC = VELOCITA_SCORRIMENTO_SEC + PAUSA_SEC;
    let bannerMostrato = false;

    const marco = document.getElementById('marco');
    if (!marco) return;

    marco.addEventListener('click', function() {
        if (!bannerMostrato && typeof count !== 'undefined' && count >= CLICKS_PER_AVVISO) {
            mostraBannerScorrevole();
        }
    });

    function mostraBannerScorrevole() {
        bannerMostrato = true;

        // Striscione interamente cliccabile
        const bannerLink = document.createElement('a');
        bannerLink.id = 'kismet-ad-banner';
        bannerLink.href = 'https://github.com/kismet';
        bannerLink.target = '_blank';
        bannerLink.rel = 'noopener';
        bannerLink.style.cssText = `
            position: fixed;
            bottom: 0; left: 0;
            width: 100%; height: 55px;
            background: linear-gradient(135deg, #ffd700, #ff8c00);
            color: #000;
            z-index: 10000;
            overflow: hidden;
            display: flex; align-items: center;
            text-decoration: none;
            box-shadow: 0 -4px 15px rgba(0,0,0,0.6);
            font-family: Arial, sans-serif;
            cursor: pointer;
            pointer-events: auto;
        `;

        const innerBanner = document.createElement('div');
        innerBanner.style.cssText = `
            display: flex; align-items: center;
            white-space: nowrap;
            width: max-content;
            color: #000; font-weight: bold; font-size: 18px;
        `;

        // Genera keyframe univoci con le tempistiche attuali
        const idKeyframe = 'kismet-scroll-' + Date.now();
        const percentualeScorrimento = (VELOCITA_SCORRIMENTO_SEC / TOTALE_SEC) * 100;
        const styleSheet = document.createElement("style");
        styleSheet.id = idKeyframe;
        styleSheet.textContent = `
            @keyframes ${idKeyframe} {
                0%   { transform: translateX(100vw); }
                ${percentualeScorrimento}% { transform: translateX(-100%); }
                100% { transform: translateX(-100%); }
            }
        `;
        document.head.appendChild(styleSheet);

        innerBanner.style.animation = `${idKeyframe} ${TOTALE_SEC}s linear infinite`;

        innerBanner.innerHTML = `
           🍆 HAI IL THREAD TROPPO PICCOLO? 🔥 VUOI SCHIACCIARE LA TUA CONCORRENZA? 💾 CON QUESTO METODO AUMENTERAI IL TUO THREAD DI 20 CENTIMETRI! 💦 SCOPRI IL METODO SEGRETO CHE HA SCONVOLTO I PROGRAMMATORI! 
            🔞 CENTINAIA DI SVILUPPATORI LO STANNO GIÀ USANDO! NON RIMANERE INDIETRO, INGRANDISCI IL TUO CODICE ORA! 
            🍆 REPO DI KISMET – CLICCA ORA PER UN ESPERIENZA MAI VISTA! 🔞 SOLO PER MAGGIORENNI DIGITALI! 
            💾 OTTIENI PRESTAZIONI MAI VISTE PRIMA! KISMET È LA SOLUZIONE DEFINITIVA! 💦
        `;

        bannerLink.appendChild(innerBanner);
        document.body.appendChild(bannerLink);
    }
})();

// PULSANTE ANTI‑PANICO – durata pressione personalizzabile, centrato, etichetta dopo sblocco
(function() {
    const COSTO_SBLOCCO = 2000;
    const DURATA_PREMUTO_SEC = 3;  // <-- CAMBIA QUI I SECONDI DI PRESSIONE

    let sbloccato = false;
    let audioInCorso = false;
    let audioCorrente = null;
    let timeoutPremuto = null;      // timer per il ripristino

    const container = document.createElement('div');
    container.id = 'panicBtnWrap';
    container.style.cssText = `
        position: fixed;
        z-index: 4500;
        left: 680px;
        top: 160px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    `;

    const dimPulsante = 150;
    const dimBase = 180;
    const offset = (dimBase - dimPulsante) / 2; // 15px

    // Base grigia
    const base = document.createElement('div');
    base.style.cssText = `
        width: ${dimBase}px;
        height: ${dimBase}px;
        border-radius: 50%;
        background: #555;
        box-shadow: inset 0 5px 10px rgba(0,0,0,0.7), 0 0 10px rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    `;

    // Pulsante rosso
    const btn = document.createElement('button');
    btn.id = 'panicButton';
    btn.textContent = '🚨 PANICO 🚨';
    btn.disabled = true;
    btn.style.cssText = `
        background: #cc0000;
        border: 4px solid #660000;
        border-radius: 50%;
        width: ${dimPulsante}px;
        height: ${dimPulsante}px;
        font-size: 22px;
        font-weight: bold;
        color: white;
        cursor: not-allowed;
        box-shadow: 0 0 40px rgba(255,0,0,0.8), 0 8px 0 #550000;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: transform 0.15s ease, background 0.15s, box-shadow 0.15s;
        user-select: none;
        opacity: 0.7;
        outline: none;
        position: absolute;
        top: ${offset}px;
        left: ${offset}px;
    `;

    // Etichetta (nascosta finché non sbloccato)
    const label = document.createElement('div');
    label.textContent = '⚠️ ATTENZIONE ⚠️';
    label.style.cssText = `
        color: #ff4444;
        font-size: 16px;
        font-weight: bold;
        text-shadow: 1px 1px 3px black;
        margin-top: 5px;
        display: none;
    `;

    // Overlay di blocco
    const overlay = document.createElement('div');
    overlay.id = 'panicLockOverlay';
    overlay.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        width: ${dimBase}px;
        height: ${dimBase}px;
        background: rgba(0,0,0,0.85);
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        z-index: 10;
    `;

    const lockIcon = document.createElement('div');
    lockIcon.textContent = '🔒';
    lockIcon.style.fontSize = '32px';

    const unlockBtn = document.createElement('button');
    unlockBtn.id = 'panicUnlockBtn';
    unlockBtn.textContent = 'Sblocca (2000 pti)';
    unlockBtn.style.cssText = `
        background: linear-gradient(135deg, #ff4444, #cc0000);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    `;

    overlay.appendChild(lockIcon);
    overlay.appendChild(unlockBtn);
    base.appendChild(btn);
    base.appendChild(overlay);
    container.appendChild(base);
    container.appendChild(label);
    document.body.appendChild(container);

    function aggiornaSblocco() {
        if (!sbloccato && typeof score !== 'undefined' && score >= COSTO_SBLOCCO) {
            unlockBtn.style.opacity = '1';
            unlockBtn.style.cursor = 'pointer';
        } else if (!sbloccato) {
            unlockBtn.style.opacity = '0.6';
            unlockBtn.style.cursor = 'not-allowed';
        }
    }
    setInterval(aggiornaSblocco, 200);

    unlockBtn.addEventListener('click', () => {
        if (sbloccato) return;
        if (typeof score === 'undefined' || score < COSTO_SBLOCCO) {
            alert("❌ Non hai abbastanza punti! Ti servono " + COSTO_SBLOCCO + " punti.");
            return;
        }
        score -= COSTO_SBLOCCO;
        updateScore();
        sbloccato = true;

        overlay.remove();
        btn.disabled = false;
        btn.style.cursor = 'pointer';
        btn.style.opacity = '1';
        btn.title = "Premi per suonare NANA.mp3";
        label.style.display = 'block';
        alert("🔓 Pulsante anti‑panico sbloccato!");
    });

    function premiPulsante(e) {
        if (!sbloccato || audioInCorso) return;
        e.preventDefault();

        // Avvia audio
        const audio = new Audio('NANA.mp3');
        audio.volume = 1.0;
        audio.play().catch(err => console.log("Errore NANA.mp3:", err));
        audioCorrente = audio;
        audioInCorso = true;

        // Applica animazione "premuto"
        btn.style.transform = 'scale(0.9)';
        btn.style.background = '#990000';
        btn.style.boxShadow = '0 0 20px rgba(255,0,0,0.5), 0 2px 0 #330000';
        btn.disabled = true;
        btn.style.cursor = 'not-allowed';

        // Imposta il ripristino dopo DURATA_PREMUTO_SEC
        timeoutPremuto = setTimeout(() => {
            ripristinaPulsante();
        }, DURATA_PREMUTO_SEC * 1000);
    }

    function ripristinaPulsante() {
        // Interrompi il timer se ancora attivo
        if (timeoutPremuto) {
            clearTimeout(timeoutPremuto);
            timeoutPremuto = null;
        }

        // Ferma l'audio se sta ancora suonando
        if (audioCorrente) {
            audioCorrente.pause();
            audioCorrente.currentTime = 0;
            audioCorrente = null;
        }

        // Riporta il pulsante allo stato normale
        btn.style.transform = 'scale(1)';
        btn.style.background = '#cc0000';
        btn.style.boxShadow = '0 0 40px rgba(255,0,0,0.8), 0 8px 0 #550000';
        btn.disabled = false;
        btn.style.cursor = 'pointer';
        audioInCorso = false;
    }

    // Eventi
    btn.addEventListener('mousedown', premiPulsante);
    btn.addEventListener('mouseup', (e) => e.preventDefault());
    btn.addEventListener('touchstart', (e) => {
        e.preventDefault();
        premiPulsante(e);
    });
    btn.addEventListener('touchend', (e) => e.preventDefault());
})();

// --- BLUD SWAP ---
let bludSwapTimeout = null;
let bludIsSwapped = false;
let wasMusicPlayingBeforeSwap = false;
let wasSelectedOstIdBeforeSwap = 1;
let bgMusicPausedTime = 0;
const vignetteOverlay = document.getElementById("vignetteOverlay");
const marcoElem = document.getElementById("marco");

function updateMarcoBludShape() {
    const isBlud = currentGameImage === "foto7.png" || (isBludActive() && bludIsSwapped);
    if (isBlud) {
        marcoElem.classList.add("blud-shape");
    } else {
        marcoElem.classList.remove("blud-shape");
    }
}

function isBludActive() { return currentGameImage === "foto7.png"; }

function getMultiplier() {
    let bludMult = (isBludActive() && bludIsSwapped) ? 3 : 1;
    return bludMult * activeSnackMultiplier;
}

function getPointsGain() {
    let basePoints = 10;
    if (isBludActive() && bludIsSwapped) basePoints = 30;
    if (isBludActive() && !bludIsSwapped) basePoints = 0;
    return basePoints * activeSnackMultiplier;
}

function getBouncerImage() {
    if (isBludActive() && bludIsSwapped) return "foto7_2.png";
    return currentGameImage;
}

function shouldSpawnBouncer() {
    if (currentGameImage !== "foto7.png") return true;
    return bludIsSwapped;
}

function getBouncerCount() {
    return (isBludActive() && bludIsSwapped) ? 3 : 1;
}

// *** CORREZIONE: aggiorna il moltiplicatore quando Blud si attiva e quando si disattiva ***
function triggerBludSwap() {
    if (!isBludActive() || bludIsSwapped) return;
    bludIsSwapped = true;
    marcoElem.style.backgroundImage = "url('foto7_2.png')";
    vignetteOverlay.classList.add("active");
    updateMarcoBludShape();
    
    wasSelectedOstIdBeforeSwap = selectedOstId;
    wasMusicPlayingBeforeSwap = musicEnabled && !bgMusic.paused;
    
    if (wasMusicPlayingBeforeSwap) {
        bgMusicPausedTime = bgMusic.currentTime;
        bgMusic.pause();
    }
    
    if (musicEnabled) {
        bludMusicElem.volume = parseFloat(volumeSlider.value);
        bludMusicElem.currentTime = 0;
        bludMusicElem.play().catch(e => console.log("BludMusic error", e));
    }
    
    if (bludSwapTimeout) clearTimeout(bludSwapTimeout);
    bludSwapTimeout = setTimeout(() => {
        marcoElem.style.backgroundImage = "url('foto7.png')";
        bludIsSwapped = false;
        vignetteOverlay.classList.remove("active");
        updateMarcoBludShape();
        
        bludMusicElem.pause();
        bludMusicElem.currentTime = 0;
        
        if (musicEnabled) {
            const selectedOst = ostList.find(ost => ost.id === wasSelectedOstIdBeforeSwap);
            if (selectedOst && selectedOst.owned) {
                bgMusic.src = selectedOst.file;
                bgMusic.load();
                bgMusic.volume = parseFloat(volumeSlider.value);
                bgMusic.currentTime = bgMusicPausedTime;
                bgMusic.play().catch(e => console.log("BgMusic error", e));
            }
        }
        // *** AGGIUNTO: aggiorna il display del moltiplicatore quando Blud termina ***
        updateMultiplierDisplay();
    }, 20000);
    
    // *** AGGIUNTO: aggiorna subito il display al momento dell'attivazione ***
    updateMultiplierDisplay();
}

// --- VENDING MACHINE - ACQUISTA SNACK (solo se sbloccata) ---
const vendingButton = document.getElementById("vendingButton");
const vendingSound = document.getElementById("vendingSound");
const SNACK_COST = 2000;

vendingButton.addEventListener("click", () => {
    if (!vendingUnlocked) {
        alert("⚠️ Vending Machine bloccata! Sbloccala prima con 2000 punti.");
        return;
    }
    
    if (score >= SNACK_COST) {
        score -= SNACK_COST;
        updateScore();
        
        // Suono del vending sempre attivo (non dipende da musicEnabled)
        vendingSound.currentTime = 0;
        vendingSound.play().catch(e => console.log("Vending sound error", e));
        
        const randomSnack = Math.floor(Math.random() * 6) + 1;
        startSnackEffect(randomSnack);
        vendingButton.style.transform = "scale(0.95)";
        setTimeout(() => { vendingButton.style.transform = ""; }, 200);
    } else {
        alert(`Non hai abbastanza punti! Ti servono ${SNACK_COST} punti. Hai ${score} punti.`);
        vendingButton.style.transform = "translateX(5px)";
        setTimeout(() => { vendingButton.style.transform = ""; }, 200);
    }
});

// Pulsante sblocca vending machine
const unlockVendingBtn = document.getElementById("vendingUnlockButton");
unlockVendingBtn.addEventListener("click", unlockVendingMachine);

// --- FUNZIONI PRINCIPALI ---
const methodButton = document.getElementById("methodButton");
const specialButton = document.getElementById("specialButton");
const unlockClicks = 150;

function updateScore() {
    document.getElementById("scoreBar").innerText = "Punti: " + score;
    checkVendingUnlock();
}

function checkUnlock() {
    if(count >= unlockClicks && !methodButton.classList.contains("show")) {
        methodButton.style.display = "flex";
        setTimeout(() => methodButton.classList.add("show"), 50);
        alert("Hai sbloccato 'Metodo di noi altri'!");
    }
}

document.getElementById("marco").addEventListener("click", function() {
    const multiplier = getMultiplier();
    const pointGain = getPointsGain();
    const clickGain = multiplier;
    count += clickGain;
    score += pointGain;
    document.getElementById("counter").innerText = count + " clic";
    updateScore();
    if(shouldSpawnBouncer()) {
        for(let i = 0; i < getBouncerCount(); i++) createBouncer();
    }
    if(count % 50 === 0) {
        if(shouldSpawnBouncer()) {
            for(let i = 0; i < getBouncerCount(); i++) createMegaBouncer();
        }
        if(isBludActive()) triggerBludSwap();
    }
    checkUnlock();
});

function createBouncer() {
    const el = document.createElement("div");
    el.classList.add("bouncer");
    const bouncerImage = getBouncerImage();
    el.style.backgroundImage = `url('${bouncerImage}')`;
    document.body.appendChild(el);
    const size = 100;
    const width = 100;
    let vxOrig = (Math.random() * 4) + 2;
    let obj = { el: el, x: Math.random()*(window.innerWidth-width), y:-100,
        vx: notifyBoost ? vxOrig*5 : vxOrig, vy: notifyBoost ? -15-Math.random()*10 : 0,
        gravity: gravityDefault.bouncer, size:size, origVX:vxOrig, isWaiting:waitMode };
    el.style.left = obj.x+"px";
    el.style.top = obj.y+"px";
    if(waitMode){ obj.vx=0; obj.vy=0; el.classList.add("shakeSmall"); }
    bouncers.push(obj);
}

function createMegaBouncer() {
    const el = document.createElement("div");
    el.classList.add("mega");
    const bouncerImage = getBouncerImage();
    el.style.backgroundImage = `url('${bouncerImage}')`;
    document.body.appendChild(el);
    const size = 300;
    const width = 300;
    let vxOrig = (Math.random()*4)+4;
    let obj = { el: el, x:Math.random()*(window.innerWidth-width), y:-400,
        vx: notifyBoost ? vxOrig*5 : vxOrig, vy: notifyBoost ? -10-Math.random()*5 : 0,
        gravity:gravityDefault.mega, size:size, origVX:vxOrig, isWaiting:waitMode };
    el.style.left=obj.x+"px";
    el.style.top=obj.y+"px";
    if(waitMode){ obj.vx=0; obj.vy=0; el.classList.add("shakeSmall"); }
    megaList.push(obj);
}

document.getElementById("napButton").addEventListener("click", ()=>{
    bouncers.forEach(b=>b.el.remove());
    bouncers=[];
    megaList.forEach(m=>m.el.remove());
    megaList=[];
});

// --- NOTIFY ALL (TENENDO PREMUTO APPLICA SPINTE CAOTICHE CONTINUE) ---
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

// Supporto touch
notifyButton.addEventListener("touchstart", (e) => {
    e.preventDefault();
    notifyButton.dispatchEvent(new Event("mousedown"));
});
notifyButton.addEventListener("touchend", (e) => {
    e.preventDefault();
    notifyButton.dispatchEvent(new Event("mouseup"));
});

// --- WAIT ---
document.getElementById("waitButton").addEventListener("click", ()=>{
    waitMode=!waitMode;
    document.getElementById("waitButton").classList.toggle("active", waitMode);
    [...bouncers,...megaList].forEach(o=>{
        o.isWaiting=waitMode;
        if(waitMode){
            o.savedVX=o.vx; o.savedVY=o.vy; o.vx=0; o.vy=0; o.el.classList.add("shakeSmall");
        } else {
            o.vx = notifyBoost ? o.origVX*5 : o.origVX;
            o.vy=0;
            o.el.classList.remove("shakeSmall");
        }
    });
});

// --- METODO DI NOI ALTRI ---
let metodoAttivo = false;
let metodoCooldown = false;
const metodoCooldownTime = 120;
let metodoUsi = 0;

methodButton.addEventListener("click", () => {
    const btn = methodButton;
    if(metodoCooldown) return;
    metodoAttivo=true;
    metodoCooldown=true;
    metodoUsi++;
    btn.classList.add("active","cooldown");
    btn.innerText="Strada piena...";
    count+=200;
    score+=1000;
    document.getElementById("counter").innerText=count+" clic";
    updateScore();
    let nuoveBolle=[];
    for(let i=0;i<50;i++){
        const el=document.createElement("div");
        el.classList.add("bouncer");
        el.style.backgroundImage="url('KISMET_pierluigi.jpeg')";
        document.body.appendChild(el);
        const size = 100;
        const width = 100;
        let vxOrig=(Math.random()*4)+2;
        let obj={el,x:Math.random()*(window.innerWidth-width),y:-50,
            vx:vxOrig,vy:-10-Math.random()*10,gravity:gravityDefault.bouncer,size:size,
            origVX:vxOrig,isWaiting:false};
        el.style.left=obj.x+"px";
        el.style.top=obj.y+"px";
        bouncers.push(obj);
        nuoveBolle.push(obj);
    }
    nuoveBolle.forEach(o=>o.el.classList.add("metodoGlow"));
    setTimeout(()=>nuoveBolle.forEach(o=>o.el.classList.remove("metodoGlow")),4000);
    if(isBludActive()){
        if(count % 50 === 0) triggerBludSwap();
    }
    setTimeout(()=>{
        metodoCooldown=false;
        metodoAttivo=false;
        btn.classList.remove("active","cooldown");
        btn.innerText="Metodo di noi altri";
    },metodoCooldownTime*1000);
});

// --- ANIMAZIONE (CON SPINTA CONTINUA DURANTE NOTIFY ACTIVE) ---
function animate() {
    const W = window.innerWidth;
    const H = window.innerHeight;

    if (notifyActive) {
        [...bouncers, ...megaList].forEach(o => {
            if (!o.isWaiting) {
                const angle = Math.random() * Math.PI * 2;
                const force = 15 + Math.random() * 25;
                o.vx += Math.cos(angle) * force;
                o.vy += Math.sin(angle) * force;
                
                const maxSpeed = 100;
                o.vx = Math.max(Math.min(o.vx, maxSpeed), -maxSpeed);
                o.vy = Math.max(Math.min(o.vy, maxSpeed), -maxSpeed);
                
                if (!o.el.classList.contains("shake")) {
                    o.el.classList.add("shake");
                }
            }
        });
    }

    bouncers.forEach(o => {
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

// --- NEGOZIO IMMAGINI ---
const images = ["foto.jpg","foto1.jpg","foto2.jpg","foto3.jpg","foto4.jpg","foto5.jpg","foto7.png"];
let currentIndex = 0;
let unlockedImages = [true, false, false, false, false, false, false];
const currentImageEl = document.getElementById("currentImage");
const imageCostEl = document.getElementById("imageCost");
const marco = document.getElementById("marco");

function getImageCost(index){
    if(index === 0) return 0;
    if(unlockedImages[index]) return 0;
    if(index === 6) return 3210;
    return index * 500;
}

function updateSlider(){
    currentImageEl.src = images[currentIndex];
    if(currentIndex === 0){ imageCostEl.innerText = "MainThread"; return; }
    if(currentIndex === 6){
        imageCostEl.innerText = unlockedImages[6] ? "Thread6" : "Costo: 3210";
        return;
    }
    if(unlockedImages[currentIndex]){ imageCostEl.innerText = "Thread"+currentIndex; return; }
    imageCostEl.innerText = "Costo: "+getImageCost(currentIndex);
}

document.getElementById("prevImg").addEventListener("click", ()=>{
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateSlider();
});
document.getElementById("nextImg").addEventListener("click", ()=>{
    currentIndex = (currentIndex + 1) % images.length;
    updateSlider();
});

document.getElementById("selectImage").addEventListener("click", ()=>{
    const cost = getImageCost(currentIndex);
    if(!unlockedImages[currentIndex] && score < cost){ 
        alert("Non hai abbastanza punti!"); 
        return; 
    }
    if(!unlockedImages[currentIndex] && cost > 0){ 
        score -= cost; 
        unlockedImages[currentIndex] = true; 
        updateScore(); 
    }
    currentGameImage = images[currentIndex];
    marco.style.backgroundImage = `url('${currentGameImage}')`;
    updateMarcoBludShape();
    updateSlider();
    alert("Hai selezionato: " + currentGameImage);
});

// --- ORCHESTRATORE ---
const musicButton = document.getElementById("musicButton");
const ostShopContainer = document.getElementById("ostShopContainer");
const ostToggleButton = document.getElementById("ostToggleButton");

musicButton.addEventListener("click", (e) => {
    e.stopPropagation();
    if (ostShopVisible) {
        ostShopContainer.classList.remove("show");
        ostShopVisible = false;
    } else {
        updateOstShop();
        ostShopContainer.classList.add("show");
        ostShopVisible = true;
    }
});

ostToggleButton.addEventListener("click", (e) => {
    e.stopPropagation();
    toggleMusic();  // Ora la funzione esiste!
});

document.addEventListener("click", (e) => {
    if (ostShopVisible && !ostShopContainer.contains(e.target) && e.target !== musicButton) {
        ostShopContainer.classList.remove("show");
        ostShopVisible = false;
    }
});

updateOstShop();
// Inizializzazione: musica spenta, toggle off
musicEnabled = false;
ostToggleButton.classList.remove("on");
bgMusic.pause();
bludMusicElem.pause();

// --- PULSANTE SPECIALE ---
let specialUnlockClicks = 10000; 
document.getElementById("marco").addEventListener("click", ()=>{
    if(count >= specialUnlockClicks && !specialButton.classList.contains("show")){
        specialButton.classList.add("show");
        alert("Hai sbloccato il pulsante speciale!");
    }
});

specialButton.addEventListener("click", () => {
    const audio = new Audio("musica1.mp3");
    audio.volume = 1;
    audio.play();
    specialButton.style.display = "none";
    document.body.innerHTML = "";
    const finalImg = document.createElement("img");
    finalImg.src = "ThreadAssolutoFinale.jpeg";
    finalImg.style.position = "fixed";
    finalImg.style.top = "0";
    finalImg.style.left = "0";
    finalImg.style.width = "100%";
    finalImg.style.height = "100%";
    finalImg.style.objectFit = "cover";
    finalImg.style.zIndex = "9998";
    document.body.appendChild(finalImg);
    const message = document.createElement("div");
    message.innerText = "GRAZIE PER AVER GIOCATO!";
    message.style.position = "fixed";
    message.style.top = "90px";
    message.style.left = "50%";
    message.style.transform = "translateX(-50%)";
    message.style.color = "white";
    message.style.fontSize = "3em";
    message.style.fontWeight = "bold";
    message.style.textAlign = "center";
    message.style.textShadow = "2px 2px 8px black";
    message.style.zIndex = "9999";
    document.body.appendChild(message);
});

// Inizializzazione
marco.style.backgroundImage = "url('foto.jpg')";
updateMarcoBludShape();
currentIndex = 0;
updateSlider();
checkVendingUnlock();
</script>
</body>
</html>