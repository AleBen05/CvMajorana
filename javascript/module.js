// Ottieni riferimenti alle select
const regioneSelect = document.getElementById('regione');
const provinciaSelect = document.getElementById('provincia');
const linguaSelect = document.getElementById('lingua');
const certificazioniLinguaSelect = document.getElementById('certificazioniLingua');

// Mappa delle province per ogni regione
const provincePerRegione = {
  abruzzo: ['L\'Aquila', 'Teramo', 'Pescara', 'Chieti'],
  basilicata: ['Potenza', 'Matera'],
  calabria: ['Cosenza', 'Catanzaro', 'Crotone', 'Reggio Calabria', 'Vibo Valentia'],
  campania: ['Avellino', 'Benevento', 'Caserta', 'Napoli', 'Salerno'],
  'emilia romagna': ['Piacenza', 'Parma', 'Reggio Emilia', 'Modena', 'Ferrara', 'Ravenna', 'Forlì-Cesena', 'Bologna', 'Rimini'],
  'friuli venezia giulia': ['Udine', 'Gorizia', 'Trieste', 'Pordenone'],
  lazio: ['Viterbo', 'Rieti', 'Roma', 'Latina', 'Frosinone'],
  liguria: ['Genova', 'Imperia', 'La Spezia', 'Savona'],
  lombardia: ['Milano', 'Bergamo', 'Brescia', 'Como', 'Cremona', 'Lecco', 'Lodi', 'Mantova', 'Pavia', 'Sondrio', 'Varese'],
  marche: ['Ancona', 'Ascoli Piceno', 'Macerata', 'Pesaro e Urbino'],
  molise: ['Campobasso', 'Isernia'],
  piemonte: ['Torino', 'Alessandria', 'Asti', 'Biella', 'Cuneo', 'Novara', 'Vercelli'],
  puglia: ['Bari', 'Barletta-Andria-Trani', 'Brindisi', 'Foggia', 'Lecce', 'Taranto'],
  sardegna: ['Cagliari', 'Nuoro', 'Oristano', 'Sassari', 'Sud Sardegna'],
  sicilia: ['Agrigento', 'Caltanissetta', 'Catania', 'Enna', 'Messina', 'Palermo', 'Ragusa', 'Siracusa', 'Trapani'],
  toscana: ['Arezzo', 'Firenze', 'Grosseto', 'Livorno', 'Lucca', 'Massa-Carrara', 'Pisa', 'Pistoia', 'Prato', 'Siena'],
  'trentino alto adige': ['Trento', 'Bolzano'],
  umbria: ['Perugia', 'Terni'],
  valleDaosta: ['Aosta'],
  veneto: ['Belluno', 'Padova', 'Rovigo', 'Treviso', 'Venezia', 'Verona', 'Vicenza']
};

const certificazioniPerLingua = {
  Arabo: ['Certificazione Arabo 1', 'Certificazione Arabo 2', 'Altro'],
  Francese: ['Certificazione Francese 1', 'Certificazione Francese 2', 'Altro'],
  Hindi: ['Certificazione Hindi 1', 'Certificazione Hindi 2', 'Altro'],
  Inglese: ['Certificazione Inglese 1', 'Certificazione Inglese 2', 'Altro'],
  Italiano: ['Certificazione Italiano 1', 'Certificazione Italiano 2', 'Altro'],
  Russo: ['Certificazione Russo 1', 'Certificazione Russo 2', 'Altro'],
  Spagnolo: ['Certificazione Spagnolo 1', 'Certificazione Spagnolo 2', 'Altro'],
  Tedesco: ['Certificazione Tedesco 1', 'Certificazione Tedesco 2', 'Altro'],
};

// Aggiungi un event listener per il cambio nella select della regione
regioneSelect.addEventListener('change', function() {
  // Ottieni il valore della regione selezionata
  const regioneSelezionata = this.value;

  // Ottieni le province corrispondenti alla regione selezionata
  const province = provincePerRegione[regioneSelezionata];

  // Rimuovi tutte le opzioni precedenti
  provinciaSelect.innerHTML = '';

  // Aggiungi le nuove opzioni
  province.forEach(function(provincia) {
    const option = document.createElement('option');
    option.textContent = provincia;
    option.value = provincia;
    provinciaSelect.appendChild(option);
  });
});

// Aggiungi un event listener per il cambio nella select della regione
linguaSelect.addEventListener('change', function() {
  // Ottieni il valore della lingua selezionata
  const linguaSelezionata = this.value;

  // Ottieni le certificazioni corrispondenti alla lingua selezionata
  const certificazioni = certificazioniPerLingua[linguaSelezionata];

  // Rimuovi tutte le opzioni precedenti
  certificazioniLinguaSelect.innerHTML = '';

  // Aggiungi le nuove opzioni
  certificazioni.forEach(function(certificazione) {
    const option = document.createElement('option');
    option.textContent = certificazione;
    option.value = certificazione;
    certificazioniLinguaSelect.appendChild(option);
  });
});

// Funzione per controllare se è stata selezionata l'opzione "Altro" e visualizzare il campo "altreCertificazioni"
function checkOther(select) {
    var altroLabel = document.getElementById('altreCertificazioniLabel');
    var altro = document.getElementById('altreCertificazioni');
    if (select.value === 'Altro') {
      altroLabel.style.display = 'block';
      altro.style.display = 'block';
    } else {
      altroLabel.style.display = 'none';
      altro.style.display = 'none';
    }
}
