---
layout: page
title: "Datu Baseak kudeatzeko administrazioa"
---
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


