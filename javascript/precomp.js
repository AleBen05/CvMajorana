// Carica le competenze tecniche già salvate per lo studente (area modifica)
function loadCompetenze() {
  const indirizzo = document.getElementById('indirizzo').value;
  const email = document.getElementById('emailScolastica').value;
  const body = 'indirizzo=' + encodeURIComponent(indirizzo) + '&email=' + encodeURIComponent(email);

  // Esegui una richiesta POST per ottenere le competenze tecniche con quelle già spuntate
  fetch('../php/getCompetenzeModifica.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
    body: body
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

// Avvia la logica condivisa in modalità modifica (privato.php chiama loadCompetenze dopo aver impostato l'indirizzo salvato)
initCvFormCommon({
  certificazioniUrl: './getCertificazioniPerLingua.php',
  preserveSelectedCert: true,
  defaultLingua: null,
  onReady: null
});
