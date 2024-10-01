<?php
// Connessione al database e inclusione dei dati di configurazione
include "config.php";

// Verifica se sono stati inviati dati tramite POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Decodifica i dati JSON inviati
    $data = json_decode(file_get_contents("php://input"), true);
    
    // Estrai i valori dei campi
    $votoUscita = $data['votoUscita'];
    $annoUscita = $data['annoUscita'];
    $lode = $data['lode'];
    $indirizzo = $data['indirizzo'];
    $search = $data['search'];

    // Connessione al database
    $conn = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if (!$conn) {
        die("Connessione al database fallita: " . mysqli_connect_error());
    }

    // Costruisci la query SQL per selezionare i dati degli studenti in base ai criteri di filtro
    $sql = "SELECT email, nome, cognome, votoMaturita, lode, annoUscita FROM studenti WHERE votoMaturita >= '$votoUscita' AND annoUscita LIKE '$annoUscita' AND indirizzoScolastico LIKE '$indirizzo'";

    // Aggiungi la condizione per la colonna "lode" solo se è stata fornita un'opzione di filtro
    if ($lode === 'true') {
        $sql .= " AND lode = 1";
    }
    
    // Aggiungi la condizione di ricerca se è stato fornito un valore di ricerca
    if (!empty($search)) {
        $searchTerms = explode(" ", $search);
        $searchCondition = "";
        foreach ($searchTerms as $term) {
            if ($searchCondition !== "") {
                $searchCondition .= " AND ";
            }
            $searchCondition .= "(nome LIKE '%$term%' OR cognome LIKE '%$term%')";
        }
        $sql .= " AND ($searchCondition)";
    }

    // Esegui la query
    $results = mysqli_query($conn, $sql);

    // Verifica se ci sono risultati
    if (mysqli_num_rows($results) > 0) {
        $contId = 0;
        // Stampa i risultati come elementi di accordion
        while($mainRow = mysqli_fetch_assoc($results)) {
            echo '<div class="accordion-item">';
            echo '<h2 class="accordion-header">';
            echo '<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse'.$contId.'" aria-expanded="false" aria-controls="collapse'.$contId.'">';
            echo '<span class="col-5">'.$mainRow["nome"].' '.$mainRow["cognome"].'</span>';
            echo '<span class="col-3">'.$mainRow["votoMaturita"].'/100';
            if($mainRow["lode"] == 1)
                echo ' con lode';
            echo '</span>';
            echo '<span class="col-3">'.$mainRow["annoUscita"].'</span>';
            echo '</button>';
            echo '</h2>';
            echo '<div id="collapse'.$contId.'" class="accordion-collapse collapse">';
            echo '<div class="accordion-body">';
            $email = $mainRow["email"];
                include "./viewInfoStudent.php";
            echo '</div>';
            echo '</div>';
            echo '</div>';
            $contId++;
        }
    } else {
        echo "Nessun risultato trovato.";
    }

    // Chiudi la connessione al database
    mysqli_close($conn);
}
?>
