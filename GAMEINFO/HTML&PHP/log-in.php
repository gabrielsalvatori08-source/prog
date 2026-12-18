<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/log-ingrafica.css">
    <title>Log In - GameInfo</title>
</head>
<body>
    <h1> LOG IN </h1> 

    <form action="home.php" method="POST">
        <label for="user">NOME:</label>
        <input type="text" name="user" id="user" required>
        <br><br>
        <label for="password">PASSWORD:</label>
        <input type="password" name="password" id="password" required>
        <br><br>
        <button type="submit">ACCEDI</button>
    </form>
</body>
</html>