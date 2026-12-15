---
layout: page
title: "Web aplikazioak ezartzea"
---
# Web aplikazioak ezartzea – Dokumentazioa
# Orbis Intranet eta WordPress migrazioa

Proiektu honek bi gauza biltzen ditu: **WordPress** gune bat beste makina birtual batera migratzea, eta **Orbis intranet** bat eraikitzea (saioa hasteko sistema, iruzkinak, kudeaketa panela eta GLPIrako sarbidea).

> **Oharra:** `Osatu beharrekoa` markatuta dauden atalek ebidentzia edo proba falta dute oraindik. Entregatu aurretik bete itzazu.

## Aurkibidea

1. [Sistemaren ikuspegi orokorra](#1-sistemaren-ikuspegi-orokorra)
2. [WordPress-en kopia eta migrazioa](#2-wordpress-en-kopia-eta-migrazioa)
3. [Intraneta](#3-intraneta)
   1. [Erabilera gida](#31-erabilera-gida)
   2. [Diseinua](#32-diseinua)
   3. [Saioa hasteko sistema](#33-saioa-hasteko-sistema)
   4. [GLPI sarbidea](#34-glpi-sarbidea)
   5. [Kanpoko liburutegiak](#35-kanpoko-liburutegiak)
   6. [Datu-basea](#36-datu-basea)
   7. [Iruzkinak eta kudeaketa (API + fetch)](#37-iruzkinak-eta-kudeaketa-api--fetch)
   8. [Datuen ibilbidearen diagrama](#38-datuen-ibilbidearen-diagrama)
   9. [Modu egokiago bat](#39-modu-egokiago-bat)
4. [GitHub](#4-github)
5. [Ebidentzien taula](#5-ebidentzien-taula)

---

## 1. Sistemaren ikuspegi orokorra

Hiru makina birtual erabiltzen dira, bi sare desberdinetan:

| Makina | Sarea / IP | Zer dago bertan |
|---|---|---|
| `cupsubuntu` | 192.168.10.54 (8080 portua) | Intranet (`/var/www/html/intranet`) eta jatorrizko WordPress |
| `jitsi` | 192.168.10.70 | GLPI (Apache, 8081 portua) eta Jitsi (Nginx, 80 eta 443) |
| WordPress berria | 192.168.30.1 | Migratutako WordPress (Apache + PHP + MySQL) |

Hasierako WordPress eta WordPress berria **ez daude sare berean** (192.168.10.x eta 192.168.30.x). Hori dela eta, `scp` bidezko transferentzia ez zen aukera erraza, eta kopia nabigatzailearen bidez mugitzea erabaki zen.

```mermaid
flowchart LR
    PC[Erabiltzailearen PC] --> A
    subgraph S10["192.168.10.0/24"]
        A["cupsubuntu<br/>192.168.10.54:8080<br/>Intraneta + WordPress zaharra"]
        B["jitsi<br/>192.168.10.70<br/>GLPI :8081 / Jitsi"]
    end
    subgraph S30["192.168.30.0/24"]
        C["WordPress berria<br/>192.168.30.1"]
    end
    A -- "GLPI estekak" --> B
    PC -- "kopia fitxategiak (nabigatzailea)" --> C
```

---

## 2. WordPress-en kopia eta migrazioa

### 2.1 Aukeratutako metodoa: UpdraftPlus

Makinak sare desberdinetan daudenez, **UpdraftPlus** plugina erabili zen, nabigatzailetik soilik.

1. Jatorrizko WordPressean: *UpdraftPlus → Backup / Restore → Backup Now*, datu-basea eta fitxategi guztiak (plugins, themes, uploads, others) markatuta.
2. Google Drive-ra igotzeak huts egin zuen fitxategi handiekin (3,7 MB-ko fitxategi txikia bakarrik iritsi zen), beraz kopia osoko bost fitxategiak PC-ra deskargatu ziren.

![Kopia osoa jatorrizko WordPressean, bost osagaiekin](intranet/docs/img/05-wp-zaharra-kopia-osoa.png)

3. WordPress berrian, instalazio garbi bat egin eta UpdraftPlus instalatu zen. *Upload backup files* aukerarekin bost fitxategiak igo ziren.

![Kopia WordPress berrian, Existing backups atalean](intranet/docs/img/06-wp-berria-existing-backups.png)

4. *Restore* sakatu, osagai guztiak markatuta eta **Search and replace site location in the database (migrate)** aukera aktibatuta. Kopia `http://192.168.10.54:8080` helbidekoa zen eta helmuga `https://192.168.30.1` da.

![Berrezarketa migrazio gisa](intranet/docs/img/07-wp-berrezarketa-migrazioa.png)

5. Amaieran `Restore successful!` mezua agertu zen.

![Berrezarketa ondo amaituta](intranet/docs/img/09-wp-berrezarketa-ondo.png)

6. Azken pausoak: WordPress-eko erabiltzaile zaharrarekin saioa hasi, *Settings → Permalinks → Save Changes* sakatu, eta *Settings → General*-en bi helbideak `https://192.168.30.1` direla egiaztatu.

Emaitza, jatorrizko gunearen eta migratutakoaren arteko konparaketa:

| Jatorrizkoa (`192.168.10.54:8080`) | Migratua (`192.168.30.1`) |
|---|---|
| ![WordPress zaharra](intranet/docs/img/29-wp-zaharra-192-168-10-54.png) | ![WordPress berria](intranet/docs/img/30-wp-berria-192-168-30-1.png) |

Migratutako gunea `https://192.168.30.1` helbidean dabil eta jatorrizko edukia erakusten du (logotipoa, menuak eta *Kontingentzia-plana* orria).

*Settings → General* atalean, *WordPress Address* eta *Site Address* helbide berrira apuntatzen dute (`https://192.168.30.1`):

![Ajustes generales: bi helbideak 192.168.30.1](intranet/docs/img/31-wp-berria-ajustes-orokorrak.png)

### 2.2 Migrazioan aurkitutako arazoak eta konponbideak

| Arazoa | Kausa | Konponbidea |
|---|---|---|
| Apache-ren orri lehenetsia agertzen zen | WordPress ez zegoen instalatuta makina berrian | PHP eta modulu beharrezkoak instalatu, WordPress deskargatu eta `/var/www/html` karpetan kopiatu |
| `Error establishing a database connection` | MySQL-eko `wordpress` erabiltzailea ez zegoen sortuta edo pasahitza ez zen zuzena | Erabiltzailea eta datu-basea `sudo mysql` bidez sortu, `GRANT ALL PRIVILEGES` emanda |
| WordPress-ek FTP datuak eskatzen zituen pluginak instalatzean | Fitxategien jabea `root` zen, ez `www-data` | `chown -R www-data:www-data /var/www/html` eta baimenak doitu |
| `Restore failed` (`languages` karpeta) | Karpeta hori lehendik zegoen eta UpdraftPlus-ek ezin zuen gainean mugitu | `wp-content/languages` eta `wp-content/upgrade/*` ezabatu eta berrezarketa errepikatu |
| Lehen kopia osatugabea zen (bakarrik *Others*) | Drive-ra igoera osatu gabe geratu zen | Kopia berria egin eta bost fitxategiak eskuz deskargatu/igo |
| Estekak 404 ematen zuen | `mod_rewrite` desaktibatuta | `a2enmod rewrite` eta `AllowOverride All`, ondoren Apache berrabiarazi |

![Berrezarketaren errorea: languages karpeta](intranet/docs/img/08-wp-berrezarketa-errorea-languages.png)
![Datu-basearen konexio errorea](intranet/docs/img/02-wp-datu-base-errorea.png)
![FTP datuak eskatzen dituen leihoa](intranet/docs/img/03-wp-ftp-leihoa.png)

### 2.3 Bigarren kopia-sistema

> **Osatu beharrekoa:** kopia bat egiteko bigarren sistema bat azaldu eta probatu behar da. Proposamena: eskuzko metodoa, `mysqldump` + `tar`.

```bash
# Kopia (makina zaharrean)
mysqldump -u wordpress -p wordpress > ~/wp_db.sql
sudo tar -czf ~/wp_files.tar.gz -C /var/www/html .

# Berrezarketa (makina berrian)
mysql -u wordpress -p wordpress < ~/wp_db.sql
sudo tar -xzf ~/wp_files.tar.gz -C /var/www/html
sudo chown -R www-data:www-data /var/www/html
```

Ez da oraindik probatu. Probatu ondoren ebidentziak gehitu.

---

## 3. Intraneta

Intraneta `cupsubuntu` makinan dago, `http://192.168.10.54:8080/intranet/` helbidean (Apache 8080 portuan).

![Apache 8080 portuan eta intraneta karpetan](intranet/docs/img/11-apache-8080.png)

### 3.1 Erabilera gida

1. Ireki `http://192.168.10.54:8080/intranet/login.html` eta sartu erabiltzailea eta pasahitza.
2. Saioa hasita, **Hasiera** orrira iristen zara. Goiko menuan hauek daude: *Hasiera, Dokumentuak, Kontaktua, Iruzkinak, Kudeaketa, GLPI, Saioa itxi*.
3. **Iruzkinak**: idatzi mezu bat eta sakatu *Bidali*. Iruzkina orria birkargatu gabe agertzen da, zure izenarekin sinatuta.
4. **Kudeaketa**: iruzkin guztien taula. *Ezabatu* sakatu, berrespena onartu, eta iruzkina desagertzen da.
5. **GLPI**: beste fitxa batean irekitzen da.
6. **Saioa itxi**: saioa amaitzen du. Saiorik gabe orri babestu bat irekitzen saiatzen bazara, saio-hasierara bidaltzen zaitu.

### 3.2 Diseinua

Orri guztiek `style.css` partekatzen dute, identitate bera izateko: goiko barra urdina (`header.topbar`), menu morea (`nav`, `activo` klasea uneko orrian), txartelak (`card`) eta oina. Koloreak: urdina, morea eta horia.

![Hasiera orria](intranet/docs/img/10-intranet-hasiera.png)

### 3.3 Saioa hasteko sistema

- `login.php`-k erabiltzailea datu-basean bilatzen du **kontsulta prestatu** batekin (`prepare` + `?`), SQL injekzioa saihesteko.
- Pasahitza `password_verify()` funtzioarekin egiaztatzen da. Ez da inoiz testu soilean gordetzen.
- Saioan bi balio gordetzen dira: `erabiltzailea` (sarbidea kontrolatzeko) eta `izena` (ongi etorri mezurako eta iruzkinen egilea).
- `babestu.php`-k saioa egiaztatzen du eta saiorik ez badago `login.html`-ra bidaltzen du. Orri babestu guztiek erabiltzen dute.

![login.php-ko password_verify](intranet/docs/img/14-login-password-verify.png)

Datu-baseko `erabiltzaileak` taulan pasahitzak **bcrypt** bidez daude gordeta (`$2y$12$...`, 60 karaktere):

![Hash-a: bcrypt, 60 karaktere](intranet/docs/img/16-pasahitz-hash-bcrypt.png)
![Datu-baseko taulak](intranet/docs/img/15-db-taulak.png)

Bigarren erabiltzailea (`Ikaslea1`) sortzeko aginduak (pasahitza ez da testu soilean gordetzen, hash-a bakarrik):

```bash
php -r "echo password_hash('<PROBA-PASAHITZA>', PASSWORD_DEFAULT), PHP_EOL;"
```
```sql
INSERT INTO erabiltzaileak (erabiltzailea, izena, pasahitza)
VALUES ('Ikaslea1', 'Ikaslea', '<HASH-A-HEMEN>');
```

Proba: `Ikaslea1` erabiltzailearekin saioa hasi eta iruzkin bat idatzi da. Iruzkina `Ikaslea` izenarekin sinatuta agertzen da, beraz erabiltzaile guztiek iruzkindu dezakete eta egilea saiotik hartzen da. Horrez gain, saioa hasten duen erabiltzaile bakoitzak bere izena ikusten du goiko barran (*Ongi etorri, Ikaslea*).

![Ikaslea erabiltzaileak iruzkin bat idatzi du](intranet/docs/img/27-ikaslea-iruzkina.png)

### 3.4 GLPI sarbidea

GLPI ez dago intranet-aren makinan, `jitsi` makinan baizik (`/var/www/html/glpi`). Apache 8081 portuan entzuten du, eta Nginx-ek (80 eta 443) Jitsi zerbitzatzen du.

![jitsi makinaren portuak](intranet/docs/img/12-glpi-portuak.png)

`/glpi/public/` helbideak 403 ematen zuen eta GLPIren saio-orria ez zen irekitzen. Helbide egokia **`http://192.168.10.70:8081/`** da, beraz hura erabili zen.

![403 errorea /glpi/public/ helbidean](intranet/docs/img/13-glpi-403.png)

GLPI esteka menu guztietan (*Hasiera, Dokumentuak, Kontaktua, Iruzkinak, Kudeaketa*) eta txartel batean sartu zen `hasiera.php`-n, `sed` bidez. Beste fitxa batean irekitzen da (`target="_blank"`).

### 3.5 Kanpoko liburutegiak

Intranet-aren fitxategietan (`.html`, `.php` eta `.css`) ez dago kanpoko baliabiderik (CDN, Bootstrap, Google Fonts...), grep batekin egiaztatu zen:

```bash
grep -rnE "https?://|//cdn|@import" --include=*.html --include=*.php --include=*.css .
```

Iruzkinen kudeaketa **jQuery gabe** egin da. Liburutegi gisa, jQuery-ren (`$.ajax`) ordez **`fetch`** erabiltzen da, JavaScript hutsean. Hau da kendutako liburutegia eta ordezkoa:

| | Aurretik (webApp praktika) | Orain |
|---|---|---|
| Liburutegia | jQuery (`$.ajax`) | Bat ere ez (`fetch` nabigatzaileak dakar) |
| PHP-ra deia | `$.ajax` | `fetch('PHP/.../index.php', { method: 'POST', ... })` |
| Datuen formatua | JSON `{msg, data}` | JSON `{msg, data}` (berdina) |

Egiaztapena (`cupsubuntu`, intranet karpetan):

```bash
grep -rniE "jquery|https?://|<script" --include=*.html --include=*.php --include=*.js .
```

![grep-aren emaitza: kanpoko liburutegirik ez](intranet/docs/img/26-grep-liburutegiak.png)

Emaitza:

- `http://192.168.10.70:8081/` duten lerroak GLPIrako esteka arruntak dira (`<a href>`), ez dira liburutegiak.
- `<script src="js/app.js">` gure fitxategi propioa da, bertakoa.
- `app.js`-ko lerroa iruzkin bat da (`jQuery gabe`).
- `login.html`-n barne-script txiki bat dago (`<script>` bloke bat, `src` gabe): URLak `errorea` parametroa badauka (saio-hasiera okerra), errore-mezua erakusten du. Ez du liburutegirik erabiltzen.
- Ez dago CDN-rik, jQuery-rik, Bootstrap-ik ez Google Fonts-ik.

### 3.6 Datu-basea

`intranet` datu-baseak bi taula ditu: `erabiltzaileak` eta `iruzkinak`.

```sql
CREATE TABLE iruzkinak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  egilea VARCHAR(50) NOT NULL,
  testua TEXT NOT NULL,
  data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Aplikazioak `intranet_user` erabiltzailea erabiltzen du, behar dituen baimenekin bakarrik:

```sql
GRANT SELECT, INSERT ON intranet.iruzkinak TO 'intranet_user'@'localhost';
GRANT DELETE ON intranet.iruzkinak TO 'intranet_user'@'localhost';
```

Konexioa fitxategi batean dago (`PHP/konexioa.php`, PDO). Fitxategi hori `.gitignore`-n dago, eta GitHub-era `PHP/konexioa.example.php` igotzen da, pasahitz errealik gabe.

### 3.7 Iruzkinak eta kudeaketa (API + fetch)

Iruzkinak hiru PHP endpoint txikik kudeatzen dituzte, eta `js/app.js` fitxategiak `fetch` bidez deitzen die. Orri berriek ez dute datu-baserik ukitzen: saioa egiaztatu eta edukiontziak uzten dituzte, JavaScript-ek betetzeko.

```
intranet/
├── iruzkinak.php          # orria: formularioa + #iruzkin-zerrenda
├── kudeaketa.php          # orria: taula (#kudeaketa-gorputza)
├── js/app.js              # fetch: getAll, insert, deleteId
└── PHP/
    ├── konexioa.php       # PDO (GitHub-era ez da igotzen)
    ├── konexioa.example.php
    ├── getAll/index.php
    ├── insert/index.php
    └── deleteId/index.php
```

| Endpoint | Metodoa | Sarrera | Irteera |
|---|---|---|---|
| `PHP/getAll/index.php` | GET | — | `{"msg":"success","data":[{id,egilea,testua,data}]}` |
| `PHP/insert/index.php` | POST | `param={"testua":"..."}` | `{"msg":"success","info":"..."}` |
| `PHP/deleteId/index.php` | POST | `param={"id":3}` | `{"msg":"success","info":"..."}` |

Segurtasun neurriak:

- Hiru endpointek **saioa egiaztatzen dute** (`401` saiorik gabe). `insert` eta `deleteId`-k POST bakarrik onartzen dute (`405` bestela).
- **PDO eta kontsulta prestatuak** (`bindParam`): SQL injekziorik ez.
- Iruzkinaren **egilea saiotik** hartzen da, ez bezeroak bidalitakotik: inork ezin du beste baten izenean idatzi.
- Balidazioa: testua hutsik ez eta 2000 karaktere gehienez (`400`); ID baliogabea `400`, ez dagoen ID-a `404`.
- `app.js`-k `textContent` erabiltzen du, ez `innerHTML`: iruzkin batean `<script>` idatziz gero, testu gisa agertzen da eta ez da exekutatzen (XSS-ren kontrako babesa).
- `stripslashes` ez da erabiltzen: `JSON.stringify`-k sortutako atzerabarrak (adibidez komatxoetan) JSON-a apurtuko lituzke.

**Probak**

Sintaxia eta saiorik gabeko eskaera (`401`):

![php -l eta 401](intranet/docs/img/20-api-sintaxia-401.png)

`insert` egin ondoren, `getAll`-ek iruzkin berria itzultzen du (id 8):

![getAll insert ondoren](intranet/docs/img/21-api-getall-insert.png)

Kontsolatik `fetch` bidezko probak: `deleteId` ondo (`success`), eta bi errore: testu hutsa (`400`) eta ez dagoen ID-a (`404`):

![fetch probak kontsolan](intranet/docs/img/22-api-fetch-proba-kontsola.png)

Azken diseinua, birkargatu gabe:

![Iruzkinak: iruzkin berria birkargatu gabe](intranet/docs/img/23-iruzkinak-fetch.png)
![Kudeaketa panela](intranet/docs/img/24-kudeaketa-fetch.png)

Edozein erabiltzaile saioduna iruzkinak ezaba ditzake *Kudeaketa* panelean. Probatzeko, `Ikaslea` erabiltzaileak bere iruzkina ezabatu du (*Ezabatu* + berrespena), eta taulan jada ez dago (geratzen direnak lehendik zeudenak dira):

![Ikaslea erabiltzaileak iruzkina ezabatu du](intranet/docs/img/28-ikaslea-kudeaketa-ezabatuta.png)

### 3.8 Datuen ibilbidearen diagrama

```mermaid
sequenceDiagram
    participant N as Nabigatzailea (iruzkinak.php + js/app.js)
    participant P as PHP endpointak (PHP/...)
    participant D as MySQL (intranet.iruzkinak)

    N->>P: fetch GET getAll
    P->>P: saioa egiaztatu
    P->>D: SELECT id, egilea, testua, data (PDO)
    D-->>P: errenkadak
    P-->>N: JSON {msg:"success", data:[...]}
    N->>N: DOM eguneratu (textContent)

    N->>P: fetch POST insert (param={"testua":"..."})
    P->>P: saioa, metodoa eta testua balidatu
    P->>D: INSERT (egilea saiotik)
    P-->>N: JSON {msg:"success"}
    N->>P: fetch GET getAll (zerrenda eguneratzeko)

    N->>P: fetch POST deleteId (param={"id":N})
    P->>D: DELETE WHERE id = :id
    P-->>N: JSON {msg:"success"} edo 404
```

### 3.9 Modu egokiago bat

Gaur egun dagoena funtzionala eta segurua da, baina hobetu daiteke:

- **Ezabatzeko baimenak.** Gaur edozein erabiltzaile saioduna ezaba dezake edozein iruzkin (hala eskatzen da). Produkzioan, rol bat (`admin`) gehituko nuke `kudeaketa` eta `deleteId` mugatzeko, eta erabiltzaileek beren iruzkinak bakarrik ezabatzeko aukera.
- **CSRF token.** Orain POST eskaerak ez daramate tokenik. Saioan token bat sortu eta eskaera bakoitzean egiaztatuko nuke.
- **Pasahitza fitxategian.** Datu-basearen pasahitza `konexioa.php`-n dago (Git-etik kanpo). Hobe: ingurune-aldagaiak edo Apache-ren konfigurazioa.
- **HTTPS.** Intraneta HTTP bidez dabil; HTTPS jarriz gero, saio-cookiea `Secure` eta `HttpOnly` markatu daiteke.
- **Saio-hasierako saiakerak mugatu** (indar gordinaren aurka) eta `session_regenerate_id()` erabili saioa hasterakoan.
- **Orrikatzea.** Iruzkin asko badaude, `getAll`-ek `LIMIT/OFFSET` onartu beharko luke.

---

## 4. GitHub

Taldearen biltegia: `https://github.com/Erronka2/Erronka2`. Intraneta `intranet/` karpetan dago.

- `.gitignore`-k `konexioa.php` baztertzen du; `konexioa.example.php` igotzen da (pasahitz errealik gabe).
- Commit mezuak euskaraz eta atal bakoitzeko:

| Commit | Edukia |
|---|---|
| Intraneteko oinarria: login, hasiera, dokumentuak eta kontaktua | Oinarria |
| Iruzkinen orria gehitu | `iruzkinak.php` |
| Iruzkinak ezabatzeko kudeaketa panela gehitu | `kudeaketa.php` |
| PHP API (getAll, insert, deleteId) eta fetch bidezko app.js gehitu | API eta JS |
| Iruzkinen orria fetch erabiliz berridatzi | Orria `fetch`-era pasatu |
| Kudeaketa panela fetch erabiliz berridatzi | Panela `fetch`-era pasatu |

Subida bakoitzaren aurretik `git pull` egiten da, taldekideen aldaketekin gatazkarik ez izateko. `git push --force` ez da inoiz erabiltzen.

![git push](intranet/docs/img/25-git-push-fetch.png)
![Intranet karpeta GitHub-en](intranet/docs/img/18-github-intranet-karpeta.png)
![Intranet fitxategiak GitHub-en](intranet/docs/img/19-github-fitxategiak.png)
![Git historia](intranet/docs/img/17-git-log.png)

### Taldekideak

Biltegiak lau kide ditu, guztiak **Write** rolarekin (*Settings → Collaborators and teams*). Horrela taldekide guztiek biltegian zuzenean commit-ak egin ditzakete.

![Biltegiaren sarbidea: lau kide, Write rola](intranet/docs/img/32-github-kolaboratzaileak.png)

### Planifikazio-taula

Taldeak *Planifikazioa* izeneko proiektu-taula bat erabiltzen du (*Projects*), `Todo`, `In Progress` eta `Done` zutabeekin. Ataza bakoitza biltegiaren *issue* bati lotuta dago (`Erronka2 #N`) eta hasiera eta amaiera datak ditu. Atazak aurrera joan ahala zutabe batetik bestera mugitzen dira.

![Planifikazioa taula: Todo, In Progress eta Done zutabeak](intranet/docs/img/33-github-planifikazioa.png)

> **Osatu beharrekoa:** commit-ak egun desberdinetan banatu, jarduera ikusgai egoteko, eta intranetari dagozkion atazak (kopiak, saioa, iruzkinak, GLPI, kudeaketa panela) `Done` zutabera mugitu.

---

## 5. Ebidentzien taula

| Irizpidea | Non dago | Egoera |
|---|---|---|
| WordPress kopia eta berrezarketa | [2.1](#21-aukeratutako-metodoa-updraftplus) | Eginda |
| Bigarren kopia-sistema | [2.3](#23-bigarren-kopia-sistema) | Osatu beharrekoa |
| Arazoak eta konponbideak | [2.2](#22-migrazioan-aurkitutako-arazoak-eta-konponbideak) | Eginda |
| Intranet-aren diseinua eta erabilera | [3.1](#31-erabilera-gida), [3.2](#32-diseinua) | Eginda |
| Saioa eta pasahitz zifratuak (bcrypt) | [3.3](#33-saioa-hasteko-sistema) | Eginda |
| GLPI sarbidea | [3.4](#34-glpi-sarbidea) | Eginda |
| Kanpoko liburutegia kendu (`fetch`) | [3.5](#35-kanpoko-liburutegiak) | Eginda |
| Iruzkinak: ikusi, idatzi, ezabatu | [3.7](#37-iruzkinak-eta-kudeaketa-api--fetch) | Eginda |
| Datuen ibilbidearen diagrama | [3.8](#38-datuen-ibilbidearen-diagrama) | Eginda |
| Modu egokiago bat | [3.9](#39-modu-egokiago-bat) | Eginda |
| GitHub eta planifikazioa | [4](#4-github) | Taldekideak eta taula falta |
