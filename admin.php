
<?php
require 'auth.php';
require 'baza.php';

// Dodawanie usługi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dodaj'])) {
$nazwa = trim($_POST['nazwa']);
$opis = trim($_POST['opis']);
$cena = (float) $_POST['cena'];

if ($nazwa === '' || $opis === '' || $cena <= 0) {
    die('Wypełnij poprawnie wszystkie pola!');
}

    $z = $pdo->prepare(
        'INSERT INTO uslugi (nazwa, opis, cena)
         VALUES (:nazwa, :opis, :cena)'
    );

    $z->execute([
    'nazwa' => $nazwa,
    'opis' => $opis,
    'cena' => $cena
]);
header('Location: admin.php');
exit;
}

// Usuwanie usługi
if (isset($_POST['usun'])) {

    $z = $pdo->prepare(
        'DELETE FROM uslugi WHERE id = :id'
    );

    $z->execute(['id' => $_POST['usun']]);
}

// Pobieranie usług
$uslugi = $pdo->query(
    'SELECT * FROM uslugi ORDER BY id DESC'
)->fetchAll(PDO::FETCH_ASSOC);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<div class="container mt-5">

    <h1 class="mb-4">Panel administratora</h1>

    <a href="wyloguj.php" class="btn btn-danger mb-3">
        Wyloguj
    </a>

    <h2>Dodaj usługę</h2>

    <form method="POST" class="mb-4">

        <input name="nazwa" class="form-control mb-2"
               placeholder="Nazwa usługi" required>

        <input name="opis" class="form-control mb-2"
               placeholder="Opis" required>

        <input name="cena" type="number" class="form-control mb-2"
               placeholder="Cena" required>

        <button type="submit" name="dodaj"
                class="btn btn-success">
            Dodaj usługę
        </button>

    </form>

    <h2>Lista usług</h2>

    <?php foreach ($uslugi as $usluga): ?>

        <div class="card p-3 mb-2">

            <strong>
                <?= htmlspecialchars($usluga['nazwa']) ?>
            </strong>

            <p>
                <?= htmlspecialchars($usluga['cena']) ?> zł
            </p>

            <form method="POST">
                <button type="submit" name="usun"
                        value="<?= $usluga['id'] ?>"
                        class="btn btn-danger">
                    Usuń
                </button>
            </form>

        </div>

    <?php endforeach; ?>

    <a href="index.php" class="btn btn-secondary mt-3">
        Powrót do strony
    </a>

</div>
