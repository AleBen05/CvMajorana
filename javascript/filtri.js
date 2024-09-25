const range = document.getElementById('range');
const voto = document.getElementById('votoUscita');
const rangeM = document.getElementById('rangeM');
const votoM = document.getElementById('votoUscitaM');
const lode = document.getElementById('lode');
const lodeM = document.getElementById('lodeM');
const annoUscita = document.getElementById('annoUscita');
const annoUscitaM = document.getElementById('annoUscitaM');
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

// Sincronizzazione dell'anno di uscita desktop con l'anno di uscita mobile
annoUscita.addEventListener('input', function() {
  annoUscitaM.value = annoUscita.value;
});
annoUscitaM.addEventListener('input', function() {
  annoUscita.value = annoUscitaM.value;
});

// Sincronizzazione della checkbox "Lode" desktop con la checkbox "Lode" mobile
lode.addEventListener('input', function() {
  lodeM.checked = lode.checked;
});
lodeM.addEventListener('input', function() {
  lode.checked = lodeM.checked;
});

// Funzione per resettare i filtri
function resetFiltri() {
  document.getElementById('search').value = '';
  document.getElementById('indirizzo').selectedIndex = 0;
  range.value = 60;
  voto.innerHTML = '60';
  rangeM.value = 60;
  votoM.innerHTML = '60';
  lode.checked = false;
  lode.disabled = true;
  lodeM.checked = false;
  lodeM.disabled = true;
  annoUscita.selectedIndex = 0;
  annoUscitaM.selectedIndex = 0;

  inviaRichiesta();
}

// Event listener per i bottoni "Azzera"
azzera.addEventListener('click', function() {
  resetFiltri();
});
azzeraM.addEventListener('click', function() {
  resetFiltri();
});