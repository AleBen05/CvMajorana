// Ottieni riferimenti alle select
const regioneSelect = document.getElementById('regione');
const provinciaSelect = document.getElementById('provincia');
const linguaSelect = document.getElementById('lingua');
const certificazioniLinguaSelect = document.getElementById('certificazioniLingua');
const range = document.getElementById('votoUscita');
const rangeV = document.getElementById('rangeV');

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
  Arabo: ['Nessuna', 'Ilà', 'Altro'], //http://www.certificazionearabo.com/
  Francese: ['Nessuna', 'DALF', 'DELF', 'DILF'], //https://www.france-education-international.fr/hub/diplomes-tests
  Hindi: ['Nessuna', 'Altro'],
  Inglese: ['Nessuna', 'Cambridge KET', 'Cambridge PET', 'IELTS', 'TRINITY', 'TOEFL', 'Altro'], //https://www.ticonsiglio.com/certificazioni-lingua-inglese/
  Italiano: ['Nessuna', 'CELI', 'Altro'], //https://www.icotea.it/certificazioni-linguistiche#:~:text=Certificazione%20lingua%3A%20tedesco%20A1%2C%20A2,B1%2C%20B2%2C%20C1%2C%20C2&text=Le%20certificazioni%20TELC%2C%20oltre%20ad,lavorare%20o%20studiare%20in%20Germania.
  Russo: ['Nessuna', 'TORFL', 'Altro'], //https://www.icotea.it/russo
  Spagnolo: ['Nessuna', 'DELE', 'Altro'], //https://it.indeed.com/guida-alla-carriera/crescita-professionale/certificazioni-di-spagnolo-riconosciute-dal-miur#:~:text=Il%20Diploma%20di%20Spagnolo%20DELE,Cultura%20e%20Sport%20della%20Spagna.
  Tedesco: ['Nessuna', 'TELC', 'Altro'], //https://www.icotea.it/certificazioni-linguistiche#:~:text=Certificazione%20lingua%3A%20tedesco%20A1%2C%20A2,B1%2C%20B2%2C%20C1%2C%20C2&text=Le%20certificazioni%20TELC%2C%20oltre%20ad,lavorare%20o%20studiare%20in%20Germania.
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


const newValue = Number((range.value - range.min) * 100 / (range.max - range.min));
const newPosition = 10 - (newValue * 0.2);

range.addEventListener('input', function(){
  let newValue = Number( (range.value - range.min) * 100 / (range.max - range.min) );
  let newPosition = 10 - (newValue * 0.2);
  rangeV.innerHTML = `<div style="position: absolute; top: -50%; left: calc(0% + (200px))">${range.value}</div>`;
});

/*votoUscita.addEventListener('input', function(){
  let newValue = Number( (range.value - range.min) * 100 / (range.max - range.min) );

  //let newPosition = 10 - (Math.trunc(newValue) * 0.2);
  rangeV.innerHTML = range.value;
  //rangeV.style.left = 'calc('+Math.trunc(newValue)+'% + ('+newPosition+'px))';
});*/
