// Logica condivisa tra modulo.php (module.js) e php/privato.php (precomp.js)
const regioneSelect = document.getElementById('regione');
const provinciaSelect = document.getElementById('provincia');
const range = document.getElementById('votoUscita');
const rangeV = document.getElementById('rangeV');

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

let certificazioniPerLingua = null;

function aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect, preserveSelected) {
  if (!certificazioniLinguaSelect) {
    return;
  }

  const linguaSelezionata = linguaSelect.value;
  const previousValue = preserveSelected ? certificazioniLinguaSelect.value : '';
  certificazioniLinguaSelect.dataset.linguaSelezionataPrecedente = linguaSelezionata;
  certificazioniLinguaSelect.dataset.selectedValue = previousValue;
  certificazioniLinguaSelect.innerHTML = '';

  let opzioneDisponibile = false;
  if (certificazioniPerLingua && Object.prototype.hasOwnProperty.call(certificazioniPerLingua, linguaSelezionata)) {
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
    const option = document.createElement('option');
    option.textContent = 'Nessuna';
    option.value = 'Nessuna';
    certificazioniLinguaSelect.appendChild(option);
  }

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

  checkOther(certificazioniLinguaSelect);
}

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

function toggleRemoveButtons(selector) {
  const removeButtons = document.querySelectorAll(selector);
  const display = removeButtons.length > 1 ? 'block' : 'none';
  removeButtons.forEach(function(button) {
    button.style.display = display;
  });
}

function toggleRemoveExperienceBtnVisibility() {
  toggleRemoveButtons('.removeExperienceBtn');
}

function toggleRemovePercorsoBtnVisibility() {
  toggleRemoveButtons('.removePercorsoBtn');
}

function toggleRemoveCompetenzaBtnVisibility() {
  toggleRemoveButtons('.removeCompetenzaBtn');
}

function bloccaAltriCampi() {
  const universitaSelects = document.querySelectorAll('.universita');

  universitaSelects.forEach(function(select) {
    const percorso = select.closest('.percorsoStudi');
    const facoltaInput = percorso.querySelector('.facoltaUniversita');
    const statusSelect = percorso.querySelector('.statusUniversita');

    if (select.value === 'Nessuna') {
      facoltaInput.value = '';
      facoltaInput.setAttribute('readonly', 'readonly');
      facoltaInput.removeAttribute('required');

      statusSelect.value = '';
      statusSelect.setAttribute('readonly', 'readonly');
      statusSelect.removeAttribute('required');
      statusSelect.disabled = true;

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
      facoltaInput.removeAttribute('readonly');
      facoltaInput.setAttribute('required', 'required');

      statusSelect.removeAttribute('readonly');
      statusSelect.setAttribute('required', 'required');
      statusSelect.disabled = false;

      const hiddenInput = percorso.querySelector('.hiddenStatusInput');
      if (hiddenInput) {
        hiddenInput.remove();
      }
    }
  });
}

function initCvFormCommon(options) {
  const certificazioniUrl = options.certificazioniUrl;
  const preserveSelectedCert = Boolean(options.preserveSelectedCert);
  const defaultLingua = options.defaultLingua || null;
  const onReady = typeof options.onReady === 'function' ? options.onReady : null;

  fetch(certificazioniUrl)
    .then(function(response) {
      if (!response.ok) {
        throw new Error('Errore caricamento certificazioni');
      }
      return response.json();
    })
    .then(function(data) {
      certificazioniPerLingua = data;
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

  document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
    linguaSelect.addEventListener('change', function() {
      const certificazioniLinguaSelect = this
        .closest('.competenzaLinguistica')
        .querySelector('.form-select[name="certificazioniLingua[]"]');
      aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect, false);
    });
  });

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

  if (regioneSelect && provinciaSelect) {
    regioneSelect.addEventListener('change', function() {
      const province = provincePerRegione[this.value] || [];
      provinciaSelect.innerHTML = '';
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
  }

  if (range && rangeV) {
    range.addEventListener('input', function() {
      rangeV.textContent = range.value;
      const lodeField = document.getElementById('lode');
      if (!lodeField) {
        return;
      }
      if (range.value === '100') {
        lodeField.disabled = false;
      } else {
        lodeField.checked = false;
        lodeField.disabled = true;
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    if (regioneSelect) {
      regioneSelect.dispatchEvent(new Event('change'));
    }

    if (defaultLingua) {
      document.querySelectorAll('.form-select[name="lingua[]"]').forEach(function(linguaSelect) {
        const defaultOpt = linguaSelect.querySelector('option[value="' + defaultLingua + '"]');
        if (defaultOpt) {
          defaultOpt.selected = true;
        }
      });
    }

    if (onReady) {
      onReady();
    }
    bloccaAltriCampi();

    document.querySelectorAll('.removeExperienceBtn').forEach(function(button) {
      button.addEventListener('click', function() {
        button.closest('.esperienzaLavorativa').remove();
        toggleRemoveExperienceBtnVisibility();
      });
    });

    document.querySelectorAll('.removePercorsoBtn').forEach(function(button) {
      button.addEventListener('click', function() {
        button.closest('.percorsoStudi').remove();
        toggleRemovePercorsoBtnVisibility();
      });
    });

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

  const addExperienceBtn = document.querySelector('.addExperienceBtn');
  if (addExperienceBtn) {
    addExperienceBtn.addEventListener('click', function() {
      const container = document.getElementById('esperienzaLavorativaContainer');
      const newExperience = container.querySelector('.esperienzaLavorativa').cloneNode(true);
      container.appendChild(newExperience);

      const removeButton = newExperience.querySelector('.removeExperienceBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newExperience.remove();
        toggleRemoveExperienceBtnVisibility();
      });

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

  const addPercorsoBtn = document.querySelector('.addPercorsoBtn');
  if (addPercorsoBtn) {
    addPercorsoBtn.addEventListener('click', function() {
      const container = document.getElementById('percorsoStudiContainer');
      const newPercorsoStudi = container.querySelector('.percorsoStudi').cloneNode(true);
      container.appendChild(newPercorsoStudi);

      const removeButton = newPercorsoStudi.querySelector('.removePercorsoBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newPercorsoStudi.remove();
        toggleRemovePercorsoBtnVisibility();
      });

      newPercorsoStudi.querySelector('.universita').value = 'Nessuna';
      newPercorsoStudi.querySelector('.facoltaUniversita').value = '';
      newPercorsoStudi.querySelector('.statusUniversita').value = 'Laurea in corso';

      toggleRemovePercorsoBtnVisibility();
      bloccaAltriCampi();
    });
  }

  const addCompetenzaBtn = document.querySelector('.addCompetenzaBtn');
  if (addCompetenzaBtn) {
    addCompetenzaBtn.addEventListener('click', function() {
      const container = document.querySelector('.competenzeLinguisticheContainer');
      const newCompetenzaLinguistica = container.querySelector('.competenzaLinguistica').cloneNode(true);
      container.appendChild(newCompetenzaLinguistica);

      const removeButton = newCompetenzaLinguistica.querySelector('.removeCompetenzaBtn');
      removeButton.style.display = 'block';
      removeButton.addEventListener('click', function() {
        newCompetenzaLinguistica.remove();
        toggleRemoveCompetenzaBtnVisibility();
      });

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

      linguaSelect.addEventListener('change', function() {
        aggiornaCertificazioniLinguaInBlocco(this, certificazioniLinguaSelect, false);
      });

      aggiornaCertificazioniLinguaInBlocco(linguaSelect, certificazioniLinguaSelect, false);
      toggleRemoveCompetenzaBtnVisibility();
    });
  }
}
