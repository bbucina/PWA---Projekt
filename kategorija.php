<?php
require_once 'connect.php';

$kategorije_nazivi = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

$kategorija = isset($_GET['kategorija']) ? trim($_GET['kategorija']) : '';
if (!array_key_exists($kategorija, $kategorije_nazivi)) {
    header('Location: recepti.php');
    exit;
}

$naziv_kategorije = $kategorije_nazivi[$kategorija];
$page_title = $naziv_kategorije;

$stmt = mysqli_stmt_init($dbc);
$sql  = "SELECT id, naslov, sazetak, slika, kategorija, datum, vrijeme_pripreme, broj_porcija, tezina
         FROM recepti WHERE arhiva = 0 AND kategorija = ?
         ORDER BY datum DESC";
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 's', $kategorija);
    mysqli_stmt_execute($stmt);
    $result  = mysqli_stmt_get_result($stmt);
    $recepti = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    $recepti = [];
}

include 'includes/header.php';
?>

<div class="page-title-bar">
    <div class="wrapper">
        <h1><?php echo htmlspecialchars($naziv_kategorije); ?></h1>
        <div class="breadcrumb">
            <a href="index.php">Početna</a> › 
            <a href="recepti.php">Recepti</a> › 
            <?php echo htmlspecialchars($naziv_kategorije); ?>
        </div>
    </div>
</div>

<div class="wrapper">
    <?php if (empty($recepti)): ?>
        <div class="empty-state">
            <div class="empty-icon">🍴</div>
            <p>Nema recepata u kategoriji "<?php echo htmlspecialchars($naziv_kategorije); ?>".</p>
        </div>
    <?php else: ?>
        <div class="all-recipes-grid">
            <?php foreach ($recepti as $r): ?>
            <div class="recipe-card">
                <a href="clanak.php?id=<?php echo (int)$r['id']; ?>">
                    <?php if (!empty($r['slika']) && file_exists(UPLPATH . $r['slika'])): ?>
                        <img class="card-img" src="<?php echo UPLPATH . htmlspecialchars($r['slika']); ?>"
                             alt="<?php echo htmlspecialchars($r['naslov']); ?>">
                    <?php else: ?>
                        <div class="no-image">🍽️</div>
                    <?php endif; ?>
                </a>
                <div class="card-body">
                    <div class="card-category"><?php echo htmlspecialchars($naziv_kategorije); ?></div>
                    <a href="clanak.php?id=<?php echo (int)$r['id']; ?>" class="card-title">
                        <?php echo htmlspecialchars($r['naslov']); ?>
                    </a>
                    <div class="card-meta" style="margin-top:6px;font-size:0.82rem;color:#666;">
                        <?php echo htmlspecialchars($r['sazetak']); ?>
                    </div>
                    <div class="card-meta" style="margin-top:8px;">
                        <?php if ($r['vrijeme_pripreme'] > 0): ?>⏱ <?php echo (int)$r['vrijeme_pripreme']; ?> min &nbsp;<?php endif; ?>
                        <?php if ($r['broj_porcija'] > 0): ?>👤 <?php echo (int)$r['broj_porcija']; ?> porcija<?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
