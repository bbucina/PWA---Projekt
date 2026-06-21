<?php
require_once 'connect.php';

$kategorije_nazivi = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

$tezine_nazivi = [
    'lako'    => 'Lako',
    'srednje' => 'Srednje',
    'tesko'   => 'Teško',
];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: recepti.php');
    exit;
}

$stmt = mysqli_stmt_init($dbc);
$sql  = "SELECT r.*, k.ime, k.prezime 
         FROM recepti r 
         LEFT JOIN korisnici k ON r.korisnik_id = k.id
         WHERE r.id = ? AND r.arhiva = 0";
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result  = mysqli_stmt_get_result($stmt);
    $recept  = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$recept) {
    header('Location: recepti.php');
    exit;
}

$page_title = $recept['naslov'];
include 'includes/header.php';
?>

<div class="wrapper">
    <article class="article-wrapper">

        <div class="article-category">
            <a href="kategorija.php?kategorija=<?php echo htmlspecialchars($recept['kategorija']); ?>"
               style="color:#e03c2a;">
                <?php echo htmlspecialchars($kategorije_nazivi[$recept['kategorija']] ?? $recept['kategorija']); ?>
            </a>
        </div>

        <h1 class="article-title"><?php echo htmlspecialchars($recept['naslov']); ?></h1>

        <div class="article-meta">
            <?php if ($recept['ime']): ?>
                Autor: <?php echo htmlspecialchars($recept['ime'] . ' ' . $recept['prezime']); ?> &nbsp;·&nbsp;
            <?php endif; ?>
            Objavljeno: <?php echo date('d.m.Y.', strtotime($recept['datum'])); ?>
        </div>

        <?php if ($recept['vrijeme_pripreme'] > 0 || $recept['broj_porcija'] > 0 || $recept['tezina']): ?>
        <div class="recipe-details">
            <?php if ($recept['vrijeme_pripreme'] > 0): ?>
            <div class="detail-item">
                <div class="detail-label">Priprema</div>
                <div class="detail-value">⏱ <?php echo (int)$recept['vrijeme_pripreme']; ?> min</div>
            </div>
            <?php endif; ?>
            <?php if ($recept['broj_porcija'] > 0): ?>
            <div class="detail-item">
                <div class="detail-label">Porcija</div>
                <div class="detail-value">👤 <?php echo (int)$recept['broj_porcija']; ?></div>
            </div>
            <?php endif; ?>
            <?php if (!empty($recept['tezina'])): ?>
            <div class="detail-item">
                <div class="detail-label">Težina</div>
                <div class="detail-value">
                    <?php echo htmlspecialchars($tezine_nazivi[$recept['tezina']] ?? $recept['tezina']); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($recept['slika']) && file_exists(UPLPATH . $recept['slika'])): ?>
            <img class="article-image" 
                 src="<?php echo UPLPATH . htmlspecialchars($recept['slika']); ?>"
                 alt="<?php echo htmlspecialchars($recept['naslov']); ?>">
        <?php endif; ?>

        <?php if (!empty($recept['sazetak'])): ?>
        <div class="article-summary">
            <?php echo nl2br(htmlspecialchars($recept['sazetak'])); ?>
        </div>
        <?php endif; ?>

        <div class="article-content">
            <?php
            $paragraphs = explode("\n", trim($recept['sadrzaj']));
            foreach ($paragraphs as $p) {
                if (trim($p) !== '') {
                    echo '<p>' . htmlspecialchars(trim($p)) . '</p>';
                }
            }
            ?>
        </div>

        <?php if (isset($_SESSION['razina']) && $_SESSION['razina'] > 0): ?>
        <div style="margin-top:30px;padding-top:20px;border-top:1px solid #eee;">
            <a href="administrator.php" class="btn btn-secondary" style="margin-right:10px;">Uredi / Briši</a>
        </div>
        <?php endif; ?>

    </article>
</div>

<?php include 'includes/footer.php'; ?>
