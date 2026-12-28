/**
 * Violenactie Scouting Paulusgroep Maassluis
 * Plak dit hele bestand in Extensies > Apps Script van een lege Google Sheet.
 * Kies daarna bovenin de functie "instellen" en klik op Uitvoeren.
 */

var TAB = {
  overzicht: 'Overzicht',
  alle: 'Alle bestellingen',
  afhalen: 'Afhalen',
  bezorgen: 'Bezorgen',
  kassa: 'Losse verkoop',
  verkopers: 'Verkopers',
  instellingen: 'Instellingen'
};

/* Kolommen van "Alle bestellingen" (1 = A) */
var K = {
  nr: 1, datum: 2, bron: 3, naam: 4, email: 5, wijze: 6, straat: 7, huisnr: 8,
  tray: 9, paars: 10, gemengd: 11, totaal: 12, betalen: 13,
  vooraf: 14, contant: 15, pin: 16, opgehaald: 17, bezorgd: 18, deur: 19, nietthuis: 20,
  lid: 21, speltak: 22, opmerking: 23, open: 24
};
var KOPPEN = ['Nr', 'Besteld op', 'Hoe besteld', 'Naam', 'E-mail', 'Afhalen of bezorgen', 'Straat', 'Huisnr',
  'Tray', 'Hangzak paars', 'Hangzak gemengd', 'Totaal', 'Betaalwijze',
  'Vooraf betaald', 'Contant betaald', 'Pin betaald', 'Opgehaald', 'Bezorgd', 'Voor de deur gezet', 'Niet thuis (briefje)',
  'Verkocht door', 'Speltak', 'Opmerking', 'Nog te betalen'];
var VINKJES = [K.vooraf, K.contant, K.pin, K.opgehaald, K.bezorgd, K.deur, K.nietthuis];

/* Lijsten om te printen: [kop, kolom in Alle bestellingen] */
var LIJST = {
  Afhalen: [['Naam', K.naam], ['Nr', K.nr], ['Tray', K.tray], ['Paars', K.paars], ['Gemengd', K.gemengd],
    ['Totaal', K.totaal], ['Betaalwijze', K.betalen], ['Vooraf betaald', K.vooraf], ['Contant', K.contant],
    ['Pin', K.pin], ['Opgehaald', K.opgehaald], ['Opmerking', K.opmerking]],
  Bezorgen: [['Straat', K.straat], ['Huisnr', K.huisnr], ['Naam', K.naam], ['Nr', K.nr], ['Tray', K.tray],
    ['Paars', K.paars], ['Gemengd', K.gemengd], ['Totaal', K.totaal], ['Betaalwijze', K.betalen],
    ['Vooraf betaald', K.vooraf], ['Contant', K.contant], ['Bezorgd', K.bezorgd], ['Voor de deur', K.deur],
    ['Niet thuis (briefje)', K.nietthuis], ['Opmerking', K.opmerking]]
};

var PAARS = '#4f2a86', LICHT = '#efe8f8', GROEN = '#1f4d3a';

/* ---------------- Menu ---------------- */
function onOpen() {
  SpreadsheetApp.getUi().createMenu('Violen')
    .addItem('Kassa openen (losse verkoop)', 'kassaOpenen')
    .addItem('Lijsten afhalen en bezorgen bijwerken', 'lijstenBijwerken')
    .addSeparator()
    .addItem('Alles opnieuw instellen (eerste keer)', 'instellen')
    .addToUi();
}

/* ---------------- Eerste keer: alles aanmaken ---------------- */
function instellen() {
  var ss = SpreadsheetApp.getActive();
  ss.setSpreadsheetLocale('nl_NL');
  ss.setSpreadsheetTimeZone('Europe/Amsterdam');
  var namen = [TAB.overzicht, TAB.alle, TAB.afhalen, TAB.bezorgen, TAB.kassa, TAB.verkopers, TAB.instellingen];
  namen.forEach(function (n, i) {
    var sh = ss.getSheetByName(n) || ss.insertSheet(n);
    ss.setActiveSheet(sh); ss.moveActiveSheet(i + 1);
  });
  ss.getSheets().forEach(function (sh) {
    if (namen.indexOf(sh.getName()) < 0 && sh.getLastRow() === 0) { ss.deleteSheet(sh); }
  });
  maakInstellingen(ss);
  maakAlle(ss);
  maakKassa(ss);
  maakVerkopers(ss);
  lijstenBijwerken();
  maakOverzicht(ss);
  ss.setActiveSheet(ss.getSheetByName(TAB.overzicht));
  SpreadsheetApp.getUi().alert('Klaar! Ga verder met stap 4 van het stappenplan (de koppeling met de website).');
}

function kop(sh, rij, waarden, kleur) {
  var r = sh.getRange(rij, 1, 1, waarden.length);
  r.setValues([waarden]).setFontWeight('bold').setFontColor('#ffffff').setBackground(kleur || PAARS)
    .setVerticalAlignment('middle').setWrap(true);
  sh.setRowHeight(rij, 36);
  return r;
}

function maakInstellingen(ss) {
  var sh = ss.getSheetByName(TAB.instellingen);
  if (sh.getRange('B2').getValue() === '') {
    sh.clear();
    sh.getRange('A1:C1').setValues([['Instelling', 'Waarde', 'Uitleg']]);
    sh.getRange('A2:C5').setValues([
      ['Prijs tray (18 potjes)', 9, 'Prijs van 2024. Pas aan zodra de nieuwe prijs bekend is.'],
      ['Prijs hangzak', 10, 'Prijs van 2024. Pas aan zodra de nieuwe prijs bekend is.'],
      ['Geheime code', Utilities.getUuid().slice(0, 8), 'Plak deze code op de website: Customizer > Violenactie > Google Sheet: geheime code.'],
      ['Jaar', new Date().getFullYear() + (new Date().getMonth() > 6 ? 1 : 0), '']
    ]);
  }
  kop(sh, 1, ['Instelling', 'Waarde', 'Uitleg']);
  sh.getRange('B2:B3').setNumberFormat('€ #,##0.00');
  sh.setColumnWidth(1, 200); sh.setColumnWidth(2, 120); sh.setColumnWidth(3, 520);
  sh.setFrozenRows(1);
}

function maakAlle(ss) {
  var sh = ss.getSheetByName(TAB.alle);
  kop(sh, 1, KOPPEN);
  sh.setFrozenRows(1); sh.setFrozenColumns(4);
  /* Totaal en Nog te betalen rekenen zichzelf uit */
  sh.getRange(1, K.totaal).setFormula('={"Totaal";ARRAYFORMULA(IF(D2:D="",,I2:I*Instellingen!$B$2+(J2:J+K2:K)*Instellingen!$B$3))}');
  sh.getRange(1, K.open).setFormula('={"Nog te betalen";ARRAYFORMULA(IF(D2:D="",,IF((N2:N=TRUE)+(O2:O=TRUE)+(P2:P=TRUE)>0,0,L2:L)))}');
  sh.getRange(1, K.totaal, 1, 1).setFontWeight('bold').setFontColor('#ffffff').setBackground(PAARS);
  sh.getRange(1, K.open, 1, 1).setFontWeight('bold').setFontColor('#ffffff').setBackground(PAARS);
  sh.getRange('L2:L').setNumberFormat('€ #,##0.00');
  sh.getRange('X2:X').setNumberFormat('€ #,##0.00');
  var keuze = function (lijst) { return SpreadsheetApp.newDataValidation().requireValueInList(lijst, true).setAllowInvalid(true).build(); };
  sh.getRange('C2:C').setDataValidation(keuze(['Website', 'Papier', 'Aan de deur']));
  sh.getRange('F2:F').setDataValidation(keuze(['Afhalen', 'Bezorgen']));
  sh.getRange('M2:M').setDataValidation(keuze(['Vooraf overmaken', 'Bij afhalen (contant of pin)', 'Contant bij bezorgen', 'iDEAL']));
  sh.getRange('V2:V').setDataValidation(keuze(['Bevers', 'Welpenjongens', 'Welpenmeiden', 'Scouts', 'Explorers', 'Stam of leiding']));
  var breed = { 1: 60, 2: 120, 3: 100, 4: 170, 5: 200, 6: 110, 7: 160, 8: 60, 9: 50, 10: 70, 11: 80, 12: 80, 13: 170, 21: 140, 22: 120, 23: 220, 24: 90 };
  for (var c = 1; c <= KOPPEN.length; c++) { sh.setColumnWidth(c, breed[c] || 90); }
  sh.getRange(2, K.vooraf, sh.getMaxRows() - 1, 7).setHorizontalAlignment('center');
  /* bestaande rijen: vakjes */
  var laatste = laatsteRij(sh);
  if (laatste > 1) { vinkjesOpRij(sh, 2, laatste - 1); }
  sh.getRange(1, 1, 1, KOPPEN.length).setNote(null);
  sh.getRange(1, K.naam).setNote('Bestellingen van papier of aan de deur kun je hier zelf onderaan invullen. Het nummer komt er vanzelf bij.');
}

function maakKassa(ss) {
  var sh = ss.getSheetByName(TAB.kassa);
  kop(sh, 1, ['Tijd', 'Dag', 'Tray', 'Hangzak paars', 'Hangzak gemengd', 'Bedrag', 'Betaald met'], GROEN);
  sh.setFrozenRows(1);
  sh.getRange('A2:A').setNumberFormat('dd-mm-yyyy hh:mm');
  sh.getRange('F2:F').setNumberFormat('€ #,##0.00');
  sh.getRange('G2:G').setDataValidation(SpreadsheetApp.newDataValidation().requireValueInList(['Contant', 'Pin'], true).build());
  [140, 110, 60, 110, 120, 90, 100].forEach(function (w, i) { sh.setColumnWidth(i + 1, w); });
  sh.getRange('I1').setValue('Tip: gebruik het menu Violen > Kassa openen. Dan hoef je hier niets te typen.').setFontStyle('italic');
}

function maakVerkopers(ss) {
  var sh = ss.getSheetByName(TAB.verkopers);
  sh.clear();
  sh.getRange('A1').setFormula('=IFERROR(QUERY(\'' + TAB.alle + '\'!A2:X,"select U, count(A), sum(I)+sum(J)+sum(K), sum(L) where U <> \'\' group by U order by sum(I)+sum(J)+sum(K) desc label U \'Lid\', count(A) \'Bestellingen\', sum(I)+sum(J)+sum(K) \'Stuks\', sum(L) \'Bedrag\'",0),"Nog geen bestellingen met een lid")');
  sh.getRange('A1:D1').setFontWeight('bold').setFontColor('#ffffff').setBackground(PAARS);
  sh.setRowHeight(1, 36);
  sh.getRange('D2:D').setNumberFormat('€ #,##0.00');
  sh.setColumnWidth(1, 200); sh.setColumnWidth(2, 110); sh.setColumnWidth(3, 80); sh.setColumnWidth(4, 100);
  sh.setFrozenRows(1);
  sh.getRange('F1').setValue('Namen tellen zoals ze zijn ingevuld. Staat iemand er twee keer in door een tikfout? Pas de naam dan aan op het tabblad "' + TAB.alle + '".').setFontStyle('italic');
}

function maakOverzicht(ss) {
  var sh = ss.getSheetByName(TAB.overzicht);
  sh.getCharts().forEach(function (c) { sh.removeChart(c); });
  sh.clear();
  var A = "'" + TAB.alle + "'!", L = "'" + TAB.kassa + "'!";
  sh.getRange('A1').setValue('Violenactie ' + ss.getSheetByName(TAB.instellingen).getRange('B5').getValue()).setFontSize(20).setFontWeight('bold').setFontColor(PAARS);
  sh.getRange('A2').setFormula('="Gerekend met "&TO_TEXT(Instellingen!B2)&" per tray en "&TO_TEXT(Instellingen!B3)&" per hangzak. Prijzen aanpassen? Tabblad Instellingen."').setFontStyle('italic');

  var a = function (k) { return A + k + '2:' + k + '2000'; };
  var blok = [
    ['GELD', ''],
    ['Verwacht uit bestellingen', '=SUM(' + a('L') + ')'],
    ['Losse verkoop op het terrein', '=SUM(' + L + 'F2:F)'],
    ['Totaal verwacht (minimaal)', '=B5+B6'],
    ['Al betaald', '=B9+B10+B11+B6'],
    ['  waarvan vooraf overgemaakt', '=SUMPRODUCT(' + a('L') + '*(' + a('N') + '=TRUE))'],
    ['  waarvan contant (bestellingen)', '=SUMPRODUCT(' + a('L') + '*(' + a('O') + '=TRUE)*(' + a('N') + '<>TRUE))'],
    ['  waarvan pin (bestellingen)', '=SUMPRODUCT(' + a('L') + '*(' + a('P') + '=TRUE)*(' + a('N') + '<>TRUE)*(' + a('O') + '<>TRUE))'],
    ['Nog niet betaald', '=SUM(' + a('X') + ')'],
    ['', ''],
    ['BESTELLINGEN', ''],
    ['Aantal bestellingen', '=COUNTA(' + a('D') + ')'],
    ['Afhalen', '=COUNTIF(' + a('F') + ',"Afhalen")'],
    ['Bezorgen', '=COUNTIF(' + a('F') + ',"Bezorgen")'],
    ['Nog op te halen', '=SUMPRODUCT((' + a('F') + '="Afhalen")*(' + a('Q') + '<>TRUE))'],
    ['Nog te bezorgen', '=SUMPRODUCT((' + a('F') + '="Bezorgen")*(' + a('R') + '<>TRUE)*(' + a('S') + '<>TRUE))'],
    ['Niet thuis (briefje gedaan)', '=SUMPRODUCT((' + a('T') + '=TRUE)*(' + a('R') + '<>TRUE)*(' + a('S') + '<>TRUE))'],
    ['Via de website', '=COUNTIF(' + a('C') + ',"Website")'],
    ['Op papier', '=COUNTIF(' + a('C') + ',"Papier")'],
    ['Aan de deur', '=COUNTIF(' + a('C') + ',"Aan de deur")'],
    ['', ''],
    ['LOSSE VERKOOP', ''],
    ['Contant', '=SUMIF(' + L + 'G2:G,"Contant",' + L + 'F2:F)'],
    ['Pin', '=SUMIF(' + L + 'G2:G,"Pin",' + L + 'F2:F)'],
    ['Aantal klanten', '=COUNT(' + L + 'F2:F)']
  ];
  sh.getRange(4, 1, blok.length, 2).setValues(blok);
  sh.getRange('B5:B12').setNumberFormat('€ #,##0.00');
  sh.getRange('B26:B27').setNumberFormat('€ #,##0.00');
  [4, 14, 25].forEach(function (r) { sh.getRange(r, 1, 1, 2).setFontWeight('bold').setFontColor('#ffffff').setBackground(PAARS); });
  [7, 12].forEach(function (r) { sh.getRange(r, 1, 1, 2).setFontWeight('bold'); });
  sh.getRange('B12').setFontColor('#c0392b');
  sh.setColumnWidth(1, 250); sh.setColumnWidth(2, 120); sh.setColumnWidth(3, 30);

  /* Tabellen voor de grafieken (kolom J en verder) */
  var t = [
    ['Betaald', 'Bedrag'], ['Al betaald', '=B8'], ['Nog niet betaald', '=B12'],
    ['', ''],
    ['Hoe', 'Bestellingen'], ['Afhalen', '=B16'], ['Bezorgen', '=B17'],
    ['', ''],
    ['Product', 'Besteld', 'Los verkocht'],
    ['Tray', '=SUM(' + A + 'I2:I)', '=SUM(' + L + 'C2:C)'],
    ['Hangzak paars', '=SUM(' + A + 'J2:J)', '=SUM(' + L + 'D2:D)'],
    ['Hangzak gemengd', '=SUM(' + A + 'K2:K)', '=SUM(' + L + 'E2:E)'],
    ['', ''],
    ['Hoe besteld', 'Bestellingen'], ['Website', '=B21'], ['Papier', '=B22'], ['Aan de deur', '=B23']
  ];
  t.forEach(function (rij, i) { sh.getRange(4 + i, 10, 1, rij.length).setValues([rij]); });
  sh.getRange('J4:L20').setFontColor('#888888');
  sh.getRange('K5:K6').setNumberFormat('€ #,##0.00');

  var maak = function (type, bereik, titel, rij, kol, kleuren, extra) {
    var b = sh.newChart().setChartType(type).addRange(sh.getRange(bereik)).setPosition(rij, kol, 0, 0)
      .setOption('title', titel).setOption('width', 390).setOption('height', 260).setOption('legend', { position: 'right' })
      .setNumHeaders(1);
    if (kleuren) { b = b.setOption('colors', kleuren); }
    if (extra) { Object.keys(extra).forEach(function (k) { b = b.setOption(k, extra[k]); }); }
    sh.insertChart(b.build());
  };
  maak(Charts.ChartType.PIE, 'J4:K6', 'Betaald en nog niet betaald (€)', 4, 4, ['#2e7d32', '#c0392b'], { pieHole: 0.4 });
  maak(Charts.ChartType.PIE, 'J8:K10', 'Afhalen of bezorgen', 4, 8, [PAARS, '#f2b623'], { pieHole: 0.4 });
  maak(Charts.ChartType.COLUMN, 'J12:L15', 'Verkocht per product (stuks)', 18, 4, [PAARS, '#f2b623'], { isStacked: true });
  maak(Charts.ChartType.PIE, 'J17:K20', 'Hoe is er besteld?', 18, 8, [PAARS, GROEN, '#f2b623'], { pieHole: 0.4 });
  var v = ss.getSheetByName(TAB.verkopers);
  var b = sh.newChart().setChartType(Charts.ChartType.BAR).addRange(v.getRange('A1:A11')).addRange(v.getRange('C1:C11'))
    .setPosition(32, 4, 0, 0).setOption('title', 'Beste verkopers (stuks)').setOption('width', 860).setOption('height', 320)
    .setOption('legend', { position: 'none' }).setOption('colors', [PAARS]).setNumHeaders(1).build();
  sh.insertChart(b);
}

/* ---------------- Hulpjes ---------------- */
function laatsteRij(sh) {
  var n = sh.getMaxRows() - 1; if (n < 1) { return 1; }
  var v = sh.getRange(2, K.naam, n, 1).getValues();
  for (var i = v.length - 1; i >= 0; i--) { if (String(v[i][0]).trim() !== '') { return i + 2; } }
  return 1;
}
function vinkjesOpRij(sh, rij, aantal) {
  VINKJES.forEach(function (k) {
    var r = sh.getRange(rij, k, aantal, 1);
    if (!r.getDataValidation()) { r.insertCheckboxes(); }
  });
}
function kolomLetter(n) { var s = ''; while (n > 0) { var m = (n - 1) % 26; s = String.fromCharCode(65 + m) + s; n = Math.floor((n - 1) / 26); } return s; }

/* ---------------- Website stuurt een bestelling ---------------- */
function doPost(e) {
  var lock = LockService.getScriptLock(); lock.waitLock(20000);
  try {
    var d = JSON.parse(e.postData.contents);
    var ss = SpreadsheetApp.getActive();
    var code = String(ss.getSheetByName(TAB.instellingen).getRange('B4').getValue());
    if (!d || String(d.code) !== code) { return ContentService.createTextOutput('verkeerde code'); }
    var sh = ss.getSheetByName(TAB.alle);
    var laatste = laatsteRij(sh);
    var rij = laatste + 1;
    if (laatste > 1) {
      var nrs = sh.getRange(2, K.nr, laatste - 1, 1).getValues();
      for (var i = 0; i < nrs.length; i++) { if (String(nrs[i][0]) === String(d.nr)) { rij = i + 2; break; } }
    }
    var nieuw = rij > laatste;
    var datum = d.datum ? new Date(d.datum.replace(' ', 'T')) : new Date();
    sh.getRange(rij, 1, 1, 11).setValues([[d.nr, datum, d.bron || 'Website', d.naam, d.email, d.wijze, d.straat, d.huisnr, d.tray || 0, d.paars || 0, d.gemengd || 0]]);
    sh.getRange(rij, K.betalen).setValue(d.betalen);
    sh.getRange(rij, K.lid, 1, 3).setValues([[d.lid, d.speltak, d.opmerking]]);
    sh.getRange(rij, K.datum).setNumberFormat('dd-mm-yyyy hh:mm');
    if (nieuw) { vinkjesOpRij(sh, rij, 1); }
    lijstenBijwerken();
    return ContentService.createTextOutput('ok');
  } finally { lock.releaseLock(); }
}
function doGet() { return ContentService.createTextOutput('De koppeling werkt.'); }

/* ---------------- Afhalen en bezorgen ---------------- */
function lijstenBijwerken() {
  var ss = SpreadsheetApp.getActive();
  var sh = ss.getSheetByName(TAB.alle);
  var laatste = laatsteRij(sh);
  var data = laatste > 1 ? sh.getRange(2, 1, laatste - 1, KOPPEN.length).getValues() : [];
  ['Afhalen', 'Bezorgen'].forEach(function (soort) {
    var lijst = ss.getSheetByName(soort);
    var kol = LIJST[soort];
    var rijen = data.filter(function (r) { return r[K.naam - 1] !== '' && r[K.wijze - 1] === soort; });
    if (soort === 'Afhalen') {
      var achter = function (n) { var w = String(n).trim().split(/\s+/); return w[w.length - 1].toLowerCase(); };
      rijen.sort(function (a, b) { return achter(a[K.naam - 1]).localeCompare(achter(b[K.naam - 1])); });
    } else {
      rijen.sort(function (a, b) {
        var s = String(a[K.straat - 1]).toLowerCase().localeCompare(String(b[K.straat - 1]).toLowerCase());
        return s || (parseInt(a[K.huisnr - 1], 10) || 0) - (parseInt(b[K.huisnr - 1], 10) || 0);
      });
    }
    lijst.clear(); lijst.clearConditionalFormatRules();
    var max = lijst.getMaxRows(); if (max > 1) { lijst.getRange(2, 1, max - 1, lijst.getMaxColumns()).clearDataValidations(); }
    lijst.getRange(1, 1).setValue(soort + ' · ' + rijen.length + ' bestellingen · bijgewerkt ' + Utilities.formatDate(new Date(), 'Europe/Amsterdam', 'dd-MM HH:mm'))
      .setFontWeight('bold').setFontSize(13).setFontColor(PAARS);
    kop(lijst, 2, kol.map(function (k) { return k[0]; }));
    lijst.setFrozenRows(2);
    if (rijen.length) {
      var uit = rijen.map(function (r) { return kol.map(function (k) { var w = r[k[1] - 1]; return w === '' && VINKJES.indexOf(k[1]) >= 0 ? false : w; }); });
      lijst.getRange(3, 1, uit.length, kol.length).setValues(uit);
      kol.forEach(function (k, i) {
        var r = lijst.getRange(3, i + 1, uit.length, 1);
        if (VINKJES.indexOf(k[1]) >= 0) { r.insertCheckboxes().setHorizontalAlignment('center'); }
        if (k[1] === K.totaal) { r.setNumberFormat('€ #,##0.00'); }
        if ([K.tray, K.paars, K.gemengd, K.nr].indexOf(k[1]) >= 0) { r.setHorizontalAlignment('center'); }
      });
      var alles = lijst.getRange(3, 1, uit.length, kol.length);
      alles.setBorder(true, true, true, true, true, true, '#cccccc', SpreadsheetApp.BorderStyle.SOLID).setVerticalAlignment('middle');
      lijst.setRowHeights(3, uit.length, 30);
      /* Klaar = groen */
      var klaarKol = kol.map(function (k) { return k[1]; }).indexOf(soort === 'Afhalen' ? K.opgehaald : K.bezorgd) + 1;
      var deurKol = kol.map(function (k) { return k[1]; }).indexOf(K.deur) + 1;
      var f = deurKol > 0 ? '=OR($' + kolomLetter(klaarKol) + '3=TRUE,$' + kolomLetter(deurKol) + '3=TRUE)' : '=$' + kolomLetter(klaarKol) + '3=TRUE';
      lijst.setConditionalFormatRules([SpreadsheetApp.newConditionalFormatRule().whenFormulaSatisfied(f)
        .setBackground('#dff0d8').setRanges([alles]).build()]);
    }
    var breed = { 'Naam': 170, 'Straat': 170, 'Huisnr': 60, 'Nr': 55, 'Tray': 50, 'Paars': 55, 'Gemengd': 70, 'Totaal': 80, 'Betaalwijze': 170, 'Opmerking': 220 };
    kol.forEach(function (k, i) { lijst.setColumnWidth(i + 1, breed[k[0]] || 85); });
  });
}

/* Vinkje in Afhalen of Bezorgen: ook in Alle bestellingen zetten.
   Iets veranderd in Alle bestellingen: nummer en vakjes erbij, lijsten bijwerken. */
function onEdit(e) {
  var sh = e.range.getSheet(), naam = sh.getName(), ss = e.source;
  if (naam === 'Afhalen' || naam === 'Bezorgen') {
    if (e.range.getRow() < 3) { return; }
    var kol = LIJST[naam], alle = ss.getSheetByName(TAB.alle), laatste = laatsteRij(alle);
    if (laatste < 2) { return; }
    var nrKol = kol.map(function (k) { return k[1]; }).indexOf(K.nr) + 1;
    var nrs = alle.getRange(2, K.nr, laatste - 1, 1).getValues().map(function (r) { return String(r[0]); });
    for (var r = e.range.getRow(); r <= e.range.getLastRow(); r++) {
      var nr = String(sh.getRange(r, nrKol).getValue());
      var plek = nrs.indexOf(nr); if (plek < 0) { continue; }
      for (var c = e.range.getColumn(); c <= e.range.getLastColumn(); c++) {
        var doel = kol[c - 1] ? kol[c - 1][1] : 0;
        if (VINKJES.indexOf(doel) >= 0) { alle.getRange(plek + 2, doel).setValue(sh.getRange(r, c).getValue() === true); }
      }
    }
    return;
  }
  if (naam === TAB.alle && e.range.getRow() > 1) {
    var laatste2 = laatsteRij(sh);
    for (var rij = e.range.getRow(); rij <= Math.min(e.range.getLastRow(), laatste2); rij++) {
      if (String(sh.getRange(rij, K.naam).getValue()).trim() === '') { continue; }
      if (sh.getRange(rij, K.nr).getValue() === '') {
        var alleNrs = sh.getRange(2, K.nr, laatste2 - 1, 1).getValues();
        var hoogste = 0;
        alleNrs.forEach(function (x) { var m = String(x[0]).match(/^P(\d+)$/); if (m) { hoogste = Math.max(hoogste, +m[1]); } });
        sh.getRange(rij, K.nr).setValue('P' + (hoogste + 1));
        if (sh.getRange(rij, K.bron).getValue() === '') { sh.getRange(rij, K.bron).setValue('Papier'); }
        if (sh.getRange(rij, K.datum).getValue() === '') { sh.getRange(rij, K.datum).setValue(new Date()).setNumberFormat('dd-mm-yyyy hh:mm'); }
        [K.tray, K.paars, K.gemengd].forEach(function (k) { if (sh.getRange(rij, k).getValue() === '') { sh.getRange(rij, k).setValue(0); } });
      }
      vinkjesOpRij(sh, rij, 1);
    }
    lijstenBijwerken();
  }
}

/* ---------------- Kassa ---------------- */
function kassaOpenen() {
  var html = HtmlService.createHtmlOutput(KASSA_HTML()).setTitle('Kassa violen');
  SpreadsheetApp.getUi().showSidebar(html);
}
function kassaPrijzen() {
  var i = SpreadsheetApp.getActive().getSheetByName(TAB.instellingen);
  return { tray: Number(i.getRange('B2').getValue()) || 0, hangzak: Number(i.getRange('B3').getValue()) || 0, vandaag: kassaVandaag() };
}
function kassaAfrekenen(tray, paars, gemengd, hoe) {
  var p = kassaPrijzen();
  tray = Math.max(0, tray | 0); paars = Math.max(0, paars | 0); gemengd = Math.max(0, gemengd | 0);
  if (tray + paars + gemengd === 0) { throw new Error('Kies eerst wat er is gekocht.'); }
  var sh = SpreadsheetApp.getActive().getSheetByName(TAB.kassa), nu = new Date();
  var dagen = ['', 'maandag', 'dinsdag', 'woensdag', 'donderdag', 'vrijdag', 'zaterdag', 'zondag'];
  sh.appendRow([nu, dagen[+Utilities.formatDate(nu, 'Europe/Amsterdam', 'u')], tray, paars, gemengd, tray * p.tray + (paars + gemengd) * p.hangzak, hoe === 'Pin' ? 'Pin' : 'Contant']);
  var r = sh.getLastRow();
  sh.getRange(r, 1).setNumberFormat('dd-mm-yyyy hh:mm'); sh.getRange(r, 6).setNumberFormat('€ #,##0.00');
  return kassaVandaag();
}
function kassaOngedaan() {
  var sh = SpreadsheetApp.getActive().getSheetByName(TAB.kassa);
  if (sh.getLastRow() > 1) { sh.deleteRow(sh.getLastRow()); }
  return kassaVandaag();
}
function kassaVandaag() {
  var sh = SpreadsheetApp.getActive().getSheetByName(TAB.kassa), n = sh.getLastRow();
  var uit = { klanten: 0, contant: 0, pin: 0, stuks: 0 };
  if (n < 2) { return uit; }
  var vandaag = Utilities.formatDate(new Date(), 'Europe/Amsterdam', 'yyyyMMdd');
  sh.getRange(2, 1, n - 1, 7).getValues().forEach(function (r) {
    if (!(r[0] instanceof Date) || Utilities.formatDate(r[0], 'Europe/Amsterdam', 'yyyyMMdd') !== vandaag) { return; }
    uit.klanten++; uit.stuks += (+r[2] || 0) + (+r[3] || 0) + (+r[4] || 0);
    if (r[6] === 'Pin') { uit.pin += +r[5] || 0; } else { uit.contant += +r[5] || 0; }
  });
  return uit;
}
function KASSA_HTML() {
  return '<!DOCTYPE html><html><head><base target="_top"><style>' +
  'body{font-family:Arial,sans-serif;margin:0;padding:12px;color:#222}' +
  'h2{color:#4f2a86;margin:0 0 10px;font-size:20px}' +
  '.p{display:flex;align-items:center;justify-content:space-between;border:2px solid #efe8f8;border-radius:12px;padding:10px;margin-bottom:8px}' +
  '.p b{display:block;font-size:15px}.p small{color:#666}' +
  '.t{display:flex;align-items:center;gap:6px}.t button{width:42px;height:42px;border-radius:50%;border:0;background:#efe8f8;color:#4f2a86;font-size:24px;font-weight:bold;cursor:pointer}' +
  '.t span{min-width:26px;text-align:center;font-size:22px;font-weight:bold}' +
  '.tot{font-size:26px;font-weight:bold;text-align:center;margin:14px 0;color:#4f2a86}' +
  '.af{display:flex;gap:8px}.af button{flex:1;padding:16px 0;border:0;border-radius:12px;font-size:18px;font-weight:bold;color:#fff;cursor:pointer}' +
  '#c{background:#2e7d32}#q{background:#1f5fa8}button:disabled{opacity:.5}' +
  '.dag{margin-top:16px;background:#f6f6f6;border-radius:10px;padding:10px;font-size:14px;line-height:1.6}' +
  '.m{min-height:22px;margin-top:8px;text-align:center;font-weight:bold;color:#2e7d32}' +
  '.o{margin-top:10px;background:none;border:0;color:#888;text-decoration:underline;cursor:pointer;width:100%}' +
  '</style></head><body><h2>Kassa violen</h2><div id="lijst"></div><div class="tot" id="tot">€ 0,00</div>' +
  '<div class="af"><button id="c">Contant</button><button id="q">Pin</button></div><div class="m" id="m"></div>' +
  '<div class="dag" id="dag">Laden...</div><button class="o" id="o">Laatste verkoop ongedaan maken</button>' +
  '<script>' +
  'var P={tray:0,hangzak:0},A={tray:0,paars:0,gemengd:0},N={tray:"Tray (18 potjes)",paars:"Hangzak paars",gemengd:"Hangzak gemengd"};' +
  'function e(n){return "€ "+n.toFixed(2).replace(".",",")}' +
  'function prijs(k){return k=="tray"?P.tray:P.hangzak}' +
  'function teken(){var h="";for(var k in A){h+="<div class=p><div><b>"+N[k]+"</b><small>"+e(prijs(k))+"</small></div><div class=t><button data-k="+k+" data-d=-1>−</button><span>"+A[k]+"</span><button data-k="+k+" data-d=1>+</button></div></div>"}' +
  'document.getElementById("lijst").innerHTML=h;var t=0;for(var k in A){t+=A[k]*prijs(k)}document.getElementById("tot").textContent=e(t)}' +
  'function dag(d){document.getElementById("dag").innerHTML="<b>Vandaag</b><br>Klanten: "+d.klanten+"<br>Stuks: "+d.stuks+"<br>Contant: "+e(d.contant)+"<br>Pin: "+e(d.pin)+"<br><b>Samen: "+e(d.contant+d.pin)+"</b>"}' +
  'document.getElementById("lijst").addEventListener("click",function(v){var b=v.target.closest("button");if(!b)return;var k=b.dataset.k;A[k]=Math.max(0,A[k]+(+b.dataset.d));teken()});' +
  'function reken(hoe){var c=document.getElementById("c"),q=document.getElementById("q");c.disabled=q.disabled=true;' +
  'google.script.run.withSuccessHandler(function(d){A={tray:0,paars:0,gemengd:0};teken();dag(d);c.disabled=q.disabled=false;document.getElementById("m").textContent="Afgerekend met "+hoe.toLowerCase()+"!";setTimeout(function(){document.getElementById("m").textContent=""},2500)})' +
  '.withFailureHandler(function(f){c.disabled=q.disabled=false;document.getElementById("m").textContent=f.message}).kassaAfrekenen(A.tray,A.paars,A.gemengd,hoe)}' +
  'document.getElementById("c").onclick=function(){reken("Contant")};document.getElementById("q").onclick=function(){reken("Pin")};' +
  'var zeker=false;document.getElementById("o").onclick=function(){var o=this;if(!zeker){zeker=true;o.textContent="Klik nog een keer om de laatste verkoop weg te halen";setTimeout(function(){zeker=false;o.textContent="Laatste verkoop ongedaan maken"},4000);return}zeker=false;o.textContent="Laatste verkoop ongedaan maken";google.script.run.withSuccessHandler(dag).kassaOngedaan()};' +
  'google.script.run.withSuccessHandler(function(p){P=p;teken();dag(p.vandaag)}).kassaPrijzen();teken();' +
  '</script></body></html>';
}
