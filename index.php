<?php
require_once 'connect.php';
$page_title = 'Početna';
include 'includes/header.php';

$kategorije = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

$recepti_po_kategoriji = [];
foreach ($kategorije as $slug => $naziv) {
    $stmt = mysqli_stmt_init($dbc);
    $sql  = "SELECT id, naslov, sazetak, slika, kategorija, datum, vrijeme_pripreme, broj_porcija 
             FROM recepti 
             WHERE kategorija = ? AND arhiva = 0 
             ORDER BY datum DESC 
             LIMIT 4";
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $slug);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $recepti_po_kategoriji[$slug] = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="wrapper">

    <?php foreach ($kategorije as $slug => $naziv): ?>
        <?php if (!empty($recepti_po_kategoriji[$slug])): ?>
        <section class="homepage-section">
            <h2><?php echo htmlspecialchars($naziv); ?></h2>
            <div class="recipe-grid">
                <?php foreach ($recepti_po_kategoriji[$slug] as $r): ?>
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
                        <div class="card-category"><?php echo htmlspecialchars($naziv); ?></div>
                        <a href="clanak.php?id=<?php echo (int)$r['id']; ?>" class="card-title">
                            <?php echo htmlspecialchars($r['naslov']); ?>
                        </a>
                        <?php if ($r['vrijeme_pripreme'] > 0): ?>
                        <div class="card-meta">⏱ <?php echo (int)$r['vrijeme_pripreme']; ?> min</div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php
    $ukupno = mysqli_fetch_row(mysqli_query($dbc, "SELECT COUNT(*) FROM recepti WHERE arhiva = 0"));
    if ($ukupno[0] == 0):
    ?>
    <div class="empty-state">
        <div class="empty-icon">🍴</div>
        <p>Još nema recepata. <a href="unos.php" style="color:#e03c2a;">Dodaj prvi recept!</a></p>
    </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
