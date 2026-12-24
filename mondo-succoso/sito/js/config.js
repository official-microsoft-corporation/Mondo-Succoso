'use strict';
// Tutti i numeri del gioco sono qui: cambiali in questo file.

// true = costi bassi per fare i test (come la vecchia versione "PerTesting").
// Prima di caricare il sito online deve essere false.
const PROVA = false;

const CONFIG = {
    //                             test   normale
    costoVideo:          PROVA ?   1500 : 3000,
    costoDistributore:   PROVA ?   2000 : 5000,
    costoSnack:                    2000,
    secondiSnack:                  30,
    costoPanico:         PROVA ?   1000 : 2000,
    secondiPanico:                 3,
    secondiBlud:                   20,
    clicMetodo:          PROVA ?      7 : 150,
    ricaricaMetodo:      PROVA ?      2 : 120,   // secondi
    puntiMetodo:         PROVA ?   2000 : 1000,
    clicBanner:          PROVA ?      3 : 69,
    secondiBanner:       PROVA ?     30 : 60,    // durata di uno scorrimento
    clicSpeciale:        PROVA ?      5 : 10000,
    // un prezzo per ogni OST, in ordine (musicaO1, musicaO2, ...)
    prezziOst: PROVA ? [0, 500, 500, 500, 500, 500, 500, 500, 500, 500]
                     : [0, 500, 1000, 1500, 2000, 2500, 3000, 3210, 3500, 4000],
};
