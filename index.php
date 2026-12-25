<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>Голосування</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="result.php" method="post">
        <p>Ваша улюблена мова програмування</p>
        <label><input type="radio" name="lang" value="0" required>
            C++</label><br>
        <label><input type="radio" name="lang" value="1"> PHP</label><br>
        <label><input type="radio" name="lang" value="2"> Java</label><br>
        <input type="submit" value="Vote!">
    </form>
    <p><a href="result.php">Переглянути результати</a></p>
</body>
</html>
