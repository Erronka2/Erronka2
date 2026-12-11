---
layout: page
title: "Produkzio-sistemari aplikatutako iraunkortasuna"
---

<details>
<summary><strong>📋 Ebaluazio-Irizpideekiko Korrespondentzia (Klik egin ikusteko)</strong></summary>
<br>

| Irizpidea | Betetako Eskakizuna | Dokumentuko Atala |
| :--- | :--- | :--- |
| **JASAN IE1** | ESG hiru alderdiak (Ingurumena, Gizartea, Gobernantza) identifikatuta eta aplikatuta. | [1. Atala](#1-esg-zutabeak-eta-nazioarteko-esparruak-ie1) |
| **JASAN IE1** | Nazioarteko esparruekin (2030 Agenda / GIH eta Europako Itun Berdea) erlazionatuta. | [1. Atala (Matrizea)](#-esg-ekintzen-eta-nazioarteko-esparruen-matrizea) |
| **JASAN IE4** | Ekonomia zirkularreko produktu eta zerbitzu arduratsuak Jasangarritasun Planean jasota. | [2. Atala](#2-ekonomia-zirkularraren-zikloa-orbisen-ie4) |
| **JASAN IE4** | Ekipo informatikoen osagai desberdinen kutsadura-aztarna eta berrerabilera azalduta. | [3. Atala](#3-ekipamendu-informatikoen-kutsadura-aztarna-eta-berrerabilera-ie4) |

</details>

<div align="center">

# 🌍 ORBIS – Jasangarritasun Plana
### E-commerce arduratsua, Ekonomia Zirkularra eta Green IT Estrategia

![ESG](https://img.shields.io/badge/Estrategia-ESG%20%28Ingurumena%2C%20Gizartea%2C%20Gobernantza%29-0b1f5c?style=for-the-badge)
![Agenda 2030](https://img.shields.io/badge/Nazioarteko%20Esparrua-2030%20Agenda%20%26%20Itun%20Berdea-3d0066?style=for-the-badge)
![Ekonomia Zirkularra](https://img.shields.io/badge/Eredua-Ekonomia%20Zirkularra%20%26%20RAEE-ffc933?style=for-the-badge&logoColor=black)

</div>

> [!NOTE]
> **Dokumentuaren helburua:** Orbis *marketplace* plataformaren (Amazon estiloko erosketa- eta salmenta-gunea) jasangarritasun-eredua definitzea, **JASAN IE1** (ESG + nazioarteko esparruak) eta **JASAN IE4** (ekonomia zirkularra + ekipoen kutsadura-aztarna eta berrerabilera) irizpideak betez.

---

## 🧭 1. ESG Zutabeak eta Nazioarteko Esparruak (IE1)

Orbisek garapen jasangarriaren hiru dimentsioak (**ESG**) integratzen ditu bere negozio-ereduan, **Nazio Batuen 2030 Agendako Garapen Iraunkorreko Helburuekin (GIH / ODS)** eta **Europako Itun Berdearekin** zuzenean lotuta:

```mermaid
mindmap
  root((ORBIS ESG Estrategia))
    Ingurumena (E)
      Locker-ak eta garraio elektrikoa
      %100 kartoi birziklatua
      Zerbitzari birtualizatuak
      GIH 7 • GIH 13 • Itun Berdea
    Gizartea (S)
      Biltegietako ergonomia eta segurtasuna
      Webgune irisgarria (WCAG)
      Orbis Tokikoa zigilua
      GIH 8 • GIH 10
    Gobernantza (G)
      DBEO eta pasahitz zifratuak (bcrypt)
      Hornitzaileen kode etikoa
      Produktuaren CO2 etiketa
      GIH 12 • GIH 16
```

### 📊 ESG Ekintzen eta Nazioarteko Esparruen Matrizea

| Zutabea | Orbisen Ekintza Zehatzak | Nazioarteko Esparrua | Lortutako Inpaktua |
| :--- | :--- | :--- | :--- |
| **🌱 Ingurumena**<br>*(Environmental)* | • **Smart Lockers:** entrega-puntu bateratuak.<br>• **Zero Plastiko:** kartoi birziklatua neurrira.<br>• **Green IT:** birtualizazioa zerbitzari fisikoak murrizteko. | • **GIH 7:** Energia eskuragarria eta ez-kutsatzailea.<br>• **GIH 13:** Klimaren aldeko ekintza.<br>• **Europako Itun Berdea** | Azken miliako CO₂ emisioak eta datu-zentroaren elektrizitate-gastua jaistea. |
| **🤝 Gizartea**<br>*(Social)* | • **Lan-osasuna:** biltegietako ergonomia eta txanda duinak.<br>• **Irisgarritasuna:** diseinu inklusiboa erabiltzaile guztientzat.<br>• **Orbis Tokikoa:** inguruko denda txikiei babesa. | • **GIH 8:** Lan duina eta hazkunde ekonomikoa.<br>• **GIH 10:** Desberdintasunak murriztea. | Langileen ongizatea bermatzea eta tokiko ekonomia suspertzea. |
| **⚖️ Gobernantza**<br>*(Governance)* | • **Zibersegurtasuna:** DBEO betetzea eta bcrypt zifratzea.<br>• **Kode Etikoa:** hornitzaileen auditoria sozial eta ekologikoa.<br>• **Gardentasuna:** produktu bakoitzaren aztarna ekologikoa. | • **GIH 12:** Ekoizpen eta kontsumo arduratsuak.<br>• **GIH 16:** Erakunde sendo eta gardenak. | Bezeroen konfiantza handitzea eta hornidura-kate gardena ziurtatzea. |

---

## ♻️ 2. Ekonomia Zirkularraren Zikloa Orbisen (IE4)

> [!TIP]
> **Eredu linealatik zirkularrera:** Ohiko *e-commerce* plataformetan produktua erabili eta bota egiten da. Orbisen **Jasangarritasun Planean**, produktuaren eta ontziaren bizi-zikloa ixten da 4 zerbitzu arduratsuren bidez.

```mermaid
flowchart LR
    A["1. Hornidura Ziurtatua"] --> B["2. Ontzi Itzulgarriak & Lockers"]
    B --> C["3. Bezeroaren Erabilera"]
    C --> D{"4. Bizi-zikloaren Jarraipena"}
    D -->|"Itzulketa / Akatsa"| E["Orbis Berriro (Refurbished)"]
    D -->|"Erabiltzeari uzten dio"| F["Bigarren Eskua (C2C)"]
    D -->|"Bizitza amaiera"| G["RAEE Kudeaketa (Birziklapena)"]
    E -.->|"Berriro salgai"| B
    F -.->|"Berrerabilpen zuzena"| C

    style A fill:#0b1f5c,color:#fff,stroke:#0b1f5c
    style B fill:#3d0066,color:#fff,stroke:#3d0066
    style C fill:#0b1f5c,color:#fff,stroke:#0b1f5c
    style D fill:#ffc933,color:#000,stroke:#3d0066
    style E fill:#3d0066,color:#fff,stroke:#3d0066
    style F fill:#3d0066,color:#fff,stroke:#3d0066
    style G fill:#0b1f5c,color:#fff,stroke:#0b1f5c
```

### 🔄 Jasangarritasun Planean Jasotako 4 Zerbitzu Arduratsuak

| Zerbitzua | Nola funtzionatzen du? | Ekonomia Zirkularraren Printzipioa |
| :--- | :--- | :--- |
| **🔧 Orbis Berriro** *(Refurbished)* | Teknikariek berrikusitako, konpondutako eta urtebeteko bermearekin saldutako gailu elektronikoak. | **Konpondu eta berritu:** Gailuen bizitza erabilgarria luzatzea. |
| **🤝 Bigarren Eskua (C2C)** | Bezeroek erabiltzen ez dituzten produktuak plataforman bertan beste erabiltzaile batzuei saltzeko atala. | **Berrerabili:** Produktu funtzionalak hondakin bihurtzea saihestea. |
| **📦 Ontzi Itzulgarriak** | Ohiko bezeroentzako kaxa berrerabilgarriak; banatzaileak aurreko kaxa jasotzen du hurrengo eskaeran. | **Hondakinak murriztu:** Erabilera bakarreko kartoia eta plastikoa ezabatzea. |
| **↩️ Alderantzizko Logistika** | Itzulitako produktuak sailkatu egiten dira berriro saltzeko, konpontzeko edo piezak aprobetxatzeko. | **Birziklatu eta balorizatu:** Lehengaiak zikloan mantentzea. |

---

## 💻 3. Ekipamendu Informatikoen Kutsadura-Aztarna eta Berrerabilera (IE4)

> [!IMPORTANT]
> **Azpiegitura digitalaren inpaktua:** Orbis bezalako plataforma batek zerbitzariak, sare-ekipoak eta lan-estazioak behar ditu. Osagai bakoitzak ingurumen-aztarna desberdina sortzen du **meatzaritzan/fabrikazioan**, **erabileran** eta **hondakin bihurtzean (*e-waste*)**.

```mermaid
pie showData
    title Ekipo Informatiko baten CO2 Aztarnaren Banaketa Bizi-Zikloan
    "Fabrikazioa (Txipak, Silizioa, Meatzaritza)" : 70
    "Erabilera (Elektrizitatea eta Hoztea)" : 25
    "Garraioa eta Bizitza-Amaiera (RAEE)" : 5
```

### 🔬 3.1. Osagai Bakoitzaren Kutsadura-Aztarna eta Kudeaketa

```mermaid
flowchart TD
    ROOT["ORBIS HARDWARE AZPIEGITURA"]
    ROOT --> C1["CPU eta GPU: Silizio ultrapurua + Lur arraroak"]
    ROOT --> C2["RAM eta SSD: Litioa + Kobaltoa + NAND txipak"]
    ROOT --> C3["Oinarrizko Plaka: Beruna + Kadmioa + Erretxinak"]
    ROOT --> C4["Bateriak (SAI): Litioa + Nikela + Azidoak"]
    ROOT --> C5["Pantailak eta Karkasak: Indioa + Merkurioa + Plastikoa"]

    style ROOT fill:#0b1f5c,color:#fff
    style C1 fill:#3d0066,color:#fff
    style C2 fill:#3d0066,color:#fff
    style C3 fill:#3d0066,color:#fff
    style C4 fill:#3d0066,color:#fff
    style C5 fill:#3d0066,color:#fff
```

| Osagaia | Material Kutsatzaileak | Kutsadura-Aztarna (Fabrikazioa, Erabilera eta Amaiera) | Orbisen Kudeaketa-Neurria |
| :--- | :--- | :--- | :--- |
| **🧠 CPU eta GPU** | Silizio ultrapurua, urrea, kobrea, lur arraroak | • **Fabrikazioa:** ur puru kopuru izugarria eta produktu kimiko toxikoak.<br>• **Erabilera:** bero eta elektrizitate-kontsumo oso altua. | Zerbitzari birtualizatuak erabiltzea CPUaren errendimendua aprobetxatzeko eta makina fisikoak gutxitzeko. |
| **💾 RAM eta SSD** | Silizioa, litioa, kobaltoa, eztainua | • **Fabrikazioa:** CO₂ emisio oso handiak NAND memoria txipetan; litioaren erauzketak urak kutsatzen ditu. | Ekipoen bizitza luzatzea RAM edo SSD gehiago jarriz, ordenagailu osoa berritu beharrean. |
| **🔌 Oinarrizko Plaka (PCB)** | Beira-zuntza, erretxina epoxikoa, beruna, kadmioa | • **Bizitza-amaiera:** zabortegian metal astunek lurpeko urak kutsatzen dituzte, eta erretzean dioxina toxikoak sortzen dira. | Baimendutako **RAEE (WEEE)** kudeatzaileen bidez birziklatzea urrea, kobrea eta beste metal batzuk berreskuratzeko. |
| **🔋 Bateriak (SAI / UPS)** | Litioa, kobaltoa, nikela, manganesoa, azido sulfurikoa | • **Fabrikazioa/Amaiera:** meatze-ustiapen intentsiboa, sute-arriskua zabortegietan eta isurketa kimiko oso toxikoak. | SAI sistemetako karga-zikloak optimizatzea eta garbigune espezifikoetara eramatea. |
| **🖥️ Pantailak eta Karkasak** | ABS/PVC plastikoa, aluminioa, kristala, indioa, merkurioa | • **Amaiera:** plastikoak mendeak behar dituzte desegiteko; monitore zaharrek merkurio neurotoxikoa dute; indioa mineral urria da. | *Energy Star* eta *EPEAT* ziurtagiridun ekipoak erostea eta itzaltze automatikoa konfiguratzea. |

### ♻️ 3.2. Ekipoen Berrerabilera eta Bizi-Zikloaren Kudeaketa Orbisen

> [!TIP]
> **Erosketa berritik birziklapenera:** Ordenagailu edo zerbitzari baten kutsadura-aztarnaren **% 70 fabrikazioan** sortzen denez, ekipoen bizitza erabilgarria luzatzea da ingurumen-inpaktua murrizteko neurririk eraginkorrena.

```mermaid
flowchart LR
    E1["🛒 Erosketa Berdea<br/>(Energy Star / EPEAT)"] --> E2["🔧 Zabalkuntza<br/>(RAM / SSD berritzea)"]
    E2 --> E3["🐧 Berrerabilera<br/>(Linux arina biltegietan)"]
    E3 --> E4["🎁 Dohaintza Soziala<br/>(Eskolak / Elkarteak)"]
    E4 --> E5["🏭 RAEE Ziurtatua<br/>(Osagaiak berreskuratu)"]

    style E1 fill:#0b1f5c,color:#fff
    style E2 fill:#3d0066,color:#fff
    style E3 fill:#0b1f5c,color:#fff
    style E4 fill:#3d0066,color:#fff
    style E5 fill:#ffc933,color:#000
```

* **🛒 Erosketa berdea (*Green Procurement*):** *Energy Star* eta *EPEAT* ziurtagiriak dituzten eta piezak erraz ordezkatzeko diseinatuta dauden (*modularrak*) ekipoak soilik erosten dira.
* **🔧 Osagaien zabalkuntza eta konponketa:** Ekipo bat motel doanean ez da oso-osorik botatzen; lehenik RAM memoria handitzen da edo disko mekanikoa (HDD) SSD batekin ordezkatzen da.
* **🐧 Barne-berrerabilera (Linux sistema arinak):** Bulegoetako lan-estazio zaharrak biltegiko terminal, inprimaketa-zerbitzari (CUPS) edo intraneterako kontsulta-postu bihurtzen dira, kontsumo txikiko **Linux** banaketak instalatuta.
* **🎁 Bigarren bizitza eta dohaintza:** Orbisen beharretarako balio ez duten baina funtzionatzen duten ordenagailuak garbitu, diskoak modu seguruan ezabatu eta inguruko ikastetxe edo elkarte sozialei ematen zaizkie.
* **🏭 Birziklapen ziurtatua (RAEE):** Konponezinak diren ekipoak eta hondatutako osagaiak baimendutako **RAEE** kudeatzaileei entregatzen zaizkie, metal preziatuak berreskuratzeko eta hondakin arriskutsuak behar bezala tratatzeko.

---


