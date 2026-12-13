(function () {
	'use strict';

	var kop = document.querySelector('.kop');
	var knop = document.querySelector('.hamburger');
	var menu = document.getElementById('menu');
	if (knop && menu) {
		knop.addEventListener('click', function () {
			var open = knop.getAttribute('aria-expanded') !== 'true';
			knop.setAttribute('aria-expanded', open);
			menu.classList.toggle('open', open);
		});
	}
	if (kop) {
		var scroll = function () { kop.classList.toggle('gescrold', window.scrollY > 8); };
		window.addEventListener('scroll', scroll, { passive: true });
		scroll();
	}

	/* Statusring: vult zich als hij in beeld komt */
	var ringen = document.querySelectorAll('.ring:not(.vol)');
	var opkomen = document.querySelectorAll('.blok-kop, .verloop p, .prijzen div, .merklijst li, .wijzer');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (items) {
			items.forEach(function (it) {
				if (it.isIntersecting) {
					it.target.classList.add(it.target.classList.contains('ring') ? 'aan' : 'zichtbaar');
					io.unobserve(it.target);
				}
			});
		}, { threshold: 0.2 });
		ringen.forEach(function (r) { io.observe(r); });
		opkomen.forEach(function (el, i) {
			if (el.getBoundingClientRect().top > window.innerHeight) {
				el.classList.add('opkomen');
				el.style.transitionDelay = (i % 4) * 70 + 'ms';
				io.observe(el);
			}
		});
	} else {
		ringen.forEach(function (r) { r.classList.add('aan'); });
	}
	document.querySelectorAll('.ring.vol').forEach(function (r) {
		r.classList.remove('vol');
		setTimeout(function () { r.classList.add('vol'); }, 300);
	});

	/* Storingswijzer */
	document.querySelectorAll('[data-wijzer]').forEach(function (w) {
		var tabs = Array.prototype.slice.call(w.querySelectorAll('[role=tab]'));
		var smal = window.matchMedia('(max-width: 1060px)');
		function schik() {
			tabs.forEach(function (t) {
				var p = document.getElementById(t.getAttribute('aria-controls'));
				if (smal.matches) { t.after(p); } else { w.appendChild(p); }
			});
		}
		schik();
		if (smal.addEventListener) { smal.addEventListener('change', schik); }
		function kies(tab, focus) {
			tabs.forEach(function (t) {
				var aan = t === tab;
				t.setAttribute('aria-selected', aan);
				t.tabIndex = aan ? 0 : -1;
				document.getElementById(t.getAttribute('aria-controls')).hidden = !aan;
			});
			if (focus) { tab.focus(); }
			if (smal.matches && !focus) {
				var top = tab.getBoundingClientRect().top;
				if (top < 70) { window.scrollBy({ top: top - 80, behavior: 'smooth' }); }
			}
		}
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { kies(t, false); });
			t.addEventListener('keydown', function (e) {
				var n = null;
				if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { n = tabs[(i + 1) % tabs.length]; }
				if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { n = tabs[(i - 1 + tabs.length) % tabs.length]; }
				if (n) { e.preventDefault(); kies(n, true); }
			});
		});
		var hash = location.hash.replace('#', '');
		var start = hash && document.getElementById('tab-' + hash);
		if (start) { kies(start, false); }
	});

	/* Aanvraagformulier */
	var form = document.querySelector('form.aanvraag');
	if (!form) { return; }

	var garantie = form.querySelectorAll('input[name=garantie]');
	var hint = form.querySelector('.garantie-hint');
	garantie.forEach(function (g) {
		g.addEventListener('change', function () { if (hint) { hint.hidden = g.value !== 'ja'; } });
	});

	/* Straat en plaats invullen via de openbare adresgegevens van PDOK */
	var pc = form.querySelector('[name=postcode]');
	var nr = form.querySelector('[name=huisnummer]');
	var straat = form.querySelector('[name=straat]');
	var plaats = form.querySelector('[name=plaats]');
	var timer;
	function zoekAdres() {
		if (!pc || !nr || !straat) { return; }
		var p = pc.value.replace(/\s/g, '').toUpperCase();
		var h = (nr.value.match(/^\d+/) || [''])[0];
		if (!/^[1-9]\d{3}[A-Z]{2}$/.test(p) || !h) { return; }
		fetch('https://api.pdok.nl/bzk/locatieserver/search/v3_1/free?rows=1&fl=straatnaam,woonplaatsnaam&fq=type:adres&fq=postcode:' + p + '&fq=huisnummer:' + h)
			.then(function (r) { return r.json(); })
			.then(function (d) {
				var a = d.response && d.response.docs && d.response.docs[0];
				if (a) {
					if (!straat.value) { straat.value = a.straatnaam || ''; }
					if (!plaats.value) { plaats.value = a.woonplaatsnaam || ''; }
				}
			})
			.catch(function () {});
	}
	[pc, nr].forEach(function (el) {
		if (el) { el.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(zoekAdres, 450); }); }
	});
	if (pc) {
		pc.addEventListener('blur', function () {
			var v = pc.value.replace(/\s/g, '').toUpperCase();
			if (/^[1-9]\d{3}[A-Z]{2}$/.test(v)) { pc.value = v.slice(0, 4) + ' ' + v.slice(4); }
		});
	}

	form.addEventListener('submit', function (e) {
		var fout = null;
		form.querySelectorAll('[required]').forEach(function (el) {
			var veld = el.closest('.veld');
			var leeg = el.type === 'radio' ? !form.querySelector('input[name="' + el.name + '"]:checked') : !el.value.trim();
			var mis = leeg || (el.pattern && el.value && !new RegExp('^(?:' + el.pattern + ')$').test(el.value.trim()));
			if (veld) { veld.classList.toggle('ongeldig', !!mis); }
			if (mis && !fout) { fout = el; }
		});
		if (fout) {
			e.preventDefault();
			fout.focus();
			return;
		}
		var b = form.querySelector('button[type=submit]');
		if (b) { b.disabled = true; b.textContent = 'Bezig met versturen'; }
	});
})();
