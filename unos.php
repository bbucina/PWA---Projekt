<?php
require_once 'connect.php';
session_start();

if (!isset($_SESSION['korisnik_id'])) {
    header('Location: prijava.php');
    exit;
}

$kategorije_nazivi = [
    'dorucak' => 'Doručak',
    'rucak'   => 'Ručak',
    'vecera'  => 'Večera',
    'desert'  => 'Deserti',
];

$tezine = ['lako' => 'Lako', 'srednje' => 'Srednje', 'tesko' => 'Teško'];

$page_title = 'Unos recepta';
include 'includes/header.php';
?>

<div class="page-title-bar">
    <div class="wrapper">
        <h1>Unos novog recepta</h1>
        <div class="breadcrumb"><a href="index.php">Početna</a> › Unos recepta</div>
    </div>
</div>

<div class="wrapper">
    <div class="form-page" style="max-width:780px;">

        <form method="POST" action="skripta.php" enctype="multipart/form-data" autocomplete="off">

            <div class="form-group">
                <label for="naslov">Naziv recepta *</label>
                <input type="text" name="naslov" id="naslov" required autofocus>
            </div>

            <div class="form-group">
                <label for="sazetak">Kratki opis / sažetak *</label>
                <textarea name="sazetak" id="sazetak" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label for="sadrzaj">Upute za pripremu * <span style="color:#888;font-weight:400;">(korak po korak)</span></label>
                <textarea name="sadrzaj" id="sadrzaj" rows="8" required></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group">
                    <label for="kategorija">Kategorija *</label>
                    <select name="kategorija" id="kategorija" required>
                        <option value="">– Odaberi –</option>
                        <?php foreach ($kategorije_nazivi as $k => $naziv): ?>
                        <option value="<?php echo $k; ?>"><?php echo htmlspecialchars($naziv); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tezina">Težina pripreme</label>
                    <select name="tezina" id="tezina">
                        <option value="">– Odaberi –</option>
                        <?php foreach ($tezine as $k => $naziv): ?>
                        <option value="<?php echo $k; ?>"><?php echo htmlspecialchars($naziv); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="vrijeme_pripreme">Vrijeme pripreme (min)</label>
                    <input type="number" name="vrijeme_pripreme" id="vrijeme_pripreme" value="0" min="0" max="9999">
                </div>
                <div class="form-group">
                    <label for="broj_porcija">Broj porcija</label>
                    <input type="number" name="broj_porcija" id="broj_porcija" value="0" min="0" max="100">
                </div>
            </div>

            <div class="form-group">
                <label for="slika">Slika recepta <span style="color:#888;font-weight:400;">(JPG, PNG, max 5 MB)</span></label>
                <input type="file" name="slika" id="slika" accept="image/*">
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="arhiva" id="arhiva">
                    Arhiviraj (recept neće biti vidljiv na stranici)
                </label>
            </div>

            <div class="form-group" style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary">Spremi recept</button>
                <button type="reset" class="btn btn-reset">Poništi</button>
            </div>

        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
