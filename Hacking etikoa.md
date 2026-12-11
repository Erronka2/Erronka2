---
layout: page
title: "Hacking etikoa"
---
# HACK: IE2 - Makina Zahurgarriaren Prestaketa eta Ustiapena (Windows 7)

## 1. Sarrera eta Helburua
Dokumentu honetan **HACK: IE2** ariketaren barruan prestatutako ingurunearen konfigurazio teknikoa, sare-isolamendua, gaitutako zerbitzuak, detektatutako ahultasunak eta erasotzailearen makinatik (Kali Linux) egindako ustiapen-probak jasotzen dira.

---

## 2. Ingurunearen Parametro Teknikoak

| Atala | Konfigurazioa eta Xehetasunak |
| :--- | :--- |
| **Sistema Eragilea (Biktima)** | Windows 7 Home Basic (Build 7601, Service Pack 1) x64 (`WINDOWS7`) |
| **Sistema Eragilea (Erasotzailea)** | Kali Linux (`192.168.56.10`) |
| **Sare Konexioa** | VirtualBox - **Barne-sarea (`intnet`)** |
| **IP Helbideratzea (Biktima)** | IP estatikoa: `192.168.56.30` / Azpisare-maskara: `255.255.255.0` / Atebiderik gabe (kanpoko sarbiderik ez) |
| **Suebakia (Firewall)** | Desaktibatuta sare pribatu eta publikoan, LAN barruko komunikazioa eta eskanerrak baimentzeko |
| **Zerbitzu Aktiboak** | • **80/TCP (HTTP):** Microsoft IIS httpd 7.5<br>• **445/TCP (SMB):** Microsoft Windows 7 - 10 `microsoft-ds` (SMBv1 gaituta) |
| **Ahultasun Nagusiak** | • **MS17-010 (CVE-2017-0143 / EternalBlue):** Urruneko kode-exekuzio kritikoa SMBv1 protokoloan (`Risk factor: HIGH`)<br>• **Informazio-zabalkundea (IIS 7.5):** HTTP 404.4 errore-mezu xehatuek zerbitzariaren bertsioa eta barne-bide fisikoak (`C:\inetpub\wwwroot`) erakusten dituzte |

---

## 3. Sare Konfigurazioa eta Isolamendua

Makina birtuala kanpora (Internetera) ateratzea ekiditeko, baina aldi berean sare lokalean (LAN) eskuragarri egoteko, bi neurri hartu dira:

1. **VirtualBox Sare-egokitzailea:** Bai Windows 7 makinan bai Kali Linux makinan, sare-egokitzailea **Barne-sarea (`intnet`)** moduan konfiguratu da.
2. **Atebide lehenetsirik gabe:** Windows 7 makinan IP finkoa (`192.168.56.30`) esleitu da **Default Gateway** eremua hutsik utzita.

![VirtualBox Sare Konfigurazioa](img/HACKING2-7.png)

### Isolamenduaren egiaztapena
`ipconfig` komandoaren bidez IP esleipena egiaztatu da, eta `ping 8.8.8.8` exekutatuta paketeen % 100 galtzen dela ikusten da, kanpoko sarbiderik ez duela frogatuz:

![IP Konfigurazioa eta Ping Egiaztapena](img/HACKING2-6.png)

---

## 4. Zerbitzuak eta Ahultasunak

### 4.1. Web Zerbitzaria (IIS 7.5 - 80/TCP)
Windows eginbideetatik **Internet Information Services (IIS 7.5)** aktibatu da. Zerbitzariak errore-mezu xehatuak erakusten ditu lehenespenez, erasotzaile bati sistema barneko direktorioen egitura (`C:\inetpub\wwwroot`) eta zerbitzariaren bertsio zehatza ezagutzera emanez:

![IIS 7.5 Errore Xehatua](img/HACKING2-8.png)

### 4.2. SMBv1 Zerbitzua eta EternalBlue (445/TCP)
Fitxategiak eta inprimagailuak partekatzeko aukera aktibatuta, **SMBv1** protokoloa entzuten geratzen da `445/TCP` portuan. Adabakirik gabeko Windows 7 sistema denez, **MS17-010 (CVE-2017-0143)** ahultasun kritikoa du.

---

## 5. Auditoria eta Ustiapen Probak (Kali Linux)

### 5.1. Portuen eta Zerbitzuen Eskaneoa (`nmap`)
Kali Linuxetik (`192.168.56.10`) `nmap` erabiliz egindako azterketan `80/tcp` eta `445/tcp` portuak irekita daudela eta makina `ms17-010` ahultasunaren aurrean zaurgarria dela egiaztatu da:

```bash
nmap -sV -p 80,445 --script smb-vuln-ms17-010 192.168.56.30
