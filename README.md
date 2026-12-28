\# Mondo Succoso



Gioco clicker per browser in HTML, CSS e JavaScript puro. Clicchi il personaggio centrale, accumuli punti e li spendi per sbloccare immagini, musica, video, snack e altro, mentre lo schermo si riempie di personaggi che rimbalzano.



Non richiede installazioni, librerie, build o PHP.



\## Avvio



Apri `https://threadanticofinale.gamer.free/?i=2` con un browser moderno.



\## Come si gioca



Ogni clic sul personaggio vale \*\*10 punti\*\* e fa comparire un personaggio che rimbalza a schermo. Ogni raggiungimento di \*\*50 clic e multipli\*\*, compare un personaggio gigante.



\### Negozio



| Cosa | Costo in punti | Effetto |

|---|---|---|

| Immagini | 500, 1000, 1500, 2000, 2500 | Cambia il personaggio |

| Blud (ultima immagine) | 3210 | Personaggio con regole speciali |

| OST 2–10 | da 500 a 4000 | Nuovi brani (la prima è gratis) |

| Video | 3000 | Sblocca il filmato di gameplay |

| Distributore | 5000 | Permette di comprare snack |

| Snack | 2000 | Snack casuale: moltiplicatore da x1 a x6 per 30 secondi |

| Pulsante panico | 2000 | Suona un effetto per 3 secondi |



La musica parte spenta: si attiva dal negozio OST, che si apre con \*\*Orchestratore\*\*.



\### Blud



Con Blud selezionato i clic non danno punti finché non si trasforma, a \*\*50\*\* o un multiplo di \*\*50\*\* clic. Una volta trasformato, per 20 secondi i click valgono \*\*30\*\* punti (moltiplicati per l'eventuale snack), con musica ed effetti dedicati.



\### Pulsanti in alto



| Pulsante | Funzione |

|---|---|

| Orchestratore | Apre il negozio OST |

| Fai un pisolino | Toglie tutti i personaggi che rimbalzano |

| Notify All | Li scuote finché lo tieni premuto |

| Wait | Li blocca; premendo di nuovo ripartono |



\### Sblocchi a clic



| Clic | Cosa succede |

|---|---|

| 69 | Compare il banner scorrevole (al clic successivo) |

| 150 | \*\*Metodo di noi altri\*\*: +200 clic e +1000 punti, ricarica di 120 secondi, fa apparire personaggi speciali |

| 10000 | Pulsante speciale che porta al finale |



I progressi \*\*non vengono salvati\*\*: ricaricando la pagina si riparte da zero.



\## Struttura



```

mondo-succoso/

└── sito/                il sito da pubblicare

&#x20;   ├── index.html

&#x20;   ├── css/stile.css

&#x20;   ├── js/

&#x20;   │   ├── config.js    prezzi, tempi e soglie

&#x20;   │   ├── gioco.js     punti, clic, pulsanti, Blud, finale

&#x20;   │   ├── negozi.js    immagini, video, distributore, panico

&#x20;   │   ├── musica.js    negozio OST

&#x20;   │   └── rimbalzi.js  animazione dei personaggi su canvas

&#x20;   ├── img/

&#x20;   ├── audio/

&#x20;   └── video/

```



\## Configurazione



I valori del gioco si modificano in `sito/js/config.js`.



Per provare il gioco rapidamente imposta `const PROVA = true;`: costi e soglie si abbassano.



I prezzi delle immagini sono invece in `js/negozi.js`, e i 10 punti per clic in `js/gioco.js`.



\## Crediti e licenze



Immagini di pubblico dominio e liberamente utilizzabili (trovate tutte su internet).



