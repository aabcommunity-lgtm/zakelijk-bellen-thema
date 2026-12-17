(function () {
	'use strict';
	var D = window.ZB || { regios: [], nummers: [], pakketten: [], jaarkorting: 0, bestellen: '/bestellen/' };
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
	var esc = function (t) { return String(t).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
	var eur = function (v) { var s = v.toFixed(2).replace('.', ','); return '€ ' + (s.slice(-3) === ',00' ? s.slice(0, -3) + ',-' : s); };
	var per = 'm';
	var prijs = function (p) { return per === 'j' ? p * (100 - D.jaarkorting) / 100 : p; };
	var nrsVan = function (i) { var r = D.regios[i]; return r ? D.nummers.filter(function (n) { return n.split(' ')[0] === r.nn; }) : []; };

	/* menu */
	var menu = $('#menu'), top = $('header.top');
	if (menu) {
		menu.addEventListener('click', function () { var o = top.classList.toggle('open'); menu.setAttribute('aria-expanded', o); });
		$$('#nav a').forEach(function (a) { a.addEventListener('click', function () { top.classList.remove('open'); menu.setAttribute('aria-expanded', 'false'); }); });
	}

	function regioKnoppen(el, actief, cb) {
		el.innerHTML = D.regios.map(function (r, i) { return '<button type="button" aria-pressed="' + (i === actief) + '" data-i="' + i + '">' + esc(r.naam) + ' <span class="nn">' + esc(r.nn) + '</span></button>'; }).join('');
		el.onclick = function (e) { var b = e.target.closest('button'); if (b) cb(+b.dataset.i); };
	}

	/* periode-knoppen */
	function zetPer(p) {
		per = p;
		$$('.toggle button').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.per === p); });
		$$('[data-prijs]').forEach(function (e) { e.textContent = eur(prijs(parseFloat(e.dataset.prijs))); });
		var ip = $('#i-periode'); if (ip) ip.value = p;
		if (window.zbSom) window.zbSom();
	}
	$$('.toggle').forEach(function (t) { t.addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) zetPer(b.dataset.per); }); });

	/* nummerkiezer bovenaan */
	var pick = $('#pick');
	if (pick && D.regios.length) {
		var hr = 0, hn = null;
		var teken = function () {
			regioKnoppen($('#regio'), hr, function (i) { hr = i; hn = null; teken(); });
			var l = nrsVan(hr).slice(0, 3), r = D.regios[hr];
			if (l.length && l.indexOf(hn) < 0) hn = l[0];
			$('#nrs').innerHTML = l.length
				? l.map(function (n) { return '<button type="button" aria-pressed="' + (n === hn) + '">' + esc(n) + '</button>'; }).join('')
				: '<p class="small" style="grid-column:1/-1;margin:4px 0 0;font-size:16px">Je krijgt een nummer met <b>' + esc(r.nn) + '</b>. Een wensnummer kun je bij het bestellen opgeven.</p>';
			var u = D.bestellen + (D.bestellen.indexOf('?') < 0 ? '?' : '&') + 'regio=' + hr + (hn ? '&nummer=' + encodeURIComponent(hn) : '');
			$('#pickgo').href = u;
			$('#pickgo').textContent = hn ? 'Verder met dit nummer' : 'Verder met ' + r.nn;
		};
		$('#nrs').addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) { hn = b.textContent; teken(); } });
		teken();
	} else if (pick) {
		pick.hidden = true;
	}


	/* gespreksroute */
	var route = $('#route');
	if (route) {
		var IC = {
			bel: '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
			klok: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			menu: '<path d="M4 6h16M4 12h16M4 18h10"/>',
			team: '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
			ok: '<path d="m5 12 5 5 9-10"/>',
			mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			maan: '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/>',
			vm: '<circle cx="7" cy="12" r="3.5"/><circle cx="17" cy="12" r="3.5"/><path d="M7 15.5h10"/>',
			wacht: '<path d="M9 18V6l10-2v12"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="16" r="2"/>'
		};
		var SC = [
			[['bel', 'Klant belt', 'Je vaste nummer, met het netnummer van je regio.', 'Je nummer'], ['klok', 'Je bent open', 'Het is binnen je openingstijden.', 'ma–vr 08:30–17:30'], ['menu', 'Keuzemenu', 'De beller kiest zelf waar hij heen wil.', 'Toets 2: service'], ['team', 'Telefoons gaan over', 'Bij Sanne en Mark tegelijk, op mobiel en bureau.', '20 seconden'], ['ok', 'Sanne neemt op', 'Op haar mobiel, terwijl ze bij een klant is.', 'Opgenomen']],
			[['bel', 'Klant belt', 'Je vaste nummer, met het netnummer van je regio.', 'Je nummer'], ['maan', 'Je bent dicht', 'Het is buiten je openingstijden.', 'Na 17:30'], ['klok', 'Melding', 'De beller hoort wanneer je weer bereikbaar bent.', 'Morgen vanaf 08:30'], ['vm', 'Voicemail', 'Wie wil, spreekt een bericht in.', 'Bericht van 0:42'], ['mail', 'In je mail', 'Je hoort het bericht morgenochtend terug.', 'Met nummer en tijd']],
			[['bel', 'Klant belt', 'Je vaste nummer, met het netnummer van je regio.', 'Je nummer'], ['klok', 'Je bent open', 'Het is binnen je openingstijden.', 'ma–vr 08:30–17:30'], ['team', 'Iedereen in gesprek', 'Sanne, Mark en Lisa bellen al.', 'Alle lijnen bezet'], ['wacht', 'Wachtrij', 'De beller hoort muziek en hoeveelste hij is.', 'Je bent 2e'], ['ok', 'Mark neemt op', 'Zodra hij klaar is met zijn vorige gesprek.', 'Na 1:40']]
		];
		var toon = function (i) {
			var st = SC[i];
			route.classList.remove('go');
			route.style.setProperty('--n', st.length);
			route.innerHTML = '<span class="lijn"></span>' + st.map(function (s, k) {
				return '<div class="stop' + (k === st.length - 1 ? ' eind' : '') + '"><svg viewBox="0 0 24 24" aria-hidden="true">' + IC[s[0]] + '</svg><h3>' + s[1] + '</h3><p>' + s[2] + '</p><span class="tag">' + s[3] + '</span></div>';
			}).join('');
			requestAnimationFrame(function () { requestAnimationFrame(function () { route.classList.add('go'); }); });
		};
		var sb = $$('#scen button');
		sb.forEach(function (b) { b.addEventListener('click', function () { sb.forEach(function (x) { x.setAttribute('aria-selected', x === b); }); toon(+b.dataset.s); }); });
		toon(0);
	}

	/* voor wie */
	var wt = $$('.wie-tabs button');
	wt.forEach(function (b, i) {
		b.addEventListener('click', function () {
			wt.forEach(function (x) { x.setAttribute('aria-selected', x === b); });
			$$('.wie').forEach(function (p, k) { p.hidden = k !== i; });
		});
	});

	/* grafiekje in het voorbeeldscherm */
	var su = $('#s-uren');
	if (su) {
		su.innerHTML = [[1, 0], [4, 1], [5, 0], [3, 1], [1, 0], [2, 0], [4, 1], [3, 0], [2, 0], [1, 0]].map(function (u) {
			return '<div>' + (u[1] ? '<i class="m" style="height:' + u[1] * 12 + 'px"></i>' : '') + '<i style="height:' + u[0] * 12 + 'px"></i></div>';
		}).join('');
	}

	/* vaste knop op mobiel */
	var plak = $('#plak'), held = $('.hero'), cta = $('.cta') || $('#terugbel');
	if (plak && held && 'IntersectionObserver' in window) {
		var zichtbaar = { hero: true, cta: false };
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (e) { zichtbaar[e.target === held ? 'hero' : 'cta'] = e.isIntersecting; });
			plak.classList.toggle('zien', !zichtbaar.hero && !zichtbaar.cta);
		});
		io.observe(held); if (cta) io.observe(cta);
	}

	/* bestellen */
	var form = $('#bestel');
	if (!form) return;
	var q = new URLSearchParams(location.search);
	var st = { stap: 1, soort: 'nieuw', regio: Math.min(+(q.get('regio') || 0), Math.max(0, D.regios.length - 1)), nummer: q.get('nummer'), n: 1 };
	if (q.get('pakket')) { var rk = $('#keuze input[value="' + CSS.escape(q.get('pakket')) + '"]'); if (rk) rk.checked = true; }

	function lijst() {
		regioKnoppen($('#regio2'), st.regio, function (i) { st.regio = i; st.nummer = null; $('#zoek').value = ''; lijst(); som(); });
		var l = nrsVan(st.regio), r = D.regios[st.regio];
		if (st.nummer && l.indexOf(st.nummer) < 0) st.nummer = null;
		$('#nrlist').innerHTML = l.map(function (x) { return '<button type="button" aria-pressed="' + (x === st.nummer) + '">' + esc(x) + '</button>'; }).join('');
		$('#geennr').hidden = l.length > 0;
		if (r) $('#geennr-t').innerHTML = l.length ? '' : 'Je krijgt een nummer met <b>' + esc(r.nn) + '</b>. Heb je een wens, zet die hieronder. We kijken wat er vrij is.';
		$('#i-nummer').value = st.nummer || '';
		$('#i-netnummer').value = r ? r.nn + ' (' + r.naam + ')' : '';
	}
	$('#zoek').addEventListener('input', function () {
		var v = this.value.trim().toLowerCase(), c = v.replace(/\D/g, '');
		if (!v) return;
		var f = -1;
		D.regios.forEach(function (r, i) { if (f < 0 && (r.naam.toLowerCase().indexOf(v) === 0 || (c && r.nn.indexOf(c) === 0))) f = i; });
		if (f >= 0 && f !== st.regio) { st.regio = f; st.nummer = null; lijst(); som(); }
	});
	$('#nrlist').addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) { st.nummer = b.textContent; lijst(); som(); } });
	$('.seg').addEventListener('click', function (e) {
		var b = e.target.closest('button'); if (!b) return;
		st.soort = b.dataset.soort; $('#i-soort').value = st.soort;
		$$('.seg button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
		$('#nieuw').hidden = st.soort !== 'nieuw'; $('#mee').hidden = st.soort === 'nieuw';
		som();
	});
	$('#oud').addEventListener('input', som);
	$('#keuze').addEventListener('change', som);
	$$('.teller button').forEach(function (b) { b.addEventListener('click', function () { st.n = Math.max(1, Math.min(50, st.n + +b.dataset.n)); $('#n').textContent = st.n; $('#i-aantal').value = st.n; som(); }); });

	function som() {
		var id = ($('#keuze input:checked') || {}).value, p = D.pakketten.filter(function (x) { return x.id === id; })[0] || D.pakketten[0];
		if (!p) return;
		var r = D.regios[st.regio], nr = st.soort === 'nieuw' ? (st.nummer || (r ? r.nn + '-nummer' : '')) : $('#oud').value.trim(), t = prijs(p.prijs) * st.n;
		var jr = per === 'j' && D.jaarkorting, soortNr = st.soort === 'nieuw' ? 'Nummer' : 'Nummer meenemen', wie = st.n + ' ' + (st.n > 1 ? 'gebruikers' : 'gebruiker');
		var tot = jr ? eur(t * 12) + ' per jaar' : eur(t) + ' per maand';
		$('#sum').innerHTML = '<h3>Je bestelling</h3>' +
			(nr ? '<div class="r"><span>' + soortNr + '</span><b>' + esc(nr) + '</b></div>' : '<p class="leeg">Nog geen nummer gekozen.</p>') +
			'<div class="r"><span>' + esc(p.naam) + ', ' + wie + '</span><span>' + eur(t) + '</span></div>' +
			(D.jaarkorting ? '<div class="r"><span>Betaalperiode</span><span>' + (per === 'j' ? 'Per jaar' : 'Per maand') + '</span></div>' : '') +
			'<div class="r tot"><span>' + (jr ? 'Per jaar' : 'Per maand') + '</span><span>' + eur(jr ? t * 12 : t) + '</span></div><p class="note">' + (jr ? 'Dat is ' + eur(t) + ' per maand, met ' + D.jaarkorting + '% korting. ' : '') + 'Bedragen excl. btw.</p><div class="zeker"><span>Eerste nummer inbegrepen</span><span>Later uitbreiden of wisselen kan altijd</span></div>';
		var ng = $('#nagaan');
		if (ng) ng.innerHTML = '<h3>Klopt dit?</h3><dl>' +
			'<div><dt>' + soortNr + '</dt><dd>' + (nr ? esc(nr) : 'Nog niet gekozen') + '</dd></div>' +
			'<div><dt>Pakket</dt><dd>' + esc(p.naam) + '</dd></div>' +
			'<div><dt>Gebruikers</dt><dd>' + st.n + '</dd></div>' +
			'<div class="tot"><dt>Totaal</dt><dd>' + tot + (jr ? '<small>' + D.jaarkorting + '% korting, dat is ' + eur(t) + ' per maand</small>' : '') + '<small>excl. btw</small></dd></div></dl>';
	}
	window.zbSom = som;

	function zet(s, stil) {
		st.stap = s;
		$$('.stap').forEach(function (x) { x.classList.toggle('on', +x.dataset.s === s); });
		$$('#steps span').forEach(function (x) { var k = +x.dataset.s; x.className = k === s ? 'now' : k < s ? 'klaar' : ''; });
		var h = $('.stap.on h1, .stap.on h2'); if (h && !stil) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
		if (!stil) window.scrollTo({ top: 0 });
	}
	form.addEventListener('click', function (e) {
		var b = e.target.closest('[data-next]'); if (!b) return;
		var nxt = +b.dataset.next;
		if (st.stap === 1 && nxt === 2 && st.soort === 'mee' && $('#oud').value.replace(/\D/g, '').length < 10) { $('#oud').focus(); $('#oud').setCustomValidity('Vul je huidige nummer in'); $('#oud').reportValidity(); return; }
		$('#oud').setCustomValidity('');
		zet(nxt);
	});
	$$('.stap').forEach(function (x) { x.classList.toggle('on', x.dataset.s === '1'); });
	lijst(); zet(1, true); som();
})();
