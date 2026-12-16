# Sareen konfigurazioa: VLANak D-Link switchean eta Proxmox clusterra Ceph-ekin

## Aurkibidea

- [1. zatia. VLAN 50 eta 60 D-Link DGS-1510-20 switchean](#1-zatia-vlan-50-eta-60-d-link-dgs-1510-20-switchean)
  - [Helburua eta emaitza](#helburua-eta-emaitza)
  - [1. urratsa. Sarbidea eta hasierako egoera](#1-urratsa-sarbidea-eta-hasierako-egoera)
  - [2. urratsa. VLAN 50 eta 60 sortu](#2-urratsa-vlan-50-eta-60-sortu)
  - [3. urratsa. VLAN bakoitzaren IPv4 interfazea sortu](#3-urratsa-vlan-bakoitzaren-ipv4-interfazea-sortu)
  - [4. urratsa. Portuak VLAN bakoitzari esleitu](#4-urratsa-portuak-vlan-bakoitzari-esleitu)
  - [5. urratsa. Egiaztatu eta gorde](#5-urratsa-egiaztatu-eta-gorde)
- [2. zatia. Proxmox clusterra eta Ceph ISARD bidez](#2-zatia-proxmox-clusterra-eta-ceph-isard-bidez)
  - [Sareak](#sareak)
  - [Clusterra](#clusterra)
  - [Ceph](#ceph)

---

## 1. zatia. VLAN 50 eta 60 D-Link DGS-1510-20 switchean

### Helburua eta emaitza

Switchean VLAN 50 (192.168.50.0/24) eta VLAN 60 (192.168.60.0/24) sortu dira, bakoitza bere IP interfazearekin, eta 20 portuak VLAN 1, 50 eta 60 artean banatu dira. Konfigurazioa switcharen web interfazetik egin da.

| Datua | Balioa |
|---|---|
| Gailua | D-Link DGS-1510-20 Gigabit Ethernet SmartPro |
| Firmwarea | Build 1.81.004 |
| Kudeaketa IPa | 192.168.71.73/24 (VLAN 1), atebidea 192.168.71.254 |
| Sarbidea | Web interfazea: `http://192.168.71.73` |

Azken konfigurazioa:

| VLAN | Izena | Sarea | Switcharen IPa | Portuak (Access, untagged) |
|---|---|---|---|---|
| 1 | default | 192.168.71.0/24 | 192.168.71.73 | 1–5 |
| 50 | VLAN50 | 192.168.50.0/24 | 192.168.50.254 | 6–10 |
| 60 | VLAN60 | 192.168.60.0/24 | 192.168.60.254 | 11–20 |

Ez da trunk porturik konfiguratu. VLAN bakoitzaren .254 IPa sare horretako gailuen atebidea da.

> Switcharen web interfazea gaztelaniaz dago; horregatik, menuen eta botoien izenak gaztelaniaz utzi dira.

### 1. urratsa. Sarbidea eta hasierako egoera

Aldaketaren aurretik VLAN 1 (default) bakarrik zegoen, 20 portuak etiketatu gabe zituela. Kudeaketa ekipoa 3. portuan zegoen konektatuta.

1. Ireki `http://192.168.71.73` nabigatzailean eta hasi saioa administratzaile gisa. Hasierako orrian gailuaren informazioa agertzen da (SAR1).
2. Ezkerreko menuan, ireki **Características L2 → VLAN → 802.1Q VLAN** dauden VLANak ikusteko (SAR2).

**SAR1.** Gailuaren informazioa.

![SAR1 - Gailuaren informazioa](irudiak/SB1.jpg)

**SAR2.** Hasierako egoera: VLAN 1 bakarrik, 1/0/1–1/0/20 portuak etiketatu gabe.

![SAR2 - 802.1Q VLAN, hasierako egoera](img/SB2.jpg)

### 2. urratsa. VLAN 50 eta 60 sortu

Bi VLANak aldi berean sortzen dira 802.1Q VLAN orritik.

1. **Características L2 → VLAN → 802.1Q VLAN** atalean, idatzi `50,60` **Lista de VID** eremuan (SAR3).
2. Sakatu **Aplicar**. Taulan VLAN 50 eta 60 agertzen dira, oraindik porturik gabe (SAR4).
3. (Aukerakoa) Sakatu **Editar** VLAN bakoitzean izena aldatzeko. Izen lehenetsiak VLAN0050 eta VLAN0060 dira; kasu honetan VLAN50 eta VLAN60 jarri dira.

**SAR3.** 50 eta 60 VIDak «Lista de VID» eremuan sartuta.

![SAR3 - Lista de VID: 50,60](img/SB3.jpg)

**SAR4.** VLAN 50 eta 60 sortuta.

![SAR4 - VLAN 50 eta 60 sortuta](img/SB4.jpg)

### 3. urratsa. VLAN bakoitzaren IPv4 interfazea sortu

VLAN bakoitzak IP interfaze bat du switchean, bere sareko .254 helbidearekin.

1. Ireki **Características L3 → Interfaz IPv4**. Hasieran vlan1 bakarrik dago, 192.168.71.73 IParekin (SAR5).
2. Idatzi `50` **VLAN de interfaz** eremuan eta sakatu **Aplicar**. Switchak «Correcto.» mezua erakusten du eta vlan50 sortzen da, oraingoz IPrik gabe (SAR6).
3. Errepikatu `60` balioarekin, vlan60 sortzeko (SAR7).
4. Sakatu **Editar** vlan50 interfazean. **Parámetros de IP primaria** atalean, utzi **Obtener IP de: Estática**, sartu `192.168.50.254` IP helbidea eta `255.255.255.0` maskara, eta sakatu **Aplicar** (SAR8 eta SAR9).
5. Errepikatu vlan60 interfazearekin: `192.168.60.254` / `255.255.255.0`.
6. Egiaztatu taulan bi interfazeek beren IPa dutela (SAR10).

vlan50 eta vlan60 interfazeen esteka egoera down izango da, harik eta portu aktiboren bat beren VLANekoa izan arte.

**SAR5.** IPv4 interfazea: hasierako egoera.

![SAR5 - IPv4 interfazea, hasierako egoera](img/SB5.jpg)

**SAR6.** vlan50 interfazea sortuta.

![SAR6 - vlan50 sortuta](img/SB6.jpg)

**SAR7.** vlan50 eta vlan60 interfazeak sortuta, IPrik gabe.

![SAR7 - vlan50 eta vlan60 sortuta](img/SB7.jpg)

**SAR8.** vlan50 interfazea editatzeko pantaila.

![SAR8 - vlan50 interfazea editatu](img/SB8.jpg)

**SAR9.** 192.168.50.254/24 IPa vlan50 interfazean sartuta.

![SAR9 - 192.168.50.254/24 IPa vlan50 interfazean](img/SB9.jpg)

**SAR10.** vlan50 eta vlan60 interfazeak beren IPekin.

![SAR10 - vlan50 eta vlan60 IPekin](img/SB10.jpg)

### 4. urratsa. Portuak VLAN bakoitzari esleitu

6–10 portuak Access modura pasatzen dira VLAN 50ean, eta 11–20 portuak Access modura VLAN 60an. 1–5 portuak VLAN 1ean geratzen dira; horrela, 3. portuko kudeaketa sarbidea mantentzen da.

1. Ireki **Características L2 → VLAN → Interfaz de VLAN**. Lehenespenez, portu guztiak Hybrid moduan daude (SAR11).
2. Sakatu **Editar** eth1/0/6 portuan eta konfiguratu:
   - **Modo VLAN:** Access (onartutako trama «Sólo untagged» izatera pasatzen da).
   - **VID:** `50`.
   - Markatu **Clonar**, **Desde puerto** eth1/0/6 eta **Al puerto** eth1/0/10 aukerekin (SAR12).
3. Sakatu **Aplicar** eta onartu «Correcto.» mezua.
4. Sakatu **Atrás**, gero **Editar** eth1/0/11 portuan, eta errepikatu **VID** `60` balioarekin eta Clonar aukerarekin, eth1/0/11 portutik eth1/0/20 portura (SAR13).
5. Sakatu **Aplicar** eta onartu mezua.

**SAR11.** VLAN interfazea: portu guztiak Hybrid moduan.

![SAR11 - Portu guztiak Hybrid moduan](img/SB11.jpg)

**SAR12.** 6–10 portuak Access moduan, VLAN 50.

![SAR12 - 6-10 portuak Access, VLAN 50](img/SAR12.jpg)

**SAR13.** 11–20 portuak Access moduan, VLAN 60.

![SAR13 - 11-20 portuak Access, VLAN 60](img/SB13.jpg)

### 5. urratsa. Egiaztatu eta gorde

802.1Q VLAN taulan, etiketatu gabeko portuak hauek dira: VLAN 1ean 1/0/1–1/0/5, VLAN 50ean 1/0/6–1/0/10 eta VLAN 60an 1/0/11–1/0/20 (SAR14).

1. Ireki **Características L2 → VLAN → 802.1Q VLAN** eta egiaztatu portuen banaketa.
2. Ireki goiko menuko **Guardar → Guardar configuración**, utzi `C:/config.cfg` bidea eta sakatu **Aplicar** (SAR15). Gordetzen ez bada, konfigurazioa galdu egiten da switcha berrabiaraztean.

**SAR14.** Portuen azken banaketa VLANen arabera.

![SAR14 - Portuen azken banaketa](img/SB14.jpg)

**SAR15.** Konfigurazioa gorde.

![SAR15 - Konfigurazioa gorde](img/SB15.jpg)

## 2. zatia. Proxmox clusterra eta Ceph ISARD bidez

Fisikoki muntatzeko arazoak izan ditugunez, ISARD bidez prestatzea erabaki dugu.

### Sareak

Guztia egiteko hiru sare erabiliko ditugu:

| Sarea | Erabilera |
|---|---|
| 192.168.10.0/24 | Sare printzipala |
| 192.168.20.0/24 | Clusterra |
| 192.168.30.0/24 | Ceph |

### Clusterra

1. Clusterreko nodoan, ireki **Cluster Join Information** leihoa eta kopiatu **Join Information** eremuko edukia (SAR16).
2. Beste Proxmoxetan, sakatu **Join Cluster** eta itsatsi kopiatutako informazioa.

**SAR16.** Clusterrera batzeko informazioa.

![SAR16 - Cluster Join Information](img/SB16.jpg)

### Ceph

Ondoren, Ceph atalera joan eta konfiguratzen hasiko gara. **Configuration** fitxako balioak hauek dira (SAR17):

| Eremua | Balioa |
|---|---|
| Public Network IP/CIDR | 192.168.30.201/24 |
| Cluster Network IP/CIDR | Same as Public Network |
| Number of replicas | 3 |
| Minimum replicas | 2 |
| Monitor node | pve1 |

**SAR17.** Ceph-en hasierako konfigurazioa.

![SAR17 - Ceph Setup, Configuration](img/SB17.jpg)
