# Sare-zerbitzuen dokumentazioa: DHCP Relay, SFTP eta HTTPS

Dokumentu honek hiru konfigurazio biltzen ditu: pfSense bidezko DHCP Relay, WordPress zerbitzariko SFTP sarbidea eta WordPress-en HTTPS aktibatzea.

## Aurkibidea

- [1. DHCP Relay pfSense-n](#1-dhcp-relay-pfsense-n)
- [2. SFTP zerbitzaria](#2-sftp-zerbitzaria)
- [3. HTTPS WordPress-en](#3-https-wordpress-en)

---

## 1. DHCP Relay pfSense-n

Helburua: sare bateko Windows zerbitzariaren DHCPa beste sare bateko ekipoei ematea.

### 1.1. Aurretiazko prestaketa

1. Windows zerbitzarian **eremu (ambito) berri bat** sortu, beste sarearen helbideekin.
2. Eremua sortu ondoren, pfSense-ko **DHCP Server** aukera guztiak kendu. Gure kasuan, pfSense-ren helbidea `192.168.10.254` da.
3. **Interfaces** atalean atebidea (gateway) jarri, ekipo guztiek konexioa izan dezaten. Guk `192.168.71.254` jarri dugu.

![SAR1 - Interfazearen IPv4 konfigurazio estatikoa](img/SAR1.png)

*SAR1. Interfazearen IPv4 helbidea eta atebidea.*

### 1.2. DHCP Server desgaitu

**Services > DHCP Server** atalean, sare-txartel guztietan `Enable` laukia kendu. Irudian ikusten den moduan geratu behar da:

![SAR2 - DHCP Server desgaituta](img/SAR2.png)

*SAR2. DHCP Server desgaituta, DHCP Relay gaituta dagoelako.*

Horrela DHCP Relay erabil dezakegu, eta sare batetik bestera DHCPa eman.

### 1.3. DHCP Relay gaitu

**Services > DHCP Relay** atalean:

| Aukera | Balioa |
| --- | --- |
| Enable | Enable DHCP Relay (markatuta) |
| Downstream Interfaces | `OPT1` (relay egin nahi dugun sarea) |
| CARP Status VIP | `none` |
| Upstream Servers | `192.168.10.1` (DHCPa duen zerbitzaria, gure kasuan Windows Server) |

![SAR3 - DHCP Relay konfigurazioa](img/SAR3.png)

*SAR3. DHCP Relay konfigurazioa.*

Hori eginda, `192.168.20.0` sareko ordenagailuek DHCP bidez jasoko dute helbidea, baina oraindik ez dute Internetik izango.

### 1.4. Interneterako sarbidea: suebakiaren araua

Internet izateko, **Firewall > Rules** atalean sartu eta arau hau aplikatu:

| Aukera | Balioa |
| --- | --- |
| Action | `Pass` |
| Interface | `OPT1` |
| Address Family | `IPv4` |
| Protocol | `Any` |
| Source | `OPT1 subnets` |

![SAR4 - Suebakiaren araua](img/SAR4.png)

*SAR4. OPT1 interfazeko suebakiaren araua.*

---

## 2. SFTP zerbitzaria

Helburua: erabiltzaile bakoitzak SFTP bidez bere karpetara bakarrik sartu ahal izatea.

### 2.1. Taldea eta erabiltzaileak sortu

```bash
sudo groupadd sftp_orbis

sudo useradd -m -g sftp_orbis Oinatz
sudo useradd -m -g sftp_orbis Adrian
sudo useradd -m -g sftp_orbis Anne
sudo useradd -m -g sftp_orbis Sara

sudo passwd Oinatz
sudo passwd Adrian
sudo passwd Anne
sudo passwd Sara
```

![SAR5 - Taldea eta erabiltzaileak sortzea](img/SAR5.png)

*SAR5. Taldea, erabiltzaileak eta pasahitzak sortzea.*

> **Oharra:** pasahitza aldatzeko komandoa `passwd` da; `password` ez da existitzen.

### 2.2. `igotzeko` karpetak sortu

Erabiltzaileak sortu ondoren, bakoitzarentzat `igotzeko` izeneko karpeta sortu dugu. Karpeta nagusiaren jabea `root` da, eta `igotzeko` karpetarena erabiltzailea bera.

```bash
sudo chown root:root /home/Oinatz
sudo mkdir /home/Oinatz/igotzeko
sudo chown Oinatz:sftp_orbis /home/Oinatz/igotzeko

sudo chown root:root /home/Adrian
sudo mkdir /home/Adrian/igotzeko
sudo chown Adrian:sftp_orbis /home/Adrian/igotzeko

sudo chown root:root /home/Anne
sudo mkdir /home/Anne/igotzeko
sudo chown Anne:sftp_orbis /home/Anne/igotzeko

sudo chown root:root /home/Sara
sudo mkdir /home/Sara/igotzeko
sudo chown Sara:sftp_orbis /home/Sara/igotzeko
```

![SAR6 - igotzeko karpetak sortzea](img/SAR6.png)

*SAR6. Karpetak sortzea eta jabeak esleitzea.*

### 2.3. SSH zerbitzaria konfiguratu

SSH zerbitzariaren konfigurazio-fitxategian (`/etc/ssh/sshd_config`) hau gehitu dugu:

```sshconfig
Match Group sftp_orbis
        ChrootDirectory /home/%u
        ForceCommand internal-sftp
        X11Forwarding no
        AllowTcpForwarding no
```

- `ChrootDirectory /home/%u`: erabiltzailea bere karpetan mugatzen du.
- `ForceCommand internal-sftp`: SFTP bakarrik onartzen du, ez kontsolako saiorik.
- `X11Forwarding no` eta `AllowTcpForwarding no`: birbideratzeak desgaitzen ditu.

Ondoren, zerbitzua berrabiarazi:

```bash
sudo systemctl restart ssh
```

### 2.4. Konexioa probatu eta baimenak zuzendu

```bash
sftp Oinatz@192.168.30.1
```

Lehen proban, `ls` egitean `remote readdir("/"): Permission denied` errorea agertu da. Konpontzeko, karpeta nagusien baimenak aldatu ditugu:

```bash
sudo chmod 755 /home/Oinatz
sudo chmod 755 /home/Anne
sudo chmod 755 /home/Adrian
sudo chmod 755 /home/Sara
```

Berriro konektatuta, `ls` komandoak `igotzeko` karpeta erakusten du.

![SAR7 - SSH konfigurazioa eta SFTP proba](img/SAR7.png)

*SAR7. SSH konfigurazioa, baimen-errorea eta konponketa.*

### 2.5. FileZilla bidezko egiaztapena

FileZillarekin `sftp://192.168.30.1` zerbitzarira konektatu gara `Oinatz` erabiltzailearekin, eta direktorioa ondo zerrendatu da.

![SAR8 - FileZilla bidezko konexioa](img/SAR8.png)

*SAR8. FileZilla bidezko SFTP konexioa.*

---

## 3. HTTPS WordPress-en

*Data: 2026-12-15 · Egilea: Oinatz*

### 3.1. Laburpena

WordPress zerbitzarian HTTPS aktibatu da **autosinatutako ziurtagiri** batekin. Makinak IP pribatu bat (`192.168.30.1`) baino ez du, eta ez du domeinu publikorik; beraz, ezin du Let's Encrypt erabili. HTTP trafiko guztia automatikoki HTTPSra birbideratzen da.

| Elementua | Balioa |
| --- | --- |
| Sistema | Ubuntu 26.04.1 LTS (makina birtuala IsardVDIn) |
| Web zerbitzaria | Apache 2.4.66 |
| Datu-basea | MySQL, `wordpress` datu-basea, `wp_` aurrizkia |
| WordPress-en karpeta | `/var/www/html` |
| Zerbitzariaren IPa | `192.168.30.1` |
| Ziurtagiria | `/etc/ssl/certs/wordpress.crt` (CN=192.168.30.1) |
| Gako pribatua | `/etc/ssl/private/wordpress.key` (600 baimenak, root) |
| Balio-epea | 2026/12/15 – 2027/12/15 (365 egun) |

### 3.2. Segurtasun-kopiak

Ezer aldatu aurretik, kopiak gorde dira `/root` karpetan:

```bash
cp -a /etc/apache2 /root/apache2.bak
cp /var/www/html/wp-config.php /root/wp-config.php.bak
mysqldump wordpress --result-file=/root/wordpress.sql
```

### 3.3. SSL aktibatu Apachen

```bash
a2enmod ssl headers
a2ensite default-ssl
```

- `ssl`: HTTPS ahalbidetzen duen modulua (`socache_shmcb` ere aktibatzen du).
- `headers`: HTTP goiburuetarako modulua, etorkizunean HSTS gehitzeko erabilgarria.
- `default-ssl`: 443 atakan entzuten duen Apacheren gunea, `DocumentRoot /var/www/html` duena.

### 3.4. Autosinatutako ziurtagiria sortu

```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout /etc/ssl/private/wordpress.key \
  -out /etc/ssl/certs/wordpress.crt \
  -subj "/CN=192.168.30.1"
```

- `-x509`: autosinatutako ziurtagiria sortzen du, eskaera (CSR) baten ordez.
- `-nodes`: gakoak ez du pasahitzik, Apache bere kabuz abiarazteko.
- `-days 365`: urtebeteko balio-epea.
- `-newkey rsa:2048`: 2048 biteko RSA gako berria.
- `-subj`: ziurtagiriaren izena (zerbitzariaren IPa).

Egiaztapena:

```bash
openssl x509 -noout -subject -dates -in /etc/ssl/certs/wordpress.crt
```

### 3.5. Ziurtagiria SSL gunean erabili

`/etc/apache2/sites-available/default-ssl.conf` fitxategian, adibideko ziurtagiria (snakeoil) berriarekin ordezkatu da:

```bash
sed -i 's/ssl-cert-snakeoil.pem/wordpress.crt/;s/ssl-cert-snakeoil.key/wordpress.key/' \
  /etc/apache2/sites-available/default-ssl.conf
```

Honela geratzen da:

```apache
SSLCertificateFile      /etc/ssl/certs/wordpress.crt
SSLCertificateKeyFile   /etc/ssl/private/wordpress.key
```

### 3.6. HTTP HTTPSra birbideratu

`/etc/apache2/sites-available/000-default.conf` fitxategian (80 atakako gunea), lerro hau gehitu da `DocumentRoot` lerroaren azpian:

```apache
Redirect permanent / https://192.168.30.1/
```

Horrela, `http://` bidezko edozein sarbidek 301 erantzuna jasotzen du, eta nabigatzailea `https://` helbidera pasatzen da.

### 3.7. WordPress-en URLa https-ra aldatu

Gunearen helbidea eta sarreren estekak eguneratu dira, WordPress-ek `http://` estekarik sor ez dezan (eduki mistoa):

```sql
UPDATE wp_options SET option_value='https://192.168.30.1'
  WHERE option_name IN ('siteurl','home');

UPDATE wp_posts SET post_content =
  REPLACE(post_content,'http://192.168.30.1','https://192.168.30.1');
```

`mysql wordpress -e 'source /root/u.sql'` komandoarekin exekutatu da. Paneleko *Ezarpenak → Orokorra → WordPress-en helbidea / Gunearen helbidea* aldatzearen baliokidea da.

### 3.8. Egiaztatu eta berrabiarazi

```bash
apache2ctl configtest       # Syntax OK
systemctl restart apache2
systemctl is-active apache2 # active
ss -tlnp sport = 443        # Apache *:443 atakan entzuten
```

`ufw` suebakia ez dago aktibo; beraz, ez da 443 ataka ireki behar izan. Aurrerago aktibatzen bada: `ufw allow 'Apache Full'`.

### 3.9. Egiaztapena

```bash
curl -s --head http://192.168.30.1
curl -sk --head https://192.168.30.1
```

Lortutako emaitza:

- `http://192.168.30.1` → **301 Moved Permanently**, `Location: https://192.168.30.1/`
- `https://192.168.30.1` → **200 OK**, eta orriak bere baliabideak (Astra gaia, scriptak, REST APIa) `https://` bidez kargatzen ditu.

### 3.10. Nabigatzailearen abisua

Lehen aldiz sartzean, nabigatzaileak **"Konexioa ez da pribatua"** abisua erakutsiko du. Normala da autosinatutako ziurtagiri batekin: ez du ziurtapen-agintaritzarik batek ere sinatzen. *Aurreratua → Jarraitu* sakatu behar da. Konexioa zifratuta doa hala ere.

Abisua saihesteko, bi aukera daude:

- domeinu publiko bat eta Let's Encrypt erabiltzea (`certbot --apache`), edo
- `wordpress.crt` konfiantzazko ziurtagiri gisa inportatzea bezero-ekipoetan.

### 3.11. Aldaketak nola desegin

```bash
a2dissite default-ssl
rm -rf /etc/apache2 && cp -a /root/apache2.bak /etc/apache2
mysql wordpress -e 'source /root/wordpress.sql'
systemctl restart apache2
```

### 3.12. Saioko oharrak

- Web kontsolak (noVNC) ez zituen Shift teklarekin idatzitako karaktereak bidaltzen (<code>: _ * | " ( )</code> eta letra larriak). Kontsolaren teklatua `loadkeys us` komandoarekin aldatu zen (berrabiaraztean bere baliora itzultzen da), eta karaktere bereziak `sed`-en `\x..` ihes-sekuentziekin idatzi ziren. Horregatik, makinan `rsa` (2048 bit lehenespenez) eta `-subj /2.5.4.3=192.168.30.1` (CNren OIDa) erabili ziren; goiko komandoen emaitza bera ematen dute.
- Arrazoi beragatik, birbideratze-lerroa letra xehez idatzi zen (`redirect permanent ...`); Apachek ez ditu maiuskulak eta minuskulak bereizten direktibetan.
- `/root` karpetan geratzen diren fitxategi laguntzaileak: `q.sql` (URLaren kontsulta) eta `u.sql` (eguneraketa). Ezaba daitezke.
