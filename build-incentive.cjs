const XLSX = require('xlsx');
const path = require('path');

const sadixPath = path.join(__dirname, 'insentif', 'sadix osram 2w.xls');
const absenPath = path.join(__dirname, 'insentif', 'absen untuk insentif Okt 2026.xlsx');
const outPath = path.join(__dirname, 'insentif', '26-08 NON FDR - hasil olahan.xlsx');

// ---------- helpers ----------
function toMinutes(t) {
  if (typeof t !== 'string') return null;
  const m = t.match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/);
  if (!m) return null;
  return parseInt(m[1], 10) * 60 + parseInt(m[2], 10) + (m[3] ? parseInt(m[3], 10) / 60 : 0);
}
function toFraction(t) {
  const mins = toMinutes(t);
  return mins === null ? null : mins / (24 * 60);
}
function serialToDate(n) {
  if (typeof n !== 'number') return n;
  const d = XLSX.SSF.parse_date_code(n);
  if (!d) return n;
  const pad = (x) => String(x).padStart(2, '0');
  return `${pad(d.d)}/${pad(d.m)}/${d.y}`;
}

// ---------- read sadix ----------
const wbIn = XLSX.readFile(sadixPath, { type: 'file', raw: true, cellDates: false });
const wsIn = wbIn.Sheets[wbIn.SheetNames[0]];
const rows = XLSX.utils.sheet_to_json(wsIn, { header: 1, raw: true, defval: null });
const HEADER = rows[4]; // 25 cols
const dataRows = rows.slice(5).filter((r) => r && r.length > 0 && r[0] !== null);

// salesmen order (first appearance) for pivot
const salesmenOrder = [];
const seen = new Set();
dataRows.forEach((r) => { const s = r[17]; if (s && !seen.has(s)) { seen.add(s); salesmenOrder.push(s); } });

// ---------- Sheet1 : title rows + header + data + helper G ----------
const sheet1Header = [];
HEADER.forEach((h, i) => { sheet1Header.push(h); if (i === 5) sheet1Header.push('Row Labels'); });
const sheet1Data = dataRows.map((r) => {
  const out = [];
  for (let i = 0; i < HEADER.length; i++) {
    out.push(r[i] !== undefined ? r[i] : null);
    if (i === 5) out.push(toFraction(r[5]));
  }
  return out;
});

// ---------- Sheet3 : pivot Salesman -> Date -> Max of G ----------
const sheet3 = [];
sheet3.push(['Calls Status', '(Multiple Items)']);
sheet3.push([]);
sheet3.push(['Row Labels', 'Max of Jam Check Out']);
let grandMax = 0;
salesmenOrder.forEach((sm) => {
  // group by date
  const byDate = {};
  dataRows.forEach((r) => {
    if (r[17] !== sm) return;
    const d = r[1];
    const g = toFraction(r[5]);
    if (g === null) return;
    if (byDate[d] === undefined || g > byDate[d]) byDate[d] = g;
  });
  const dates = Object.keys(byDate).map(Number).sort((a, b) => a - b);
  let smMax = 0;
  dates.forEach((d) => { if (byDate[d] > smMax) smMax = byDate[d]; });
  if (smMax > grandMax) grandMax = smMax;
  sheet3.push([sm, smMax]);
  dates.forEach((d) => sheet3.push([d, byDate[d]]));
});
sheet3.push(['Grand Total', grandMax]);

// ---------- CHECK OUT DIBAWAH 1600 : NAMA, TANGGAL, JAM(max), KET IT, KET SALES ----------
const checkOut = [];
checkOut.push(['CHECK OUT DIBAWAH 16:00']);
checkOut.push(['NON FDR']);
checkOut.push(['PERIODE AGUSTUS']);
checkOut.push([]);
checkOut.push(['NAMA', 'TANGGAL', 'JAM', 'KET IT', ' KET SALES']);
salesmenOrder.forEach((sm) => {
  const byDate = {};
  dataRows.forEach((r) => {
    if (r[17] !== sm) return;
    const d = r[1];
    const g = toFraction(r[5]);
    if (g === null) return;
    if (byDate[d] === undefined || g > byDate[d]) byDate[d] = g;
  });
  Object.keys(byDate).map(Number).sort((a, b) => a - b).forEach((d) => {
    checkOut.push([sm, d, byDate[d], null, null]);
  });
});

// ---------- NOT VISIT : Date, Calls Status, Customer Id, Name, Salesman, KET IT, KET SALES ----------
const notVisitRows = dataRows.filter((r) => r[7] === 'Not visited');
const notVisit = [];
notVisit.push(['NOT VISIT']);
notVisit.push(['NON FDR']);
notVisit.push(['PERIODE AGUSTUS']);
notVisit.push([]);
notVisit.push(['Date', 'Calls Status', 'Customer Id', 'Name', 'Salesman', 'KET IT', 'KET SALES']);
notVisitRows.forEach((r) => {
  notVisit.push([serialToDate(r[1]), r[7], r[8], r[9], r[17], null, null]);
});

// ---------- Durasi dibawah 8 Menit : Date, Duration, Calls Status, Customer Id, Name, Salesman, Ket IT ----------
const durRows = dataRows.filter((r) => { const d = toMinutes(r[6]); return d !== null && d < 8; });
const durasi = [];
durasi.push(['DURASI DIBAWAH 8 MENIT']);
durasi.push(['NON FDR']);
durasi.push(['PERIODE AGUSTUS']);
durasi.push([]);
durasi.push(['Date', 'Duration', 'Calls Status', 'Customer Id', 'Name', 'Salesman', 'Ket IT']);
durRows.forEach((r) => {
  durasi.push([serialToDate(r[1]), r[6], r[7], r[8], r[9], r[17], null]);
});

// ---------- IZIN from absen Okt 2026 : No, Nama, Absen(Cuti), Sakit, Keterangan ----------
const wbAbsen = XLSX.readFile(absenPath, { type: 'file', raw: true, cellDates: false });
const wsOkt = wbAbsen.Sheets['Okt 2026'];
const rng = XLSX.utils.decode_range(wsOkt['!ref'] || 'A1:F30');
rng.s.c = 0; rng.s.r = 0;
const absenRows = XLSX.utils.sheet_to_json(wsOkt, { header: 1, raw: true, defval: null, range: XLSX.utils.encode_range(rng) });
const izin = [];
izin.push(['Absen team sales']);
izin.push(['periode 1 s/d 31 Oktober 2026']);
izin.push([]);
izin.push(['No', 'Nama', 'Absen', null, 'Keterangan']);
izin.push([null, null, 'Cuti', 'Sakit']);
for (let i = 0; i < absenRows.length; i++) {
  const r = absenRows[i];
  if (!r || r.length === 0) continue;
  const no = r[1], nama = r[2];
  const absen = r[3] || r[4];
  const ket = r[5];
  if (nama && nama !== 'Nama') izin.push([no, nama, absen, null, ket]);
}

// ---------- Sheet2 : Sales Note template ----------
const sheet2 = [];
sheet2.push(['Sales Note']);
sheet2.push(['Date:', '2026-08-01 s/d 2026-08-31 ']);
sheet2.push(['Filter:']);
sheet2.push(['No', 'Date Note', 'Salesman Name', 'Type', 'Jam', 'Description']);

// ---------- build workbook ----------
const wbOut = XLSX.utils.book_new();
function addSheet(name, aoa) {
  const ws = XLSX.utils.aoa_to_sheet(aoa);
  XLSX.utils.book_append_sheet(wbOut, ws, name);
}
// order matches 26-08: Sheet3, CHECK OUT, NOT VISIT, Durasi, IZIN, Sheet2, Sheet1
addSheet('Sheet3', sheet3);
addSheet('CHECK OUT DIBAWAH 1600', checkOut);
addSheet('NOT VISIT', notVisit);
addSheet('Durasi dibawah 8 Menit', durasi);
addSheet('IZIN', izin);
addSheet('Sheet2', sheet2);
// Sheet1 with title rows
const sheet1Full = [['Order Calls'], ['NON FDR 2W'], ['From Date:', '01/08/2026'], ['To Date:', '31/08/2026'], sheet1Header, ...sheet1Data];
addSheet('Sheet1', sheet1Full);

XLSX.writeFile(wbOut, outPath, { compression: true });
console.log('WROTE:', outPath);
console.log('Sheet1 data rows:', sheet1Data.length);
console.log('Sheet3 rows:', sheet3.length, 'GrandMax:', grandMax);
console.log('CHECK OUT rows:', checkOut.length - 5);
console.log('NOT VISIT rows:', notVisitRows.length);
console.log('Durasi rows:', durRows.length);
console.log('IZIN rows:', izin.length - 5);
console.log('Salesmen:', salesmenOrder.length);