// Ottieni riferimenti alle select e altri elementi
const regioneSelect = document.getElementById('regione');
const provinciaSelect = document.getElementById('provincia');
const range = document.getElementById('votoUscita');
const rangeV = document.getElementById('rangeV');

// Mappa delle province per ogni regione
const provincePerRegione = {
  Abruzzo: ["L'Aquila", 'Teramo', 'Pescara', 'Chieti'],
  Basilicata: ['Potenza', 'Matera'],
  Calabria: ['Cosenza', 'Catanzaro', 'Crotone', 'Reggio Calabria', 'Vibo Valentia'],
  Campania: ['Avellino', 'Benevento', 'Caserta', 'Napoli', 'Salerno'],
  'Emilia Romagna': ['Piacenza', 'Parma', 'Reggio Emilia', 'Modena', 'Ferrara', 'Ravenna', 'Forlì-Cesena', 'Bologna', 'Rimini'],
  'Friuli Venezia Giulia': ['Udine', 'Gorizia', 'Trieste', 'Pordenone'],
  Lazio: ['Viterbo', 'Rieti', 'Roma', 'Latina', 'Frosinone'],
  Liguria: ['Genova', 'Imperia', 'La Spezia', 'Savona'],
  Lombardia: ['Milano', 'Bergamo', 'Brescia', 'Como', 'Cremona', 'Lecco', 'Lodi', 'Mantova', 'Pavia', 'Sondrio', 'Varese'],
  Marche: ['Ancona', 'Ascoli Piceno', 'Macerata', 'Pesaro e Urbino'],
  Molise: ['Campobasso', 'Isernia'],
  Piemonte: ['Torino', 'Alessandria', 'Asti', 'Biella', 'Cuneo', 'Novara', 'Vercelli'],
  Puglia: ['Bari', 'Barletta-Andria-Trani', 'Brindisi', 'Foggia', 'Lecce', 'Taranto'],
  Sardegna: ['Cagliari', 'Nuoro', 'Oristano', 'Sassari', 'Sud Sardegna'],
  Sicilia: ['Agrigento', 'Caltanissetta', 'Catania', 'Enna', 'Messina', 'Palermo', 'Ragusa', 'Siracusa', 'Trapani'],
  Toscana: ['Arezzo', 'Firenze', 'Grosseto', 'Livorno', 'Lucca', 'Massa-Carrara', 'Pisa', 'Pistoia', 'Prato', 'Siena'],
  'Trentino Alto Adige': ['Trento', 'Bolzano'],
  Umbria: ['Perugia', 'Terni'],
  'Valle D\'Aosta': ['Aosta'],
  Veneto: ['Belluno', 'Padova', 'Rovigo', 'Treviso', 'Venezia', 'Verona', 'Vicenza']
};

// Variabile per memorizzare le certificazioni linguistiche
let certificazioniPerLingua = null;

// Funzione per caricare le certificazioni linguistiche dal server
function caricaCertificazioniLingua() {
  const xhr = new XMLHttpRequest();
  xhr.open('GET', './getCertificazioniPerLingua.php', true);
  xhr.onload = function() {
    if (this.status == 200) {
      // Memorizza le certificazioni linguistiche nella variabile
      certificazioniPerLingua = JSON.parse(this.responseText);

      // Aggiungi le certificazioni linguistiche alla select solo dopo il caricamento completato
      aggiornaCertificazioniLingua();
    }
  };
  xhr.send();
}

// Funzione per aggiornare le opzioni della select delle certificazioni linguistiche
function aggiornaCertificazioniLingua() {
  document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
    const certificazioniLinguaSelect = linguaSelect.closest('.competenzaLinguistica').querySelector('.form-select[name="certificazioniLingua[]"]');
    aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect);
  });
}

// Funzione per aggiornare le opzioni della select delle certificazioni linguistiche in un blocco specifico
function aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect) {
  // Ottieni il valore della lingua selezionata nel blocco specifico
  const linguaSelezionata = linguaSelect.value;

  // Memorizza la lingua precedente
  const linguaPrecedente = certificazioniLinguaSelect.dataset.linguaSelezionataPrecedente;

  // Aggiorna il valore della lingua selezionata corrente
  certificazioniLinguaSelect.dataset.linguaSelezionataPrecedente = linguaSelezionata;

  certificazioniLinguaSelect.dataset.selectedValue = certificazioniLinguaSelect.value;
  // Verifica se l'elemento certificazioniLinguaSelect esiste
  if (certificazioniLinguaSelect) {
    // Rimuovi tutte le opzioni precedenti
    certificazioniLinguaSelect.innerHTML = '';

    // Variabile per tracciare se la vecchia opzione è disponibile
    let opzioneDisponibile = false;

    // Verifica se la lingua selezionata ha certificazioni associate
    if (certificazioniPerLingua && certificazioniPerLingua.hasOwnProperty(linguaSelezionata)) {
      // Ottieni le certificazioni corrispondenti alla lingua selezionata
      const certificazioni = certificazioniPerLingua[linguaSelezionata];

      // Aggiungi le nuove opzioni
      certificazioni.forEach(function (certificazione) {
        const option = document.createElement('option');
        option.textContent = certificazione;
        option.value = certificazione;
        certificazioniLinguaSelect.appendChild(option);
        
        // Controlla se l'opzione precedentemente selezionata è presente tra le nuove opzioni
        if (certificazione === certificazioniLinguaSelect.dataset.selectedValue) {
          opzioneDisponibile = true;
        }
      });
    } else {
      // Se la lingua selezionata non ha certificazioni associate, aggiungi un'opzione di default
      const option = document.createElement('option');
      option.textContent = "Nessuna";
      option.value = "Nessuna";
      certificazioniLinguaSelect.appendChild(option);
    }

    if (!opzioneDisponibile && certificazioniLinguaSelect.dataset.selectedValue) {
      const altroOpt = certificazioniLinguaSelect.querySelector('option[value="Altro"]');
      if (altroOpt) altroOpt.selected = true;
    } else if (!certificazioniLinguaSelect.querySelector('option[selected]')) {
      const nessunaOpt = certificazioniLinguaSelect.querySelector('option[value="Nessuna"]');
      if (nessunaOpt) nessunaOpt.selected = true;
    }

    const valoreSelezionato = certificazioniLinguaSelect.dataset.selectedValue;
    if (valoreSelezionato) {
      for (let i = 0; i < certificazioniLinguaSelect.options.length; i++) {
        if (certificazioniLinguaSelect.options[i].value === valoreSelezionato) {
          certificazioniLinguaSelect.selectedIndex = i;
          break;
        }
      }
    }
    checkOther(certificazioniLinguaSelect);
  }
}

// Carica le certificazioni linguistiche non appena la pagina viene caricata
caricaCertificazioniLingua();

// Event listener per il cambio nella select della lingua
document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
  linguaSelect.addEventListener('change', function() {
    const certificazioniLinguaSelect = this.closest('.competenzaLinguistica').querySelector('.form-select[name="certificazioniLingua[]"]');
    aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect);
    checkOther(certificazioniLinguaSelect);
  });
});

// Sincronizza il campo hidden pcto[] con la rispettiva checkbox
document.addEventListener('change', function(event) {
  if (event.target && event.target.classList.contains('pcto')) {
    const hidden = event.target.closest('.form-check').querySelector('.pctoHidden');
    if (hidden) {
      hidden.value = event.target.checked ? '1' : '0';
    }
  }
});

// Event listener per il cambio nella select dell'università
document.addEventListener('change', function(event) {
  const target = event.target;
  if (target && target.classList.contains('universita')) {
    bloccaAltriCampi();
  }
});

// Event listener per il cambio nella select della regione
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
  const bergamoOption = provinciaSelect.querySelector('option[value="Bergamo"]');
  if (bergamoOption) {
    bergamoOption.selected = true;
  }
});

// Funzione per controllare se è stata selezionata l'opzione "Altro" e visualizzare il campo "altreCertificazioni"
function checkOther(select) {
  const altroLabel = select.closest('.competenzaLinguistica').querySelector('.altreCertificazioniLabel');
  const altro = select.closest('.competenzaLinguistica').querySelector('.altreCertificazioni');
  if (select.value === 'Altro') {
    altroLabel.style.display = 'block';
    altro.style.display = 'block';
  } else {
    altroLabel.style.display = 'none';
    altro.style.display = 'none';
  }
}

// Event listener per il cambio del range di voto
range.addEventListener('input', function(){
  rangeV.innerHTML = range.value;

  // Ottieni il riferimento al campo con id=lode
  let lodeField = document.getElementById('lode');

  if(range.value == 100) {
    // Abilita il campo e deseleziona la checkbox
    lodeField.disabled = false;
  } else {
    // Disabilita il campo e deseleziona la checkbox
    lodeField.checked = false;
    lodeField.disabled = true;
  }
});

// Simula un evento di cambio nella select della regione e della lingua al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
  const event = new Event('change');
  regioneSelect.dispatchEvent(event);
  /*document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
    linguaSelect.dispatchEvent(event);
  });
  //provinciaSelect.querySelector('option[value="Bergamo"]').selected = true;
  document.querySelectorAll('.form-select[name="certificazioniLingua[]"]').forEach(function(certificazioniLinguaSelect) {
    certificazioniLinguaSelect.querySelector('option[value="Nessuna"]').selected = true;
  });
  document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
    linguaSelect.querySelector('option[value="Inglese"]').selected = true;
  });*/

  loadCompetenze();
  bloccaAltriCampi();

  // Aggiungi event listener per i pulsanti "-" esistenti
  let removeButtonsExperience = document.querySelectorAll('.removeExperienceBtn');
  removeButtonsExperience.forEach(function(button) {
    button.addEventListener('click', function() {
      button.closest('.esperienzaLavorativa').remove();
      toggleRemoveExperienceBtnVisibility();
    });
  });

  let removeButtonsPercorso = document.querySelectorAll('.removePercorsoBtn');
  removeButtonsPercorso.forEach(function(button) {
    button.addEventListener('click', function() {
      button.closest('.percorsoStudi').remove();
      toggleRemovePercorsoBtnVisibility()
    });
  });

  let removeButtonsCompetenza = document.querySelectorAll('.removeCompetenzaBtn');
  removeButtonsCompetenza.forEach(function(button) {
    button.addEventListener('click', function() {
      button.closest('.competenzaLinguistica').remove();
      toggleRemoveCompetenzaBtnVisibility()
    });
  });

  toggleRemoveExperienceBtnVisibility();
  toggleRemovePercorsoBtnVisibility();
  toggleRemoveCompetenzaBtnVisibility();
});

document.querySelector('.addExperienceBtn').addEventListener('click', function() {
  // Clona il blocco per l'esperienza lavorativa
  let container = document.getElementById('esperienzaLavorativaContainer');
  let newExperience = container.querySelector('.esperienzaLavorativa').cloneNode(true);

  // Aggiungi il nuovo blocco clonato al container
  container.appendChild(newExperience);

  // Mostra il pulsante "-" nel nuovo blocco clonato
  let removeButton = newExperience.querySelector('.removeExperienceBtn');
  removeButton.style.display = 'block';
  removeButton.addEventListener('click', function() {
    newExperience.remove();
    toggleRemoveExperienceBtnVisibility();
  });

  // Reset dei campi nel nuovo blocco clonato
  newExperience.querySelector('.azienda').value = ''; // Reset del campo Azienda
  newExperience.querySelector('.dataInizio').value = ''; // Reset del campo Data di inizio
  newExperience.querySelector('.dataFine').value = ''; // Reset del campo Data di fine
  const pctoCheckbox = newExperience.querySelector('.pcto');
  const pctoHidden = newExperience.querySelector('.pctoHidden');
  if (pctoCheckbox) pctoCheckbox.checked = true;
  if (pctoHidden) pctoHidden.value = '1';

  toggleRemoveExperienceBtnVisibility();
});

// Funzione per gestire la visibilità del pulsante "-" in base al numero di righe
function toggleRemoveExperienceBtnVisibility() {
  let removeButtons = document.querySelectorAll('.removeExperienceBtn');
  if (removeButtons.length > 1) {
    removeButtons.forEach(function(button) {
      button.style.display = 'block'; // Mostra il pulsante "-"
    });
  } else {
    removeButtons.forEach(function(button) {
      button.style.display = 'none'; // Nascondi il pulsante "-"
    });
  }
}

document.querySelector('.addPercorsoBtn').addEventListener('click', function() {
  // Clona il blocco per il percorso di studi universitario
  let container = document.getElementById('percorsoStudiContainer');
  let newPercorsoStudi = container.querySelector('.percorsoStudi').cloneNode(true);

  // Aggiungi il nuovo blocco clonato al container
  container.appendChild(newPercorsoStudi);

  // Mostra il pulsante "-" nel nuovo blocco clonato
  let removeButton = newPercorsoStudi.querySelector('.removePercorsoBtn');
  removeButton.style.display = 'block';
  removeButton.addEventListener('click', function() {
    newPercorsoStudi.remove();
    toggleRemovePercorsoBtnVisibility();
  });

  // Reset dei campi nel nuovo blocco clonato
  newPercorsoStudi.querySelector('.universita').value = "Nessuna"; // Imposta Università su Nessuna
  newPercorsoStudi.querySelector('.facoltaUniversita').value = ''; // Reset del campo Facoltà
  newPercorsoStudi.querySelector('.statusUniversita').value = "Laurea in corso"; // Imposta Status su Laurea in corso (o un altro valore predefinito se necessario)
  
  toggleRemovePercorsoBtnVisibility();
  bloccaAltriCampi();
});

// Funzione per gestire la visibilità del pulsante "-" in base al numero di righe
function toggleRemovePercorsoBtnVisibility() {
  let removeButtons = document.querySelectorAll('.removePercorsoBtn');
  if (removeButtons.length > 1) {
    removeButtons.forEach(function(button) {
      button.style.display = 'block'; // Mostra il pulsante "-"
    });
  } else {
    removeButtons.forEach(function(button) {
      button.style.display = 'none'; // Nascondi il pulsante "-"
    });
  }
}

document.querySelector('.addCompetenzaBtn').addEventListener('click', function() {
  // Clona il blocco per le competenze linguistiche
  let container = document.querySelector('.competenzeLinguisticheContainer');
  let newCompetenzaLinguistica = container.querySelector('.competenzaLinguistica').cloneNode(true);

  // Aggiungi il nuovo blocco clonato al container
  container.appendChild(newCompetenzaLinguistica);

  // Mostra il pulsante "-" nel nuovo blocco clonato
  let removeButton = newCompetenzaLinguistica.querySelector('.removeCompetenzaBtn');
  removeButton.style.display = 'block';
  removeButton.addEventListener('click', function() {
    newCompetenzaLinguistica.remove();
    toggleRemoveCompetenzaBtnVisibility();
  });

  // Aggiungi event listener per il cambiamento nella select della lingua
  let linguaSelect = newCompetenzaLinguistica.querySelector('.form-select[name="lingua[]"]');
  let certificazioniLinguaSelect = newCompetenzaLinguistica.querySelector('.form-select[name="certificazioniLingua[]"]');
  let altraCertificazionaLinguaSelect = newCompetenzaLinguistica.querySelector('.altreCertificazioni');

  linguaSelect.addEventListener('change', function() {
    const certificazioniLinguaSelect = this.closest('.competenzaLinguistica').querySelector('.form-select[name="certificazioniLingua[]"]');
    aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect);
    checkOther(certificazioniLinguaSelect);
  });

  // Imposta il valore iniziale delle certificazioni e svuota il campo altreCertificazioni
  certificazioniLinguaSelect.value = "Nessuna"; // Assicurati che "Nessuna" esista come opzione
  altraCertificazionaLinguaSelect.value = ""; // Svuota il campo delle altre certificazioni
  altraCertificazionaLinguaSelect.style.display = 'none'; // Nascondi il campo inizialmente
  let altreCertificazioniLabel = newCompetenzaLinguistica.querySelector('.altreCertificazioniLabel');
  altreCertificazioniLabel.style.display = 'none'; // Nascondi l'etichetta inizialmente

  toggleRemoveCompetenzaBtnVisibility();
});

// Funzione per gestire la visibilità del pulsante "-" in base al numero di righe
function toggleRemoveCompetenzaBtnVisibility() {
  let removeButtons = document.querySelectorAll('.removeCompetenzaBtn');
  if (removeButtons.length > 1) {
    removeButtons.forEach(function(button) {
      button.style.display = 'block'; // Mostra il pulsante "-"
    });
  } else {
    removeButtons.forEach(function(button) {
      button.style.display = 'none'; // Nascondi il pulsante "-"
    });
  }
}

function loadCompetenze() {
  var indirizzo = document.getElementById("indirizzo").value;
  var email = document.getElementById("emailScolastica").value;

  // Esegui una richiesta AJAX POST per ottenere le competenze tecniche in base all'indirizzo selezionato
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "../php/getCompetenzeModifica.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onreadystatechange = function() {
      if (xhr.readyState == 4 && xhr.status == 200) {
          // Aggiorna il contenuto delle competenze tecniche
          document.getElementById("competenzeContainer").innerHTML = xhr.responseText;
      }
  };
  var data = "indirizzo=" + encodeURIComponent(indirizzo) + "&email=" + encodeURIComponent(email);
  xhr.send(data);
}

// Funzione per bloccare gli altri campi quando l'università è impostata su "Nessuna"
function bloccaAltriCampi() {
  const universitaSelects = document.querySelectorAll('.universita');

  universitaSelects.forEach(function(select) {
    const facoltaInput = select.closest('.percorsoStudi').querySelector('.facoltaUniversita');
    const statusSelect = select.closest('.percorsoStudi').querySelector('.statusUniversita');
      
    if (select.value === 'Nessuna') {
      // Resetta e disabilita facoltà e status
      facoltaInput.value = ''; 
      facoltaInput.setAttribute('readonly', 'readonly');
      facoltaInput.removeAttribute('required');
    
      statusSelect.value = ''; 
      statusSelect.setAttribute('readonly', 'readonly');
      statusSelect.removeAttribute('required');
      statusSelect.disabled = true;

      // Aggiunge un campo nascosto per inviare un valore vuoto
      let hiddenInput = select.closest('.percorsoStudi').querySelector('.hiddenStatusInput');
      if (!hiddenInput) {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'statusUniversita[]';
        hiddenInput.classList.add('hiddenStatusInput');
        hiddenInput.value = '';
        select.closest('.percorsoStudi').appendChild(hiddenInput);
      }
    } else {
      // Abilita e imposta i requisiti dei campi facoltà e status
      facoltaInput.removeAttribute('readonly');
      facoltaInput.setAttribute('required', 'required');
      
      statusSelect.removeAttribute('readonly');
      statusSelect.setAttribute('required', 'required');
      statusSelect.disabled = false;

      // Rimuove il campo nascosto se il select è attivo
      const hiddenInput = select.closest('.percorsoStudi').querySelector('.hiddenStatusInput');
      if (hiddenInput) {
        hiddenInput.remove();
      }
    }
  });
}