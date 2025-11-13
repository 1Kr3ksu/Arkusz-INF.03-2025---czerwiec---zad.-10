<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="index.php" method="post">
        <label for="imie">Imię:</label><br>
        <input type="text" id="imie" name="imie" required><br><br>

        <label for="nazwisko">Nazwisko:</label><br>
        <input type="text" id="nazwisko" name="nazwisko" required><br><br>

        <label for="wiek">Wiek:</label><br>
        <input type="number" id="wiek" name="wiek" min="1" required><br><br>

        <label for="kurs">Rodzaj kursu:</label><br>
        <input type="submit" value="Dodaj dane">
    </form>

</body>
<?php
$conn->close();
?>

</html>