
<?php
session_start();
require 'baza.php';

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$z = $pdo->prepare(
    'SELECT * FROM uzytkownicy WHERE login = :login'
);

$z->execute([
    'login' => $login
]);

$uzytkownik = $z->fetch();

    $login = $_POST['login'] ?? '';
    $haslo = $_POST['haslo'] ?? '';

    $z = $pdo->prepare(
        'SELECT * FROM uzytkownicy WHERE login = :login'
    );

    $z->execute(['login' => $login]);

    $uzytkownik = $z->fetch();

    if ($uzytkownik &&
        password_verify($haslo, $uzytkownik['haslo_hash'])) {

        $_SESSION['uzytkownik'] = $uzytkownik['login'];

        header('Location: admin.php');
        exit;

    } else {
        $blad = 'Błędny login lub hasło';
    }
}
?>

<h1>Logowanie administratora</h1>

<form method="POST">
    <input type="text" name="login" placeholder="Login" required>

    <input type="password" name="haslo" placeholder="Hasło" required>

    <button type="submit">Zaloguj</button>
</form>

<p><?= htmlspecialchars($blad) ?></p>
