<?php
$immagine = "ille.jpeg";
?>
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

#scoreBar {
    position: fixed;
    top: 10px;
    left: 10px;
    padding: 12px 20px;
    background: rgba(0,0,0,0.5);
    border-radius: 10px;
    font-size: 24px;
    z-index: 2000;
    user-select: none;
}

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

#btnContainer {
    position: fixed;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 3000;
}

#counterContainer {
    text-align: center;
    margin-top: 80px;
}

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

.bouncer {
    width: 100px;
    height: 100px;
    border-radius: 20px;
}

.mega {
    width: 400px;
    height: 400px;
    border-radius: 30px;
    z-index: 999;
}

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
.shakeSmall { 
    animation: shakeSmall 0.3s infinite; 
    filter: brightness(0.8);
}
</style>
</head>
<body>

<div id="scoreBar">Punti: 0</div>

<div id="btnContainer">
    <div class="topButton" id="napButton">Fai un pisolino</div>
    <div class="topButton" id="notifyButton">Notify All</div>
    <div class="topButton" id="waitButton">Wait</div>
</div>

<div id="counterContainer">
    <h1>lenzi thread notifyAll</h1>
    <div id="marco"></div>
    <div id="counter">0 clic</div>
</div>

<script>
let count = 0;
let score = 0;
let bouncers = [];
let megaList = [];
let waitMode = false;
let notifyBoost = false;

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
    document.body.appendChild(el);

    let size = 100;
    let vxOrig = (Math.random() * 4) + 2;

    let obj = {
        el: el,
        x: Math.random() * (window.innerWidth - size),
        y: -50,
        vx: notifyBoost ? vxOrig * 5 : vxOrig,
        vy: notifyBoost ? -15 - Math.random() * 10 : 0, // Se notifyBoost è attivo, parte sparata verso l'alto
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
    document.body.appendChild(el);

    let vxOrig = (Math.random()*4)+4;
    let obj = {
        el: el,
        x: Math.random() * (window.innerWidth - 400),
        y: -400,
        vx: notifyBoost ? vxOrig * 5 : vxOrig,
        vy: notifyBoost ? -10 - Math.random() * 5 : 0, // Spinta minore per i mega (sono più pesanti)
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

// NOTIFY ALL
document.getElementById("notifyButton").addEventListener("click", () => {
    notifyBoost = !notifyBoost;
    
    // Toggle classe active per feedback visivo
    document.getElementById("notifyButton").classList.toggle("active", notifyBoost);

    const speedFactor = notifyBoost ? 5 : 1;

    [...bouncers, ...megaList].forEach(o => {
        if(!o.isWaiting) { // Solo se non è in wait mode
            o.vx = o.origVX * speedFactor;
            
            // Se notifyBoost è attivo, spara verso l'alto una volta
            if (notifyBoost) {
                o.vy = -15 - Math.random() * 10; // Spinta verso l'alto forte
            } else {
                // Quando si disattiva, ripristina comportamento normale
                o.vy = 0; // Reset per farle ricominciare a cadere naturalmente
            }
            
            o.el.classList.remove("shake");
            o.el.classList.add("shake");
            setTimeout(() => o.el.classList.remove("shake"), 500);
        }
    });
});

// WAIT
document.getElementById("waitButton").addEventListener("click", () => {
    waitMode = !waitMode;
    
    // Toggle classe active per feedback visivo
    document.getElementById("waitButton").classList.toggle("active", waitMode);

    [...bouncers, ...megaList].forEach(o => {
        o.isWaiting = waitMode;
        if(waitMode) {
            // Salva la velocità corrente per ripristinarla dopo
            o.savedVX = o.vx;
            o.savedVY = o.vy;
            o.vx = 0;
            o.vy = 0;
            o.el.classList.add("shakeSmall");
        } else {
            // Ripristina la velocità (con notifyBoost se attivo)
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
        if(!o.isWaiting){
            o.x += o.vx;
            o.y += o.vy;
            o.vy += o.gravity;

            // Rimbalzo orizzontale
            if(o.x <= 0){ o.x = 0; o.vx*=-1; }
            if(o.x + o.size >= W){ o.x = W - o.size; o.vx*=-1; }

            // Rimbalzo verticale - CORRETTO
            if(o.y + o.size >= H){
                o.y = H - o.size;
                let minBounce = H / 8;
                let maxBounce = H / 2.2;
                let bounceHeight = minBounce + Math.random()*(maxBounce - minBounce);
                o.vy = -Math.sqrt(2 * o.gravity * bounceHeight);
                
                // Variazione casuale
                o.vx += (Math.random() - 0.5) * 2;
                const maxVX = 8;
                o.vx = Math.max(Math.min(o.vx, maxVX), -maxVX);
            }
            
            // RIMBALZO SUPERIORE CORRETTO - aggiungi più forza verso il basso
            if(o.y <= 0){ 
                o.y = 0; 
                // Invece di semplicemente invertire, dai una spinta verso il basso
                o.vy = Math.abs(o.vy) * 0.8; // Assicurati che sia positiva (verso il basso)
                // Oppure usa un valore fisso per assicurare il rimbalzo
                // o.vy = 2 + Math.random() * 3;
                
                // Variazione casuale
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
            
            // RIMBALZO SUPERIORE CORRETTO anche per mega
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
</script>
</body>
</html>