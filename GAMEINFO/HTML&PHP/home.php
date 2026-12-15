<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameInfo</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/homegrafica.css">
</head>
<body>

    <a href="log-in.php" class="log-in">
        <p>log in</p>
    </a>

    <header>
        <h1>GAMEINFO</h1>
        
        <p class="sottotitolo">AGGIORNAMENTI, SCONTI, GUIDE: TUTTO QUELLO DI CUI HAI BISOGNO NEL MONDO DEL GAMING</p>
        


    </header>

    <main class="container">
        <!-- Colonna sinistra: Top 10 sopra e Top 5 sotto -->
        <div class="colonna-sinistra">
            <div class="card">
                <p>TOP 10 GIOCHI</p>
            </div>

            <div class="card">
                <p>TOP 5 GIOCHI DEL MOMENTO</p>
            </div>
        </div>

        <!-- Colonna destra: Ultime Notizie -->
        <div class="card card-notizie">
            <p>ULTIME NOTIZIE</p>
        </div>

    </main>
    
    <?php
        // Qui potrai generare dinamicamente i contenuti delle card
    ?>

</body>
</html>