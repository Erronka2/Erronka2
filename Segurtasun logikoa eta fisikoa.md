# Erronkaren segurtasun-dokumentazioa

**Egilea:** Oinatz · **Data:** 2026/12/14 – 2026/12/15

Dokumentu honek erronkako sarearen segurtasun-konfigurazioa biltzen du: bi pfSense-ren arteko IPsec tunela, DMZa zaintzen duen Suricata IDSa eta T-Pot honeypota.

## Aurkibidea

1. [IPsec tunela: pfSense .81 ↔ .82](#1-ipsec-tunela-pfsense-81--82)
2. [Suricata IDSa pfSense .81ean: DMZaren zaintza](#2-suricata-idsa-pfsense-81ean-dmzaren-zaintza)
3. [T-Pot honeypotaren instalazioa](#3-t-pot-honeypotaren-instalazioa)

---

## 1. IPsec tunela: pfSense .81 ↔ .82

*2026/12/14 · 192.168.10.0/24 ↔ 192.168.40.0/24*

Bi pfSense-ek 192.168.71.0/24 WAN sarea partekatzen dute, eta bakoitzak LAN desberdin bat babesten du. .82aren LANa 192.168.10.0/24 izatetik 192.168.40.0/24 izatera aldatu da, .81aren LANarekin gainjar ez dadin.

| pfSense | WAN | LAN |
| --- | --- | --- |
| pfSense .81 (Isard) | 192.168.71.81 (em0) | 192.168.10.254/24 (vtnet0) |
| pfSense .82 (Proxmox) | 192.168.71.82 (em0) | 192.168.40.254/24 (vtnet0) |

.81ak OPT1 (192.168.20.0/24) eta OPT2 (192.168.30.0/24) ere baditu, baina ez dira tunelaren parte.

### 1.1. Diseinua eta justifikazioa

Site-to-site IPsec tunel bat erabiltzen da, tunel moduan eta NATik gabe: LANak sare desberdinetan daudenez, ekipo bakoitza bere benetako IParekin ikusten da.

| Erabakia | Hautatutako aukera | Baztertutako aukera eta arrazoia |
| --- | --- | --- |
| VPN teknologia | Site-to-site IPsec (pfSense-k barne duen strongSwan) | OpenVPN TAP zubi moduan: bi LANak broadcast-domeinu berean elkartzen zituen, eta ez da beharrezkoa |
| Tunelaren irismena | 192.168.10.0/24 ↔ 192.168.40.0/24 bakarrik | .81aren OPT1 eta OPT2 kanpoan geratzen dira: ez dira eskatzen, eta agerian dagoen eremua handituko lukete |
| 1. fasea | IKEv2, elkarrekiko PSK, AES-128, SHA-256, DH 14 (2048 bit), DPD 10 s | IKEv1: zaharragoa, MOBIKErik eta etenik gabeko rekey-rik gabea |
| 2. fasea | ESP, AES-128-GCM (edo AES-128 + SHA-256), PFS 14. taldea, 3600 s-ko iraupena | SHA-1 eta DH 1, 2 eta 5 taldeak: pfSense-k ahultzat jotzen ditu |

### 1.2. IPsec konfigurazioa .81ean

.81a Ekipo1etik administratzen da, bere LANeko ekipo batetik (`https://192.168.10.254`), haren weba ez baitago WANean irekita.

1. **VPN › IPsec › Tunnels**: 1. fasea (IKEv2, 192.168.71.82ra WANetik) ez da aldatzen.
2. Editatu 2. fasea: «192.168.10.0 etik 192.168.40.0 ra» deskribapena, Tunnel IPv4 modua (SEG1).
3. Sare lokala **LAN subnet**, NAT/BINAT **None**, urruneko sarea **Network 192.168.40.0/24**.
4. Proposamena: ESP, AES-128 eta AES-128-GCM, SHA-256, PFS 14. Keep Alive markatuta.
5. *Save* eta *Apply Changes* (SEG2).

![SEG1](irudiak/SEG1.png)

*SEG1. .81aren 2. fasea: LAN subnet, NAT/BINAT None, urruneko sarea 192.168.40.0/24.*

![SEG2](irudiak/SEG2.png)

*SEG2. Aldaketak .81ean aplikatuta: 2. fase bakarra, LAN ↔ 192.168.40.0/24.*

### 1.3. IPsec konfigurazioa .82an

.82a bere LANeko WindowsServer ekipotik administratzen da (`https://192.168.40.254`).

1. **VPN › IPsec › Tunnels**: 1. fasea (IKEv2, 192.168.71.81era) ez da aldatzen.
2. 192.168.20.0/24 eta 192.168.30.0/24 sareetarako (.81aren OPT1 eta OPT2) 2. fase zaharrak ezabatzen dira; lehendik ere desaktibatuta zeuden.
3. Geratzen den 2. fasea, editatu: «lan82 192.168.40.0 a lan81 192.168.10.0» deskribapena, sare lokala **LAN subnet**, NAT/BINAT **None**, urruneko sarea **192.168.10.0/24** (SEG3).
4. *Save* eta *Apply Changes* (SEG4).

![SEG3](irudiak/SEG3.jpg)

*SEG3. .82aren 2. fasea: LAN subnet, NAT/BINAT None, urruneko sarea 192.168.10.0/24.*

![SEG4](irudiak/SEG4.jpg)

*SEG4. 2. fase bakarra .82an: 192.168.40.0/24 ↔ 192.168.10.0/24.*

### 1.4. Suebakia

Tuneletik ateratzen den trafikoa *IPsec* interfazetik (enc0) sartzen da, eta interfaze horrek dena blokeatzen du lehenespenez. pfSense bakoitzak beste aldeko benetako LANari bakarrik uzten dio pasatzen.

| pfSense | Interfazea | Ekintza | Protokoloa | Jatorria | Helmuga | Loga |
| --- | --- | --- | --- | --- | --- | --- |
| .81 | IPsec | Pass | IPv4, edozein | 192.168.40.0/24 | edozein | Bai |
| .82 | IPsec | Pass | IPv4, edozein | 192.168.10.0/24 | edozein | Bai |

Jatorria urruneko LANera mugatuta, tuneletik iritsiko litzatekeen beste edozein sare blokeatuta geratuko litzateke. Logak ebidentzia uzten du **Status › System Logs › Firewall** atalean. WANeko IPsec portuak (UDP 500, UDP 4500 eta ESP) pfSense-k automatikoki irekitzen ditu 1. fasea definitzean. Bi pfSense-en administrazio-weba ez dago WANean irekita: beren LANetik bakarrik sartzen da.

> [!IMPORTANT]
> Iragazketak (pf) aktibo egon behar du bi ekipoetan: `pfctl -d` exekutatuz gero, pfSense-k ez ditu arauak eta NATa aplikatzen, eta tunelak ez du funtzionatzen.

![SEG5](irudiak/SEG5.jpg)

*SEG5. .81aren IPsec araua: jatorria 192.168.40.0/24.*

![SEG6](irudiak/SEG6.jpg)

*SEG6. .82aren IPsec araua: jatorria 192.168.10.0/24, logarekin.*

![SEG7](irudiak/SEG7.jpg)

*SEG7. .82aren IPsec araua aplikatuta.*

### 1.5. Egiaztapena

Tunela berrabiarazi ondoren (**Status › IPsec › Disconnect P1** eta **Connect P1 and P2s**), 1. fasea *Established* egoeran geratzen da, eta 2. fasea *Installed* egoeran, 192.168.40.0/24 eta 192.168.10.0/24 artean, AES-GCM 128rekin (SEG8).

| Jatorria | Helmuga | Emaitza (2026/12/14, 13:20) |
| --- | --- | --- |
| WindowsServer, 192.168.40.3 | pfSense .81, 192.168.10.254 | 4/4, % 0ko galera, batez beste 3 ms |
| WindowsServer, 192.168.40.3 | ORBIS.lan domeinuko DCa, 192.168.10.1 | 4/4, % 0ko galera, batez beste 2 ms |
| Ekipo1, 192.168.10.52 | pfSense .82, 192.168.40.254 | 4/4, % 0ko galera, batez beste 2 ms |
| Ekipo1, 192.168.10.52 | WindowsServer, 192.168.40.3 | 4/4, % 0ko galera, batez beste 3 ms |

Ekipoen arteko pingetan 126ko TTLa agertzeak baieztatzen du paketeak bi pfSense-ak zeharkatzen dituela (128 − 2 jauzi).

![SEG8](irudiak/SEG8.jpg)

*SEG8. Status › IPsec .82an: 1. fasea Established, 2. fasea 192.168.40.0/24 ↔ 192.168.10.0/24.*

![SEG9](irudiak/SEG9.jpg)

*SEG9. Pinga WindowsServer ekipotik 192.168.10.254 eta 192.168.10.1 helbideetara.*

![SEG10](irudiak/SEG10.jpg)

*SEG10. Pinga Ekipo1etik 192.168.40.254 eta 192.168.40.3 helbideetara.*

---

## 2. Suricata IDSa pfSense .81ean: DMZaren zaintza

*2026/12/15 · 192.168.30.0/24*

### 2.1. Laburpena eta emaitza

Suricata 7.0.8 instalatuta dago eta DMZa (OPT2, 192.168.30.0/24) zaintzen du IDS moduan. DMZan sartzen den TCP konexio berri edo ping bakoitzak alerta bat sortzen du. 2026/12/15eko 22:48–22:49ko probak 3 TCP alerta (80 eta 443 portuak) eta 4 ICMP alerta eman zituen, 192.168.10.52tik 192.168.30.1era.

- Arauak: ET Open (12 orduro deskargatzen dira) eta DMZrako 2 arau propio.
- Alertak **Services › Suricata › Alerts** atalean ikusten dira, eta sistemaren logera kopiatzen dira.
- IDS modua: abisatu egiten du, ez du blokeatzen. Horrela, ez da DMZko trafiko legitimoa eteten arauak doitzen diren bitartean.

### 2.2. IDSa eta zergatik Suricata DMZan

IDS batek trafikoa aztertzen du eta sinadura batekin bat datorrenean abisatzen du; IPS batek, gainera, blokeatu egiten du. IDSa aukeratu da helburua DMZrako sarbideak detektatzea eta erregistratzea delako, positibo faltsu baten ondorioz zerbitzuak eteteko arriskurik gabe.

| Aukera | Zer egiten duen | Hautatua |
| --- | --- | --- |
| IDS (Suricata) | Detektatu eta alerta sortzen du; trafikoa pasatu egiten da | Bai |
| Snort | pfSense-ko beste IDS motor bat | Ez: Suricata hari anitzekoa da eta ET arau berak erabiltzen ditu |

DMZa da zerbitzuak agerian dituen eremua, eta erasoak jasotzeko aukera gehien duena. Sentsorea OPT2 interfazean jarrita, 192.168.30.0/24 sarera sartzen den guztia ikus daiteke, WANetik, LANetik edo IPsec tuneletik etorri, gainerako sareak aztertu gabe.

### 2.3. Eszenatokia

| Elementua | Balioa |
| --- | --- |
| Suebakia | pfSense 2.7.2 (.81), WAN 192.168.71.81 |
| LAN | 192.168.10.0/24 (atebidea 192.168.10.254) |
| OPT1 | 192.168.20.0/24 |
| DMZ (OPT2, vtnet2) | 192.168.30.0/24, atebidea 192.168.30.254 |

Suricatak 192.168.30.0/24 sarean, hau da, DMZan, bakarrik entzuten du. DMZko bi ekiporen arteko trafikoa ez da suebakitik pasatzen; beraz, detektatzen dena beste sare batetik DMZra sartzen den edo 192.168.30.254 atebidera doan sarbide oro da.

### 2.4. Instalazioa

#### 1. Paketea instalatzea

**System › Package Manager › Available Packages** atalean, bilatu «suricata» eta sakatu **Install › Confirm**. pfSense-k Interneterako irteera du, eta, beraz, biltegiak arazorik gabe erantzun zuen.

![SEG11](irudiak/SEG11.jpg)

*SEG11. suricata paketea Available Packages atalean.*

![SEG12](irudiak/SEG12.jpg)

*SEG12. pfSense-pkg-suricata paketearen instalazioa amaituta.*

#### 2. Global Settings

**Services › Suricata › Global Settings**:

- Install ETOpen Emerging Threats rules: aktibatuta (doako arauak).
- Update Interval: 12 HOURS, sinadurak egunean egon daitezen.
- Log to System Log: aktibatuta; horrela, Suricataren mezuak sistemaren logean ere agertzen dira.

![SEG13](irudiak/SEG13.jpg)

*SEG13. ETOpen aktibatuta Global Settings atalean.*

![SEG14](irudiak/SEG14.jpg)

*SEG14. 12 orduko eguneratze-tartea.*

#### 3. Arauak deskargatzea

**Services › Suricata › Updates › Update**. Emaitza: success; Emerging Threats Open Rules 2026/12/15ean deskargatu ziren, 21:37an (UTC).

![SEG15](irudiak/SEG15.jpg)

*SEG15. ET Open arauak deskargatuta, emaitza: success.*

#### 4. Hardware-offloadinga desaktibatzea

Suricatak ohartarazten du checksum offloading, TSO eta LRO desaktibatuta egon behar direla. **System › Advanced › Networking** atalean «Disable hardware checksum offload» markatu zen (TSO eta LRO lehendik zeuden desaktibatuta). Aplikatzeko, pfSense-k berrabiaraztea eskatzen du; berrabiaraztea bertan behera utzi zen IPsec tunela ez eteteko, eta egiteke dago.

![SEG16](irudiak/SEG16.jpg)

*SEG16. Hardware-offloadinga desaktibatuta.*

### 2.5. DMZaren konfigurazioa

#### 5. OPT2 interfazea

**Services › Suricata › Interfaces › Add**:

| Eremua | Balioa | Arrazoia |
| --- | --- | --- |
| Interface | OPT2 (vtnet2) | DMZa da |
| Description | dmz | Alertetan identifikatzeko |
| Send Alerts to System Log | Aktibatuta | Abisua pfSense-ren logera ere irits dadin |
| Block Offenders | Desaktibatuta | IDS modua: blokeatu gabe abisatzen du |
| Home Net / External Net | default | pfSense-ren sare lokalak |

![SEG17](irudiak/SEG17.jpg)

*SEG17. OPT2 interfazea, dmz deskribapenarekin eta alertak sistemaren logera bidalita.*

#### 6. Aktibatutako ET Open kategoriak

**OPT2 Categories** atalean, agerian dauden zerbitzarietarako kategoria baliagarriak aktibatu ziren, Suricataren arau lehenetsiez gain (app-layer, decoder, http, dns, tls…):

- emerging-attack_response, emerging-compromised, emerging-dos, emerging-exploit
- emerging-icmp, emerging-malware, emerging-scan, emerging-shellcode
- emerging-sql, emerging-telnet, emerging-web_server, emerging-web_specific_apps, emerging-worm

![SEG18](irudiak/SEG18.jpg)

*SEG18. OPT2n aktibatutako ET kategoriak.*

#### 7. DMZrako sarbidearen arau propioak

ET arauek eraso ezagunak detektatzen dituzte, baina ez dute sarbide arrunt baten berri ematen. «.30 sarera norbait sartzen bada abisatu» betetzeko, bi arau gehitu ziren **OPT2 Rules › custom.rules** atalean:

```text
alert tcp any any -> 192.168.30.0/24 any (msg:"dmz conexion tcp entrante"; flags:S; sid:1000001; rev:1;)
alert icmp any any -> 192.168.30.0/24 any (msg:"dmz ping entrante"; itype:8; sid:1000002; rev:1;)
```

- Lehenengoa DMZrako TCP konexio bakoitzaren lehen paketearekin (SYN) jauzten da: alerta bat konexioko, ez paketeko.
- Bigarrena DMZrako ping-eskaera bakoitzarekin (ICMP 8 mota) jauzten da.
- 1000001 eta 1000002 SIDak arau lokaletarako gordetako tartean daude.

Gordetzean, Suricata OPT2n abiarazten da (egoera berdez **Services › Suricata › Interfaces** atalean).

![SEG19](irudiak/SEG19.jpg)

*SEG19. Arau propioak custom.rules atalean gordeta.*

![SEG20](irudiak/SEG20.jpg)

*SEG20. Suricata martxan OPT2n (dmz).*

### 2.6. Probak eta alertak

Ekipo1etik (192.168.10.52, LAN) DMZko ekipo batera sartu zen, eta Suricatak espero ziren alertak sortu zituen.

![SEG21](irudiak/SEG21.jpg)

*SEG21. DMZko ekipoak OPT2ren ARP taulan.*

![SEG22](irudiak/SEG22.jpg)

*SEG22. HTTPS sarbidea 192.168.30.1era LANetik.*

![SEG23](irudiak/SEG23.jpg)

*SEG23. Pinga 192.168.30.1era, 4 erantzun 4tik.*

| Proba (2026/12/15) | Jatorria → helmuga | Alerta | SID |
| --- | --- | --- | --- |
| `https://192.168.30.1` irekitzea Edge-n (22:48) | 192.168.10.52 → 192.168.30.1:443 eta :80 | dmz conexion tcp entrante (3) | 1:1000001 |
| `ping 192.168.30.1`, 4/4 erantzun, TTL 63 (22:49) | 192.168.10.52 → 192.168.30.1 | dmz ping entrante (4) | 1:1000002 |

![SEG24](irudiak/SEG24.jpg)

*SEG24. Services › Suricata › Alerts atalean sortutako alertak.*

Alerts fitxako orduak UTCn daude (21:48–21:49), Windowsen erlojua baino ordubete lehenago. «SURICATA IPv4 truncated packet» (1:2200003) ere agertu zen: dekodetzailearen arriskurik gabeko gertaera bat da, eta desagertu egin ohi da berrabiarazi ondoren offloading-aldaketa aplikatzen denean.

Abisuak nola ikusi:

1. **Services › Suricata › Alerts**, (OPT2) dmz instantzia: zerrenda data, jatorri, helmuga, portu eta deskribapenarekin; bere kabuz freskatzen da.
2. **Status › System Logs › System**: alerta bakoitzaren kopia, «Send Alerts to System Log» aktibatuta dagoelako.

---

## 3. T-Pot honeypotaren instalazioa

*2026/12/14*

### 3.1. Helburua eta ingurunea

T-Pot honeypota Isardeko **honeypot** makina birtualean instalatzen da.

### 3.2. Instalazio-urratsak

T-Pot 24.04.1 instalatuta geratu zen, eta VMa errorerik gabe berrabiarazi zen; saioa hasi ondorengo azken egiaztapena falta da. Irudiak `ghcr.io/telekom-security` biltegitik deskargatu ziren (ez Docker Hub-etik), eta, beraz, ez zen deskarga-mugarik izan.

- [x] Biltegia klonatu (VMan eginda zegoen): `git clone https://github.com/telekom-security/tpotce`
- [x] Karpetan sartu: `cd tpotce`
- [x] Bertsio bateragarria deskargatu: `git fetch --depth 1 origin tag 24.04.1`
- [x] Bertsio horretara aldatu: `git checkout 24.04.1` (`cat version` → 24.04.1)
- [x] Instalatzailea erabiltzaile arrunt gisa abiarazi: `./install.sh`, eta `y` erantzun *Install? (y/n)* galderari
- [x] sudo pasahitza idatzi (`[sudo] password for uni:`); Ansible playbooka ok=43, changed=25, failed=0 emaitzarekin amaitu zen
- [x] Instalazio mota: `h` (T-Pot Standard / HIVE)
- [x] Web-erabiltzailea: `uni`, `y` sakatuta berretsia; pasahitza erabiltzaileak sartu zuen (zifratuta gordetzen da `/home/uni/tpotce/.env` fitxategian)
- [x] Docker irudien deskarga: 164tik 164, 4–5 minutu inguru
- [x] Azken mezua: sshd `0.0.0.0:64295` helbidean entzuten eta *Done. Please reboot and re-connect via SSH on tcp/64295*
- [x] Berrabiaraztea: `sudo reboot`; VMa `userver24 login:` pantailara itzultzen da


### 3.3. Ondorengo sarbidea eta probak

Berrabiarazi ondoren, T-Potek administrazio-portuak aldatzen ditu eta ohiko portuak amuetarako uzten ditu.

| Zerbitzua | Portua | Bezero-ekipotik sartzeko |
| --- | --- | --- |
| Administrazioko SSH | 64295 | `ssh uni@192.168.30.55 -p 64295` |
| Administrazioko weba (T-Pot, Kibana, Attack Map) | 64297 | `https://192.168.30.55:64297` (autosinatutako ziurtagiria onartu) |
| SSH honeypota (Cowrie) | 22 | `ssh jon@192.168.30.55`: saio faltsua, *ubuntu* hostnamearekin |
| Web honeypota | 80 / 443 | `http://192.168.30.55`: orri faltsua (adib. GitLab) |

Dokumentuko probak, IP honetara egokituta:

1. SSH bidez 22. portura sartu asmatutako erabiltzaile eta pasahitzekin, karpeta bat sortu eta saioa itxi.
2. Kibanan, **Cowrie** panela ireki eta erabiltzaile eta pasahitzen hodeiak, jatorrizko IPak eta komandoak aztertu.
3. `http://192.168.30.55` ireki eta kredentzial faltsuak sartu amu-orrian.

SSHk *REMOTE HOST IDENTIFICATION HAS CHANGED* abisua ematen badu, ezabatu gordetako gakoa (22. portuaren kasuan, kortxeterik eta porturik gabe):

```bash
ssh-keygen -f ~/.ssh/known_hosts -R "[192.168.30.55]:64295"
```

![SEG25](irudiak/SEG25.png)

*SEG25. T-Pot Attack Map, konektatuta.*

![SEG26](irudiak/SEG26.png)

*SEG26. Kibanako T-Pot panela: 10 eraso erregistratuta Cowrien azken 24 orduetan.*
