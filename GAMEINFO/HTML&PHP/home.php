<?php
session_start();
session_unset();
session_destroy();
// Controlla se il form di login è stato inviato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['user'])) {
    // Salva il nome nella sessione in modo sicuro
    $_SESSION['user'] = htmlspecialchars(trim($_POST['user']), ENT_QUOTES, 'UTF-8');
}
?>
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

    <?php if (isset($_SESSION['user'])): ?>
        <!-- Se sei loggato, al posto di "log in" vedi il tuo nome -->
        <a href="logout.php" class="log-in">
            <p><?php echo $_SESSION['user']; ?> (Esci)</p>
        </a>
    <?php else: ?>
        <!-- Se NON sei loggato, vedi il pulsante "log in" -->
        <a href="log-in.php" class="log-in">
            <p>log in</p>
        </a>
    <?php endif; ?>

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

</body>
</html>