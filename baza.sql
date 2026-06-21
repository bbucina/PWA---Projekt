CREATE DATABASE IF NOT EXISTS recepti_db CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE recepti_db;

CREATE TABLE IF NOT EXISTS korisnici (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ime         VARCHAR(80)  NOT NULL,
    prezime     VARCHAR(80)  NOT NULL,
    korisnicko_ime VARCHAR(80) NOT NULL UNIQUE,
    lozinka     VARCHAR(255) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    razina      TINYINT(1)   NOT NULL DEFAULT 0,
    datum_registracije DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS recepti (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    naslov      VARCHAR(255) NOT NULL,
    sazetak     TEXT         NOT NULL,
    sadrzaj     TEXT         NOT NULL,
    slika       VARCHAR(255) DEFAULT '',
    kategorija  VARCHAR(50)  NOT NULL, 
    vrijeme_pripreme INT DEFAULT 0,
    broj_porcija    INT DEFAULT 0,
    tezina      VARCHAR(30)  DEFAULT '',
    arhiva      TINYINT(1)   NOT NULL DEFAULT 0,
    korisnik_id INT DEFAULT NULL,
    datum       DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (korisnik_id) REFERENCES korisnici(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO korisnici (ime, prezime, korisnicko_ime, lozinka, email, razina)
VALUES ('Admin', 'Kuharica', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@kuharica.hr', 1);

INSERT INTO recepti (naslov, sazetak, sadrzaj, slika, kategorija, vrijeme_pripreme, broj_porcija, tezina, arhiva) VALUES
(
    'Palačinke s Nutellom',
    'Klasične tanke palačinke punjene kremom od lješnjaka – savršen doručak za cijelu obitelj.',
    'U zdjeli pomiješajte 2 jaja, 250 ml mlijeka, 100 g brašna i prstohvat soli. Miješajte dok ne dobijete glatko tijesto bez grudica. Zagrijte tavu s malo maslaca na srednje jakoj vatri. Ulijte malu količinu tijesta i razmažite po tavi. Pecite 1-2 minute s jedne strane, zatim okrenite. Gotove palačinke premažite Nutellom i savijte. Poslužite odmah.',
    'palacinke_s_nutellom.jpg',
    'dorucak',
    20,
    4,
    'lako',
    0
),
(
    'Kremasta juha od bundeve',
    'Nježna i mirisna juha od bundeve s đumbirom i kokosovim mlijekom – savršena za hladne dane.',
    'Bundeu narežite na kockice i pecite u pećnici na 200°C oko 25 minuta. U loncu prodinstajte luk i češnjak na ulju, dodajte svježi đumbir. Dodajte pečenu bundevu i zalijte povrtnom juhom. Kuhajte 15 minuta, zatim sve izblendajte. Dodajte kokosovo mlijeko, sol i papar. Poslužite s prženim sjemenkama bundeve.',
    'kremasta_juha_od_bundeve.jpg',
    'rucak',
    45,
    4,
    'lako',
    0
),
(
    'Tjestenina Carbonara',
    'Autentična rimska carbonara – bez vrhnja, samo jaja, guanciale, pecorino i crni papar.',
    'Skuhajte špagete al dente. U tavi propržite guanciale (ili pancetu) dok ne postane hrskav. U zdjeli izmiješajte žumanjke, naribani pecorino i obilno crnog papra. Odlijte malo vode od kuhanja tjestenine. Miješajte vruće tjestenine s guanciale, sklonite s vatre i dodajte smjesu od jaja, stalno miješajući. Dodajte malo vode za kuhanje za kremoznost. Poslužite odmah.',
    'tjestenina_carbonara.jpg',
    'vecera',
    25,
    2,
    'srednje',
    0
),
(
    'Čokoladni lava muffini',
    'Topli čokoladni muffini s tekućim sredinom – desert koji će impresionirati sve goste.',
    'Rastopite čokoladu i maslac na pari. Umutite jaja i šećer u pjenu. Dodajte čokoladnu smjesu i prosijano brašno. Napunite kalupe za muffine i pecite na 200°C točno 12 minuta. Sredina mora ostati tekuća. Izvadite odmah i poslužite s sladoledom od vanilije.',
    'cokoladni_lava_muffini.jpg',
    'desert',
    25,
    4,
    'srednje',
    0
),
(
    'Avokado tost s jajetom',
    'Brz i hranjiv doručak koji je danas hit – kremasti avokado na hrskavom tostonom kruhu.',
    'Prepecite kruh na tosteru. Avokado zdrobite vilicom, dodajte limunov sok, sol i papar. Premažite kruh avokadom. Skuhajte jaje na oko (ili poširano) i stavite na vrh. Pospite čili ljuspicama i sjemenkama sezama. Poslužite odmah.',
    'avokado_tost.jpg',
    'dorucak',
    10,
    1,
    'lako',
    0
),
(
    'Grčka salata',
    'Svježa ljetna salata od povrća i feta sira – predjelo ili lagana večera.',
    'Narežite rajčice, krastavac i crvenu papriku na veće komade. Dodajte crne masline i luk narezan na kolutiće. Pospite kockicama feta sira. Začinite maslinovim uljem, origanom, solju i paprom. Poslužite odmah ili rashladite 30 minuta.',
    'grcka_salata.jpg',
    'vecera',
    15,
    4,
    'lako',
    0
);
