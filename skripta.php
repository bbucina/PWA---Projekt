<?php
require_once 'connect.php';
session_start();

if (!isset($_SESSION['korisnik_id'])) {
    header('Location: prijava.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: unos.php');
    exit;
}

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

$greska = '';

$naslov           = trim($_POST['naslov']   ?? '');
$sazetak          = trim($_POST['sazetak']  ?? '');
$sadrzaj          = trim($_POST['sadrzaj']  ?? '');
$kategorija       = trim($_POST['kategorija']        ?? '');
$vrijeme_pripreme = (int)($_POST['vrijeme_pripreme'] ?? 0);
$broj_porcija     = (int)($_POST['broj_porcija']     ?? 0);
$tezina           = trim($_POST['tezina']   ?? '');
$arhiva           = isset($_POST['arhiva']) ? 1 : 0;
$korisnik_id      = $_SESSION['korisnik_id'];

if (empty($naslov) || empty($sazetak) || empty($sadrzaj) || empty($kategorija)) {
    $greska = 'Naslov, sažetak, sadržaj i kategorija su obavezni.';
} elseif (!array_key_exists($kategorija, $kategorije_nazivi)) {
    $greska = 'Odaberite ispravnu kategoriju.';
}

$slika = '';
if (empty($greska) && isset($_FILES['slika']) && $_FILES['slika']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($_FILES['slika']['tmp_name']);
    if (!in_array($mime, $allowed)) {
        $greska = 'Dozvoljeni formati slike: JPG, PNG, GIF, WEBP.';
    } elseif ($_FILES['slika']['size'] > 5 * 1024 * 1024) {
        $greska = 'Slika ne smije biti veća od 5 MB.';
    } else {
        $ext   = pathinfo($_FILES['slika']['name'], PATHINFO_EXTENSION);
        $slika = uniqid('recept_') . '.' . strtolower($ext);
        if (!move_uploaded_file($_FILES['slika']['tmp_name'], UPLPATH . $slika)) {
            $greska = 'Greška pri uploadu slike.';
            $slika  = '';
        }
    }
}

$novi_id = null;
if (empty($greska)) {
    $stmt = mysqli_stmt_init($dbc);
    $sql  = "INSERT INTO recepti (naslov, sazetak, sadrzaj, slika, kategorija,
                                  vrijeme_pripreme, broj_porcija, tezina, arhiva, korisnik_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 'sssssiiiii',
            $naslov, $sazetak, $sadrzaj, $slika, $kategorija,
            $vrijeme_pripreme, $broj_porcija, $tezina, $arhiva, $korisnik_id);
        if (mysqli_stmt_execute($stmt)) {
            $novi_id = mysqli_insert_id($dbc);
        } else {
            $greska = 'Greška pri dodavanju recepta u bazu.';
        }
        mysqli_stmt_close($stmt);
    }
}

$page_title = 'Pregled unesenog recepta';
include 'includes/header.php';
?>

<div class="wrapper">

<?php if ($greska): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($greska); ?></div>
    <p style="font-family:Arial;margin-top:16px;">
        <a href="unos.php" class="btn btn-secondary">← Nazad na unos</a>
    </p>

<?php else: ?>

    <article class="article-wrapper">

        <div class="article-category">
            <?php echo htmlspecialchars($kategorije_nazivi[$kategorija] ?? $kategorija); ?>
        </div>

        <h1 class="article-title"><?php echo htmlspecialchars($naslov); ?></h1>

        <div class="article-meta">
            Autor: <?php echo htmlspecialchars($_SESSION['korisnik_ime']); ?> &nbsp;·&nbsp;
            Objavljeno: <?php echo date('d.m.Y.'); ?>
        </div>

        <?php if ($vrijeme_pripreme > 0 || $broj_porcija > 0 || $tezina): ?>
        <div class="recipe-details">
            <?php if ($vrijeme_pripreme > 0): ?>
            <div class="detail-item">
                <div class="detail-label">Priprema</div>
                <div class="detail-value">⏱ <?php echo $vrijeme_pripreme; ?> min</div>
            </div>
            <?php endif; ?>
            <?php if ($broj_porcija > 0): ?>
            <div class="detail-item">
                <div class="detail-label">Porcija</div>
                <div class="detail-value">👤 <?php echo $broj_porcija; ?></div>
            </div>
            <?php endif; ?>
            <?php if ($tezina): ?>
            <div class="detail-item">
                <div class="detail-label">Težina</div>
                <div class="detail-value"><?php echo htmlspecialchars($tezine_nazivi[$tezina] ?? $tezina); ?></div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($slika) && file_exists(UPLPATH . $slika)): ?>
            <img class="article-image" src="<?php echo UPLPATH . htmlspecialchars($slika); ?>"
                 alt="<?php echo htmlspecialchars($naslov); ?>">
        <?php endif; ?>

        <div class="article-summary">
            <?php echo nl2br(htmlspecialchars($sazetak)); ?>
        </div>

        <div class="article-content">
            <?php
            foreach (explode("\n", trim($sadrzaj)) as $p) {
                if (trim($p) !== '') echo '<p>' . htmlspecialchars(trim($p)) . '</p>';
            }
            ?>
        </div>

        <div style="margin-top:30px;padding-top:20px;border-top:1px solid #eee;display:flex;gap:12px;">
            <?php if ($arhiva == 0 && $novi_id): ?>
                <a href="clanak.php?id=<?php echo $novi_id; ?>" class="btn btn-primary">Pogledaj recept</a>
            <?php endif; ?>
            <a href="unos.php" class="btn btn-secondary">Unesi novi recept</a>
            <a href="index.php" class="btn btn-reset">Početna</a>
        </div>

    </article>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
