// app.js: iruzkinak fetch bidez kudeatzen ditu (jQuery gabe).
const API = 'PHP/';

// Eskaera orokorra: obj ematen bada POST bidez bidaltzen da, bestela GET
async function eskatu(izena, obj) {
  const aukerak = (obj === undefined) ? {} : {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'param=' + encodeURIComponent(JSON.stringify(obj))
  };
  const erantzuna = await fetch(API + izena + '/index.php', aukerak);
  const json = await erantzuna.json();
  if (json.msg !== 'success') {
    throw new Error(json.error || 'Errore ezezaguna.');
  }
  return json;
}

const getAll   = () => eskatu('getAll').then(j => j.data);
const insert   = (testua) => eskatu('insert', {testua: testua});
const deleteId = (id) => eskatu('deleteId', {id: id});

function mezuaErakutsi(testua) {
  const mezua = document.getElementById('mezua');
  if (mezua) mezua.textContent = testua;
}

function elementua(etiketa, testua, klasea) {
  const e = document.createElement(etiketa);
  if (testua !== undefined) e.textContent = testua;   // textContent: HTML ez da exekutatzen
  if (klasea) e.className = klasea;
  return e;
}

// ---- iruzkinak.php: zerrenda + formularioa ----
async function iruzkinakIrudikatu() {
  const kutxa = document.getElementById('iruzkin-zerrenda');
  const iruzkinak = await getAll();
  kutxa.replaceChildren();
  for (const ir of iruzkinak) {
    const txartela = elementua('div', undefined, 'card iruzkina');
    const h3 = elementua('h3', ir.egilea + ' ');
    h3.appendChild(elementua('small', ir.data));
    const p = elementua('p', ir.testua);
    p.style.whiteSpace = 'pre-line';                  // lerro-jauziak mantentzen ditu
    txartela.append(h3, p);
    kutxa.appendChild(txartela);
  }
}

function formularioaHasi() {
  const form = document.getElementById('iruzkin-form');
  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const eremua = form.elements['testua'];
    try {
      await insert(eremua.value);
      eremua.value = '';
      mezuaErakutsi('');
      await iruzkinakIrudikatu();
    } catch (err) {
      mezuaErakutsi(err.message);
    }
  });
}

// ---- kudeaketa.php: taula + ezabatzeko botoiak ----
async function kudeaketaIrudikatu() {
  const gorputza = document.getElementById('kudeaketa-gorputza');
  const iruzkinak = await getAll();
  gorputza.replaceChildren();
  for (const ir of iruzkinak) {
    const errenkada = document.createElement('tr');
    const testua = elementua('td', ir.testua);
    testua.style.whiteSpace = 'pre-line';
    const botoia = elementua('button', 'Ezabatu', 'ezabatu');
    botoia.type = 'button';
    botoia.addEventListener('click', async () => {
      if (!confirm('Ziur zaude iruzkin hau ezabatu nahi duzula?')) return;
      try {
        await deleteId(ir.id);
        mezuaErakutsi('');
        await kudeaketaIrudikatu();
      } catch (err) {
        mezuaErakutsi(err.message);
      }
    });
    const ekintza = document.createElement('td');
    ekintza.appendChild(botoia);
    errenkada.append(elementua('td', ir.egilea), testua, elementua('td', ir.data), ekintza);
    gorputza.appendChild(errenkada);
  }
}

// ---- Orria kargatzean, dagoen edukiaren arabera ----
document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('iruzkin-zerrenda')) {
    formularioaHasi();
    iruzkinakIrudikatu().catch(err => mezuaErakutsi(err.message));
  }
  if (document.getElementById('kudeaketa-gorputza')) {
    kudeaketaIrudikatu().catch(err => mezuaErakutsi(err.message));
  }
});
