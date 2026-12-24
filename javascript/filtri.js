const range = document.getElementById('range');
const voto = document.getElementById('votoUscita');
const rangeM = document.getElementById('rangeM');
const votoM = document.getElementById('votoUscitaM');
const lode = document.getElementById('lode');
const lodeM = document.getElementById('lodeM');
const annoCheckboxes = document.querySelectorAll('#annoUscitaGroup .anno-uscita-check');
const annoCheckboxesM = document.querySelectorAll('#annoUscitaGroupM .anno-uscita-check-m');
const annoUscitaBtn = document.getElementById('annoUscitaBtn');
const annoUscitaBtnM = document.getElementById('annoUscitaBtnM');

function aggiornaLabelAnnoUscita() {
  const selezionati = Array.from(annoCheckboxes)
    .filter(function(cb) { return cb.checked; })
    .map(function(cb) { return cb.value; });

  let label = 'Tutti';
  if (annoCheckboxes.length === 0 || selezionati.length === annoCheckboxes.length) {
    label = 'Tutti';
  } else if (selezionati.length === 0) {
    label = 'Nessuno';
  } else if (selezionati.length <= 2) {
    label = selezionati.join(', ');
  } else {
    label = selezionati.length + ' anni selezionati';
  }

  if (annoUscitaBtn) annoUscitaBtn.textContent = label;
  if (annoUscitaBtnM) annoUscitaBtnM.textContent = label;
}
const statusLaureaTriennale = document.getElementById('statusLaureaTriennale');
const statusLaureaMagistrale = document.getElementById('statusLaureaMagistrale');
const statusLaureaInCorso = document.getElementById('statusLaureaInCorso');
const statusLaureaNessuna = document.getElementById('statusLaureaNessuna');
const statusLaureaTriennaleM = document.getElementById('statusLaureaTriennaleM');
const statusLaureaMagistraleM = document.getElementById('statusLaureaMagistraleM');
const statusLaureaInCorsoM = document.getElementById('statusLaureaInCorsoM');
const statusLaureaNessunaM = document.getElementById('statusLaureaNessunaM');
const ordinaPer = document.getElementById('ordinaPer');
const ordinaPerM = document.getElementById('ordinaPerM');
const raggruppaPer = document.getElementById('raggruppaPer');
const raggruppaPerM = document.getElementById('raggruppaPerM');
const azzera = document.getElementById('azzera');
const azzeraM = document.getElementById('azzeraM');

// Funzione per sincronizzare gli slider
function sincronizzaSlider(slider, valueElement, altroSlider, altroValueElement) {
  valueElement.innerHTML = slider.value;
  altroSlider.value = slider.value;
  altroValueElement.innerHTML = slider.value;

  const abilitaLode = slider.value === '100';
  lode.disabled = !abilitaLode;
  lode.checked = abilitaLode ? lode.checked : false;
  lodeM.disabled = !abilitaLode;
  lodeM.checked = abilitaLode ? lodeM.checked : false;
}

// Event listener per lo slider desktop
range.addEventListener('input', function() {
  sincronizzaSlider(range, voto, rangeM, votoM);
});

// Event listener per lo slider mobile
rangeM.addEventListener('input', function() {
  sincronizzaSlider(rangeM, votoM, range, voto);
});

// Sincronizzazione degli anni di uscita desktop ↔ mobile
annoCheckboxes.forEach(function(cb) {
  cb.addEventListener('change', function() {
    annoCheckboxesM.forEach(function(cbM) {
      if (cbM.value === cb.value) {
        cbM.checked = cb.checked;
      }
    });
    aggiornaLabelAnnoUscita();
  });
});
annoCheckboxesM.forEach(function(cbM) {
  cbM.addEventListener('change', function() {
    annoCheckboxes.forEach(function(cb) {
      if (cb.value === cbM.value) {
        cb.checked = cbM.checked;
      }
    });
    aggiornaLabelAnnoUscita();
  });
});
aggiornaLabelAnnoUscita();

// Sincronizzazione della checkbox "Lode" desktop con la checkbox "Lode" mobile
lode.addEventListener('input', function() {
  lodeM.checked = lode.checked;
});
lodeM.addEventListener('input', function() {
  lode.checked = lodeM.checked;
});

// Sincronizzazione della checklist "statusUniversita" desktop con la checklist "statusUniversita" mobile
// Funzione per sincronizzare gli status della laurea tra desktop e mobile (desktop → mobile)
function sincronizzaStatusLaureaDesktopToMobile() {
  statusLaureaTriennaleM.checked = statusLaureaTriennale.checked;
  statusLaureaMagistraleM.checked = statusLaureaMagistrale.checked;
  statusLaureaInCorsoM.checked = statusLaureaInCorso.checked;
  statusLaureaNessunaM.checked = statusLaureaNessuna.checked;
}

// Funzione per sincronizzare gli status della laurea tra mobile e desktop (mobile → desktop)
function sincronizzaStatusLaureaMobileToDesktop() {
  statusLaureaTriennale.checked = statusLaureaTriennaleM.checked;
  statusLaureaMagistrale.checked = statusLaureaMagistraleM.checked;
  statusLaureaInCorso.checked = statusLaureaInCorsoM.checked;
  statusLaureaNessuna.checked = statusLaureaNessunaM.checked;
}

// Event listener per sincronizzare gli status laurea tra desktop e mobile
statusLaureaTriennale.addEventListener('input', sincronizzaStatusLaureaDesktopToMobile);
statusLaureaMagistrale.addEventListener('input', sincronizzaStatusLaureaDesktopToMobile);
statusLaureaInCorso.addEventListener('input', sincronizzaStatusLaureaDesktopToMobile);
statusLaureaNessuna.addEventListener('input', sincronizzaStatusLaureaDesktopToMobile);

statusLaureaTriennaleM.addEventListener('input', sincronizzaStatusLaureaMobileToDesktop);
statusLaureaMagistraleM.addEventListener('input', sincronizzaStatusLaureaMobileToDesktop);
statusLaureaInCorsoM.addEventListener('input', sincronizzaStatusLaureaMobileToDesktop);
statusLaureaNessunaM.addEventListener('input', sincronizzaStatusLaureaMobileToDesktop);

// Sincronizzazione dell'ordinamento desktop con l'ordinamento mobile
if (ordinaPer && ordinaPerM) {
  ordinaPer.addEventListener('change', function() {
    ordinaPerM.value = ordinaPer.value;
  });
  ordinaPerM.addEventListener('change', function() {
    ordinaPer.value = ordinaPerM.value;
  });
}

// Sincronizzazione del raggruppamento desktop con il raggruppamento mobile
if (raggruppaPer && raggruppaPerM) {
  raggruppaPer.addEventListener('change', function() {
    raggruppaPerM.value = raggruppaPer.value;
  });
  raggruppaPerM.addEventListener('change', function() {
    raggruppaPer.value = raggruppaPerM.value;
  });
}


// Funzione per resettare i filtri
function resetFiltri() {
  document.getElementById('search').value = '';
  //document.getElementById('indirizzo').selectedIndex = 0;
  range.value = 60;
  voto.innerHTML = '60';
  rangeM.value = 60;
  votoM.innerHTML = '60';
  lode.checked = false;
  lode.disabled = true;
  lodeM.checked = false;
  lodeM.disabled = true;
  annoCheckboxes.forEach(function(cb) { cb.checked = true; });
  annoCheckboxesM.forEach(function(cbM) { cbM.checked = true; });
  aggiornaLabelAnnoUscita();
  statusLaureaTriennale.checked = true;
  statusLaureaMagistrale.checked = true;
  statusLaureaInCorso.checked = true;
  statusLaureaNessuna.checked = true;
  statusLaureaTriennaleM.checked = true;
  statusLaureaMagistraleM.checked = true;
  statusLaureaInCorsoM.checked = true;
  statusLaureaNessunaM.checked = true;
  if (ordinaPer) ordinaPer.value = 'cognome_asc';
  if (ordinaPerM) ordinaPerM.value = 'cognome_asc';
  if (raggruppaPer) raggruppaPer.value = 'nessuno';
  if (raggruppaPerM) raggruppaPerM.value = 'nessuno';

  inviaRichiesta();
}

// Event listener per i bottoni "Azzera"
azzera.addEventListener('click', function() {
  resetFiltri();
});
azzeraM.addEventListener('click', function() {
  resetFiltri();
});