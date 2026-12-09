---
layout: page
title: "Web aplikazioak ezartzea"
---
# Orbis Intranet – Dokumentazioa

WAE unitateko (KP1-4ordu) lanaren dokumentazioa da hau. Bertan azaltzen da nola egin ditugun WordPressen segurtasun-kopiak (bi sistema desberdin erabiliz) eta migrazioa, nola garatu dugun enpresako intraneta (saio-hasiera eta iruzkinekin), nola lotu dugun GLPIrekin eta nola kudeatu dugun kode guztia GitHuben.

## Aurkibidea

1. [Makinak eta sareko ingurunea](#1-makinak-eta-sareko-ingurunea)
2. [WordPressen segurtasun-kopiak eta migrazioa](#2-wordpressen-segurtasun-kopiak-eta-migrazioa)
3. [Intraneta](#3-intraneta)
4. [GitHub eta lanaren plangintza](#4-github-eta-lanaren-plangintza)
5. [Ebaluazio-irizpideak non dauden](#5-ebaluazio-irizpideak-non-dauden)

---

## 1. Makinak eta sareko ingurunea

Lan honetarako hiru makina birtual erabili ditugu:

| Makina | IP helbidea | Zerbitzuak | Zertarako erabili dugun |
|---|---|---|---|
| `cupsubuntu` | 192.168.10.54 | Apache (8080 portua), MySQL | Intraneta (`/var/www/html/intranet`) eta jatorrizko WordPressa |
| `wordpress` | 192.168.30.1 | Apache (80 portua), PHP, MySQL | WordPressen migrazioa jasotzeko makina |
| `jitsi` | 192.168.10.70 | Apache (8081 portua), Nginx (80/443), MariaDB | GLPI (8081 portua) eta Jitsi |

Kontuan hartu behar da `cupsubuntu` (`192.168.10.x`) eta `wordpress` (`192.168.30.x`) sare desberdinetan daudela eta ez dutela konexio zuzenik beraien artean. Horregatik, segurtasun-kopiaren fitxategiak gure ordenagailura deskargatu eta handik igo behar izan ditugu nabigatzailearen bidez.

---

## 2. WordPressen segurtasun-kopiak eta migrazioa

Segurtasun-kopiak egiteko **bi sistema desberdin** prestatu eta probatu ditugu: alde batetik, **UpdraftPlus** plugina erabiliz kopia osoa egin eta bigarren zerbitzari batera migratzea; eta bestetik, **Linuxeko komando eta script automatizatuak** (`mysqldump`, `tar` eta `cron`) erabiliz kopiak sortzea.

### 2.1 Lehen sistema: UpdraftPlus bidezko kopia eta migrazioa

Helburua `cupsubuntu` makinan geneukan WordPressaren kopia oso bat egitea eta beste sarean dagoen `wordpress` makinan leheneratzea izan da, horrela larrialdi batean webgunea beste zerbitzari batean berreskuratu daitekeela frogatzeko.

```mermaid
flowchart LR
    A["Jatorrizko makina<br/>cupsubuntu 192.168.10.54:8080<br/>WordPress"] -->|"UpdraftPlus kopia<br/>(DB, pluginak, gaiak, igoerak, bestelakoak)"| B["Gure PCa<br/>(5 fitxategiak deskargatu)"]
    B -->|"Upload backup files"| C["Helburuko makina<br/>wordpress 192.168.30.1<br/>WordPress + MySQL"]
```

#### Helburuko makina prestatzea

Lehenik eta behin, `wordpress` makinan Apache, PHP eta WordPress hutsetik instalatu ditugu:

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-mysql php-curl php-gd php-mbstring php-xml php-zip php-intl
cd /tmp
wget https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz
sudo rm /var/www/html/index.html
sudo cp -r /tmp/wordpress/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html
sudo systemctl restart apache2
```

Nabigatzailean `http://192.168.30.1` sartzean, hasieran Apacheren orri lehenetsia ateratzen zen, zerbitzaria martxan zegoela baina WordPress oraindik konfiguratu gabe zegoela ikusteko:

![Apacheren orri lehenetsia](docs/img/01-wp-apache-por-defecto.png)

Ondoren, MySQLn datu-basea eta erabiltzailea sortu ditugu (`sudo mysql` komandoarekin sartuta):

```sql
CREATE DATABASE IF NOT EXISTS wordpress;
CREATE USER IF NOT EXISTS 'wordpress'@'localhost' IDENTIFIED BY '<PASAHITZA>';
ALTER USER 'wordpress'@'localhost' IDENTIFIED BY '<PASAHITZA>';
GRANT ALL PRIVILEGES ON wordpress.* TO 'wordpress'@'localhost';
FLUSH PRIVILEGES;
```

Erabiltzaile berriak ondo funtzionatzen zuela probatzeko komando hau bota dugu (datu-basea hutsik zegoenez ez zuen taularik erakusten, baina ez zuen errorerik ematen):

```bash
mysql -u wordpress -p wordpress -e "SHOW TABLES;"
```

![Konexio zuzena wordpress erabiltzailearekin](docs/img/04-wp-mysql-usuario-correcto.png)

Gero, nabigatzailetik WordPressen instalazioa osatu dugu datu hauekin: `wordpress` datu-basea, `wordpress` erabiltzailea, jarritako `<PASAHITZA>`, `localhost` zerbitzaria eta `wp_` aurrizkia. Hemen sortzen den administratzaile-kontua behin-behinekoa da, gero kopia leheneratzean jatorrizko erabiltzaileek zapaltzen baitute.

#### UpdraftPlus instalatu, kopia sortu eta transferitu

Helburuko WordPressean **UpdraftPlus** plugina instalatu eta aktibatu dugu (*Plugins → Añadir nuevo*), jatorrizkoan jada jarrita geneukan bezala:

![UpdraftPlus instalatuta](docs/img/06-wp-updraftplus-instalado.png)

`cupsubuntu` makinako WordPressean *UpdraftPlus → Hacer copia ahora* aukerara joan gara, datu-basea eta fitxategi guztiak markatuta. Kopia osoak bost zati sortzen ditu: **Datu-basea, Pluginak, Gaiak (Temas), Igoerak (Subidas) eta Bestelakoak (Otros)**:

![Kopia osoa bost osagaiekin](docs/img/07-wp-copia-completa.png)

Hasieran kopia Google Drivera igotzen saiatu ginen, baina fitxategirik txikiena bakarrik igo zen (*Others*, 3,7 MB), beraz beste makinan kopia erdizka agertzen zen:

![Drivetik jasotako kopia osatugabea](docs/img/08-wp-copia-incompleta-drive.png)

Bi makinek sarerik partekatzen ez dutenez, eskuz egitea erabaki genuen:
1. Jatorrizko WordPressean, *Copias existentes* ataletik bost fitxategiak gure ordenagailura deskargatu ditugu.
2. Helburuko WordPressean, *Upload backup files* aukeran klik egin eta bost fitxategiak igo ditugu.

#### Kopia leheneratzea (Restauratu)

Bost fitxategiak igota zeudenean, *Restore* botoiari eman eta osagai guztiak markatu ditugu. UpdraftPlusek **migrazio** bat dela abisatzen du, jatorrizko helbidea (`http://192.168.10.54:8080`) eta berria desberdinak direlako. Horregatik, *Search and replace site location in the database (migrate)* laukia markatuta utzi dugu, datu-baseko esteka guztiak IP berrira egokitzeko:

![Leheneratu aurreko migrazio-abisua](docs/img/09-wp-restauracion-aviso-migracion.png)

Leheneratzea bukatutakoan, `http://192.168.30.1` helbidean jatorrizko webgune osoa kargatuta ikusi dugu:

![WordPress migratuta funtzionatzen](docs/img/22-wp-migrado-funcionando.png)

#### Leheneratu ondorengo pausoak

* Kopia leheneratzean erabiltzaileak aldatu egiten direnez, **jatorrizko WordPressaren erabiltzaile eta pasahitzarekin** sartu gara berriro.
* *Settings → Permalinks* atalera joan eta *Save Changes* sakatu dugu estekak freskatzeko.
* *Settings → General* atalean egiaztatu dugu bi helbideetan `http://192.168.30.1` agertzen dela.
* Estekek 404 errorea ematen badute, Apachen `mod_rewrite` aktibatu behar da:

```bash
sudo a2enmod rewrite
sudo sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
sudo systemctl restart apache2
```

* Bukatzeko, dena ondo dabilela ikusita, UpdraftPlusen *Delete old folders* sakatu dugu soberan geratzen diren `-old` karpetak garbitzeko.

### 2.2 Bigarren sistema: Segurtasun-kopiak terminalean (`mysqldump`, `tar` eta `cron`)

Pluginen menpe ez egoteko eta sistema-mailako babesa edukitzeko, bigarren segurtasun-kopia sistema bat prestatu dugu komando-lerrotik. Sistema honek alde batetik datu-basearen iraulketak (`mysqldump`) eta bestetik webguneko fitxategi guztien konpresioa (`tar -czf`) gordetzen ditu `/backups/wordpress` karpetan:

```bash
sudo mkdir -p /backups/wordpress
sudo mysqldump --single-transaction wordpress > /backups/wordpress/wp_db_$(date +%F).sql
sudo tar -czf /backups/wordpress/wp_files_$(date +%F).tar.gz -C /var/www/html .
```

![Eskuzko kopia mysqldump eta tar bidez](docs/img/28-wp-backup-manual.png)

Ondoren, prozesu hori egunero automatikoki egiteko `/usr/local/bin/wp-backup.sh` script-a sortu dugu (7 egun baino zaharragoak diren kopiak automatikoki ezabatzen dituena lekua ez betetzeko):

![wp-backup.sh script-a sortzen eta probatzen](docs/img/29-wp-backup-script.png)

Azkenik, `crontab` bidez programatu dugu script hori egunero goizeko 02:00etan exekuta dadin:

![Crontab programazioa](docs/img/30-wp-backup-cron.png)

Kopia horrekin zerbitzaria berreskuratzeko, fitxategiak `/var/www/html` karpetan deskonprimitu (`tar -xzf`) eta SQL fitxategia datu-basean inportatzea (`mysql wordpress < wp_db_...sql`) nahikoa izango litzateke.

### 2.3 Izan ditugun arazoak eta nola konpondu ditugun

| Arazoa | Zergatik gertatu den | Nola konpondu dugun | Froga |
|---|---|---|---|
| `mysql ... < wp_db.sql`: *No such file or directory* | Fitxategia ez zegoen helburuko makinan sare desberdinetan daudelako | Kopia nabigatzailetik deskargatu eta igoz (§2.1) | – |
| `ERROR 1045 Access denied for user 'wordpress'@'localhost'` | Erabiltzailea ez zegoen sortuta edo pasahitza gaizki zegoen | `CREATE USER`, `ALTER USER` eta `GRANT` exekutatuz (§2.1) | [pantaila-argazkia](docs/img/03-wp-mysql-acceso-denegado.png) |
| *Error establishing a database connection* | Instalatzailean datu-baseko datuak gaizki jarri genituen | Instalazioa berriro eginez `wordpress` datuekin | [pantaila-argazkia](docs/img/02-wp-error-conexion-bd.png) |
| WordPressek FTP datuak eskatzen zituen plugina jartzean | Karpeten jabea ez zen `www-data` | `chown -R www-data:www-data /var/www/html` eginez | [pantaila-argazkia](docs/img/05-wp-aviso-ftp.png) |
| Driveko kopia erdizka igotzen zen (*Others* bakarrik) | Fitxategi handiek huts egiten zuten igotzean | Eskuz deskargatu eta igoz (§2.1) | [pantaila-argazkia](docs/img/08-wp-copia-incompleta-drive.png) |
| *Restore failed*: ezin zen `wp-content/languages` mugitu | Aurreko saiakera batetik karpeta hori sortuta geratu zen | `languages` eta `upgrade` garbitu, baimenak eman eta berriro leheneratuz | [pantaila-argazkia](docs/img/10-wp-error-restauracion-languages.png), [baimenak](docs/img/11-wp-correccion-permisos.png) |
| Saioa itxi egiten zen leheneratzea bukatzean | Datu-baseak jatorrizko erabiltzaileak berreskuratzen ditu | Jatorrizko WordPressaren kontuarekin sartuz | [pantaila-argazkia](docs/img/12-wp-sesion-expirada.png) |

`languages` karpeta garbitzeko erabili genituen komandoak:

```bash
sudo rm -rf /var/www/html/wp-content/languages
sudo rm -rf /var/www/html/wp-content/languages.bak
sudo rm -rf /var/www/html/wp-content/upgrade/*
sudo chown -R www-data:www-data /var/www/html
```

---

## 3. Intraneta

Enpresako intraneta PHP eta MySQL erabiliz egin dugu, eta `cupsubuntu` makinan dago argitaratuta: `http://192.168.10.54:8080/intranet/` (`/var/www/html/intranet` karpetan).

### 3.1 Nola erabiltzen den

1. Nabigatzailean `http://192.168.10.54:8080/intranet/login.html` ireki eta erabiltzaile-izena eta pasahitza sartu.
2. Saioa hastean **Hasiera** orrira sartzen gara, eta goiko menutik atal guztietara joan gaitezke.
3. **Dokumentuak**: enpresaren barne-dokumentuak ikusteko. **Kontaktua**: IT zerbitzuarekin harremanetan jartzeko informazioa.
4. **Iruzkinak**: orain arte idatzitako iruzkinak ikusten dira (egilea eta data jarrita), eta goiko formularioan iruzkin berria idatz daiteke (*Bidali* sakatuta).
5. **Kudeaketa**: iruzkin guztien zerrenda taula batean, bakoitzaren ondoan **Ezabatu** botoia duela (klik egitean ea ziur gauden galdetzen du).
6. **GLPI**: intzidentzien kudeatzailea beste fitxa batean irekitzen du.
7. **Saioa itxi**: saioa amaitu eta loginera bueltatzen da.

Norbaitek saioa hasi gabe barneko orri bat zuzenean ireki nahi badu, sistemak `login.html` orrira bidaltzen du zuzenean.

### 3.2 Fitxategien antolaketa

| Fitxategia | Zertarako den |
|---|---|
| `login.html` | Saioa hasteko formularioa |
| `login.php` | Erabiltzailea eta pasahitza egiaztatu eta saioa sortzen du |
| `logout.php` | Saioa ixten du |
| `babestu.php` | Saioa hasita dagoela egiaztatzen du; orri pribatu guztien hasieran dago |
| `hasiera.php` | Hasierako orria txartelekin (dokumentuak, segurtasun-kopiak, kontaktua, GLPI) |
| `dokumentuak.php`, `kontaktua.php` | Dokumentuen eta kontaktuaren atalak |
| `iruzkinak.php` | Iruzkinak irakurri eta berriak idazteko orria |
| `kudeaketa.php` | Iruzkinak ezabatzeko kudeaketa-panela |
| `konexioa.php` | Datu-baserako konexioa (**ez dugu GitHubera igotzen**) |
| `konexioa.example.php` | Konexioaren adibide-fitxategia, benetako pasahitzik gabe |
| `style.css` | Intranet osoko diseinua kontrolatzen duen CSS fitxategia |
| `.gitignore` | `konexioa.php` GitHubera ez igotzeko fitxategia |

### 3.3 Diseinu korporatiboa

Orri guztiek `style.css` fitxategi bera eta HTML egitura berbera erabiltzen dute: goiko barra (`header.topbar`) izenburuarekin eta erabiltzailearen agurrarekin, nabigazio-menua (`nav`, uneko orria `activo` klasearekin markatuta), erdiko edukia txarteletan (`card`) eta orri-oina (`footer`). Horrela, webgune osoak itxura berdina mantentzen du, login orria barne.

Kolore korporatiboak CSS aldagaietan definitu ditugu:

| Aldagaia | Kolorea | Non erabiltzen den |
|---|---|---|
| `--azul` | `#0b1f5c` | Goiburuan eta izenburuetan |
| `--morado` | `#3d0066` | Nabigazio-barran eta txartelen izenburuetan |
| `--amarillo` | `#ffc933` | Aukeratutako estekan eta botoietan |
| `--gris` | `#f3f4f8` | Atzeko planoan |
| `--texto` | `#1d2433` | Testu orokorrean |

![Hasierako orria intraneteko menuarekin](docs/img/15-intranet-hasiera-menu-glpi.png)

### 3.4 Saio-hasiera (Login) eta segurtasuna

* `login.php` fitxategiak saioan bi datu gordetzen ditu: `erabiltzailea` (saioa egiaztatzeko) eta `izena` (*Ongi etorri* mezuan agertzeko).
* `babestu.php` fitxategiak `$_SESSION['erabiltzailea']` badagoen begiratzen du, eta ez badago loginera bidaltzen du. Barneko orri guztiek `require __DIR__ . '/babestu.php';` daukate goian.
* `logout.php` fitxategiak saioa ezabatzen du.
* Datu-basetik edo saiotik ateratzen den testu guztia `htmlspecialchars()` bidez inprimatzen dugu, XSS erasoak saihesteko.

**Pasahitzak zifratuta:** Pasahitzak ez daude testu lauan gordeta. `erabiltzaileak` taulan bcrypt bidez zifratutako *hash*-ak gorde ditugu, eta `login.php` fitxategiak `password_verify()` funtzioarekin eta kontsulta prestatu batekin (*prepared statement*) egiaztatzen ditu:

```php
$stmt = $db->prepare('SELECT pasahitza, izena FROM erabiltzaileak WHERE erabiltzailea = ?');
// ...
if ($stmt->fetch() && password_verify($pasahitza, $hash)) {
```

![login.php fitxategiak password_verify bidez egiaztatzen du pasahitza](docs/img/19-intranet-login-password-verify.png)

Datu-basean begiratuta, pasahitz guztiak `$2y$12$`-rekin hasten dira (bcrypt, 12ko kostuarekin) eta 60 karaktere dituzte:

![erabiltzaileak taulan gordetako bcrypt hash-a](docs/img/20-intranet-hash-bcrypt.png)

**Beste saio-hasiera sistema batzuen azterketa:** Sistema hau aukeratu aurretik, beste autentifikazio-metodo batzuk ere aztertu genituen, hala nola Apacheren oinarrizko autentifikazioa (`.htaccess` eta `.htpasswd` fitxategien bidez). Metodo hori azkarra den arren, nabigatzailearen leiho lehenetsi bat erakusten du (diseinu korporatiboa hautsiz) eta ez du aukerarik ematen saioa botoi batekin ixteko edo erabiltzailearen izena (`izena`) datu-basetik hartzeko. Horregatik erabaki genuen PHPko saioak (`$_SESSION`) eta MySQL datu-basea erabiltzea.

### 3.5 Kanpoko liburutegirik gabe

Intranetak ez du kanpoko liburutegirik edo Interneteko baliabiderik erabiltzen. Hori egiaztatzeko, kanpoko URLak, CDNak edo `@import` bilatu ditugu fitxategi guztietan:

```bash
cd /var/www/html/intranet
grep -rnE "https?://|//cdn|@import" --include=*.html --include=*.php --include=*.css .
grep -rnE "https?://|//cdn" --include=*.js .
```

![Kanpo-mendekotasunen bilaketa emaitzarik gabe](docs/img/13-intranet-sin-dependencias-externas.png)

Era berean, jQuery edo AJAX liburutegirik erabiltzen ez dela egiaztatzeko bilaketa egin dugu:

```bash
grep -rniE "jquery|ajax|fetch\(|XMLHttpRequest|<script" --include=*.html --include=*.php --include=*.js /var/www/html/intranet
```

![jQuery eta AJAX bilaketaren emaitza](docs/img/27-intranet-sin-jquery-ajax.png)

Ikusten den bezala, ez dago ez jQuery ez AJAX deirik: `login.php:19` lerroan agertzen den `fetch()` PHPren MySQLi objektuaren metodoa da (`$stmt->fetch()`), eta `login.html:22` lerroko `<script>` blokea JavaScript natibo txiki bat da (kanpoko liburutegirik gabe, URL parametroetan errorerik badago mezua erakusteko). Formulario guztiak `POST` bidez bidaltzen dira zuzenean orria kargatuz, eta letra-tipoak sistemako bertakoak dira (`Arial, Helvetica, sans-serif`). Horri esker, intranetak Internetik gabeko sare isolatu batean ere arazorik gabe funtzionatzen du.

### 3.6 Datu-basea eta konexioa

Datu-baseak `intranet` du izena eta erabiltzaileak `intranet_user`. Bi taula dauzka: `erabiltzaileak` eta `iruzkinak`. Hau da iruzkinen taularen egitura:

```sql
CREATE TABLE iruzkinak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  egilea VARCHAR(50) NOT NULL,
  testua TEXT NOT NULL,
  data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Erabiltzaileari taula horretan lan egiteko baimenak eman dizkiogu MySQLtik:

```sql
GRANT SELECT, INSERT, DELETE ON intranet.iruzkinak TO 'intranet_user'@'localhost';
FLUSH PRIVILEGES;
```

Datu-baserako konexioa `konexioa.php` fitxategian zentralizatu dugu, eta behar duten orriek `require` bidez deitzen diote:

```php
<?php
$db = new mysqli('localhost', 'intranet_user', '<PASAHITZA>', 'intranet');
$db->set_charset('utf8mb4');
```

Fitxategi hau `.gitignore` barruan sartu dugu pasahitza GitHubera ez igotzeko, eta biltegian `konexioa.example.php` utzi dugu adibide moduan.

### 3.7 Iruzkinak (`iruzkinak.php`)

* **Iruzkinak datu-basetik hartzen dira:** `SELECT egilea, testua, data FROM iruzkinak ORDER BY data DESC` kontsultarekin berrienak goian erakusten dira, bakoitza bere txartelean.
* **Egilea eta data ikusten dira:** txartel bakoitzak nork idatzi duen (`egilea`) eta noiz idatzi den erakusten du.
* **Edozein erabiltzailek idatz dezake:** saioa hasita duen edonork idatz dezake iruzkina, eta formularioak bere izena (`$_SESSION['izena']`) gordetzen du kontsulta prestatu batekin:

```php
$stmt = $db->prepare('INSERT INTO iruzkinak (egilea, testua) VALUES (?, ?)');
$stmt->bind_param('ss', $_SESSION['izena'], $_POST['testua']);
$stmt->execute();
```

* **Segurtasuna:** kontsulta prestatuek SQL injekzioa eragozten dute eta `htmlspecialchars()` funtzioak HTML/JS kode maltzurra blokeatzen du.

![Iruzkinen orria funtzionatzen](docs/img/23-intranet-iruzkinak-final.png)

### 3.8 Kudeaketa-panela (`kudeaketa.php`)

`kudeaketa.php` atalean iruzkin guztiak taula batean agertzen dira, eta bakoitzak **Ezabatu** botoia dauka:

* Botoiak iruzkinaren `id`-a `POST` bidez bidaltzen du, eta nabigatzaileak berrespena eskatzen du ezabatu aurretik.
* Zerbitzariak `DELETE FROM iruzkinak WHERE id = ?` kontsulta prestatua exekutatzen du.
* Horretarako `intranet_user` erabiltzaileak `DELETE` baimena dauka (§3.6).
* Eskakizunean zehazten den bezala, saioa hasita duen edozein erabiltzailek erabil dezake kudeaketa-panel hau.

Iruzkina ezabatu aurretik:

![Kudeaketa panela ezabatu aurretik](docs/img/24-intranet-kudeaketa-antes.png)

Iruzkina ezabatu ondoren:

![Kudeaketa panela ezabatu ondoren](docs/img/25-intranet-kudeaketa-despues.png)

### 3.9 GLPIrako sarbidea

GLPI `jitsi` makinan dago instalatuta (`/var/www/html/glpi`), eta Apachek **8081** portutik zerbitzatzen du (makina horretan Jitsiren Nginx zerbitzariak hartzen baititu 80 eta 443 portuak).

![GLPI jitsi makinan instalatuta](docs/img/16-glpi-instalacion-en-jitsi.png)

![Apache 8081 portuan entzuten](docs/img/17-glpi-apache-puerto-8081.png)

Intraneteko menu nagusian **GLPI** esteka jarri dugu, baita hasierako orriko txartel batean ere. `http://192.168.10.70:8081/` helbidera doa eta fitxa berri batean irekitzen da (`target="_blank"`).

Hasieran `/glpi/public/` bidea jarri genuen estekan, baina *403 Forbidden* errorea ematen zigun. Zuzenean 8081 portuaren errora apuntatuz konpondu genuen:

![403 errorea /glpi/public/ bidearekin](docs/img/18-glpi-error-403.png)

### 3.10 Datuen ibilbidea

Nabigatzaileak `cupsubuntu` makinako Apacheri egiten dizkio eskaerak, PHPk kodea exekutatzen du eta MySQL datu-basearekin komunikatzen da. GLPI aparteko zerbitzaria denez, intranetak esteka bidez lotzen du zuzenean.

```mermaid
flowchart LR
    N["Nabigatzailea"] -->|"HTTP 8080"| I["Intraneta<br/>cupsubuntu 192.168.10.54<br/>Apache + PHP"]
    I -->|"mysqli (konexioa.php)"| DB[("MySQL<br/>intranet datu-basea")]
    N -->|"GLPI esteka, HTTP 8081"| G["GLPI<br/>jitsi 192.168.10.70"]
```

Iruzkinen funtzionamendua (irakurri, gehitu eta ezabatu):

```mermaid
sequenceDiagram
    actor U as Erabiltzailea
    participant A as Apache (cupsubuntu:8080)
    participant P as PHP (babestu.php eta orria)
    participant D as MySQL (intranet)
    U->>A: GET iruzkinak.php
    A->>P: orria exekutatzen du
    P->>P: babestu.php-k saioa egiaztatzen du
    alt saiorik gabe
        P-->>U: login.html orrira birbideratzen du
    else saioarekin
        P->>D: SELECT egilea, testua, data FROM iruzkinak
        D-->>P: emaitzak
        P-->>U: HTMLa iruzkinen txartelekin
    end
    U->>A: POST iruzkinak.php (testua)
    P->>D: INSERT INTO iruzkinak (egilea, testua)
    U->>A: POST kudeaketa.php (id)
    P->>D: DELETE FROM iruzkinak WHERE id = ?
```

### 3.11 Intranetean izandako arazoak

| Arazoa | Zergatik gertatu den | Nola konpondu dugun | Froga |
|---|---|---|---|
| 500 errorea `iruzkinak.php` irekitzean | `intranet_user` erabiltzaileak ez zuen `SELECT` baimenik taula berrian | `GRANT SELECT, INSERT ON intranet.iruzkinak ...` emanez (eta gero `DELETE`) | [pantaila-argazkia](docs/img/14-intranet-error-permisos-bd.png) |
| *403 Forbidden* GLPI irekitzean | `/glpi/public/` helbidea jarri genuen | Zuzenean `http://192.168.10.70:8081/` jarriz (§3.9) | [pantaila-argazkia](docs/img/18-glpi-error-403.png) |
| Datu-baseko pasahitza `login.php` barruan zegoen | Orri bakoitzean konexioa eskuz idatzita zegoen | `konexioa.php` fitxategira pasatuz eta `.gitignore`-n sartuz | – |

Erroreak aurkitzeko Apacheren log-a begiratu genuen:

```bash
sudo tail -n 5 /var/log/apache2/error.log
```

### 3.12 Nola hobetu litekeen benetako ingurune batean

Gure bertsioak eskatutako guztia betetzen du, baina enpresa erreal batean gauza hauek hobetuko genituzke:

1. **Erabiltzaile-rolak:** Administratzaile eta erabiltzaile arrunt rolak bereiztea, iruzkinak administratzaileak bakarrik edo norberak bereak bakarrik ezabatu ahal izateko.
2. **CSRF babesa eta saio seguruagoak:** Formularioetan CSRF tokenak jartzea, cookieetan `HttpOnly` eta `SameSite` aktibatzea eta saioa hastean `session_regenerate_id()` erabiltzea.
3. **Pasahitzen politika:** Dagoeneko bcrypt (`password_hash` / `password_verify`) erabiltzen dugu, baina saiakera hutsak mugatzea (brute-force saihesteko) eta bi faktoreko autentifikazioa (2FA) gehitzea komeni da.
4. **Kredentzialak web-karpetatik kanpo:** `konexioa.php` fitxategiko datuak ingurune-aldagaietan edo `/var/www/html` karpetatik kanpo gordetzea.
5. **HTTPS aktibatzea:** Ziurtagiri digitala jarrita trafiko guztia zifratzeko, bai intranetean bai GLPIn.
6. **Menua fitxategi bakar batean:** `menua.php` fitxategi bat sortu eta `require` bidez deitzea, orri guztietan HTML bera errepikatu beharrean.
7. **Ezabatze logikoa:** Iruzkinak datu-basetik betiko ezabatu beharrean ezkutuan uztea eta nork ezabatu dituen erregistratzea.
8. **Saio-hasiera bakarra (SSO / LDAP):** Erabiltzaile berberak balio izatea bai intraneterako bai GLPIrako.
9. **Kopia eta hedapen automatikoak:** Segurtasun-kopiak `cron` bidez automatizatzea eta kodea `git pull` bidez eguneratzea.

---

## 4. GitHub eta lanaren plangintza

Intraneteko kode guztia taldearen biltegira igo dugu (**https://github.com/Erronka2/Erronka2**), `intranet/` karpetaren barruan, taldekideen gainerako moduluekin ez nahasteko.

Hau da `intranet/` karpetaren egitura:

```
intranet/
├── .gitignore
├── README.md                dokumentazio hau
├── docs/img/                pantaila-argazkiak (30 irudi)
├── login.html  login.php  logout.php  babestu.php
├── hasiera.php  dokumentuak.php  kontaktua.php
├── iruzkinak.php  kudeaketa.php
├── konexioa.example.php
└── style.css
```

* `.gitignore` fitxategiari esker `konexioa.php` ez da igotzen, beraz pasahitza babestuta dago. Horren ordez `konexioa.example.php` igo dugu.
* Biltegia klonatu eta aldaketak zatika (commit desberdinetan) igo genituen:

```bash
git clone https://github.com/Erronka2/Erronka2.git
cd Erronka2 && mkdir intranet
# fitxategiak intranet/ karpetara kopiatu ondoren:
git add intranet/.gitignore intranet/style.css intranet/login.html intranet/login.php intranet/logout.php intranet/babestu.php intranet/hasiera.php intranet/dokumentuak.php intranet/kontaktua.php intranet/konexioa.example.php
git commit -m "Intraneteko oinarria: login, hasiera, dokumentuak eta kontaktua"
git add intranet/iruzkinak.php
git commit -m "Iruzkinen orria gehitu"
git add intranet/kudeaketa.php
git commit -m "Iruzkinak ezabatzeko kudeaketa panela gehitu"
git pull
git push
```

* Beti `git pull` egiten dugu `git push` egin aurretik, taldekideen aldaketak jaisteko eta gatazkarik ez sortzeko.
* GitHubera HTTPS bidez igotzeko **Personal Access Token** bat erabili dugu.
* Lanaren banaketa eta jarraipena **GitHub Projects** taulan daramagu (*To do / In progress / Done*).

![GitHubeko biltegiko intranet karpeta](docs/img/21-github-carpeta-intranet.png)

![GitHub Projects plangintza taula](docs/img/26-github-projects.png)

---

## 5. Ebaluazio-irizpideak non dauden

| Ebaluazio-irizpidea | Atala |
|---|---|
| Segurtasun-kopiak definituta, eginda (bi sistema) eta bigarren sistema batean leheneratuta | [2. atala](#2-wordpressen-segurtasun-kopiak-eta-migrazioa) |
| Intraneta nola erabili azaltzen da | [3.1 atala](#31-nola-erabiltzen-den) |
| Diseinu korporatiboa web-orri guztietan | [3.3 atala](#33-diseinu-korporatiboa) |
| Saio-hasiera (erabiltzailea eta pasahitza zifratuta) eta saioak | [3.4 atala](#34-saio-hasiera-login-eta-segurtasuna) |
| Kanpo-liburutegien mendekotasuna kenduta | [3.5 atala](#35-kanpoko-liburutegirik-gabe) |
| Datu-baseko iruzkinak egilearekin eta edozein erabiltzailek idazteko aukerarekin | [3.7 atala](#37-iruzkinak-iruzkinakphp) |
| Iruzkinak ezabatzeko *kudeaketa* panela | [3.8 atala](#38-kudeaketa-panela-kudeaketaphp) |
| GLPIrako sarbidea | [3.9 atala](#39-glpirako-sarbidea) |
| Datuen ibilbidearen diagrama | [3.10 atala](#310-datuen-ibilbidea) |
| Modu egokiago batean nola egin zitekeen | [3.12 atala](#312-nola-hobetu-litekeen-benetako-ingurune-batean) |
| Plangintza eta GitHub biltegia aktibo | [4. atala](#4-github-eta-lanaren-plangintza) |
