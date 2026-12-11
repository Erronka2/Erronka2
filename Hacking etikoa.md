---
layout: page
title: "Hacking etikoa"
---
# HACK: IE2 - Makina Zaurgarriaren Prestaketa eta Erasoa (Windows 7)

Dokumentu honetan **HACK: IE2** praktikarako prestatu dugun makina zaurgarriaren konfigurazio guztia, sare-isolamendua, aktibatutako zerbitzuak, ahultasunak eta Kali Linuxetik egindako erasoa pausoz pauso azalduko ditugu.

---

## 1. Ingurunearen Laburpena eta Parametroak

Lehenik eta behin, praktikan erabili ditugun bi makinen datu tekniko nagusiak laburbildu ditugu taula honetan:

| Parametroa | Konfigurazioa |
| :--- | :--- |
| **Makina Biktima** | Windows 7 Home Basic (Build 7601, Service Pack 1) x64 (`WINDOWS7`) |
| **Makina Erasotzailea** | Kali Linux (`192.168.56.10`) |
| **Sare Konexioa** | VirtualBox - **Barne-sarea (`intnet`)** |
| **Biktimaren IPa** | `192.168.56.30` / Maskara: `255.255.255.0` / Atebiderik gabe |
| **Suebakia (Firewall)** | Desaktibatuta sare pribatu eta publikoan |
| **Zerbitzu Aktiboak** | • **80/TCP (HTTP):** Microsoft IIS httpd 7.5<br>• **445/TCP (SMB):** Microsoft Windows 7 - 10 `microsoft-ds` (SMBv1) |
| **Ahultasunak** | • **MS17-010 (CVE-2017-0143 / EternalBlue):** Urruneko kode-exekuzioa SMBv1 protokoloan<br>• **Informazio-zabalkundea (IIS 7.5):** HTTP 404.4 errore-mezuek barne-bide fisikoak (`C:\inetpub\wwwroot`) erakusten dituzte |

---

## 2. Sare Konfigurazioa eta Isolamendua (Kanpora irteerarik gabe)

Praktikak eskatzen duen bezala, makina zaurgarriak ezin du Internetera irteerarik izan, baina gure sare lokalean (LAN) eskuragarri egon behar du. Horretarako, VirtualBoxen sartu gara eta Windows 7 makinaren sare-egokitzailea **Barne-sarea (`intnet`)** moduan jarri dugu (Kali Linuxen ere gauza bera eginda):

![VirtualBox Sare Konfigurazioa](img/HACKING2-7.png)

Ondoren, Windows 7 barruan IP helbide estatikoa jarri diogu (`192.168.56.30`) eta **atebide lehenetsia (Default Gateway) hutsik** utzi dugu kanpora ez ateratzeko. Hori ondo dagoela ziurtatzeko, `cmd` ireki dugu eta bi komando exekutatu ditugu:
* `ipconfig`: IPa eta maskara ondo daudela eta atebiderik ez dagoela ikusteko.
* `ping 8.8.8.8`: Kanpora konektatzen saiatzean errore orokorra ematen duela eta paketeen % 100 galtzen dela frogatzeko.

![IP Konfigurazioa eta Ping Egiaztapena](img/HACKING2-6.png)

*(Oharra: Kali Linuxetik ping egitean Windows 7k erantzuteko, Windowsen Suebakia desaktibatu behar izan dugu).*

---

## 3. Zerbitzuak eta Ahultasunak Prestatzen

Makina benetan zaurgarria izateko eta atakatzeko aukera emateko, bi zerbitzu jarri ditugu martxan Windows 7an:

### 3.1. Web Zerbitzaria (IIS 7.5 - 80/TCP portua)
Kontrol Paneletik (*Windowsen eginbideak aktibatu edo desaktibatu*) **Internet Information Services (IIS)** instalatu dugu. Nabigatzailetik `http://localhost/` sartzean, zerbitzariak **HTTP 404.4** errore-mezu xehatua erakusten du. Hau ahultasun bat da (*Information Disclosure*), edozein erasotzaileri zerbitzariaren bertsio zehatza (IIS 7.5) eta karpeten barne-bide fisikoa (`C:\inetpub\wwwroot`) erakusten dizkiolako:

![IIS 7.5 Errore Xehatua](img/HACKING2-8.png)

### 3.2. Fitxategiak Partekatzeko Zerbitzua (SMBv1 - 445/TCP portua)
Sare eta Partekatze Zentroan fitxategiak eta inprimagailuak partekatzeko aukera aktibatu dugu. Honek `445/TCP` portua irekitzen du **SMBv1** protokoloarekin. Gure Windows 7ak segurtasun-adabakirik instalatuta ez duenez, **MS17-010 (EternalBlue)** ahultasun kritikoa dauka irekita.

---

## 4. Auditoria eta Erasoa Kali Linuxetik

Makina prest edukita, Kali Linuxera (`192.168.56.10`) pasa gara erasoa egitera eta dena funtzionatzen duela egiaztatzera.

### 4.1. Portuen eta Zerbitzuen Eskaneoa (`nmap`)
Lehenik, `nmap` erabili dugu biktimaren portuak eta zerbitzuen bertsioak ikusteko, eta aldi berean `smb-vuln-ms17-010` scripta pasa diogu:

```bash
nmap -sV -p 80,445 --script smb-vuln-ms17-010 192.168.56.30
