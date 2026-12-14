---
layout: page
title: "Hardware oinarriak"
---
## HARDWARE OINARRIAK

### AURKIBIDEA

### Arduinoa
* [Muntaia fisikoa](#muntaia-fisikoa-arduino-mega-protoboard-a-eta-sentsoreak)
* [Sentsoreen irakurketak](#sentsoreen-irakurketak-arduino-ideko-serial-monitor-ean-9600-baud)
* [Kodea](#arduino_sketchino-hasiera-pinak-atalaseak-eta-irakurketa-funtzioak)
  
## Erbitzaria eta biltegiratzea
* [Diskoak eta LVM bolumenak prestatzea](#1-diskoak-eta-lvm-bolumenak-prestatzea)
* [RAID 5 sortzea](#2-raid-5-sortzea-muntatzea-eta-iraunkortasuna)
* [Akats-simulazioa eta RAID 5-aren berreskurapena](#3-akats-simulazioa-eta-raid-5-aren-berreskurapena)
* [NAS direktorioa eta Samba (smbd) zerbitzua](#4-nas-direktorioa-eta-samba-smbd-zerbitzua)
* [Segurtasun-kopiak Borg Backup eta Cron bidez](#5-segurtasun-kopiak-borg-backup-eta-cron-bidez)
* [GLPI Agent instalatzea eta inbentarioa bidaltzea](#6-glpi-agent-instalatzea-eta-inbentarioa-bidaltzea)

---

### Muntaia fisikoa

Arduino Mega plaka, protoboard-a, kableatuak eta sentsoreak (mugimendu-sentsorea, soinu-sentsorea eta ur-sentsorea) fisikoki montatu dugu.

![sentsoreen muntaia fisikoa](./img/Montajea.png)

---

### Sentsoreen irakurketak

Arduino IDEko Serial Monitor leihoan sentsoreen irakurketak egin ditugu: **Movimiento detectado** / **Sin movimiento**, **Sonido detectado, amplitud: ...** eta **Agua detectada, nivel: ...**.

![sentsoreen irakurketak](./img/AD2.png)

---

### Arduino IDEko kodea

Arduino IDEko kodea idatzi dugu, muntaiak bere erantzunak eman ahal izateko eta aurreko irudiko emaitzak lortzeko.

![Arduino_sketch.ino kodearen pinak, atalaseak eta funtzioak](./img/AD3.png)

---

### arduino_db.lecturas bildumaren egiaztapena 
**mongosh** bidez **arduino_db.lecturas** bilduman **64** dokumentu gordeta daudela (**countDocuments()**) eta sentsore bakoitzaren kopurua (**sonido: 14**, **agua: 3**, **movimiento: 47**) egiaztatu dugu **aggregate** kontsultarekin.

![mongosh bidez arduino_db datu-basera konektatzea eta dokumentu-kopurua](./img/AD1.png)

---

*Serie-irakurketa zuzena*

Windows kontsolatik Python (**pyserial**, **COM3** ataka, **9600 baud**) bidez Arduinoaren serie-irteera zuzenean irakurtzeko egindako proba ageri da.

![Python pyserial bidez COM3 atakatik serie-irteera irakurtzeko proba](./img/AD4.png)

---

*Script-aren exekuzioa eta sentsoreen biltegiratzea*

### arduino_db.lecturas bildumaren egiaztapena 
**mongosh** bidez **arduino_db.lecturas** bilduman **64** dokumentu gordeta daudela (**countDocuments()**) eta sentsore bakoitzaren kopurua (**sonido: 14**, **agua: 3**, **movimiento: 47**) egiaztatu dugu **aggregate** kontsultarekin.

![mongosh bidez arduino_db datu-basera konektatzea eta dokumentu-kopurua](./img/AD1.png)

---

### mongosh konexioa

**mongosh** bezeroaren bidez **arduino** erabiltzailearekin (**--authenticationDatabase arduino_db**, *127.0.0.1:27017*) **arduino_db** datu-basera konektatzeko eta dokumentu-kopurua egiaztatzeko terminal-saioa ageri da.


![mongosh bidez countDocuments eta aggregate kontsulten egiaztapena](./img/AD6.png)

---

*Azken 10 dokumentuen egiaztapena*

**db.lecturas.find().sort({ fecha: -1 }).limit(10)** kontsultarekin bildumako azken dokumentuak (**fecha** **ISODate** formatuan, **sensor**, **valor**, **texto**) ondo gorde direla egiaztatu dugu.

![db.lecturas bildumako azken 10 dokumentuen egiaztapena](./img/AD7.png)

---

# Zerbitzariaren biltegiratzea, RAID 5, NAS eta segurtasun-kopiak (Borg)

## 1. Diskoak eta LVM bolumenak prestatzea

Hemen lehenik sistemako diskoen eta partizioen egoera begiratu dugu **lsblk** komandoarekin, eta gero bolumen-taldearen (**ubuntu-vg**) espazio erabilgarria egiaztatu dugu **sudo vgs** bidez.

![HW1](./img/HW1.png)
![HW2](./img/HW2.png)

---

Ondoren, **ubuntu-vg** bolumen-taldean 2 GB-eko lau bolumen logiko (**raid_d1**, **raid_d2**, **raid_d3** eta **raid_d4**) sortu ditugu **lvcreate** komandoarekin, eta **sudo lvs** bidez egiaztatu dugu ondo sortu direla.

![HW3](./img/HW3.png)

---

## 2. RAID 5 sortzea, muntatzea eta iraunkortasuna

**mdadm** instalatuta dagoela egiaztatu dugu eta 3 gailurekin (**raid_d1**, **raid_d2** eta **raid_d3**) /dev/md0 RAID 5 bolumena sortu dugu. Gero */proc/mdstat* eta watch bidez sinkronizazioaren egoera jarraitu dugu.

![HW4](./img/HW4.png)
![HW5](./img/HW5.png)
![HW6](./img/HW6.png)
![HW7](./img/HW7.png)

---

Hemen *sudo mdadm --detail /dev/md0* komandoarekin RAID 5 bolumenaren xehetasunak berrikusi ditugu (egoera **clean**, 3 gailu aktibo eta 512K chunk tamaina).

![HW8](./img/HW8.png)

---

Jarraian, */mnt/raid5* muntatze-puntua sortu dugu, */dev/md0* bertan muntatu dugu eta *lsblk* zein *df -h /mnt/raid5* bidez espazioa eta muntaketa egiaztatu ditugu.

![HW9](./img/HW9.png)

---

Berrabiaraztean muntaketa eta RAID konfigurazioa automatikoki eta modu iraunkorrean mantentzeko, */etc/fstab* eta */etc/mdadm/mdadm.conf* fitxategiak egiaztatu ditugu.

![HW10](./img/HW10.png)

---

## 3. Akats-simulazioa eta RAID 5-aren berreskurapena

RAIDaren akatsen aurreko erresilientzia probatzeko, *raid_d2* gailua akasdun (*--fail*) markatu dugu */dev/md0* bolumenean.

![HW11](./img/HW11.png)

---

Akatsaren ondoren, */proc/mdstat* begiratu dugu (*[3/2] [U_U]* eta *dm-2[1](F)* agertzen dira) eta */mnt/raid5/prueba.txt* fitxategiko datua (*dato importante*) irakurri dugu, datuak ez direla galdu egiaztatzeko.

![HW12](./img/HW12.png)

---

Gero, ordezko gailuarekin berreskuratze-prozesua (recovery) martxan zegoela egiaztatu dugu **/proc/mdstat** bidez, eta berreskurapena amaitzean **sudo mdadm --detail /dev/md0** bidez berriro *clean* egoeran zegoela baieztatu dugu.

![HW13](./img/HW13.png)
![HW14](./img/HW14.png)
![HW15.jpg](./img/HW15.jpg)

---

## 4. NAS direktorioa eta Samba (`smbd`) zerbitzua

Hemen [NAS] partekatzearen konfigurazioa (testparm -s) egiaztatu dugu **/mnt/raid5/nas** bidearekin, 0660 eta 02770 maskarekin eta *@nasusers* taldearekin. Ondoren, **smbd** zerbitzua berrabiarazi eta aktibo dagoela egiaztatu dugu.

![HW16](./img/HW16.png)
![HW17](./img/HW17.png)

---

Zerbitzariaren IP helbideak begiratu ditugu *hostname -I* komandoarekin, eta *smbclient //localhost/NAS -U nasuser1* bidez konektatuta **prueba_nas** direktorioa sortu eta zerrendatu dugu. Azkenik, */mnt/raid5/nas* lokalean **ls -l** egitean baimen-ukapena (Permission denied) agertu zaigu.

![HW18](./img/HW18.png)
![HW19](./img/HW19.png)
![HW20](./img/HW20.png)

---

## 5. Segurtasun-kopiak Borg Backup eta Cron bidez

*borgbackup* paketea instalatu dugu **apt** bidez eta *borg --version* komandoarekin **1.2.8** bertsioa instalatuta dagoela egiaztatu dugu.

![HW21(1)](./img/HW21(1).png)
![HW21(2)](./img/HW21(2).png)

---

Pasahitz-fitxategiaren (/root/.borg-pass) baimenak begiratu ditugu eta **/mnt/raid5/backups/repo** biltegia hasieratu dugu *repokey* zifratzearekin.

![HW22](./img/HW22.png)
![HW23](./img/HW23.png)

---

Hemen */usr/local/bin/backup-servidor.sh* scripta erakutsi dugu: MariaDBren iraulketak egiten ditu, **/etc, /home, /var/backups/bbdd eta /var/www** bideak biltzen ditu *zstd* konpresioarekin Borg biltegian eta atxikipen-politikak (**--keep-daily 7, --keep-weekly 4, --keep-monthly 6**) aplikatzen ditu.

![HW24](./img/HW24.png)

---

Kopien automatizaziorako **/etc/cron.d/backup-servidor** programazioa ikusi dugu eta *cron* zerbitzua martxan (**active (running)**) dagoela egiaztatu dugu.

![HW25](./img/HW25.png)

---

Scripta exekutatu dugu eta */var/log/backup-servidor.log* fitxategian kopiaren estatistikak eta amaiera-kodea (**código borg: 0**) ondo agertzen direla egiaztatu dugu.

![HW26](./img/HW26.png)
![HW27](./img/HW27.png)

---

Azkenik, biltegiko kopiak zerrendatu ditugu **borg list** komandoarekin eta */tmp/etc/hostname* fitxategia leheneratuta *diff* bidez **/etc/hostname** jatorrizkoarekin berdina dela egiaztatu dugu.

![HW28](./img/HW28.png)
![HW29](./img/HW29.png)

---

## 6. GLPI Agent instalatzea eta inbentarioa bidaltzea

Hemen **glpi-agent** (v1.21) instalatu dugu *glpi-agent-$VER-linux-installer.pl* scriptaren bidez *http://192.168.10.123:8081* zerbitzarira lotuta, zerbitzua aktibatu dugu eta berehala inbentarioa exekutatzeko (*--runnow*) eskatu dugu.

![HW30](./img/HW30.png)

---

