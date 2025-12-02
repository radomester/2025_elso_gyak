<?php
require 'db.php';
$db = getDb("hirekk");

// Ellenőrzés: van-e POST adat
if (empty($_POST)) {
    header("Location: index.php");
    exit;
}

// Bemenetek ellenőrzése
$nev = $_POST['nev'] ?? '';
$szoveg = $_POST['szoveg'] ?? '';
$id = $_POST['id'] ?? '';

if (trim($nev) === '') {
    echo "Név nem lehet üres!";
    exit;
}

if (trim($szoveg) === '') {
    echo "Szöveg nem lehet üres!";
    exit;
}

if (!is_numeric($id)) {
    echo "Érvénytelen ID!";
    exit;
}

// Ellenőrzés: létezik-e ilyen hír
$result = $db->query("SELECT MAX(id) AS maxid FROM cikkek");
$maxid = $result->fetch(PDO::FETCH_ASSOC)['maxid'];

if ($id > $maxid) {
    echo "Nem létező hírhez próbálsz hozzászólni!";
    exit;
}

// Mentés az adatbázisba
$stmt = $db->prepare("INSERT INTO hozzaszolas (hozzaszolo, szöveg, hir_id) VALUES (?, ?, ?)");
$stmt->execute([$nev, $szoveg, $id]);

// Visszairányítás
header("Location: index.php");
exit;
?>
