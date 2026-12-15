---
layout: page
title: "Sistema eragileak administratzea"
---
# Sistema eragileak administratzea

## 1. Azpiegitura

* **ORBIS_WINDOWS:** Domeinu-kontrolatzaile nagusia da. Bertan Active Directory eta DNS zerbitzuak daude instalatuta, eta hemendik kudeatzen dira erabiltzaileak, taldeak eta Antolakuntza-Unitateak (Biltegia, Finantzak, Marketing, Informatika eta Bekadunak).
* **WS_KOPIAK:** Enpresako segurtasun-kopiak gordetzeko zerbitzaria da, eta horrez gain, DFS zerbitzua ere bertan dago konfiguratuta sailen karpetak antolatzeko.
* **Windows_Sibro:** Bigarren enpresako Windows zerbitzaria da, eta ORBIS.lan domeinuarekin konfiantza-harremana ezartzeko erabiliko da.
* **Orbis_Ubuntu:** Linux inguruneko zerbitzaria da; bertan sistemaren eguneratzeak eta segurtasun-analisiak automatizatzen dira cron bidez.

## 2. Domeinuen arteko Konfiantza-Harremana

ORBIS.lan domeinuaren eta bigarren enpresako zerbitzariaren artean konfiantza-harremana ezarri da. Lotura honi esker, bi domeinuetako sistemek elkar ezagutzen dute eta modu seguruan komunikatzen dira, enpresa bateko erabiltzaileek besteko baliabideetara sartzeko aukera izan dezaten.

Konfiantza-harreman hau ezartzeko arrazoi nagusia administrazioa erraztea eta bikoiztasunak saihestea da: bi domeinuetan erabiltzaile-kontu berdinak berriro sortu beharrean, langile bakoitzak bere ohiko erabiltzailearekin eta pasahitzarekin saioa hasi dezake beste enpresako baliabideak erabiltzeko. Gainera, baimenen kudeaketa askoz seguruagoa eta antolatuagoa da, domeinu bakoitzak bere segurtasun-politikak mantentzen dituelako baina aldi berean lankidetza ahalbidetzen duelako.

Horretarako, aurretik bi domeinuen arteko izenen ebazpena konfiguratu da, zerbitzari bakoitzak bestea sarean aurkitu ahal izateko, eta ondoren bi norabideko konfiantza-harremana sortu da domeinuen artean.

![Domeinuen arteko konfiantza-harremana](./img/SE9.png)
![Domeinuen arteko konfiantza-harremana](./img/SE10.png)

## 3. DFSren Egitura

Enpresako zerbitzari desberdinetan gordetako karpetak modu bateratuan antolatzeko, DFS zerbitzua konfiguratu da. Horretarako, \\ORBIS.lan\Datuak izen-eremua sortu da, eta bertan bi zerbitzaritako karpetak bildu dira bide bakar baten azpian:

* **Biltegia karpeta:** ORBIS_WINDOWS zerbitzarian dago kokatuta eta bertatik partekatzen da.
* **Finantzak karpeta:** WS_KOPIAK zerbitzarian dago sortuta eta bertatik partekatzen da.

Zerbitzu hau erabiltzeko arrazoi nagusia erabiltzaileen lana erraztea eta administrazioa hobetzea da. Langileek ez dute jakin behar karpeta bakoitza zein zerbitzaritan dagoen gordeta, denak \\ORBIS.lan\Datuak bide nagusiaren barruan agertzen direlako. Gainera, etorkizunean karpeta horietako bat beste zerbitzari batera mugitu beharko balitz, DFS bidez helmuga aldatzea nahikoa izango litzateke, erabiltzaileen sarbidea aldatu gabe.

Azkenik, erabiltzaileei sarbidea errazteko, GPO bat sortu da sareko unitate bat automatikoki esleitzeko. Honi esker, erabiltzaileek saioa hasten dutenean, \\ORBIS.lan\Datuak bidea zuzenean **Z:** sareko unitate bezala agertzen zaie *Este equipo* atalean, bidea eskuz bilatu beharrik gabe.

![DFS izen-eremua eta partekatutako karpetak](./img/SE11.png)
![Z: sareko unitatea GPO bidez mapeatuta](./img/SE12.png)

## 4. Windowseko Automatizazioak

Sistema seguru mantentzeko eta datuak ez galtzeko, mantentze-lan garrantzitsuenak automatizatu ditugu Windows zerbitzarietan eta bezeroetan.

### 4.1. Biltegiratze partekatuaren segurtasun-kopia

Enpresako dokumentu eta fitxategi garrantzitsuak ez galtzeko, partekatutako Datuak karpetaren segurtasun-kopia automatikoak konfiguratu dira. Horretarako, **Windows Server Backup** tresna erabili da.

Babeskopia hauek egunero 11:00etan automatikoki exekutatzeko programatu dira, eta kopia guztiak WS_KOPIAK zerbitzarian gordetzen dira. Modu honetan, Datuak karpetan gordetzen den informazioa beti babestuta dago eta, edozein akats gertatuz gero, fitxategiak azkar eta segurtasunez berreskuratu daitezke administratzaileak egunero eskuz kopiak egin beharrik gabe.

![Windows Server Backup programatutako babeskopia](./img/SE14.png)

### 4.2. Antibirusaren analisia Windows ordenagailuetan

Domeinuko Windows ordenagailuak birus eta mehatxuetatik babestuta mantentzeko, Windows Defender antibirusaren analisi automatikoak konfiguratu dira. Horretarako, GPO politika bat sortu eta aplikatu da, analisiak igandero 02:00etan automatikoki exekutatu daitezen.

![Windows Defender analisiaren eguna konfiguratzeko GPO politika](./img/SE18.png)
![Windows Defender analisiaren ordua konfiguratzeko GPO politika](./img/SE19.png)
![Bezero-ekipoan GPO politika aplikatu dela egiaztatzea](./img/SE21.png)

## 5. Linux Sistemaren Automatizazioa 

Linux zerbitzarian mantentze-lanak eskuz egin beharrean, cron zerbitzua erabili dugu atazak modu automatikoan eta aldizka exekutatzeko.

### 5.1. Antirootkit analisiaren automatizazioa

Orbis_Ubuntu zerbitzarian sistemaren segurtasuna bermatzeko, antirootkit analisi automatikoak konfiguratu dira rkhunter tresna erabiliz. Horretarako, script bat sortu da, eta Webmin bidez sistemako cron zerbitzuan programatu da egunero 11:00etan automatikoki exekutatzeko.

Script honek zerbitzariaren azterketa osoa egiten du egunero, eta analisiaren emaitza guztiak, /var/log/cron_programazioa/antirootkit.log fitxategian gordetzen ditu. Horrela, administratzaileak edozein unetan egiaztatu dezake zerbitzaria garbi dagoen ala arazorik detektatu den, eskuz ezer exekutatu beharrik gabe.

![antirootkit.sh scripta egunero 11:00etan exekutatzeko](./img/SE23.png)

### 5.2. Sistemaren eguneratzeen automatizazioa

Orbis_Ubuntu zerbitzaria beti eguneratuta edukitzeko, sistemaren paketeak automatikoki eguneratzeko zeregina konfiguratu da. Horretarako, beste script bat sortu da, eta Webmin bidez sistemako cron zerbitzuan programatu da egunero 08:30ean exekutatzeko.

Script honek sistemako paketeen zerrenda berritzen du eta dauden eguneratze berri guztiak instalatzen ditu automatikoki. Prozesuaren xehetasun guztiak, hasierako eta amaierako orduarekin batera, /var/log/cron_programazioa/eguneraketa.log fitxategian gordetzen dira. Horrela, zerbitzaria egunean mantentzen da eta administratzaileak erregistro horretan kontsultatu dezake eguneratzeak behar bezala burutu diren ala ez.

![eguneratu.sh scripta egunero 08:30ean exekutatzeko](./img/SE24.png)

## 6. Urruneko Administrazioa

Enpresako zerbitzariak edozein tokitatik kudeatu ahal izateko, urruneko sarbidea prestatu eta konfiguratu da bi inguruneetan, fisikoki zerbitzarien aurrean egon beharrik gabe lan egin ahal izateko.

### 6.1. Windows zerbitzarietan

Windows zerbitzarietan urruneko mahaigaineko konexioak gaitu dira sistemaren konfiguraziotik. Horrez gain, sarbide-baimenen atalean, enpresako langileak taldea eta administratzaileak gehitu dira baimendutako erabiltzaileen zerrendan.

Konfigurazio honi esker, langile bakoitzak sareko bere ordenagailutik zerbitzarira konektatu daiteke bere domeinuko erabiltzaile-kontua eta pasahitza erabiliz, eta bertatik zuzenean lan egin dezake behar dituen zerbitzuekin.

![Windows Escritorio Remoto konexioak gaituta](./img/SE15.png)
![ORBIS\Langileak taldea urruneko mahaigainean baimenduta](./img/SE16.png)

### 6.2. Linux zerbitzarietan

Orbis_Ubuntu zerbitzaria urrunetik administratzeko, Webmin instalatu eta martxan jarri da. Konfigurazioa amaitu ondoren, sareko nabigatzaile batetik zerbitzariaren IP helbidearen eta 10000 portuaren bidez sarbidea egiaztatu da administratzaile kontuarekin.

Tresna hau martxan jarrita, zerbitzariaren egoera begiratu, erabiltzaileak kudeatu eta cron bidezko zeregin automatikoak zuzenean web-paneletik programatu dira, terminalean komandoak eskuz idazten ibili beharrik gabe.

![Webmin bidezko urruneko administrazioa Orbis_Ubuntu zerbitzarian](./img/REMOTO2.png)

## 7. ADko objektuak kudeatzeko komandoak

### 7.1. Antolakuntza-Unitatea (OU) sortu eta ORBIS OUaren barrura mugitu

Praktiketako langileak antolatzeko, lehenik Bekadunak izeneko OU berria sortuko dugu New-ADOrganizationalUnit komandoaren bidez.

Sortu ondoren konturatu gara ez dugula ORBIS OUaren barruan sartu, beraz, orain ORBIS barrura mugituko dugu. Horretarako, lehenengo Set-ADOrganizationalUnit erabiliko dugu ezabatzearen aurkako babesa kentzeko, eta ondoren Move-ADObject komandoaren bidez ORBIS OUaren barrura eramango dugu.

```powershell
New-ADOrganizationalUnit "Bekadunak"
Set-ADOrganizationalUnit "OU=Bekadunak,DC=ORBIS,DC=lan" -ProtectedFromAccidentalDeletion $false
Move-ADObject "OU=Bekadunak,DC=ORBIS,DC=lan" -TargetPath "OU=ORBIS,DC=ORBIS,DC=lan"
```

![Bekadunak OUa sortu eta ORBIS OUaren barrura mugitu](./img/SE1.png)

### 7.2. Segurtasun-taldea sortu

New-ADGroup komandoaren bidez Bekadunak taldea sortuko dugu Bekadunak OUaren barruan, bertako erabiltzaileei baimenak taldeka esleitu ahal izateko.

```powershell
New-ADGroup "Bekadunak" -GroupScope Global -Path "OU=Bekadunak,OU=ORBIS,DC=ORBIS,DC=lan"
```

![Bekadunak segurtasun-taldea sortu](./img/SE4.png)

### 7.3. Erabiltzailea sortu

Jarraian, New-ADUser komandoaren bidez Bekaduna1 erabiltzailea sortuko dugu Bekadunak OUaren barruan. Kontua zuzenean gaituta (`-Enabled $true`) sortzeko, -AccountPassword parametroa gehitu behar da; Read-Host -AsSecureString erabiliz, domeinuaren segurtasun-politikak betetzen dituen pasahitz konplexu bat modu seguruan sartuko dugu kontsolan:

```powershell
New-ADUser "Bekaduna1" -Path "OU=Bekadunak,OU=ORBIS,DC=ORBIS,DC=lan" -AccountPassword (Read-Host -AsSecureString "Pasahitza") -Enabled $true
```

![Bekaduna1 erabiltzailea sortu](./img/SE2.png)

### 7.4. Erabiltzailea taldean sartu eta deskribapena editatu

Erabiltzailea sortu ondoren, Add-ADGroupMember komandoa erabiliko dugu Bekaduna1 erabiltzailea Bekadunak segurtasun-taldeko kide egiteko. Gainera, erabiltzailearen atributuak editatzeko Set-ADUser komandoa exekutatuko dugu, kasu honetan "Informatika saileko bekaduna" deskribapena gehituz:

```powershell
Add-ADGroupMember "Bekadunak" "Bekaduna1"
Set-ADUser "Bekaduna1" -Description "Informatika saileko bekaduna"
```

![Bekaduna1 taldean sartu eta deskribapena editatu](./img/SE3.png)

## 8. ADko objektuak kontsultatzeko komandoak

### 8.1. Erabiltzaileak kontsultatu

Domeinuko erabiltzaileak kontsultatzeko Get-ADUser komandoa erabiltzen da. -Filter 'Enabled -eq $true' filtroaren bidez aktibatuta dauden kontuak soilik aukeratzen ditugu, eta Select Name komandoarekin erabiltzaileen izenak bakarrik bistaratzeko erabiltzen dugu:

```powershell
Get-ADUser -Filter 'Enabled -eq $true' | Select Name
```

![Gaitutako erabiltzaileen kontsulta](./img/SE5.png)

### 8.2. Taldeak kontsultatu 

Talde jakin bat eta bere partaideak kontsultatzeko, Get-ADGroup komandoak -Filter parametroaren bidez "Bekadunak" taldea bilatzen du. Ondoren, Get-ADGroupMember exekutatzen da talde barruko kideak ateratzeko, eta ondoren haien izenak erakusten dira:

```powershell
Get-ADGroup -Filter 'Name -eq "Bekadunak"' | Get-ADGroupMember | Select Name
```

![Bekadunak taldeko kideen kontsulta](./img/SE6.png)

### 8.3. OUak kontsultatu

Get-ADOrganizationalUnit komandoarekin domeinuko OU guztiak kontsultatuko ditugu, eta Select erabiliz bakoitzaren izena eta bide osoa soilik erakutsiko ditugu. Horrela, Bekadunak OUa ORBIS barruan dagoela konprobatzen dugu:

```powershell
Get-ADOrganizationalUnit -Filter * | Select Name, DistinguishedName
```

![Antolakuntza-Unitateen kontsulta](./img/SE7.png)

### 8.4. Ekipoak kontsultatu

Azkenik, Get-ADComputer komandoaren bidez "Windows" sistema eragilea duten domeinuko ordenagailu eta zerbitzariak bilatuko ditugu, eta Select Name komandoarekin haien izenak bakarrik bistaratuko ditugu:

```powershell
Get-ADComputer -Filter 'OperatingSystem -like "*Windows*"' | Select Name
```

![Windows sistema eragilea duten ekipoen kontsulta](./img/SE8.png)
