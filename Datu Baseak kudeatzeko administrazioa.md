---
layout: page
title: "Datu Baseak kudeatzeko administrazioa"
---
## Aurkibidea

* [Sailen laburpena](#sailen-laburpena-v_sailen_laburpena)
* [Rolen eta baimenen kudeaketa](#rolen-eta-baimenen-kudeaketa-talde_administratzaileak)
* [Rolen esleipenaren egiaztapena](#rolen-esleipenaren-egiaztapena-show-grants)
* [Sarearen eta suebakiaren egiaztapena](#sarearen-eta-suebakiaren-egiaztapena-userver24)
* [Oinarrizko informazioaren ikuspegia](#oinarrizko-informazioaren-ikuspegia-v_langileak_oinarrizkoa)
* [Langile guztien zerrenda](#langile-guztien-zerrenda-sp_langilea_irakurri)
* [Auditoretza-taularen kontsulta](#auditoretza-taularen-kontsulta-langileak_historikoa)
* [Taulen eta ikuspegien zerrenda](#taulen-eta-ikuspegien-zerrenda-show-tables)
* [Auditoretza-taularen egitura](#auditoretza-taularen-egitura-describe-langileak_historikoa)
* [Biltegiratutako prozeduren zerrenda](#biltegiratutako-prozeduren-zerrenda-sp_langilea_)
* [Taularen trigger-en kontsulta](#taularen-trigger-en-kontsulta-information_schematriggers)
* [Auditoretza-taularen lehen 7 erregistroak](#auditoretza-taularen-lehen-7-erregistroak-langileak_historikoa)
* [Erabiltzaileen baimenen egiaztapena](#erabiltzaileen-baimenen-egiaztapena-show-grants)
* [Aldaketen historikoaren kontsulta](#aldaketen-historikoaren-kontsulta-1-12-erregistroak)
* [Erabiltzaileen rolen esleipena](#erabiltzaileen-rolen-esleipena-mysqlroles_mapping)
* [`talde_finantzak` rolaren baimenak](#talde_finantzak-rolaren-baimenak-show-grants)
* [`talde_oinarrizkoa` rolaren baimenak eta esleipena](#talde_oinarrizkoa-rolaren-baimenak-eta-esleipena)
* [`talde_oinarrizkoa` rol aktiboarekin egindako sarbide-froga](#talde_oinarrizkoa-rol-aktiboarekin-egindako-sarbide-froga)
* [`finantzak` saioaren ikuspegi eta prozedura froga](#finantzak-saioaren-ikuspegi-eta-prozedura-froga)
* [Zerbitzariaren hasierako sare-konfigurazioa](#zerbitzariaren-hasierako-sare-konfigurazioa-19216810123)
* [MariaDB zerbitzua berrabiaraztea eta egoera egiaztatzea](#mariadb-zerbitzua-berrabiaraztea-eta-egoera-egiaztatzea)
* [`'urrunekoa'@'192.168.10.124'` urruneko erabiltzailearen baimenak eta rola](#urrunekoa19216810124-urruneko-erabiltzailearen-baimenak-eta-rola)
* [Urruneko konexio-froga (`192.168.10.124`) eta rolaren egiaztapena](#urruneko-konexio-froga-19216810124-eta-rolaren-egiaztapena)
* [Urruneko sarbidearen segurtasun-probak](#urruneko-sarbidearen-segurtasun-probak-error-1142-eta-error-1045)
* [`bind-address = 0.0.0.0` ezarri aurreko konexio-errorea](#bind-address--0000-ezarri-aurreko-konexio-errorea-error-2002)
* [Aldaketaren osteko egiaztapena zerbitzarian](#aldaketaren-osteko-egiaztapena-zerbitzarian-bind-address--0000)
* [Datu-baseko errutinak](#datu-baseko-errutinak-information_schemaroutines)
* [Ikuspegien definizioak eta `DEFINER`](#ikuspegien-definizioak-eta-definer-information_schemaviews)
* [`talde_finantzak` eta `talde_oinarrizkoa` rolen baimen eguneratuak](#talde_finantzak-eta-talde_oinarrizkoa-rolen-baimen-eguneratuak)
* [`informatika@localhost` (`talde_administratzaileak`) saioaren sarbide- eta prozedura-froga](#informatikalocalhost-talde_administratzaileak-saioaren-sarbide--eta-prozedura-froga)
* [`Test4` erregistro berrien egiaztapena](#test4-erregistro-berrien-egiaztapena-select--from-langileak)
* [`finantzak@localhost` (`talde_finantzak`) saioaren froga `v_langileak_osoa` ikuspegian](#finantzaklocalhost-talde_finantzak-saioaren-froga-v_langileak_osoa-ikuspegian)
* [`finantzak` saioaren froga: `v_sailen_laburpena`, `ERROR 1142` eta funtzioak](#finantzak-saioaren-froga-v_sailen_laburpena-error-1142-eta-funtzioak)
* [`finantzak` saioaren froga: `sp_langilea_eguneratu` eta `sp_langilea_ezabatu` (`ERROR 1370`)](#finantzak-saioaren-froga-sp_langilea_eguneratu-eta-sp_langilea_ezabatu-error-1370)
* [`marketing@localhost` (`talde_oinarrizkoa`) saioaren froga eta `SHOW TABLES`](#marketinglocalhost-talde_oinarrizkoa-saioaren-froga-eta-show-tables)
* [`marketing` erabiltzailearen baimenen eta mugen froga (`ERROR 1142` eta `ERROR 1370`)](#marketing-erabiltzailearen-baimenen-eta-mugen-froga-error-1142-eta-error-1370)
* [`biltegia@localhost` (`talde_oinarrizkoa`) saioaren froga (`ERROR 1142` eta `ERROR 1370`)](#biltegialocalhost-talde_oinarrizkoa-saioaren-froga-error-1142-eta-error-1370)
* [`informatika@localhost` saioaren froga: `sp_langilea_ezabatu(10)` eta ezabaketaren egiaztapena](#informatikalocalhost-saioaren-froga-sp_langilea_ezabatu10-eta-ezabaketaren-egiaztapena)
* [`langileak_historikoa` auditoretza-taularen trazabilitatea (`9` eta `10` IDak)](#langileak_historikoa-auditoretza-taularen-trazabilitatea-9-eta-10-idak)
* [`biltegia@localhost` (`talde_oinarrizkoa`) saioa: `SHOW TABLES` eta `v_langileak_oinarrizkoa`](#biltegialocalhost-talde_oinarrizkoa-saioa-show-tables-eta-v_langileak_oinarrizkoa)
* [`CALL sp_langilea_ezabatu(5)` exekuzioa eta `langileak_historikoa` auditoretza](#call-sp_langilea_ezabatu5-exekuzioa-eta-langileak_historikoa-auditoretza)
* [`finantzak@localhost` (`talde_finantzak`) saioa: `fn_urteko_soldata` eta `fn_soldata_kategoria`](#finantzaklocalhost-talde_finantzak-saioa-fn_urteko_soldata-eta-fn_soldata_kategoria)
* [`informatika@localhost` (`talde_administratzaileak`) saioa: `SHOW TABLES` eta `SELECT * FROM langileak`](#informatikalocalhost-talde_administratzaileak-saioa-show-tables-eta-select--from-langileak)
* [`marketing@localhost` (`talde_oinarrizkoa`) saioa: `SELECT USER(), CURRENT_ROLE();`](#marketinglocalhost-talde_oinarrizkoa-saioa-select-user-current_role)
* [`langileak` taulako `AFTER` trigger-en egiaztapena (`information_schema.triggers`)](#langileak-taulako-after-trigger-en-egiaztapena-information_schematriggers)
* [`arduino_db.lecturas` bildumaren egiaztapena (`countDocuments` eta `aggregate`)](#arduino_dblecturas-bildumaren-egiaztapena-countdocuments-eta-aggregate)
* [Serie-irakurketa zuzena Python (`pyserial`) bidez Windows kontsolatik (`COM3`)](#serie-irakurketa-zuzena-python-pyserial-bidez-windows-kontsolatik-com3)
* [`arduino_a_mongodb.py` script-aren exekuzioa eta sentsoreen biltegiratzea](#arduino_a_mongodbpy-script-aren-exekuzioa-eta-sentsoreen-biltegiratzea)
* [`mongosh` konexioa (`arduino_db`) eta dokumentu-kopuruaren egiaztapena](#mongosh-konexioa-arduino_db-eta-dokumentu-kopuruaren-egiaztapena)
* [Azken `10` dokumentuen egiaztapena (`db.lecturas.find().sort({ fecha: -1 }).limit(10)`)](#azken-10-dokumentuen-egiaztapena-dblecturasfindsort-fecha--1-limit10)

### Sailen laburpena (`v_sailen_laburpena`)

**orbis_db** datu-baseko **v_sailen_laburpena** bistaren bidez, sail bakoitzak (**Informatika**, **Finantzak**, **Marketing** eta **Biltegia**) zenbat langile dituen eta horien batez besteko soldata zenbatekoa den egiaztatu dugu.

![v_sailen_laburpena kontsulta](./img/DBKS1.png)

### Rolen eta baimenen kudeaketa (`talde_administratzaileak`)

**talde_administratzaileak** rola sortu eta **orbis_db.** guztietarako **ALL PRIVILEGES** baimenak eman dizkiogu; gero, **'informatika'@'localhost'** erabiltzaileari esleitu eta lehenetsita (`SET DEFAULT ROLE`) jarri dugu.

![talde_administratzaileak rolaren konfigurazioa](./img/DBKS2.png)

### Rolen esleipenaren egiaztapena (`SHOW GRANTS`)

**SHOW GRANTS** komandoaren bidez egiaztatu dugu **'finantzak'@'localhost'** erabiltzaileak **talde_finantzak** rola duela lehenetsita, eta **'biltegia'@'localhost'** erabiltzaileak, berriz, **talde_oinarrizkoa** rola.

![SHOW GRANTS egiaztapena](./img/DBKS3.png)

### Sarearen eta suebakiaren egiaztapena (`userver24`)

Linux zerbitzarian (`userver24`) **3306** ataka, **bind-address** parametroa (`/etc/mysql/mariadb.conf.d/` karpetan) eta **ufw** suebakiaren egoera egiaztatzeko terminal-komandoak ageri dira.

![Sarearen eta suebakiaren egiaztapena](./img/DBKS4.png)

### Oinarrizko informazioaren ikuspegia (`v_langileak_oinarrizkoa`)

**v_langileak_oinarrizkoa** ikuspegiaren kontsulta (**id**, **izena**, **abizenak**, **emaila**, **saila**). Soldata-zutabea kanpo utzita dago oinarrizko informazioa soilik erakusteko.

![v_langileak_oinarrizkoa kontsulta](./img/DBKS5.png)

### Langile guztien zerrenda (`sp_langilea_irakurri`)

**CALL sp_langilea_irakurri(NULL);** prozedura biltegiratuaren exekuzioa ageri da, dauden langile guztien (1etik 5era) erregistroak zerrendatzeko.

![sp_langilea_irakurri exekuzioa](./img/DBKS6.png)

### Auditoretza-taularen kontsulta (`langileak_historikoa`)

**langileak_historikoa** auditoretza-taulari **SELECT***kontsulta egin diogu, egindako **INSERT**, **UPDATE** eta **DELETE** eragiketak, erabiltzaileak eta data zein orduak ikusteko.

![langileak_historikoa auditoretza-kontsulta](./img/DBKS7.png)

### Taulen eta ikuspegien zerrenda (`SHOW TABLES`)

**SHOW TABLES;** komandoaren bidez **orbis_db** datu-baseko taulak (**langilea**, **langileak_historikoa**, **sailak**) eta ikuspegiak (**v_langileak_oinarrizkoa**, **v_langileak_osoa**, **v_sailen_laburpena**) ageri dira.

![SHOW TABLES kontsulta](./img/DBKS8.png)

### Auditoretza-taularen egitura (`DESCRIBE langileak_historikoa`)

**DESCRIBE langileak_historikoa;** komandoak auditoretza-taularen zutabeak, motak, gakoak (**id** **AUTO_INCREMENT**) eta lehenetsitako balioak (**current_timestamp()**) erakusten ditu.

![DESCRIBE langileak_historikoa egiaztapena](./img/DBKS9.png)

### Biltegiratutako prozeduren zerrenda (`sp_langilea_`)

Datu-basean sortutako lau biltegiratutako prozedurak (**sp_langilea_eguneratu**, **sp_langilea_ezabatu**, **sp_langilea_irakurri**, **sp_langilea_sortu**) eta haien sortze/aldatze datuak ageri dira.

![Biltegiratutako prozeduren zerrenda](./img/DBKS10.png)

### Taularen trigger-en kontsulta (`information_schema.triggers`)

**information_schema.triggers** kontsultak **langileak** taulari lotutako hiru **AFTER** trigger-ak (**tr_langileak_insert**, **tr_langileak_update**, **tr_langileak_delete**) erakusten ditu.

![langileak taularen AFTER trigger-ak](./img/DBKS11.png)

### Auditoretza-taularen lehen 7 erregistroak (`langileak_historikoa`)

**langileak_historikoa** taularen lehen 7 erregistroak ageri dira, eragiketa mota (**INSERT**, **UPDATE**, **DELETE**), erabiltzailea (**root@localhost**, **finantzak@localhost**) eta orduarekin.

![langileak_historikoa taularen lehen 7 erregistroak](./img/DBKS13.png)

### Erabiltzaileen baimenen egiaztapena (`SHOW GRANTS`)

**'informatika'@'localhost'** (**ALL PRIVILEGES** **orbis_db.** gain) eta **'marketing'@'localhost'** (**SELECT** **v_langileak_oinarrizkoa** ikuspegian) erabiltzaileen **SHOW GRANTS** emaitzak ageri dira.

![SHOW GRANTS baimenen egiaztapena](./img/DBKS14.png)

### Aldaketen historikoaren kontsulta (1–12 erregistroak)

**langileak_historikoa** taularen kontsulta ageri da (1etik 12rako erregistroak), **langileak** taulan izandako aldaketen historikoa erakutsiz.

![langileak_historikoa 1-12 erregistroak](./img/DBKS15.png)

### Erabiltzaileen rolen esleipena (`mysql.roles_mapping`)

**mysql.roles_mapping** taularen kontsulta, erabiltzaile bakoitzari (**biltegia**, **finantzak**, **informatika**, **marketing**, **root**) zein rol esleitu zaion erakusteko.

![mysql.roles_mapping rol esleipenak](./img/DBKS16.png)

### `talde_finantzak` rolaren baimenak (`SHOW GRANTS`)

**talde_finantzak** rolaren baimenak (**SHOW GRANTS**) ageri dira: hiru ikuspegietan **SELECT** eta **sp_langilea_irakurri** / **sp_langilea_eguneratu** prozeduretan **EXECUTE**.

![talde_finantzak rolaren baimenak](./img/DBKS17.png)

### `talde_oinarrizkoa` rolaren baimenak eta esleipena

**talde_oinarrizkoa** rolaren baimenak (**SELECT** **v_langileak_oinarrizkoa** ikuspegian) eta **'marketing'@'localhost'** erabiltzaileari nola esleitu zaion ikusten da.

![talde_oinarrizkoa rolaren baimenak eta esleipena](./img/DBKS18.png)

### `talde_oinarrizkoa` rol aktiboarekin egindako sarbide-froga

**talde_oinarrizkoa** rol aktiboarekin egindako froga: **SHOW TABLES** komandoak **v_langileak_oinarrizkoa** soilik erakusten du, eta **SELECT * FROM langileak** kontsultak baimen-errorea (**error 1142**) ematen du.

![talde_oinarrizkoa rolaren sarbide-froga](./img/DBKS19.png)

### `finantzak` saioaren ikuspegi eta prozedura froga

**finantzak** saioan **v_langileak_osoa** ikuspegia kontsultatzeko eta **CALL sp_langilea_irakurri(NULL);** prozedura exekutatzeko froga ageri da.

![finantzak saioaren froga](./img/DBKS20.png)

### Zerbitzariaren hasierako sare-konfigurazioa (`192.168.10.123`)

Zerbitzariaren IPa (*192.168.10.123*) eta hasierako sarea/konfigurazioa ikusten dira: **50-server.cnf** fitxategian **bind-address = 127.0.0.1** dago eta **3306** ataka *127.0.0.1* helbidean bakarrik dago entzuten.

![Zerbitzariaren hasierako sare-konfigurazioa](./img/DBKS21.png)

### MariaDB zerbitzua berrabiaraztea eta egoera egiaztatzea

**sudo systemctl restart mariadb** eta **sudo systemctl status mariadb** komandoen bidez MariaDB zerbitzua berrabiarazi eta aktibo (**active (running)**) dagoela egiaztatzen da.

![MariaDB zerbitzuaren egoera egiaztatzea](./img/DBKS22.png)

### `'urrunekoa'@'192.168.10.124'` urruneko erabiltzailearen baimenak eta rola

**'urrunekoa'@'192.168.10.124'** urruneko erabiltzailearen baimenak ageri dira, **talde_oinarrizkoa** rolarekin lotuta.

![urrunekoa erabiltzailearen baimenak eta rola](./img/DBKS23.png)

### Urruneko konexio-froga (`192.168.10.124`) eta rolaren egiaztapena

*192.168.10.124* urruneko ekipoko konexio-froga: **SELECT USER(), CURRENT_ROLE()** bidez **urrunekoa@192.168.10.124** eta **talde_oinarrizkoa** egiaztatzen dira, eta **v_langileak_oinarrizkoa** ikuspegia kontsultatzen da.

![192.168.10.124 urruneko konexio-froga](./img/DBKS24.png)

### Urruneko sarbidearen segurtasun-probak (`ERROR 1142` eta `ERROR 1045`)

Urruneko sarbidearen segurtasun-probak: **urrunekoa** erabiltzaileari **langileak** taula ukatuta (**ERROR 1142**), eta **marketing** erabiltzailearekin urrunetik konektatzean sarbidea ukatuta (**ERROR 1045**).

![Urruneko sarbidearen segurtasun-probak](./img/DBKS25.png)

### `bind-address = 0.0.0.0` ezarri aurreko konexio-errorea (`ERROR 2002`)

**bind-address = 0.0.0.0** ezarri aurretik urruneko makinatxotik (*192.168.10.124*) *192.168.10.123* zerbitzarira konektatzean sortutako **ERROR 2002** konexio-errorea ageri da.

![ERROR 2002 konexio-errorea bind-address 0.0.0.0 ezarri aurretik](./img/DBKS26.png)

### Aldaketaren osteko egiaztapena zerbitzarian (`bind-address = 0.0.0.0`)

Aldaketaren osteko egiaztapena zerbitzarian: **bind-address = 0.0.0.0** ezarrita dago, **3306** ataka **0.0.0.0:3306** helbidean entzuten ari da eta **ufw status** egoera **inactive** da.

![Aldaketaren osteko sare eta UFW egiaztapena](./img/DBKS27.png)

### Datu-baseko errutinak (`information_schema.routines`)

**information_schema.routines** kontsultak **orbis_db** datu-baseko 3 funtzioak (**fn_sailaren_langile_kopurua**, **fn_soldata_kategoria**, **fn_urteko_soldata**) eta 4 prozedurak zerrendatzen ditu.

![orbis_db datu-baseko funtzio eta prozeduren zerrenda](./img/DBKS28.png)

### Ikuspegien definizioak eta `DEFINER` (`information_schema.views`)
**information_schema.views** kontsultak (*\G* formatuan) hiru ikuspegien (**v_sailen_laburpena**, **v_langileak_oinarrizkoa**, **v_langileak_osoa**) SQL definizio osoa eta **DEFINER** (**root@localhost**) erakusten ditu.

![information_schema.views ikuspegien definizioak](./img/DBKS29.png)

### `talde_finantzak` eta `talde_oinarrizkoa` rolen baimen eguneratuak

**talde_finantzak** eta **talde_oinarrizkoa** rolen baimen eguneratuak ikusten dira, sortutako funtzioen **EXECUTE** baimenak barne.

![talde_finantzak eta talde_oinarrizkoa rolen baimen eguneratuak](./img/DBKS30.png)

### `informatika@localhost` (`talde_administratzaileak`) saioaren sarbide- eta prozedura-froga

**informatika@localhost** (*talde_administratzaileak*) saioan **CREATE DATABASE proba_db** ukatzen da (**ERROR 1044**, baimenak **orbis_db**-ra mugatuta baitaude), eta **CALL sp_langilea_sortu(...)** prozedura exekutatzen da.

![informatika saioaren froga eta sp_langilea_sortu exekuzioa](./img/DBKS31.png)

### `Test4` erregistro berrien egiaztapena (`SELECT * FROM langileak`)

**SELECT * FROM langileak** kontsulta, **sp_langilea_sortu** bidez txertatutako *Test4* erregistro berriak (**9** eta **10** IDak) taulan daudela egiaztatzeko.

![SELECT * FROM langileak Test4 erregistro berrien egiaztapena](./img/DBKS32.png)

### `finantzak@localhost` (`talde_finantzak`) saioaren froga `v_langileak_osoa` ikuspegian

**finantzak@localhost** (*talde_finantzak*) erabiltzailearekin konektatu eta **v_langileak_osoa** ikuspegia (soldatak barne) kontsultatzeko froga ageri da.

![finantzak saioa eta v_langileak_osoa ikuspegiaren kontsulta](./img/DBKS33.png)

### `finantzak` saioaren froga: `v_sailen_laburpena`, `ERROR 1142` eta funtzioak

**finantzak** erabiltzailearen bidez **v_sailen_laburpena** kontsultatzen da, **langileak** taula zuzenean irakurtzea ukatzen da (**ERROR 1142**), eta **fn_urteko_soldata**, **fn_soldata_kategoria** (**Baxua**, **Ertaina**, **Altua**) eta **fn_sailaren_langile_kopurua** funtzioak probatzen dira.

![finantzak saioaren froga ikuspegi, baimen ukapen eta funtzioekin](./img/DBKS34.png)

### `finantzak` saioaren froga: `sp_langilea_eguneratu` eta `sp_langilea_ezabatu` (`ERROR 1370`)

**finantzak** erabiltzaileak **sp_langilea_eguneratu** exekutatu dezakeela (*Query OK*) eta **sp_langilea_ezabatu(999)** exekutatzean baimen-errorea (**ERROR 1370**) ematen diola ageri da.

![finantzak saioaren prozedura froga eta ERROR 1370](./img/DBKS35.png)

### `marketing@localhost` (`talde_oinarrizkoa`) saioaren froga eta `SHOW TABLES`

**marketing@localhost** (*talde_oinarrizkoa*) erabiltzailearekin saioa hasi eta **SHOW TABLES** exekutatzen da; **v_langileak_oinarrizkoa** ikuspegia bakarrik agertzen da.

![marketing saioa eta SHOW TABLES emaitza](./img/DBKS36.png)

### `marketing` erabiltzailearen baimenen eta mugen froga (`ERROR 1142` eta `ERROR 1370`)

**marketing** erabiltzailearen baimenen eta mugen froga: **v_langileak_oinarrizkoa** eta **fn_sailaren_langile_kopurua(1)** onartzen ditu, baina **langileak** eta **v_langileak_osoa** (**ERROR 1142**) zein **fn_urteko_soldata(1)** (**ERROR 1370**) blokeatuta ditu.

![marketing erabiltzailearen baimen eta muga froga](./img/DBKS37.png)

### `biltegia@localhost` (`talde_oinarrizkoa`) saioaren froga (`ERROR 1142` eta `ERROR 1370`)

**biltegia@localhost** (*talde_oinarrizkoa*) erabiltzailearekin egindako froga: **langileak** eta **v_langileak_osoa** taula/ikuspegietan **ERROR 1142** eta **sp_langilea_ezabatu(999)** prozeduran **ERROR 1370** lortzen ditu.

![biltegia erabiltzailearen baimen eta muga froga](./img/DBKS38.jpg)

### `informatika@localhost` saioaren froga: `sp_langilea_ezabatu(10)` eta ezabaketaren egiaztapena

**informatika@localhost** (*talde_administratzaileak*) erabiltzaileak **CALL sp_langilea_ezabatu(10); exekutatzen du eta **SELECT * FROM langileak** bidez **10** IDa ezabatu dela egiaztatzen da.

![sp_langilea_ezabatu 10 exekuzioa eta langileak taularen egiaztapena](./img/DBKS39.png)

### `langileak_historikoa` auditoretza-taularen trazabilitatea (`9` eta `10` IDak)

**langileak_historikoa** auditoretza-taulan **langile_id IN (9,10)** (*Test4*) erregistroen trazabilitatea ikusten da: zein erabiltzailek egin duen **INSERT**, **UPDATE** edo **DELETE** bakoitza eta zein ordutan.

![langileak_historikoa auditoretza-taularen trazabilitatea](./img/DBKS40.png)

### `biltegia@localhost` (`talde_oinarrizkoa`) saioa: `SHOW TABLES` eta `v_langileak_oinarrizkoa`

**biltegia@localhost** (*talde_oinarrizkoa* rolarekin) erabiltzailearekin saioa hasi eta baimenak egiaztatu ditugu: **SHOW TABLES** bidez **v_langileak_oinarrizkoa** ikuspegia soilik ikusten duela egiaztatu dugu, eta ikuspegi hori kontsultatuta (**SELECT * FROM v_langileak_oinarrizkoa**) oinarrizko langileen zerrenda lortu dugu.

![biltegia saioa SHOW TABLES eta v_langileak_oinarrizkoa kontsulta](./img/DBKS41.png)

### `CALL sp_langilea_ezabatu(5)` exekuzioa eta `langileak_historikoa` auditoretza

**CALL sp_langilea_ezabatu(5);** prozedura exekutatu dugu eta ondoren **langileak_historikoa** auditoretza-taula kontsultatu dugu, erregistro horren **INSERT**, **UPDATE** eta **DELETE** mugimenduak erregistratuta daudela egiaztatzeko.

![CALL sp_langilea_ezabatu 5 eta langileak_historikoa auditoretza-taularen egiaztapena](./img/DBKS42.png)

### `finantzak@localhost` (`talde_finantzak`) saioa: `fn_urteko_soldata` eta `fn_soldata_kategoria`

**finantzak@localhost** (*talde_finantzak* rolarekin) erabiltzailearekin konektatu eta **fn_urteko_soldata(1)** (*28800.00*) eta **fn_soldata_kategoria(2400.00)** (**Ertaina**) funtzioak exekutatu ditugu, baimenak eta kalkuluak ondo dabiltzala egiaztatzeko.

![finantzak saioa fn_urteko_soldata eta fn_soldata_kategoria funtzioen egiaztapena](./img/DBKS43.png)

### `informatika@localhost` (`talde_administratzaileak`) saioa: `SHOW TABLES` eta `SELECT * FROM langileak`

**informatika@localhost** (*talde_administratzaileak* rolarekin) erabiltzailearekin saioa hasi, **SHOW TABLES** bidez datu-baseko objektu guztiak ikusten dituela egiaztatu eta **SELECT * FROM langileak** kontsultatu dugu.

![informatika saioa SHOW TABLES eta SELECT FROM langileak](./img/DBKS44.png)

### `marketing@localhost` (`talde_oinarrizkoa`) saioa: `SELECT USER(), CURRENT_ROLE();`

**marketing@localhost** (*talde_oinarrizkoa* rolarekin) erabiltzailearekin konektatu eta **SELECT USER(), CURRENT_ROLE();** exekutatu dugu, erabiltzailea eta esleitutako rola ondo aktibatuta daudela egiaztatzeko.

![marketing saioa SELECT USER eta CURRENT_ROLE egiaztapena](./img/DBKS45.png)

### `langileak` taulako `AFTER` trigger-en egiaztapena (`information_schema.triggers`)

**information_schema.triggers** kontsultatu dugu **orbis_db** eskeman, **langileak** taulan sortutako hiru **AFTER** trigger-ak (**tr_langileak_insert**, **tr_langileak_update** eta **tr_langileak_delete**) aktibo eta ondo definituta daudela egiaztatzeko.

![langileak taulako AFTER trigger-en egiaztapena information_schema.triggers bidez](./img/DBKS46.png)

### `arduino_db.lecturas` bildumaren egiaztapena (`countDocuments` eta `aggregate`)
**mongosh** bidez **arduino_db.lecturas** bilduman **64** dokumentu gordeta daudela (**countDocuments()**) eta sentsore bakoitzaren kopurua (**sonido: 14**, **agua: 3**, **movimiento: 47**) egiaztatu dugu **aggregate** kontsultarekin.

![mongosh bidez arduino_db datu-basera konektatzea eta dokumentu-kopurua](./img/AD1.png)

### Serie-irakurketa zuzena Python (`pyserial`) bidez Windows kontsolatik (`COM3`)

Windows kontsolatik Python (**pyserial**, **COM3** ataka, **9600 baud**) bidez Arduinoaren serie-irteera zuzenean irakurtzeko egindako proba ageri da.

![Python pyserial bidez COM3 atakatik serie-irteera irakurtzeko proba](./img/AD4.png)

### `arduino_a_mongodb.py` script-aren exekuzioa eta sentsoreen biltegiratzea

**arduino_a_mongodb.py** script-aren exekuzioa ikusten da: sentsoreen balioak (**agua**, **movimiento**, **sonido**) irakurri eta MongoDBn gordetzen ditu (**Guardando datos...**), **Listo** eta **Sin agua**  mezuak baztertuz.

![arduino_a_mongodb.py script-aren exekuzioa eta MongoDBn gordetzea](./img/AD5.png)

### `mongosh` konexioa (`arduino_db`) eta dokumentu-kopuruaren egiaztapena

**mongosh** bezeroaren bidez **arduino** erabiltzailearekin (**--authenticationDatabase arduino_db**, *127.0.0.1:27017*) **arduino_db** datu-basera konektatzeko eta dokumentu-kopurua egiaztatzeko terminal-saioa ageri da.


![mongosh bidez countDocuments eta aggregate kontsulten egiaztapena](./img/AD6.png)

### Azken `10` dokumentuen egiaztapena (`db.lecturas.find().sort({ fecha: -1 }).limit(10)`)

**db.lecturas.find().sort({ fecha: -1 }).limit(10)** kontsultarekin bildumako azken dokumentuak (**fecha** **ISODate** formatuan, **sensor**, **valor**, **texto**) ondo gorde direla egiaztatu dugu.

![db.lecturas bildumako azken 10 dokumentuen egiaztapena](./img/AD7.png)



