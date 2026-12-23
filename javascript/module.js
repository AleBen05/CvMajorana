function loadCompetenze() {
  const indirizzo = document.getElementById('indirizzo').value;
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
      document.getElementById('competenzeContainer').innerHTML = html;
    })
    .catch(function(err) {
      console.error(err);
    });
}

initCvFormCommon({
  certificazioniUrl: './php/getCertificazioniPerLingua.php',
  preserveSelectedCert: false,
  defaultLingua: 'Inglese',
  onReady: loadCompetenze
});
