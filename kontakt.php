<?php
$page_title = 'Kontakt';

$greska = '';
$uspjeh = '';
$ime    = '';
$email  = '';
$poruka = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime    = trim($_POST['ime']    ?? '');
    $email  = trim($_POST['email'] ?? '');
    $poruka = trim($_POST['poruka'] ?? '');

    if (empty($ime) || empty($email) || empty($poruka)) {
        $greska = 'Molimo ispunite sva polja.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $greska = 'Unesite ispravnu e-mail adresu.';
    } else {
        $xml_file = 'data/kontakt_poruke.xml';
        if (!is_dir('data')) {
            mkdir('data', 0755, true);
        }

        if (file_exists($xml_file)) {
            $xml = simplexml_load_file($xml_file);
        } else {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><poruke></poruke>');
        }

        $poruka_el = $xml->addChild('poruka');
        $poruka_el->addChild('ime',    htmlspecialchars($ime));
        $poruka_el->addChild('email',  htmlspecialchars($email));
        $poruka_el->addChild('tekst',  htmlspecialchars($poruka));
        $poruka_el->addChild('datum',  date('Y-m-d H:i:s'));

        $xml->asXML($xml_file);

        $uspjeh = 'Hvala! Vaša poruka je zaprimljena.';
        $ime = $email = $poruka = '';
    }
}

include 'includes/header.php';
?>

<div class="page-title-bar">
    <div class="wrapper">
        <h1>Kontakt</h1>
        <div class="breadcrumb"><a href="index.php">Početna</a> › Kontakt</div>
    </div>
</div>

<div class="wrapper">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;align-items:start;">

        <div class="form-page" style="max-width:100%;">
            <h1>Pošaljite nam poruku</h1>
            <div class="form-subtitle">Sva polja su obavezna.</div>

            <?php if ($greska): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($greska); ?></div>
            <?php endif; ?>
            <?php if ($uspjeh): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($uspjeh); ?></div>
            <?php endif; ?>

            <form method="POST" action="kontakt.php" autocomplete="off">

                <div class="form-group">
                    <label for="ime">Ime i prezime</label>
                    <input type="text" name="ime" id="ime" 
                           value="<?php echo htmlspecialchars($ime); ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email">E-mail adresa</label>
                    <input type="email" name="email" id="email" 
                           value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="poruka">Poruka</label>
                    <textarea name="poruka" id="poruka" rows="5" required><?php echo htmlspecialchars($poruka); ?></textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Pošalji poruku</button>
                </div>

            </form>
        </div>

        <div class="content-page" style="max-width:100%;">
            <h1>Informacije</h1>
            <p class="lead">Uvijek smo tu za vaša pitanja i prijedloge.</p>
            <p><strong>E-mail:</strong><br>
               <a href="mailto:info@kuharica.hr" style="color:#e03c2a;">info@kuharica.hr</a>
            </p>
            <p style="margin-top:20px;"><strong>Radno vrijeme:</strong><br>
               Ponedjeljak – Petak: 9:00 – 17:00
            </p>
            <p style="margin-top:20px;"><strong>Lokacija:</strong><br>
            </p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2781.0177203728263!2d16.0415388!3d45.8109035!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4766790020667469%3A0xa9a20d6e234405b1!2sTehni%C4%8Dko%20veleu%C4%8Dili%C5%A1te%20u%20Zagrebu%20(TVZ)%20-%20INRO!5e0!3m2!1shr!2shr!4v1782068754026!5m2!1shr!2shr" width="350" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
