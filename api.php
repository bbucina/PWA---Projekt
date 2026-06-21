<?php
require_once 'connect.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$kategorije_nazivi = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

if (isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = mysqli_stmt_init($dbc);
    $sql  = "SELECT r.id, r.naslov, r.sazetak, r.sadrzaj, r.slika, r.kategorija,
                    r.vrijeme_pripreme, r.broj_porcija, r.tezina, r.datum,
                    k.ime, k.prezime
             FROM recepti r
             LEFT JOIN korisnici k ON r.korisnik_id = k.id
             WHERE r.id = ? AND r.arhiva = 0";
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row    = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if ($row) {
        $row['naziv_kategorije'] = $kategorije_nazivi[$row['kategorija']] ?? $row['kategorija'];
        $row['autor'] = trim($row['ime'] . ' ' . $row['prezime']) ?: null;
        unset($row['ime'], $row['prezime']);
        echo json_encode(['status' => 'ok', 'recept' => $row], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 'greska', 'poruka' => 'Recept nije pronađen.'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

$dozvoljene = array_keys($kategorije_nazivi);
$kategorija = isset($_GET['kategorija']) && in_array($_GET['kategorija'], $dozvoljene)
              ? $_GET['kategorija'] : '';

$stmt = mysqli_stmt_init($dbc);
if ($kategorija) {
    $sql = "SELECT id, naslov, sazetak, slika, kategorija, vrijeme_pripreme, broj_porcija, tezina, datum
            FROM recepti WHERE arhiva = 0 AND kategorija = ?
            ORDER BY datum DESC";
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $kategorija);
    }
} else {
    $sql = "SELECT id, naslov, sazetak, slika, kategorija, vrijeme_pripreme, broj_porcija, tezina, datum
            FROM recepti WHERE arhiva = 0
            ORDER BY datum DESC";
    mysqli_stmt_prepare($stmt, $sql);
}

mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$recepti = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

foreach ($recepti as &$r) {
    $r['naziv_kategorije'] = $kategorije_nazivi[$r['kategorija']] ?? $r['kategorija'];
    $r['url'] = 'clanak.php?id=' . $r['id'];
}

echo json_encode([
    'status'    => 'ok',
    'ukupno'    => count($recepti),
    'recepti'   => $recepti,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
?>
