function loadCompetenze() {
  const indirizzo = document.getElementById('indirizzo').value;
  const email = document.getElementById('emailScolastica').value;
  const body = 'indirizzo=' + encodeURIComponent(indirizzo) + '&email=' + encodeURIComponent(email);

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
      document.getElementById('competenzeContainer').innerHTML = html;
    })
    .catch(function(err) {
      console.error(err);
    });
}

initCvFormCommon({
  certificazioniUrl: './getCertificazioniPerLingua.php',
  preserveSelectedCert: true,
  defaultLingua: null,
  onReady: loadCompetenze
});
