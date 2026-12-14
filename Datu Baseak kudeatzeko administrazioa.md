---
layout: page
title: "Datu Baseak kudeatzeko administrazioa"
---

## DATU BASEAK KUDEATZEKO ADMINISTRAZIOA

### AURKIBIDEA

### Datu-basea eta baimenak
1. [Sailen laburpena](#sailen-laburpena)
2. [Rolen esleipenaren egiaztapena](#rolen-esleipenaren-egiaztapena)
3. [Langile guztien zerrenda](#langile-guztien-zerrenda)
4. [Langileak historikoa](#langileak-historikoa)
5. [Auditoretza-taularen egitura](#auditoretza-taularen-egitura)
6. [Taularen trigger-en kontsulta](#taularen-trigger-en-kontsulta)
7. [Erabiltzaileen baimenen egiaztapena](#erabiltzaileen-baimenen-egiaztapena)
8. [talde_oinarrizkoa sarbide-froga](#talde_oinarrizkoa-sarbide-froga)
9. [MariaDB zerbitzua berrabiaraztea eta egoera egiaztatzea](#mariadb-zerbitzua-berrabiaraztea-eta-egoera-egiaztatzea)
10. ['urrunekoa'@'192.168.10.124' urruneko erabiltzailearen baimenak eta rola](#urrunekoa19216810124-urruneko-erabiltzailearen-baimenak-eta-rola)
11. [bind-address = 0.0.0.0 ezarri aurreko konexio-errorea](#bind-address--0000-ezarri-aurreko-konexio-errorea)
12. [Datu-baseko errutinak](#datu-baseko-errutinak)
13. [Eguneratuak](#eguneratuak)
14. [informatika@localhost (talde_administratzaileak) saioaren sarbide eta prozedura-froga](#informatikalocalhost-talde_administratzaileak-saioaren-sarbide-eta-prozedura-froga)
15. [Test4 erregistro berrien egiaztapena](#test4-erregistro-berrien-egiaztapena)
16. [finantzak saioaren froga](#finantzak-saioaren-froga)
17. [marketing erabiltzailearen froga](#marketing-erabiltzailearen-froga)
18. [langileak_historikoa auditoretza-taularen trazabilitatea (9 eta 10 IDak)](#langileak_historikoa-auditoretza-taularen-trazabilitatea-9-eta-10-idak)
19. [CALL sp_langilea_ezabatu exekuzioa](#call-sp_langilea_ezabatu-exekuzioa)
20. [finantzak@localhost (talde_finantzak) saioa](#finantzaklocalhost-talde_finantzak-saioa)
21. [langileak taulako AFTER trigger-en egiaztapena](#langileak-taulako-after-trigger-en-egiaztapena)

### Arduino
22. [arduino_db.lecturas bildumaren egiaztapena](#arduino_dblecturas-bildumaren-egiaztapena)
23. [mongosh konexioa](#mongosh-konexioa)

---

### Sailen laburpena

**orbis_db** datu-baseko **v_sailen_laburpena** bistaren bidez, sail bakoitzak (**Informatika**, **Finantzak**, **Marketing** eta **Biltegia**) zenbat langile dituen eta horien batez besteko soldata zenbatekoa den egiaztatu dugu.

![v_sailen_laburpena kontsulta](./img/DBKS1.png)

---

*Oinarrizko informazioaren ikuspegia*

**v_langileak_oinarrizkoa** ikuspegiaren kontsulta (**id**, **izena**, **abizenak**, **emaila**, **saila**). Soldata-zutabea kanpo utzi dugu oinarrizko informazioa soilik erakusteko.

![v_langileak_oinarrizkoa kontsulta](./img/DBKS5.png)

---

### Rolen esleipenaren egiaztapena 

**SHOW GRANTS** komandoaren bidez egiaztatu dugu **'finantzak'@'localhost'** erabiltzaileak **talde_finantzak** rola duela lehenetsita, eta **'biltegia'@'localhost'** erabiltzaileak, berriz, **talde_oinarrizkoa** rola.

![SHOW GRANTS egiaztapena](./img/DBKS3.png)

---

*Rolen eta baimenen kudeaketa:*

**talde_administratzaileak** rola sortu dugu eta **ALL PRIVILEGES** baimenak eman dizkiogu; gero, **'informatika'@'localhost'** erabiltzaileari esleitu eta lehenetsita (SET DEFAULT ROLE) jarri diogu.

![talde_administratzaileak rolaren konfigurazioa](./img/DBKS2.png)

---

### Langile guztien zerrenda 

**CALL sp_langilea_irakurri(NULL);** prozedura biltegiratuaren exekuzioa ageri da, dauden langile guztien (1etik 5era) erregistroak zerrendatu ditugu.

![sp_langilea_irakurri exekuzioa](./img/DBKS6.png)

---

### Langileak historikoa 

**langileak_historikoa** auditoretza-taulari **SELECT***kontsulta egin diogu, egindako **INSERT**, **UPDATE** eta **DELETE** eragiketak, erabiltzaileak eta data zein orduak ikusteko.

![langileak_historikoa auditoretza-kontsulta](./img/DBKS7.png)

---

*Taulen eta ikuspegien zerrenda*

**SHOW TABLES;** komandoaren bidez **orbis_db** datu-baseko taulak (**langilea**, **langileak_historikoa**, **sailak**) eta ikuspegiak (**v_langileak_oinarrizkoa**, **v_langileak_osoa**, **v_sailen_laburpena**) ikusteko erabili dugu komando hau.

![SHOW TABLES kontsulta](./img/DBKS8.png)

---

### Auditoretza-taularen egitura

**DESCRIBE langileak_historikoa;** komandoak auditoretza-taularen *zutabeak*, *motak*, *gakoak* (**id** **AUTO_INCREMENT**) eta lehenetsitako balioak (**current_timestamp()**) erakusten ditu.

![DESCRIBE langileak_historikoa egiaztapena](./img/DBKS9.png)

---

*Biltegiratutako prozeduren zerrenda*

Datu-basean sortutako lau biltegiratutako prozedurak (**sp_langilea_eguneratu**, **sp_langilea_ezabatu**, **sp_langilea_irakurri**, **sp_langilea_sortu**) eta haien sortze/aldatze datuak ageri dira.

![Biltegiratutako prozeduren zerrenda](./img/DBKS10.png)

---

### Taularen trigger-en kontsulta 

**information_schema.triggers** kontsulta erabili dugu **langileak** taulari lotutako hiru **AFTER** trigger-ak (**tr_langileak_insert**, **tr_langileak_update**, **tr_langileak_delete**) erakusteko.

![langileak taularen AFTER trigger-ak](./img/DBKS11.png)

---

*Auditoretza-taularen lehen 7 erregistroak*

**langileak_historikoa** taularen lehen 7 erregistroak ageri dira, eragiketa mota (**INSERT**, **UPDATE**, **DELETE**), erabiltzailea (**root@localhost**, **finantzak@localhost**) eta orduarekin.

![langileak_historikoa taularen lehen 7 erregistroak](./img/DBKS13.png)

---

### Erabiltzaileen baimenen egiaztapena

**'informatika'@'localhost'** (**ALL PRIVILEGES** **orbis_db.** gain) eta **'marketing'@'localhost'** (**SELECT** **v_langileak_oinarrizkoa** ikuspegian) erabiltzaileen **SHOW GRANTS** emaitzak ageri dira.

![SHOW GRANTS baimenen egiaztapena](./img/DBKS14.png)

---

*Erabiltzaileen rolen esleipena*

**mysql.roles_mapping** taularen kontsulta, erabiltzaile bakoitzari (**biltegia**, **finantzak**, **informatika**, **marketing**, **root**) zein rol esleitu zaion erakusteko.

![mysql.roles_mapping rol esleipenak](./img/DBKS16.png)

---

*talde_finantzak rolaren baimenak*

**talde_finantzak** rolaren baimenak ezarri ditugu. 

![talde_finantzak rolaren baimenak](./img/DBKS17.png)

---

*talde_oinarrizkoa rolaren baimenak*

![talde_oinarrizkoa rolaren baimenak eta esleipena](./img/DBKS18.png)

---

### talde_oinarrizkoa sarbide-froga

**talde_oinarrizkoa** rol-arekin egindako froga.

![talde_oinarrizkoa rolaren sarbide-froga](./img/DBKS19.png)

---

*finantzak saioaren froga*

**finantzak** saioan **v_langileak_osoa** ikuspegia kontsultatzeko eta **CALL sp_langilea_irakurri(NULL);** prozedura exekutatzeko froga egin dugu.

![finantzak saioaren froga](./img/DBKS20.png)

---

### MariaDB zerbitzua berrabiaraztea eta egoera egiaztatzea

**sudo systemctl restart mariadb** eta **sudo systemctl status mariadb** komandoen bidez MariaDB zerbitzua berrabiarazi dugu eta aktibo (**active (running)**) dagoela egiaztatzen da.

![MariaDB zerbitzuaren egoera egiaztatzea](./img/DBKS22.png)

---

### 'urrunekoa'@'192.168.10.124' urruneko erabiltzailearen baimenak eta rola

**'urrunekoa'@'192.168.10.124'** urruneko erabiltzailearen baimenak ageri dira, **talde_oinarrizkoa** rolarekin lotuta.

![urrunekoa erabiltzailearen baimenak eta rola](./img/DBKS23.png)

---

*Urruneko konexio-froga (192.168.10.124) eta rolaren egiaztapena*

*192.168.10.124* urruneko ekipoko konexio-froga egin dugu.

![192.168.10.124 urruneko konexio-froga](./img/DBKS24.png)

---

*Urruneko sarbidearen segurtasun-probak*

Ondoren, urruneko sarbidearen segurtasun-probak egin ditugu.

![Urruneko sarbidearen segurtasun-probak](./img/DBKS25.png)

---

### bind-address = 0.0.0.0 ezarri aurreko konexio-errorea 

**bind-address = 0.0.0.0** ezarri aurretik urruneko makinatxotik (*192.168.10.124*) *192.168.10.123* zerbitzarira konektatzean sortutako **ERROR 2002** konexio-errorea ageri da.

![ERROR 2002 konexio-errorea bind-address 0.0.0.0 ezarri aurretik](./img/DBKS26.png)

---

*Aldaketaren osteko egiaztapena zerbitzarian*

Aldaketaren osteko egiaztapena zerbitzarian: **bind-address = 0.0.0.0** ezarrita dago, **3306** ataka **0.0.0.0:3306** helbidean entzuten ari da eta **ufw status** egoera **inactive** da.

![Aldaketaren osteko sare eta UFW egiaztapena](./img/DBKS27.png)

---

### Datu-baseko errutinak 

**information_schema.routines** kontsultak **orbis_db** datu-baseko 3 funtzioak (**fn_sailaren_langile_kopurua**, **fn_soldata_kategoria**, **fn_urteko_soldata**) eta 4 prozedurak zerrendatu ditugu.

![orbis_db datu-baseko funtzio eta prozeduren zerrenda](./img/DBKS28.png)

---

### Eguneratuak

**talde_finantzak** eta **talde_oinarrizkoa** rolen baimen eguneraketak egin ditugu, sortutako funtzioen **EXECUTE** baimenak barne.

![talde_finantzak eta talde_oinarrizkoa rolen baimen eguneratuak](./img/DBKS30.png)

---

### informatika@localhost (talde_administratzaileak) saioaren sarbide eta prozedura-froga

**informatika@localhost** (*talde_administratzaileak*) saioan **CREATE DATABASE proba_db** ukatzen da (**ERROR 1044**, baimenak **orbis_db**-ra mugatuta baitaude), eta **CALL sp_langilea_sortu(...)** prozedura exekutatzen da.

![informatika saioaren froga eta sp_langilea_sortu exekuzioa](./img/DBKS31.png)

---

### Test4 erregistro berrien egiaztapena 

**SELECT * FROM langileak** kontsulta, **sp_langilea_sortu** bidez txertatutako *Test4* erregistro berriak taulan daudela egiaztatu dugu.

![SELECT * FROM langileak Test4 erregistro berrien egiaztapena](./img/DBKS32.png)

---

### finantzak saioaren froga

**finantzak** erabiltzailearen bidez **v_sailen_laburpena** kontsultatzen da, **langileak** taula zuzenean irakurtzea ukatzen da (**ERROR 1142**), eta **fn_urteko_soldata**, **fn_soldata_kategoria** (**Baxua**, **Ertaina**, **Altua**) eta **fn_sailaren_langile_kopurua** funtzioak probatu ditugu.

![finantzak saioaren froga ikuspegi, baimen ukapen eta funtzioekin](./img/DBKS34.png)

---

*finantzak saioaren froga*

**finantzak** erabiltzaileak **sp_langilea_eguneratu** exekutatu dezakeela (*Query OK*) eta **sp_langilea_ezabatu(999)** exekutatzean baimen-errorea (**ERROR 1370**) ematen diola ageri da.

![finantzak saioaren prozedura froga eta ERROR 1370](./img/DBKS35.png)

---

*marketing@localhost (talde_oinarrizkoa) saioaren froga*

**marketing@localhost** (*talde_oinarrizkoa*) erabiltzailearekin saioa hasi eta **SHOW TABLES** exekutatzen da; **v_langileak_oinarrizkoa** ikuspegia bakarrik agertzen da.

![marketing saioa eta SHOW TABLES emaitza](./img/DBKS36.png)

---

### marketing erabiltzailearen froga 

**marketing** erabiltzailearen baimenen eta mugen froga: **v_langileak_oinarrizkoa** eta **fn_sailaren_langile_kopurua(1)** onartzen ditu, baina **langileak** eta **v_langileak_osoa** (**ERROR 1142**) zein **fn_urteko_soldata(1)** (**ERROR 1370**) blokeatuta ditu.

![marketing erabiltzailearen baimen eta muga froga](./img/DBKS37.png)

---

*biltegia@localhost (talde_oinarrizkoa) saioaren froga*

**biltegia@localhost** (*talde_oinarrizkoa*) erabiltzailearekin egindako froga: **langileak** eta **v_langileak_osoa** taula/ikuspegietan **ERROR 1142** eta **sp_langilea_ezabatu(999)** prozeduran **ERROR 1370** lortzen ditu.

![biltegia erabiltzailearen baimen eta muga froga](./img/DBKS38.jpg)

---

*informatika@localhost saioaren froga*

**informatika@localhost** (*talde_administratzaileak*) erabiltzaileak **CALL sp_langilea_ezabatu(10); exekutatzen du eta **SELECT * FROM langileak** bidez **10** IDa ezabatu dela egiaztatzen da.

![sp_langilea_ezabatu 10 exekuzioa eta langileak taularen egiaztapena](./img/DBKS39.png)

---

### langileak_historikoa auditoretza-taularen trazabilitatea (9 eta 10 IDak)

**langileak_historikoa** auditoretza-taulan **langile_id IN (9,10)** (*Test4*) erregistroen trazabilitatea ikusten da: zein erabiltzailek egin duen **INSERT**, **UPDATE** edo **DELETE** bakoitza eta zein ordutan.

![langileak_historikoa auditoretza-taularen trazabilitatea](./img/DBKS40.png)

---

*biltegia@localhost (talde_oinarrizkoa) saioa*

**biltegia@localhost** (*talde_oinarrizkoa* rolarekin) erabiltzailearekin saioa hasi eta baimenak egiaztatu ditugu: **SHOW TABLES** bidez **v_langileak_oinarrizkoa** ikuspegia soilik ikusten duela egiaztatu dugu, eta ikuspegi hori kontsultatuta (**SELECT * FROM v_langileak_oinarrizkoa**) oinarrizko langileen zerrenda lortu dugu.

![biltegia saioa SHOW TABLES eta v_langileak_oinarrizkoa kontsulta](./img/DBKS41.png)

---

### CALL sp_langilea_ezabatu exekuzioa

**CALL sp_langilea_ezabatu(5);** prozedura exekutatu dugu eta ondoren **langileak_historikoa** auditoretza-taula kontsultatu dugu, erregistro horren **INSERT**, **UPDATE** eta **DELETE** mugimenduak erregistratuta daudela egiaztatzeko.

![CALL sp_langilea_ezabatu 5 eta langileak_historikoa auditoretza-taularen egiaztapena](./img/DBKS42.png)

---

### finantzak@localhost (talde_finantzak) saioa

**finantzak@localhost** (*talde_finantzak* rolarekin) erabiltzailearekin konektatu eta **fn_urteko_soldata(1)** (*28800.00*) eta **fn_soldata_kategoria(2400.00)** (**Ertaina**) funtzioak exekutatu ditugu, baimenak eta kalkuluak ondo dabiltzala egiaztatzeko.

![finantzak saioa fn_urteko_soldata eta fn_soldata_kategoria funtzioen egiaztapena](./img/DBKS43.png)

---

*informatika@localhost (talde_administratzaileak) saioa*

**informatika@localhost** (*talde_administratzaileak* rolarekin) erabiltzailearekin saioa hasi, **SHOW TABLES** bidez datu-baseko objektu guztiak ikusten dituela egiaztatu eta **SELECT * FROM langileak** kontsultatu dugu.

![informatika saioa SHOW TABLES eta SELECT FROM langileak](./img/DBKS44.png)

---

*marketing@localhost (talde_oinarrizkoa) saioa*

**marketing@localhost** (*talde_oinarrizkoa* rolarekin) erabiltzailearekin konektatu eta **SELECT USER(), CURRENT_ROLE();** exekutatu dugu, erabiltzailea eta esleitutako rola ondo aktibatuta daudela egiaztatzeko.

![marketing saioa SELECT USER eta CURRENT_ROLE egiaztapena](./img/DBKS45.png)

---

### langileak taulako AFTER trigger-en egiaztapena 

**information_schema.triggers** kontsultatu dugu **orbis_db** eskeman, **langileak** taulan sortutako hiru **AFTER** trigger-ak (**tr_langileak_insert**, **tr_langileak_update** eta **tr_langileak_delete**) aktibo eta ondo definituta daudela egiaztatzeko.

![langileak taulako AFTER trigger-en egiaztapena information_schema.triggers bidez](./img/DBKS46.png)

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

**arduino_a_mongodb.py** script-aren exekuzioa ikusten da: sentsoreen balioak (**agua**, **movimiento**, **sonido**) irakurri eta MongoDBn gordetzen ditu (**Guardando datos...**), **Listo** eta **Sin agua**  mezuak baztertuz.

![arduino_a_mongodb.py script-aren exekuzioa eta MongoDBn gordetzea](./img/AD5.png)

### mongosh konexioa

**mongosh** bezeroaren bidez **arduino** erabiltzailearekin (**--authenticationDatabase arduino_db**, *127.0.0.1:27017*) **arduino_db** datu-basera konektatzeko eta dokumentu-kopurua egiaztatzeko terminal-saioa ageri da.


![mongosh bidez countDocuments eta aggregate kontsulten egiaztapena](./img/AD6.png)

---

*Azken 10 dokumentuen egiaztapena*

**db.lecturas.find().sort({ fecha: -1 }).limit(10)** kontsultarekin bildumako azken dokumentuak (**fecha** **ISODate** formatuan, **sensor**, **valor**, **texto**) ondo gorde direla egiaztatu dugu.

![db.lecturas bildumako azken 10 dokumentuen egiaztapena](./img/AD7.png)

---



