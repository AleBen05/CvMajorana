// Logica condivisa tra modulo.php (module.js) e php/privato.php (precomp.js)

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
  Lombardia: ['Milano', 'Bergamo', 'Brescia', 'Como', 'Cremona', 'Lecco', 'Lodi', 'Mantova', 'Monza e della Brianza', 'Pavia', 'Sondrio', 'Varese'],
  Marche: ['Ancona', 'Ascoli Piceno', 'Fermo', 'Macerata', 'Pesaro e Urbino'],
  Molise: ['Campobasso', 'Isernia'],
  Piemonte: ['Torino', 'Alessandria', 'Asti', 'Biella', 'Cuneo', 'Novara', 'Vercelli'],
  Puglia: ['Bari', 'Barletta-Andria-Trani', 'Brindisi', 'Foggia', 'Lecce', 'Taranto'],
  Sardegna: ['Cagliari', 'Nuoro', 'Oristano', 'Sassari', 'Sud Sardegna'],
  Sicilia: ['Agrigento', 'Caltanissetta', 'Catania', 'Enna', 'Messina', 'Palermo', 'Ragusa', 'Siracusa', 'Trapani'],
  Toscana: ['Arezzo', 'Firenze', 'Grosseto', 'Livorno', 'Lucca', 'Massa-Carrara', 'Pisa', 'Pistoia', 'Prato', 'Siena'],
  'Trentino Alto Adige': ['Trento', 'Bolzano'],
  Umbria: ['Perugia', 'Terni'],
  "Valle D'Aosta": ['Aosta'],
  Veneto: ['Belluno', 'Padova', 'Rovigo', 'Treviso', 'Venezia', 'Verona', 'Vicenza']
};

// Variabile per memorizzare le certificazioni linguistiche caricate dal server
let certificazioniPerLingua = null;

// Funzione per aggiornare le opzioni della select delle certificazioni linguistiche in un blocco specifico
function aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect, preserveSelected) {
  // Verifica se l'elemento certificazioniLinguaSelect esiste
  if (!certificazioniLinguaSelect) {
    return;
  }

  // Ottieni il valore della lingua selezionata nel blocco specifico
  const linguaSelezionata = linguaSelect.value;
  // Salva l'eventuale valore già selezionato (utile in modalità modifica/precomp)
  const previousValue = preserveSelected ? certificazioniLinguaSelect.value : '';
  certificazioniLinguaSelect.dataset.linguaSelezionataPrecedente = linguaSelezionata;
  certificazioniLinguaSelect.dataset.selectedValue = previousValue;

  // Rimuovi tutte le opzioni precedenti
  certificazioniLinguaSelect.innerHTML = '';

  // Variabile per tracciare se la vecchia opzione è disponibile nella nuova lingua
  let opzioneDisponibile = false;

  // Verifica se la lingua selezionata ha certificazioni associate
  if (certificazioniPerLingua && Object.prototype.hasOwnProperty.call(certificazioniPerLingua, linguaSelezionata)) {
    // Aggiungi le nuove opzioni corrispondenti alla lingua selezionata
    certificazioniPerLingua[linguaSelezionata].forEach(function(certificazione) {
      const option = document.createElement('option');
      option.textContent = certificazione;
      option.value = certificazione;
      certificazioniLinguaSelect.appendChild(option);
      if (certificazione === previousValue) {
        opzioneDisponibile = true;
      }
    });
  } else {
    // Se la lingua selezionata non ha certificazioni associate, aggiungi un'opzione di default
    const option = document.createElement('option');
    option.textContent = 'Nessuna';
    option.value = 'Nessuna';
    certificazioniLinguaSelect.appendChild(option);
  }

  // Ripristina la selezione precedente oppure ripiega su "Altro" / "Nessuna"
  if (preserveSelected && previousValue) {
    if (opzioneDisponibile) {
      certificazioniLinguaSelect.value = previousValue;
    } else {
      const altroOpt = certificazioniLinguaSelect.querySelector('option[value="Altro"]');
      if (altroOpt) {
        altroOpt.selected = true;
      }
    }
  } else {
    const nessunaOpt = certificazioniLinguaSelect.querySelector('option[value="Nessuna"]');
    if (nessunaOpt) {
      nessunaOpt.selected = true;
    }
  }

  // Aggiorna la visibilità del campo libero "Altre certificazioni"
  checkOther(certificazioniLinguaSelect);
}

// Funzione per controllare se è stata selezionata l'opzione "Altro" e visualizzare il campo "altreCertificazioni"
function checkOther(select) {
  const container = select.closest('.competenzaLinguistica');
  if (!container) {
    return;
  }
  const altroLabel = container.querySelector('.altreCertificazioniLabel');
  const altro = container.querySelector('.altreCertificazioni');
  if (select.value === 'Altro') {
    altroLabel.style.display = 'block';
    altro.style.display = 'block';
  } else {
    altroLabel.style.display = 'none';
    altro.style.display = 'none';
  }
}

// Funzione generica per gestire la visibilità dei pulsanti "-" in base al numero di righe
function toggleRemoveButtons(selector) {
  const removeButtons = document.querySelectorAll(selector);
  const display = removeButtons.length > 1 ? 'block' : 'none';
  removeButtons.forEach(function(button) {
    button.style.display = display;
  });
}

// Gestione visibilità pulsante "-" per esperienze lavorative
function toggleRemoveExperienceBtnVisibility() {
  toggleRemoveButtons('.removeExperienceBtn');
}

// Gestione visibilità pulsante "-" per percorsi universitari
function toggleRemovePercorsoBtnVisibility() {
  toggleRemoveButtons('.removePercorsoBtn');
}

// Gestione visibilità pulsante "-" per competenze linguistiche
function toggleRemoveCompetenzaBtnVisibility() {
  toggleRemoveButtons('.removeCompetenzaBtn');
}

// Funzione per bloccare gli altri campi quando l'università è impostata su "Nessuna"
function bloccaAltriCampi() {
  const universitaSelects = document.querySelectorAll('.universita');

  universitaSelects.forEach(function(select) {
    const percorso = select.closest('.percorsoStudi');
    const facoltaInput = percorso.querySelector('.facoltaUniversita');
    const statusSelect = percorso.querySelector('.statusUniversita');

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
      let hiddenInput = percorso.querySelector('.hiddenStatusInput');
      if (!hiddenInput) {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'statusUniversita[]';
        hiddenInput.classList.add('hiddenStatusInput');
        hiddenInput.value = '';
        percorso.appendChild(hiddenInput);
      }
    } else {
      // Abilita e imposta i requisiti dei campi facoltà e status
      facoltaInput.removeAttribute('readonly');
      facoltaInput.setAttribute('required', 'required');

      statusSelect.removeAttribute('readonly');
      statusSelect.setAttribute('required', 'required');
      statusSelect.disabled = false;
      // Ripristina un valore valido se la tendina era stata svuotata selezionando "Nessuna"
      if (!statusSelect.value) {
        const defaultStatusOpt = statusSelect.querySelector('option[value="Laurea in corso"]');
        if (defaultStatusOpt) {
          defaultStatusOpt.selected = true;
        } else if (statusSelect.options.length > 0) {
          statusSelect.selectedIndex = 0;
        }
      }

      // Rimuove il campo nascosto se il select è attivo
      const hiddenInput = percorso.querySelector('.hiddenStatusInput');
      if (hiddenInput) {
        hiddenInput.remove();
      }
    }
  });
}

// Ripulisce eventuali classi/messaggi di errore clonati da una riga precedente
function pulisciStatoValidazioneBlocco(blocco) {
  blocco.querySelectorAll('.is-invalid, .is-valid').forEach(function(el) {
    el.classList.remove('is-invalid', 'is-valid');
    if (typeof el.setCustomValidity === 'function') {
      el.setCustomValidity('');
    }
  });
  blocco.querySelectorAll('.invalid-feedback').forEach(function(fb) {
    fb.style.display = '';
  });
}

// Inizializza la logica comune dei form CV (registrazione e modifica)
function initCvFormCommon(options) {
  const certificazioniUrl = options.certificazioniUrl;
  const preserveSelectedCert = Boolean(options.preserveSelectedCert);
  const defaultLingua = options.defaultLingua || null;
  const onReady = typeof options.onReady === 'function' ? options.onReady : null;

  // Imposta subito l'eventuale lingua predefinita prima di caricare le certificazioni (evita race condition)
  if (defaultLingua) {
    document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
      const defaultOpt = linguaSelect.querySelector('option[value="' + defaultLingua + '"]');
      if (defaultOpt) {
        defaultOpt.selected = true;
      }
    });
  }

  // Carica le certificazioni linguistiche dal server al caricamento della pagina
  fetch(certificazioniUrl)
    .then(function(response) {
      if (!response.ok) {
        throw new Error('Errore caricamento certificazioni');
      }
      return response.json();
    })
    .then(function(data) {
      // Memorizza le certificazioni linguistiche nella variabile globale
      certificazioniPerLingua = data;
      // Aggiorna le select delle certificazioni dopo il caricamento completato
      document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
        const certificazioniLinguaSelect = linguaSelect
          .closest('.competenzaLinguistica')
          .querySelector('.form-select[name="certificazioniLingua[]"]');
        aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect, preserveSelectedCert);
      });
    })
    .catch(function(err) {
      console.error(err);
    });

  // Event listener per il cambio nella select della lingua
  document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
    linguaSelect.addEventListener('change', function() {
      const certificazioniLinguaSelect = this
        .closest('.competenzaLinguistica')
        .querySelector('.form-select[name="certificazioniLingua[]"]');
      aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect, false);
    });
  });

  // Sincronizza il campo hidden pcto[] con la rispettiva checkbox e gestisce il cambio università
  document.addEventListener('change', function(event) {
    if (event.target && event.target.classList.contains('pcto')) {
      const hidden = event.target.closest('.form-check').querySelector('.pctoHidden');
      if (hidden) {
        hidden.value = event.target.checked ? '1' : '0';
      }
    } else if (event.target && event.target.classList.contains('universita')) {
      bloccaAltriCampi();
    }
  });

  // Event listener per il cambio nella select della regione
  if (regioneSelect && provinciaSelect) {
    regioneSelect.addEventListener('change', function() {
      // Ottieni le province corrispondenti alla regione selezionata
      const province = provincePerRegione[this.value] || [];
      // Rimuovi tutte le opzioni precedenti
      provinciaSelect.innerHTML = '';
      // Aggiungi le nuove opzioni
      province.forEach(function(provincia) {
        const option = document.createElement('option');
        option.textContent = provincia;
        option.value = provincia;
        provinciaSelect.appendChild(option);
      });
      // Preseleziona Bergamo se presente (Lombardia)
      const bergamoOption = provinciaSelect.querySelector('option[value="Bergamo"]');
      if (bergamoOption) {
        bergamoOption.selected = true;
      }
    });
  }

  // Event listener per il cambio del range di voto
  if (range && rangeV) {
    range.addEventListener('input', function() {
      rangeV.textContent = range.value;
      const lodeField = document.getElementById('lode');
      if (!lodeField) {
        return;
      }
      if (range.value === '100') {
        // Abilita il campo lode solo con voto 100
        lodeField.disabled = false;
      } else {
        // Disabilita e deseleziona la checkbox lode
        lodeField.checked = false;
        lodeField.disabled = true;
      }
    });
  }

  // Inizializzazione elementi al caricamento completo del DOM
  document.addEventListener('DOMContentLoaded', function() {
    // Simula un evento di cambio nella select della regione per popolare le province
    if (regioneSelect) {
      regioneSelect.dispatchEvent(new Event('change'));
    }

    // Imposta l'eventuale lingua predefinita e riallinea le certificazioni se già caricate
    if (defaultLingua) {
      document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
        const defaultOpt = linguaSelect.querySelector('option[value="' + defaultLingua + '"]');
        if (defaultOpt && !defaultOpt.selected) {
          defaultOpt.selected = true;
          if (certificazioniPerLingua) {
            const certSel = linguaSelect.closest('.competenzaLinguistica').querySelector('.form-select[name="certificazioniLingua[]"]');
            aggiornaCertificazioniLinguaInBlocco(linguaSelect, certSel, false);
          }
        }
      });
    }

    // Esegue il callback specifico della pagina (es. loadCompetenze)
    if (onReady) {
      onReady();
    }
    bloccaAltriCampi();

    // Aggiungi event listener per i pulsanti "-" esistenti (esperienze)
    document.querySelectorAll('.removeExperienceBtn').forEach(function(button) {
      button.addEventListener('click', function() {
        button.closest('.esperienzaLavorativa').remove();
        toggleRemoveExperienceBtnVisibility();
      });
    });

    // Aggiungi event listener per i pulsanti "-" esistenti (percorsi universitari)
    document.querySelectorAll('.removePercorsoBtn').forEach(function(button) {
      button.addEventListener('click', function() {
        button.closest('.percorsoStudi').remove();
        toggleRemovePercorsoBtnVisibility();
      });
    });

    // Aggiungi event listener per i pulsanti "-" esistenti (competenze linguistiche)
    document.querySelectorAll('.removeCompetenzaBtn').forEach(function(button) {
      button.addEventListener('click', function() {
        button.closest('.competenzaLinguistica').remove();
        toggleRemoveCompetenzaBtnVisibility();
      });
    });

    toggleRemoveExperienceBtnVisibility();
    toggleRemovePercorsoBtnVisibility();
    toggleRemoveCompetenzaBtnVisibility();
  });

  // Aggiunta dinamica di una nuova riga esperienza lavorativa
  const addExperienceBtn = document.querySelector('.addExperienceBtn');
  if (addExperienceBtn) {
    addExperienceBtn.addEventListener('click', function() {
      // Clona il blocco per l'esperienza lavorativa
      const container = document.getElementById('esperienzaLavorativaContainer');
      const newExperience = container.querySelector('.esperienzaLavorativa').cloneNode(true);
      // Aggiungi il nuovo blocco clonato al container
      container.appendChild(newExperience);

      // Mostra il pulsante "-" nel nuovo blocco clonato
      const removeButton = newExperience.querySelector('.removeExperienceBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newExperience.remove();
        toggleRemoveExperienceBtnVisibility();
      });

      // Reset dei campi nel nuovo blocco clonato
      pulisciStatoValidazioneBlocco(newExperience);
      newExperience.querySelector('.azienda').value = '';
      newExperience.querySelector('.dataInizio').value = '';
      newExperience.querySelector('.dataFine').value = '';
      const pctoCheckbox = newExperience.querySelector('.pcto');
      const pctoHidden = newExperience.querySelector('.pctoHidden');
      if (pctoCheckbox) pctoCheckbox.checked = true;
      if (pctoHidden) pctoHidden.value = '1';

      toggleRemoveExperienceBtnVisibility();
    });
  }

  // Aggiunta dinamica di un nuovo percorso universitario
  const addPercorsoBtn = document.querySelector('.addPercorsoBtn');
  if (addPercorsoBtn) {
    addPercorsoBtn.addEventListener('click', function() {
      // Clona il blocco per il percorso di studi universitario
      const container = document.getElementById('percorsoStudiContainer');
      const newPercorsoStudi = container.querySelector('.percorsoStudi').cloneNode(true);
      // Aggiungi il nuovo blocco clonato al container
      container.appendChild(newPercorsoStudi);

      // Mostra il pulsante "-" nel nuovo blocco clonato
      const removeButton = newPercorsoStudi.querySelector('.removePercorsoBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newPercorsoStudi.remove();
        toggleRemovePercorsoBtnVisibility();
      });

      // Reset dei campi nel nuovo blocco clonato
      pulisciStatoValidazioneBlocco(newPercorsoStudi);
      newPercorsoStudi.querySelector('.universita').value = 'Nessuna';
      newPercorsoStudi.querySelector('.facoltaUniversita').value = '';
      newPercorsoStudi.querySelector('.statusUniversita').value = 'Laurea in corso';

      toggleRemovePercorsoBtnVisibility();
      bloccaAltriCampi();
    });
  }

  // Aggiunta dinamica di una nuova competenza linguistica
  const addCompetenzaBtn = document.querySelector('.addCompetenzaBtn');
  if (addCompetenzaBtn) {
    addCompetenzaBtn.addEventListener('click', function() {
      // Clona il blocco per le competenze linguistiche
      const container = document.querySelector('.competenzeLinguisticheContainer');
      const newCompetenzaLinguistica = container.querySelector('.competenzaLinguistica').cloneNode(true);
      // Aggiungi il nuovo blocco clonato al container
      container.appendChild(newCompetenzaLinguistica);

      // Mostra il pulsante "-" nel nuovo blocco clonato
      const removeButton = newCompetenzaLinguistica.querySelector('.removeCompetenzaBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newCompetenzaLinguistica.remove();
        toggleRemoveCompetenzaBtnVisibility();
      });

      // Reset del campo libero "altre certificazioni" e stato validazione
      pulisciStatoValidazioneBlocco(newCompetenzaLinguistica);
      const linguaSelect = newCompetenzaLinguistica.querySelector('.form-select[name="lingua[]"]');
      const certificazioniLinguaSelect = newCompetenzaLinguistica.querySelector('.form-select[name="certificazioniLingua[]"]');
      const altraInput = newCompetenzaLinguistica.querySelector('.altreCertificazioni');
      const altraLabel = newCompetenzaLinguistica.querySelector('.altreCertificazioniLabel');

      if (altraInput) {
        altraInput.value = '';
        altraInput.style.display = 'none';
      }
      if (altraLabel) {
        altraLabel.style.display = 'none';
      }

      // Aggiungi event listener per il cambiamento nella select della lingua
      linguaSelect.addEventListener('change', function() {
        aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect, false);
      });

      // Aggiorna le certificazioni iniziali per la lingua selezionata
      aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect, false);
      toggleRemoveCompetenzaBtnVisibility();
    });
  }
}
