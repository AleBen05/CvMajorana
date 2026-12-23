// Carica le competenze tecniche in base all'indirizzo selezionato (registrazione)
function loadCompetenze() {
  const indirizzo = document.getElementById('indirizzo').value;

  // Esegui una richiesta POST per ottenere le competenze tecniche dell'indirizzo selezionato
  fetch('./php/getCompetenze.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
    body: 'indirizzo=' + encodeURIComponent(indirizzo)
  })
    .then(function(response) {
      if (!response.ok) {
        throw new Error('Errore caricamento competenze');
      }
      return response.text();
    })
    .then(function(html) {
      // Aggiorna il contenuto delle competenze tecniche
      document.getElementById('competenzeContainer').innerHTML = html;
    })
    .catch(function(err) {
      console.error(err);
    });
}

// Avvia la logica condivisa in modalità nuovo modulo (Inglese preselezionato)
initCvFormCommon({
  certificazioniUrl: './php/getCertificazioniPerLingua.php',
  preserveSelectedCert: false,
  defaultLingua: 'Inglese',
  onReady: loadCompetenze
});
