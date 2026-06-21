<?php
require_once 'connect.php';
session_start();

if (!isset($_SESSION['korisnik_id'])) {
    header('Location: prijava.php');
    exit;
}

$ima_prava = (isset($_SESSION['razina']) && $_SESSION['razina'] > 0);

if (!$ima_prava) {
    $page_title = 'Administracija';
    include 'includes/header.php';
    ?>
    <div class="wrapper">
        <div class="alert alert-error" style="margin-top:20px;">
            <?php echo htmlspecialchars($_SESSION['korisnik_ime']); ?>, nemate dovoljna prava za pristup administratorskoj stranici.
        </div>
        <p style="font-family:Arial;margin-top:16px;">
            <a href="index.php" class="btn btn-secondary">← Početna stranica</a>
        </p>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

define('UPLPATH_ADMIN', 'uploads/');

$kategorije_nazivi = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

$greska = '';
$uspjeh = '';

if (isset($_POST['delete'])) {
    $del_id = (int)$_POST['id'];
    if ($del_id > 0) {
        $stmt = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt, "SELECT slika FROM recepti WHERE id = ?")) {
            mysqli_stmt_bind_param($stmt, 'i', $del_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $stara_slika);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);
            if (!empty($stara_slika) && file_exists(UPLPATH_ADMIN . $stara_slika)) {
                unlink(UPLPATH_ADMIN . $stara_slika);
            }
        }
        $stmt2 = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt2, "DELETE FROM recepti WHERE id = ?")) {
            mysqli_stmt_bind_param($stmt2, 'i', $del_id);
            mysqli_stmt_execute($stmt2);
            mysqli_stmt_close($stmt2);
            $uspjeh = 'Recept je uspješno obrisan.';
        }
    }
}

if (isset($_POST['update'])) {
    $upd_id           = (int)$_POST['id'];
    $naslov           = trim($_POST['naslov']   ?? '');
    $sazetak          = trim($_POST['sazetak']  ?? '');
    $sadrzaj          = trim($_POST['sadrzaj']  ?? '');
    $kategorija       = trim($_POST['kategorija']       ?? '');
    $vrijeme_pripreme = (int)($_POST['vrijeme_pripreme'] ?? 0);
    $broj_porcija     = (int)($_POST['broj_porcija']     ?? 0);
    $tezina           = trim($_POST['tezina']   ?? '');
    $arhiva           = isset($_POST['arhiva']) ? 1 : 0;

    $stmtS = mysqli_stmt_init($dbc);
    $stara_slika = '';
    if (mysqli_stmt_prepare($stmtS, "SELECT slika FROM recepti WHERE id = ?")) {
        mysqli_stmt_bind_param($stmtS, 'i', $upd_id);
        mysqli_stmt_execute($stmtS);
        mysqli_stmt_bind_result($stmtS, $stara_slika);
        mysqli_stmt_fetch($stmtS);
        mysqli_stmt_close($stmtS);
    }

    $nova_slika = $stara_slika;
    if (isset($_FILES['slika']) && $_FILES['slika']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo   = new finfo(FILEINFO_MIME_TYPE);
        $mime    = $finfo->file($_FILES['slika']['tmp_name']);
        if (in_array($mime, $allowed) && $_FILES['slika']['size'] <= 5 * 1024 * 1024) {
            $ext        = pathinfo($_FILES['slika']['name'], PATHINFO_EXTENSION);
            $nova_slika = uniqid('recept_') . '.' . strtolower($ext);
            if (move_uploaded_file($_FILES['slika']['tmp_name'], UPLPATH_ADMIN . $nova_slika)) {
                if (!empty($stara_slika) && file_exists(UPLPATH_ADMIN . $stara_slika)) {
                    unlink(UPLPATH_ADMIN . $stara_slika);
                }
            } else {
                $nova_slika = $stara_slika;
            }
        }
    }

    $stmtU = mysqli_stmt_init($dbc);
    $sql   = "UPDATE recepti SET naslov=?, sazetak=?, sadrzaj=?, slika=?, kategorija=?,
              vrijeme_pripreme=?, broj_porcija=?, tezina=?, arhiva=? WHERE id=?";
    if (mysqli_stmt_prepare($stmtU, $sql)) {
        mysqli_stmt_bind_param($stmtU, 'sssssiiiii',
            $naslov, $sazetak, $sadrzaj, $nova_slika, $kategorija,
            $vrijeme_pripreme, $broj_porcija, $tezina, $arhiva, $upd_id);
        if (mysqli_stmt_execute($stmtU)) {
            $uspjeh = 'Recept je uspješno izmijenjen.';
        } else {
            $greska = 'Greška pri izmjeni recepta.';
        }
        mysqli_stmt_close($stmtU);
    }
}

$result  = mysqli_query($dbc, "SELECT * FROM recepti ORDER BY datum DESC");
$recepti = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

$page_title = 'Administracija';
include 'includes/header.php';
?>

<div class="page-title-bar">
    <div class="wrapper">
        <h1>Administracija recepata</h1>
        <div class="breadcrumb"><a href="index.php">Početna</a> › Admin</div>
    </div>
</div>

<div class="wrapper">

    <?php if ($greska): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($greska); ?></div>
    <?php endif; ?>
    <?php if ($uspjeh): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($uspjeh); ?></div>
    <?php endif; ?>

    <p style="font-family:Arial;font-size:0.85rem;color:#666;margin-bottom:24px;">
        Ukupno recepata: <strong><?php echo count($recepti); ?></strong> &nbsp;|&nbsp;
        <a href="unos.php" style="color:#e03c2a;">+ Dodaj novi recept</a>
    </p>

    <?php if (empty($recepti)): ?>
        <div class="empty-state"><div class="empty-icon">🍴</div><p>Nema recepata.</p></div>
    <?php else: ?>

    <?php foreach ($recepti as $r): ?>
    <div class="admin-form-row">
        <h3>
            <?php echo htmlspecialchars($r['naslov']); ?>
            <span style="font-size:0.75rem;font-weight:400;color:#888;margin-left:10px;">
                ID: <?php echo $r['id']; ?> | 
                <?php echo htmlspecialchars($kategorije_nazivi[$r['kategorija']] ?? $r['kategorija']); ?> |
                <?php echo $r['arhiva'] ? '<span style="color:#b00;">Arhivirano</span>' : '<span style="color:green;">Vidljivo</span>'; ?>
            </span>
        </h3>

        <form method="POST" action="administrator.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Naziv recepta</label>
                    <input type="text" name="naslov" value="<?php echo htmlspecialchars($r['naslov']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategorija</label>
                    <select name="kategorija">
                        <?php foreach ($kategorije_nazivi as $k => $naziv): ?>
                        <option value="<?php echo $k; ?>" <?php echo $r['kategorija'] === $k ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($naziv); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Kratki opis</label>
                <textarea name="sazetak" rows="2"><?php echo htmlspecialchars($r['sazetak']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Upute za pripremu</label>
                <textarea name="sadrzaj" rows="5"><?php echo htmlspecialchars($r['sadrzaj']); ?></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label>Vrijeme (min)</label>
                    <input type="number" name="vrijeme_pripreme" value="<?php echo (int)$r['vrijeme_pripreme']; ?>" min="0">
                </div>
                <div class="form-group">
                    <label>Porcija</label>
                    <input type="number" name="broj_porcija" value="<?php echo (int)$r['broj_porcija']; ?>" min="0">
                </div>
                <div class="form-group">
                    <label>Težina</label>
                    <select name="tezina">
                        <option value="">–</option>
                        <option value="lako"    <?php echo $r['tezina'] == 'lako'    ? 'selected' : ''; ?>>Lako</option>
                        <option value="srednje" <?php echo $r['tezina'] == 'srednje' ? 'selected' : ''; ?>>Srednje</option>
                        <option value="tesko"   <?php echo $r['tezina'] == 'tesko'   ? 'selected' : ''; ?>>Teško</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>
                    Nova slika (ostavite prazno za zadržavanje stare)
                    <?php if (!empty($r['slika']) && file_exists(UPLPATH_ADMIN . $r['slika'])): ?>
                        <img src="<?php echo UPLPATH_ADMIN . htmlspecialchars($r['slika']); ?>" 
                             style="width:80px;height:55px;object-fit:cover;margin-left:10px;vertical-align:middle;">
                    <?php endif; ?>
                </label>
                <input type="file" name="slika" accept="image/*">
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="arhiva" <?php echo $r['arhiva'] ? 'checked' : ''; ?>>
                    Arhiviraj
                </label>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" name="update" value="1" class="btn btn-secondary">Izmjeni</button>
                <button type="reset" class="btn btn-reset">Poništi</button>
                <button type="submit" name="delete" value="1" class="btn btn-danger"
                        onclick="return confirm('Sigurno želite obrisati ovaj recept?')">Briši</button>
                <a href="clanak.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-secondary" 
                   style="padding:11px 18px;font-size:0.78rem;">Pogledaj</a>
            </div>
        </form>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
