const PREZZO_PILOTA = 25;

const form = document.getElementById('formPrenota');
const { circuito, data, piloti, totale } = form.elements;
const listaTurni = document.getElementById('listaTurni');
const statoTurni = document.getElementById('statoTurni');
let ultimaRichiesta = 0;

function creaTurno([turno, posti]) {
    // Un turno dura 25 minuti: 18:00 finisce alle 18:25, 18:30 alle 18:55
    const fine = turno.replace(':00', ':25').replace(':30', ':55');
    const scelto = posti > 0 && turno === listaTurni.dataset.turno;
    const stato = posti === 0 ? 'Esaurito' : posti === 1 ? '1 posto rimasto' : `${posti} posti rimasti`;

    return `<li>
        <input type="radio" id="turno${turno}" name="turno" value="${turno}" required="required" ${posti === 0 ? 'disabled="disabled"' : ''} ${scelto ? 'checked="checked"' : ''} />
        <label for="turno${turno}"><span class="orarioTurno">${turno} – ${fine}</span> <span class="statoTurno ${posti > 0 && posti <= 3 ? 'pochi' : ''}">${stato}</span></label>
    </li>`;
}

async function caricaTurni() {
    const richiesta = ++ultimaRichiesta;
    listaTurni.innerHTML = '';

    if (circuito.value === '' || data.value === '') {
        statoTurni.textContent = 'Scegli circuito e data per vedere i posti liberi.';
        return;
    }

    let messaggio;
    let turni = [];

    try {
        const risposta = await fetch('turni-disponibili.php?' + new URLSearchParams({ circuito: circuito.value, data: data.value }));
        const dati = await risposta.json();

        if (risposta.ok) {
            turni = Object.entries(dati);
            const liberi = turni.filter(([, posti]) => posti > 0).length;
            messaggio = liberi === 0 ? 'Nessun turno libero in questa data.' : `Turni con posti liberi: ${liberi}.`;
        } else {
            messaggio = dati.errore;
        }
    } catch {
        messaggio = 'Non è stato possibile caricare i turni: riprova tra poco.';
    }

    // Se nel frattempo sono cambiati circuito o data, questa risposta è vecchia
    if (richiesta === ultimaRichiesta) {
        listaTurni.innerHTML = turni.map(creaTurno).join('');
        statoTurni.textContent = messaggio;
    }
}

function aggiornaTotale() {
    totale.value = (piloti.validity.valid ? piloti.value * PREZZO_PILOTA : 0) + ' €';
}

circuito.addEventListener('change', caricaTurni);
data.addEventListener('change', caricaTurni);
piloti.addEventListener('input', aggiornaTotale);

caricaTurni();
aggiornaTotale();
