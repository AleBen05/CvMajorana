<?php

    include "./config.php";

    $conn=mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);
    if(!$conn)
    {
        echo "Connessione al database fallita";
        die();
    }

    $emailPersonale = mysqli_real_escape_string($conn, strtolower($_POST['emailPersonale']));
    $email = mysqli_real_escape_string($conn, $_POST['emailScolastica']);
    $nome = mysqli_real_escape_string($conn, ucwords(strtolower($_POST['nome'])));
    $cognome = mysqli_real_escape_string($conn, ucwords(strtolower($_POST['cognome'])));
    $regione = mysqli_real_escape_string($conn, $_POST['regione']);
    $provincia = mysqli_real_escape_string($conn, $_POST['provincia']);
    $dataNascita = mysqli_real_escape_string($conn, $_POST['dataNascita']);
    $telefono = mysqli_real_escape_string($conn, $_POST['telefono']);
    $indirizzoScolastico = mysqli_real_escape_string($conn, $_POST['indirizzo']);
    $votoMaturita = mysqli_real_escape_string($conn, $_POST['votoUscita']);

    if (!empty($email))
    {
        function generateRandomString($length = 10) {
            return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
        }

        

        // Esegui la query per selezionare l'email personale dall'utente
        $sql = "SELECT emailPersonale FROM studenti WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $oldEmail = $row['emailPersonale'];
        } else {
            mysqli_close($conn);
            die("Email non trovata.");
        }

        // Esegui l'aggiornamento dei dati dello studente nel database
        $sql="UPDATE studenti SET emailPersonale='$emailPersonale', nome='$nome', cognome='$cognome', regione='$regione', provincia='$provincia', dataNascita='$dataNascita', telefono='$telefono', indirizzoScolastico='$indirizzoScolastico', votoMaturita='$votoMaturita'";
        if (isset($_POST["lode"]))
            $sql .= ", lode = 1";
        else
            $sql .= ", lode = 0";
        
        $sql.=" WHERE email='$email';";

        if(mysqli_query($conn, $sql)) {
            // Inserimento avvenuto con successo
        } else {
            echo "Errore durante l'inserimento dei dati dello studente: " . mysqli_error($conn) . "<br>";
            mysqli_close($conn);
            exit;
        }

        // Cancella le vecchie associazioni tra email e esperienze lavorative dal database
        $deleteQuery = "DELETE FROM esperienzeLavorative WHERE email = '$email'";
        mysqli_query($conn, $deleteQuery);

        // Inserisci le nuove esperienze lavorative nel database
        foreach ($_POST['azienda'] as $key => $azienda) {
            $azienda = mysqli_real_escape_string($conn, ucwords(strtolower($azienda)));
            $dataInizio = mysqli_real_escape_string($conn, $_POST['dataInizio'][$key]);
            $dataFine = mysqli_real_escape_string($conn, $_POST['dataFine'][$key]);
            $pcto = isset($_POST['pcto'][$key]) ? 1 : 0;
        
            // Esegui la query di inserimento per l'esperienza lavorativa corrente
            $sql = "INSERT INTO esperienzeLavorative (email, nomeAzienda, dataInizio, dataFine, pcto) 
                    VALUES ('$email', '$azienda', '$dataInizio', '$dataFine', $pcto)";
            
            if(mysqli_query($conn, $sql)) {
                // Inserimento avvenuto con successo
            } else {
                echo "Errore durante l'inserimento dell'esperienza lavorativa: " . mysqli_error($conn) . "<br>";
            }
        }

        // Cancella le vecchie associazioni tra email e certificazioni dal database
        $deleteQuery = "DELETE FROM ha WHERE email = '$email'";
        mysqli_query($conn, $deleteQuery);

        if(!isset($_POST['certificazione']))
            echo "vuoto";

        $certificazioni = $_POST['certificazione'];

        // Inserisci solo le certificazioni selezionate nel database
        foreach ($certificazioni as $certificazione)
        {
            $certificazione = mysqli_real_escape_string($conn, $certificazione);
            // Prepara la query di inserimento solo se la checkbox è stata selezionata
            $insertQuery = "INSERT INTO ha (email, nomeCertificazione) VALUES ('$email', '$certificazione')";
            if(mysqli_query($conn, $insertQuery)) {
                // Inserimento avvenuto con successo
            } else {
                echo "Errore durante l'aggiunta della certificazione '$certificazione': " . mysqli_error($conn) . "<br>";
            }
        }
        
        // Cancella le vecchie associazioni tra email e competenze dalla tabella "possiede"
        $deleteQuery = "DELETE FROM possiede WHERE email = '$email'";
        mysqli_query($conn, $deleteQuery);

        // Inserisci le nuove competenze possedute nel database
        foreach ($_POST['competenze'] as $competenza) {
            $nomeCompetenza = mysqli_real_escape_string($conn, $competenza);

            // Prepara la query di inserimento per ogni competenza posseduta
            $insertQuery = "INSERT INTO possiede (email, nomeCompetenza) VALUES ('$email', '$nomeCompetenza')";
            if(mysqli_query($conn, $insertQuery)) {
                // Inserimento avvenuto con successo
            } else {
                echo "Errore durante l'inserimento della competenza '$nomeCompetenza': " . mysqli_error($conn) . "<br>";
            }
        }

        // Verifica se è stato inviato un array di università
        if(isset($_POST['universita']) && is_array($_POST['universita'])) {
            // Elimina le vecchie associazioni tra email e università dal database per evitare duplicati
            $deleteQuery = "DELETE FROM frequenta WHERE email = '$email'";
            mysqli_query($conn, $deleteQuery);

            // Itera su ogni università inviata dal form
            foreach($_POST['universita'] as $key => $universita) {
                // Esegui l'operazione di inserimento per ciascuna università
                $nomeUniversita = mysqli_real_escape_string($conn, $universita);
                $facoltaUniversita = mysqli_real_escape_string($conn, ucwords(strtolower($_POST['facoltaUniversita'][$key])));
                $statusUniversita = mysqli_real_escape_string($conn, $_POST['statusUniversita'][$key]);
                
                    // Costruisci e esegui la query di inserimento
                if($nomeUniversita!="Nessuna")
                {
                    $insertQuery = "INSERT INTO frequenta (email, nomeUniversita, facoltaUniversita, statusUniversita) 
                                    VALUES ('$email', '$nomeUniversita', '$facoltaUniversita', '$statusUniversita')";
                    if(mysqli_query($conn, $insertQuery)) {
                        // Inserimento avvenuto con successo
                    } else {
                        echo "Errore durante l'inserimento dell'università: " . mysqli_error($conn) . "<br>";
                    }
                }
                    
            }
        }

        // Prima di eseguire l'inserimento delle competenze linguistiche, elimina tutte le righe con la stessa email
        $deleteQuery = "DELETE FROM parla WHERE email = '$email'";
        mysqli_query($conn, $deleteQuery);

        // Per ogni lingua fornita dal modulo
        foreach ($_POST['lingua'] as $key => $lingua) {
            // Recupera i valori per la competenza linguistica corrente
            $lingua = mysqli_real_escape_string($conn, $lingua);
            $livello = mysqli_real_escape_string($conn, $_POST['livello'][$key]);
            $certificazioniLingua = isset($_POST['certificazioniLingua'][$key]) ? mysqli_real_escape_string($conn, $_POST['certificazioniLingua'][$key]) : '';
            $altreCertificazioni = isset($_POST['altraCertificazioneLingua'][$key]) ? mysqli_real_escape_string($conn, $_POST['altraCertificazioneLingua'][$key]) : '';

            // Sostituisci il valore "Altro" con il contenuto di altreCertificazioni, se presente
            if ($certificazioniLingua === 'Altro' && !empty($altreCertificazioni)) {
                $certificazioniLingua = $altreCertificazioni;
            }

            // Inserisci i nuovi dati
            $insertQuery = "INSERT INTO parla (email, nomeLingua, livello, certificazioni) 
                            VALUES ('$email', '$lingua', '$livello', '$certificazioniLingua')";

            // Esegui la query di inserimento
            if (mysqli_query($conn, $insertQuery)) {
                // Inserimento avvenuto con successo
            } else {
                echo "Errore durante l'inserimento della competenza linguistica '$lingua': " . mysqli_error($conn) . "<br>";
            }
        }

        header("location: ../updateDati.html");

        if($oldEmail!=$emailPersonale)
        {
            $emailToken=generateRandomString(15);
            do {
                // Controlla se il token generato esiste già nel database
                $checkTokenSql = "SELECT COUNT(*) as count FROM studenti WHERE emailToken='$emailToken'";
                $checkTokenResult = mysqli_query($conn, $checkTokenSql);
        
                if ($checkTokenResult) {
                    $row = mysqli_fetch_assoc($checkTokenResult);
                    $tokenCount = $row['count'];
        
                    if ($tokenCount > 0) {
                        // Se il token esiste già, genera un nuovo token
                        $emailToken = generateRandomString(15);
                    } else {
                        $sql="UPDATE studenti SET emailToken='$emailToken' WHERE email='$email'";
                        mysqli_query($conn, $sql);
                        break;
                    }
                } else {
                    // Gestione dell'errore nel controllo del token
                    echo "Errore durante il controllo del token: " . mysqli_error($conn);
                    break;
                }
            } while (true);

            mysqli_close($conn);


            //Oggetto
            $oggetto = "Registrazione CVMajorana";

            //Corpo dell'email
            $messaggio = "Verifica la tua email cliccando questo link:\n";
            $messaggio .= "https://cvmajorana.altervista.org/php/checkMail.php?token=".$emailToken;

            // Intestazioni dell'email
            $intestazioni = "From: CVMajorana <CVMajorana@majorana.org>\r\n";
            $intestazioni .= "MIME-Version: 1.0\r\n";
            $intestazioni .= "Content-type: text/plain; charset=UTF-8\r\n";
            $intestazioni .= "Content-Language: it-IT\r\n"; // Imposta la lingua dell'email su italiano

            // Invia l'email
            if (mail($emailPersonale, $oggetto, $messaggio, $intestazioni)) {
                echo "Email inviata con successo!";
                header("location: ../email.html");
            } else {
                echo "Si è verificato un errore durante l'invio dell'email.";
            }
        }
    
    
    }
    else
    {
        echo "empty";
        header("location: ../login.php");
    }
    
?>
