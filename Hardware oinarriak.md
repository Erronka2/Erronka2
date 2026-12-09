---
layout: page
title: "Hardware oinarriak"
---

## Aurkibidea

* [Muntaia fisikoa: Arduino Mega, protoboard-a eta sentsoreak](#muntaia-fisikoa-arduino-mega-protoboard-a-eta-sentsoreak)
* [Sentsoreen irakurketak Arduino IDEko Serial Monitor-ean (`9600 baud`)](#sentsoreen-irakurketak-arduino-ideko-serial-monitor-ean-9600-baud)
* [`Arduino_sketch.ino` hasiera: pinak, atalaseak eta irakurketa-funtzioak](#arduino_sketchino-hasiera-pinak-atalaseak-eta-irakurketa-funtzioak)

### Muntaia fisikoa: Arduino Mega, protoboard-a eta sentsoreak

Arduino Mega plaka, protoboard-a, kableatuak eta sentsoreak (mugimendu-sentsorea, soinu-sentsorea eta ur-sentsorea) fisikoki nola muntatuta dauden erakusten duen argazkia da.

![Arduino Mega, protoboard-a eta sentsoreen muntaia fisikoa](./img/Montajea.png)

### Sentsoreen irakurketak Arduino IDEko Serial Monitor-ean (`9600 baud`)

Arduino IDEko Serial Monitor leihoan (*9600 baud*) sentsoreen irakurketak ageri dira: **Movimiento detectado** / **Sin movimiento**, **Sonido detectado, amplitud: ...** eta **Agua detectada, nivel: ...**.

![Arduino IDEko Serial Monitor sentsoreen irakurketak](./img/AD2.png)

### `Arduino_sketch.ino` hasiera: pinak, atalaseak eta irakurketa-funtzioak

Arduino IDEko **Arduino_sketch.ino** kodearen hasiera ikusten da: pinen definizioak (**PIRPIN 7**, **SONIDOPIN A0**, **AGUAPIN A1**, **AGUA_ALIMENTACION 8**), atalaseak (**UMBRAL_SONIDO 30**, **UMBRAL_AGUA 100**) eta **leerAmplitud()** zein **leerAgua()** funtzioak.

![Arduino_sketch.ino kodearen pinak, atalaseak eta funtzioak](./img/AD3.png)

