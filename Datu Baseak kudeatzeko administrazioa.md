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
