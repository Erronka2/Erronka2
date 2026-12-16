# Kontingentzia-plana: erronkaren sarea eta zerbitzuak


Plan honek zehazten du zer egin erronkako sareko elementu batek huts egiten duenean edo segurtasun-intzidente bat gertatzen denean: nork erabakitzen duen, zein ordenatan berreskuratzen den eta nola egiaztatzen den dena ondo dabilela.

## Aurkibidea

1. [Irismena eta aktiboak](#1-irismena-eta-aktiboak)
2. [Arriskuak](#2-arriskuak)
3. [Ardurak eta aktibazioa](#3-ardurak-eta-aktibazioa)
4. [Prebentzioa eta babeskopiak](#4-prebentzioa-eta-babeskopiak)
5. [Erantzun-prozedurak](#5-erantzun-prozedurak)
6. [Berreskuratze-ordena](#6-berreskuratze-ordena)
7. [Itzulera normaltasunera](#7-itzulera-normaltasunera)
8. [Probak eta mantentze-lanak](#8-probak-eta-mantentze-lanak)
9. [Intzidenteen erregistroa](#9-intzidenteen-erregistroa)

## 1. Irismena eta aktiboak

- **RTO:** zerbitzua berreskuratzeko gehieneko denbora.
- **RPO:** gehienez zenbat denborako datuak gal daitezkeen.

RTO eta RPO balioak proposamenak dira; taldeak berretsi behar ditu.

| Aktiboa | Helbidea | Huts egiten badu | Lehentasuna | RTO | RPO |
| --- | --- | --- | --- | --- | --- |
| pfSense .81 (Isard) | WAN 192.168.71.81, LAN 192.168.10.254 | LANak, OPT1ek eta DMZak atebidea galtzen dute; tunela eta IDSa ere erortzen dira | Kritikoa | 2 h | Azken aldaketa |
| ORBIS.lan domeinuko DCa | 192.168.10.1 | Domeinuko saio-hasierak eta DCaren gainerako zerbitzuak | Kritikoa | 4 h | 24 h |
| WordPress zerbitzaria (DMZ) | 192.168.30.1 | Webgunea ez dago erabilgarri | Altua | 4 h | 24 h |
| pfSense .82 (Proxmox) | WAN 192.168.71.82, LAN 192.168.40.254 | 192.168.40.0/24 sareak atebidea eta tunela galtzen ditu | Altua | 4 h | Azken aldaketa |
| IPsec tunela | 192.168.10.0/24 ↔ 192.168.40.0/24 | Bi LANek ez dute elkar ikusten; bakoitzak bere aldean lanean jarraitzen du | Altua | 2 h | – |
| D-Link DGS-1510-20 switcha | 192.168.71.73 | VLAN 1, 50 eta 60ko ekipoek konexioa galtzen dute | Altua | 4 h | Azken aldaketa |
| Suricata IDSa | .81, OPT2 interfazea | DMZko sarbideak ez dira detektatzen; trafikoa ez da eteten | Ertaina | 8 h | Azken aldaketa |
| T-Pot honeypota (DMZ) | 192.168.30.55 | Erasoen erregistroa gelditzen da; ez dio erabiltzaileei eragiten | Baxua | 3 egun | 7 egun |

**Hutsegite-puntu bakarra:** pfSense .81. Haren mende daude LANa, DMZa, tunela eta IDSa.

## 2. Arriskuak

| # | Arriskua | Probabilitatea | Eragina | Neurria |
| --- | --- | --- | --- | --- |
| R1 | pfSense-ren `admin` pasahitza lehenetsia da (pfSense-ren abisua bi ekipoen pantaila-argazkietan ageri da) | Altua | Kritikoa | Berehala aldatu bi ekipoetan |
| R2 | Honeypota eta WordPress DMZ berean daude. Honeypota konprometituz gero, zuzenean eraso diezaioke 192.168.30.1i, eta Suricatak ez du ikusten: trafiko hori ez da suebakitik pasatzen | Ertaina | Altua | Honeypota bere sare isolatura eraman |
| R3 | WordPress-en kopiak makina berean daude (`/root`), eta ez dute `/var/www/html` osoa barne hartzen | Ertaina | Altua | Kopia osoa egin eta makinatik kanpo gorde |
| R4 | pfSense .81 erortzea edo haren konfigurazioa hondatzea | Ertaina | Kritikoa | `config.xml` kanpoan gorde eta makina birtualaren kopia izan |
| R5 | Iragazketa desaktibatuta geratzea (`pfctl -d`): ez araurik, ez NATik, ez tunelik | Ertaina | Altua | Ez erabili; erabiliz gero, `pfctl -e` exekutatu |
| R6 | DMZko zerbitzari bat konprometitzea | Ertaina | Altua | Suricataren alertak egunero begiratu, sistemak eguneratu |
| R7 | Switcharen konfigurazioa galtzea, gorde gabe berrabiarazteagatik | Baxua | Altua | **Guardar → Guardar configuración** aldaketa bakoitzaren ondoren |
| R8 | WordPress-en TLS ziurtagiria iraungitzea (2027/12/15) | Ziurra, data horretan | Baxua | Hilabete lehenago berritu |
| R9 | Offloading-aldaketa aplikatu gabe egotea .81ean | Ertaina | Baxua | Berrabiaraztea programatu, tunelaren etena abisatuta |

## 3. Ardurak eta aktibazioa

| Rola | Egitekoa | Izena | Telefonoa / posta |
| --- | --- | --- | --- |
| Planaren arduraduna | Plana aktibatu eta itxi, lehentasunak erabaki | *bete* | *bete* |
| Sareko teknikaria | pfSense, IPsec, switcha | *bete* | *bete* |
| Sistemetako teknikaria | WordPress, DCa, T-Pot, babeskopiak | *bete* | *bete* |
| Komunikazioa | Erabiltzaileei eta zuzendaritzari abisatu | *bete* | *bete* |
| Ordezkoa | Arduraduna ez dagoenean haren lekua hartu | *bete* | *bete* |

| Maila | Noiz | Nork aktibatzen du | Erantzuna |
| --- | --- | --- | --- |
| 1. Arina | Suricata edo honeypota erorita | Edozein teknikarik | Lan-orduetan konpondu eta erregistratu |
| 2. Larria | Tunela, WordPress, .82 edo switcha erorita | Teknikariak, arduradunari abisatuta | Berehala hasi dagokion prozedura |
| 3. Kritikoa | .81 edo DCa erorita, edo edozein ekipo konprometituta | Planaren arduradunak | Talde osoa; gainerako lanak gelditu |

RTOaren erdia igarota konponbiderik ez badago, igo maila bat.

## 4. Prebentzioa eta babeskopiak

Egutegi hau proposamena da. Gaur egun dokumentatuta dauden kopia bakarrak WordPress-en `/root` karpetakoak eta switcharen barruko `C:/config.cfg` dira.

| Zer | Nola | Maiztasuna | Gorde |
| --- | --- | --- | --- |
| pfSense .81 eta .82 | **Diagnostics › Backup & Restore**, kopia zifratuta | Aldaketa bakoitzaren ondoren eta astero | 5 bertsio |
| .82ko makina birtuala | Proxmox-en babeskopia | Astero | 4 aste |
| WordPress | Beheko komandoak | Egunero | 14 egun |
| DCa | Sistemaren egoeraren kopia (*System State*) | Egunero | 14 egun |
| Switcha | Konfigurazio-fitxategia ordenagailura deskargatu | Aldaketa bakoitzaren ondoren | 3 bertsio |
| T-Pot | `~/tpotce/data` eta `~/tpotce/.env` | Astero | 4 aste |

Erabili 3-2-1 araua: 3 kopia, 2 euskarri desberdinetan, 1 beste leku batean.

> [!WARNING]
> `config.xml`, `.env`, `wp-config.php` eta TLS gakoak sekretuak dituzte (IPsec-en PSKa, pasahitzak). Ez igo inoiz GitHubera.

WordPress-en kopia osoa, zerbitzarian root gisa:

```bash
D=$(date +%F)
umask 077
mysqldump --single-transaction wordpress --result-file=/root/wordpress-$D.sql
tar czf /root/wordpress-$D.tar.gz /var/www/html /etc/apache2 \
  /etc/ssl/certs/wordpress.crt /etc/ssl/private/wordpress.key /root/wordpress-$D.sql
sha256sum /root/wordpress-$D.tar.gz
```

Ondoren, atera `.tar.gz` fitxategia zerbitzaritik eta egiaztatu helmugan sha256 bera duela.

## 5. Erantzun-prozedurak

Kasu guztietan: idatzi ordua, abisatu arduradunari eta ez aldatu bi gauza batera.

### 5.1. pfSense .81 erorita

**Sintomak:** LANak eta DMZak ez dute irteerarik, `https://192.168.10.254` ez dabil eta tunela erorita dago.

1. Isarden, egiaztatu makina piztuta dagoela eta ireki haren kontsola.
2. Abiarazten bada baina gaizki badabil, kontsolako menuan erabili **Restore recent configuration** azken aldaketaren aurreko konfiguraziora itzultzeko.
3. Abiarazten ez bada, sortu makina berria pfSense 2.7.2rekin eta esleitu interfazeak: WAN em0, LAN vtnet0, OPT2 vtnet2. OPT1en interfazea kopiatik baieztatu.
4. Jarri LANaren IPa (192.168.10.254/24), sartu webgunera eta kargatu azken `config.xml` **Diagnostics › Backup & Restore** atalean.
5. Kopiarik ez badago, birsortu eskuz: interfazeak, suebakiaren arauak, [IPsec tunela](ipsec-tunela.md) eta [Suricata](suricata-ids.md), ordena horretan. PSK berria jarri bi aldeetan.
6. Egiaztatu: Interneteko irteera LANetik, pinga 192.168.30.1era eta 192.168.40.254ra, eta Suricata berdez.

### 5.2. pfSense .82 erorita

**Sintomak:** 192.168.40.0/24 sareak ez du irteerarik.

1. Proxmoxen, egiaztatu makinaren egoera eta ireki kontsola.
2. Leheneratu azken makina-kopia. Ez badago, instalatu pfSense eta kargatu `config.xml`.
3. Egiaztatu interfazeak: WAN em0 (192.168.71.82), LAN vtnet0 (192.168.40.254/24).
4. Egiaztatu tunela (5.3. atala).

### 5.3. IPsec tunela erorita

**Sintomak:** bi LANek Interneterako irteera dute, baina ez dute elkar ikusten.

1. Egiaztatu bi pfSense-ak piztuta daudela eta WAN helbideak aldatu ez direla (192.168.71.81 eta 192.168.71.82).
2. Bi ekipoetan, egiaztatu iragazketa aktibo dagoela **Diagnostics › Command Prompt** atalean:

   ```bash
   pfctl -s info | head -1    # Status: Enabled
   pfctl -e                   # Disabled agertzen bada bakarrik
   ```

3. **Status › IPsec**: sakatu **Disconnect P1** eta gero **Connect P1 and P2s**.
4. Egoeraren arabera jarraitu:
   - **1. fasea ez da *Established*:** alderatu PSKa, IKEv2, AES-128, SHA-256 eta DH 14 bi aldeetan.
   - **1. fasea bai, 2. fasea ez da *Installed*:** alderatu sareak (192.168.10.0/24 ↔ 192.168.40.0/24) eta PFS 14.
   - **Biak ondo, baina trafikorik ez:** berrikusi **Firewall › Rules › IPsec** arauak.
5. Arrazoia aurkitzen ez bada, begiratu **Status › System Logs › IPsec**.
6. Egiaztatu pinga bi noranzkoetan: 192.168.10.52tik 192.168.40.3ra eta alderantziz.

**Behin-behineko irtenbidea:** egoitza bakoitzak bere aldetik jarraitzen du lanean. Ez ireki pfSense-ren weba edo barne-zerbitzuak WANera tunela ordezteko.

### 5.4. WordPress erorita

1. Begiratu zer dagoen geldirik, eta abiarazi:

   ```bash
   systemctl status apache2 mysql
   apache2ctl configtest
   df -h
   systemctl restart mysql apache2
   ```

2. Konpontzen ez bada, leheneratu azken kopia osoa. Ordeztu `DATA` kopiaren datarekin:

   ```bash
   tar xzf /root/wordpress-DATA.tar.gz -C /
   mysql wordpress -e 'source /root/wordpress-DATA.sql'
   systemctl restart apache2
   ```

3. Makina galdu bada, instalatu lehenik Ubuntu, Apache, PHP eta MySQL, jarri 192.168.30.1 IPa, eta sortu `wordpress` datu-basea eta `wp-config.php` fitxategiko erabiltzailea. Gero egin 2. urratsa.
4. Egiaztatu `curl -sk --head https://192.168.30.1` komandoak **200 OK** ematen duela.

> [!NOTE]
> `/root/wordpress.sql` kopia zaharra HTTPS aktibatu aurrekoa da. Hura leheneratuz gero, WordPress-en helbideak `http://` izango dira berriro, eta `siteurl` eta `home` balioak `https://192.168.30.1` helbidera eguneratu behar dira.

### 5.5. Domeinuko DCa erorita

1. Abiarazi makina eta egiaztatu 192.168.10.1ek pingari erantzuten diola.
2. Domeinuan beste DCrik badago, egiaztatu hark zerbitzua ematen duela eta ez leheneratu kopiarik presaka.
3. DC bakarra bada, leheneratu azken *System State* kopia direktorio-zerbitzuak leheneratzeko moduan (DSRM). DSRM pasahitza gordeta egon behar da.
4. Egiaztatu `dcdiag` komandoarekin eta bezero batetik saioa hasita.

### 5.6. Switcha erorita

1. Egiaztatu elikadura eta portuetako argiak.
2. Konfigurazioa galdu bada, kargatu gordetako fitxategia. Ez badago, birsortu: 1–5 portuak VLAN 1ean, 6–10 VLAN 50ean eta 11–20 VLAN 60an; interfazeak 192.168.50.254/24 eta 192.168.60.254/24.
3. Konektatu kudeaketa-ekipoa 1–5 portuetako batera.
4. Gailua hondatuta badago, erabili VLANak onartzen dituen ordezko switch bat banaketa berarekin.
5. Gorde konfigurazioa.

### 5.7. Suricata geldituta edo alerta gehiegirekin

1. **Services › Suricata › Interfaces**: berrabiarazi OPT2.
2. Abiarazten ez bada, begiratu **Logs View** fitxa; aldatutako azken araua desaktibatu.
3. Alerta faltsu asko badaude, ezabatu arau zehatz hori **Suppress** zerrendaren bidez, ez kategoria osoa.
4. Egiaztatu ping bat bidalita LANetik 192.168.30.1era: «dmz ping entrante» alerta agertu behar da.

IDSa geldirik dagoen bitartean, begiratu eskuz **Status › System Logs › Firewall**.

### 5.8. DMZko ekipo bat konprometituta

**Sintomak:** DMZko ekipo batek LANera edo kanpora konexio arraroak abiaraztea, WordPress-en fitxategi edo administratzaile ezezagunak, edo honeypotaren 64295 portuan saio ezezagunak. Honeypotaren 22, 80 eta 443 portuetako erasoak normalak dira: horretarako dago.

1. **Isolatu:** deskonektatu makinaren sare-txartela Isarden. Suebakiko arau bat ez da nahikoa, DMZko ekipoen arteko trafikoa ez baita handik pasatzen.
2. **Ez itzali eta ez ezabatu ezer** oraindik: atera makinaren kopia edo argazkia eta gorde Suricataren alertak, suebakiaren logak eta orduak. Alerts fitxako orduak UTCn daude.
3. **Egiaztatu hedapena:** begiratu jatorri horretako konexiorik izan den 192.168.30.1era, LANera edo tunelaren beste aldera.
4. **Aldatu kredentzialak** ekipo garbi batetik: zerbitzariarenak, datu-basearenak, WordPress-enak eta han erabilitako beste edozein.
5. **Birsortu makina** kopia garbi batetik, intzidentea baino lehenagokotik. Ez garbitu konprometitutako sistema.
   - Honeypota bada, instalatu berriro [T-Pot dokumentuaren](t-pot-honeypota.md) arabera.
6. **Konpondu sarrera-bidea** sarera berriro konektatu aurretik.
7. **Datu pertsonalak** ukitu badira, abisatu berehala arduradunari: DBEOk 72 orduko epea ematen du, oro har, datuak babesteko agintaritzari jakinarazteko, pertsonentzat arriskurik egotea ezinezkotzat jotzen denean izan ezik.

### 5.9. pfSense bat konprometituta edo pasahitza ezagututa

1. Isolatu haren WANa eta atera konfigurazioaren kopia, ebidentzia gisa.
2. Instalatu berriro eta kargatu intzidentea baino lehenagoko `config.xml`.
3. Aldatu `admin` pasahitza eta IPsec-en PSKa bi aldeetan.
4. Berrikusi erabiltzaileak, suebakiaren arauak eta NATa, banan-banan.

## 6. Berreskuratze-ordena

Dena batera erortzen bada, jarraitu ordena hau. Ez pasatu hurrengora aurrekoa egiaztatu arte.

| Ordena | Elementua | Egiaztapena |
| --- | --- | --- |
| 1 | Switcha | Kudeaketa-ekipotik `http://192.168.71.73` irekitzen da |
| 2 | pfSense .81 | LANak Interneterako irteera du |
| 3 | DCa (192.168.10.1) | Domeinuko erabiltzaile batek saioa hasten du |
| 4 | WordPress | `https://192.168.30.1` helbideak 200 OK ematen du |
| 5 | pfSense .82 | 192.168.40.0/24 sareak irteera du |
| 6 | IPsec tunela | Pinga bi noranzkoetan, 4/4 |
| 7 | Suricata | Proba-pingak alerta sortzen du |
| 8 | T-Pot | `docker ps` komandoak edukiontziak martxan erakusten ditu |

Intzidentea segurtasunekoa bada, jarri Suricata WordPress baino lehen.

## 7. Itzulera normaltasunera

- [ ] 6. ataleko egiaztapen guztiak gaindituta
- [ ] Behin-behineko aldaketak eta arauak kenduta
- [ ] Babeskopia berria eginda eta kanpoan gordeta
- [ ] Erabiltzaileei amaiera jakinarazita
- [ ] Intzidentea erregistratuta (9. atala)
- [ ] Bost eguneko epean bilera eginda: zer gertatu zen, zerk funtzionatu zuen, zer aldatu

## 8. Probak eta mantentze-lanak

| Proba | Maiztasuna | Gainditzeko irizpidea | Azken data | Emaitza |
| --- | --- | --- | --- | --- |
| WordPress-en kopia proba-makina batean leheneratu | Hiru hilean behin | Webgunea 4 h baino lehen martxan | *egiteke* | |
| pfSense-ren `config.xml` proba-makina batean kargatu | Hiru hilean behin | Arauak eta tunela agertzen dira | *egiteke* | |
| Tunela eten eta berreskuratu | Hiru hilean behin | 2 h baino lehen | *egiteke* | |
| Suricataren proba-alerta | Astero | Alerta agertzen da | 2026/12/15 | Gaindituta |
| Intzidente-simulazioa mahai gainean | Urtean behin | Denek dakite zer egin | *egiteke* | |

Berrikusi plana urtean behin, eta sarean aldaketa bat edo intzidente bat dagoen bakoitzean.

**Berehala egiteko:**

- [ ] `admin` pasahitza aldatu bi pfSense-etan (R1)
- [ ] Bi `config.xml` fitxategiak deskargatu eta zifratuta gorde (R4)
- [ ] WordPress-en kopia osoa egin eta zerbitzaritik atera (R3)
- [ ] Switcharen konfigurazioa deskargatu (R7)
- [ ] Kontaktuen taula bete
- [ ] Honeypota WordPress-etik bereizteko sarea erabaki (R2)
- [ ] .81 berrabiarazi offloading-aldaketa aplikatzeko (R9)

## 9. Intzidenteen erregistroa

| Data eta ordua | Aktiboa | Maila | Zer gertatu zen | Zer egin zen | Berreskuratze-denbora | Arduraduna |
| --- | --- | --- | --- | --- | --- | --- |
| | | | | | | |
