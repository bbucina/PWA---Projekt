<?php
require_once 'connect.php';
session_start();

if (isset($_SESSION['korisnik_id'])) {
    header('Location: index.php');
    exit;
}

$greska      = '';
$kor_ime_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kor_ime = trim($_POST['korisnicko_ime'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';

    if (empty($kor_ime) || empty($lozinka)) {
        $greska = 'Unesite korisničko ime i lozinku.';
    } else {
        $kor_ime_val = $kor_ime;

        $stmt = mysqli_stmt_init($dbc);
        $sql  = "SELECT id, ime, prezime, lozinka, razina FROM korisnici WHERE korisnicko_ime = ?";
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 's', $kor_ime);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                mysqli_stmt_bind_result($stmt, $id, $ime, $prezime, $hash, $razina);
                mysqli_stmt_fetch($stmt);

                if (password_verify($lozinka, $hash)) {
                    $_SESSION['korisnik_id']  = $id;
                    $_SESSION['korisnik_ime'] = $ime;
                    $_SESSION['razina']       = $razina;
                    header('Location: administrator.php');
                    exit;
                } else {
                    $greska = 'Pogrešno korisničko ime ili lozinka.';
                }
            } else {
                $greska = 'Korisnik nije pronađen. <a href="registracija.php">Registrirajte se</a>.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$page_title = 'Prijava';
include 'includes/header.php';
?>

<div class="wrapper">
    <div class="form-page">
        <h1>Prijava</h1>
        <div class="form-subtitle">Prijavite se kako biste dodavali i uređivali recepte.</div>

        <?php if ($greska): ?>
            <div class="alert alert-error"><?php echo $greska; ?></div>
        <?php endif; ?>

        <form method="POST" action="prijava.php">

            <div class="form-group">
                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" name="korisnicko_ime" id="korisnicko_ime"
                       value="<?php echo htmlspecialchars($kor_ime_val); ?>" 
                       required autofocus autocomplete="username">
            </div>

            <div class="form-group">
                <label for="lozinka">Lozinka</label>
                <input type="password" name="lozinka" id="lozinka" 
                       required autocomplete="current-password">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Prijavi se</button>
            </div>

            <p style="font-family:Arial;font-size:0.85rem;color:#666;margin-top:10px;">
                Nemate račun? <a href="registracija.php" style="color:#e03c2a;">Registrirajte se</a>.
            </p>

        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
