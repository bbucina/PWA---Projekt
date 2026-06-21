<?php
require_once 'connect.php';
session_start();

if (isset($_SESSION['korisnik_id'])) {
    header('Location: index.php');
    exit;
}

$greska   = '';
$uspjeh   = '';
$ime      = '';
$prezime  = '';
$kor_ime  = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime     = trim($_POST['ime']     ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $kor_ime = trim($_POST['korisnicko_ime'] ?? '');
    $email   = trim($_POST['email']   ?? '');
    $lozinka = $_POST['lozinka']      ?? '';
    $lozinka2= $_POST['lozinka2']     ?? '';

    if (empty($ime) || empty($prezime) || empty($kor_ime) || empty($email) || empty($lozinka)) {
        $greska = 'Molimo ispunite sva obavezna polja.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $greska = 'Unesite ispravnu e-mail adresu.';
    } elseif ($lozinka !== $lozinka2) {
        $greska = 'Lozinke se ne podudaraju.';
    } elseif (strlen($lozinka) < 6) {
        $greska = 'Lozinka mora imati najmanje 6 znakova.';
    } else {
        $stmt = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt, "SELECT id FROM korisnici WHERE korisnicko_ime = ?")) {
            mysqli_stmt_bind_param($stmt, 's', $kor_ime);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $greska = 'Korisničko ime već postoji. Odaberite drugo.';
            }
            mysqli_stmt_close($stmt);
        }

        if (empty($greska)) {
            $hash = password_hash($lozinka, PASSWORD_DEFAULT);

            $stmt2 = mysqli_stmt_init($dbc);
            $sql   = "INSERT INTO korisnici (ime, prezime, korisnicko_ime, lozinka, email, razina)
                      VALUES (?, ?, ?, ?, ?, 0)";
            if (mysqli_stmt_prepare($stmt2, $sql)) {
                mysqli_stmt_bind_param($stmt2, 'sssss', $ime, $prezime, $kor_ime, $hash, $email);
                if (mysqli_stmt_execute($stmt2)) {
                    $uspjeh = 'Registracija uspješna! Možete se <a href="prijava.php">prijaviti</a>.';
                    $ime = $prezime = $kor_ime = $email = '';
                } else {
                    $greska = 'Greška pri registraciji. Pokušajte ponovo.';
                }
                mysqli_stmt_close($stmt2);
            }
        }
    }
}

$page_title = 'Registracija';
include 'includes/header.php';
?>

<div class="wrapper">
    <div class="form-page">
        <h1>Registracija</h1>
        <div class="form-subtitle">Kreirajte račun i dodajte vlastite recepte.</div>

        <?php if ($greska): ?>
            <div class="alert alert-error"><?php echo $greska; ?></div>
        <?php endif; ?>
        <?php if ($uspjeh): ?>
            <div class="alert alert-success"><?php echo $uspjeh; ?></div>
        <?php endif; ?>

        <form method="POST" action="registracija.php" autocomplete="off">

            <div class="form-group">
                <label for="ime">Ime *</label>
                <input type="text" name="ime" id="ime" 
                       value="<?php echo htmlspecialchars($ime); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="prezime">Prezime *</label>
                <input type="text" name="prezime" id="prezime" 
                       value="<?php echo htmlspecialchars($prezime); ?>" required>
            </div>

            <div class="form-group">
                <label for="korisnicko_ime">Korisničko ime *</label>
                <input type="text" name="korisnicko_ime" id="korisnicko_ime" 
                       value="<?php echo htmlspecialchars($kor_ime); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail *</label>
                <input type="email" name="email" id="email" 
                       value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="form-group">
                <label for="lozinka">Lozinka * <span style="color:#888;font-weight:400;">(min. 6 znakova)</span></label>
                <input type="password" name="lozinka" id="lozinka" required>
            </div>

            <div class="form-group">
                <label for="lozinka2">Potvrda lozinke *</label>
                <input type="password" name="lozinka2" id="lozinka2" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Registriraj se</button>
            </div>

            <p style="font-family:Arial;font-size:0.85rem;color:#666;margin-top:10px;">
                Već imate račun? <a href="prijava.php" style="color:#e03c2a;">Prijavite se</a>.
            </p>

        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
