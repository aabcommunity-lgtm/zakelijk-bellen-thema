(function(){
'use strict';
var MERK=window.ZB_MERK||'Belbereik';
var NU={dag:1,min:10*60+24};
var DAGEN=['ma','di','wo','do','vr','za','zo'];
var DAGNAAM=['maandag','dinsdag','woensdag','donderdag','vrijdag','zaterdag','zondag'];
var PRIJS={zaak:17,extraNr:2.5};

function kloon(o){return JSON.parse(JSON.stringify(o))}
function ico(n){return '<svg class="ico" aria-hidden="true"><use href="#i-'+n+'"/></svg>'}
function esc(s){return String(s==null?'':s).replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function eur(n){var s=n.toFixed(2).replace('.',',');return '€ '+(s.slice(-3)===',00'?s.slice(0,-3)+',-':s)}
function tijd(m){return Math.floor(m/60)+':'+String(m%60).padStart(2,'0')}
function naarMin(t){var p=t.split(':');return +p[0]*60+ +p[1]}
function hhmm(t){return t.replace(/^0/,'')}
function lijstNamen(a){if(!a.length)return 'niemand';if(a.length===1)return a[0];return a.slice(0,-1).join(', ')+' en '+a[a.length-1]}
function $(s,el){return (el||document).querySelector(s)}
function $$(s,el){return Array.prototype.slice.call((el||document).querySelectorAll(s))}

/* voorbeeldgegevens, verzonnen */
var TEAM_VOL=[
 {id:'sanne',naam:'Sanne van Dongen',kort:'SD',kleur:'#0a74c2',rol:'Beheerder',status:'beschikbaar',ik:true,toestellen:['mob','pc']},
 {id:'ruben',naam:'Ruben Aerts',kort:'RA',kleur:'#1a9466',rol:'Gebruiker',status:'ingesprek',sinds:'10:16',toestellen:['mob','toestel']},
 {id:'joyce',naam:'Joyce Kools',kort:'JK',kleur:'#b0661f',rol:'Gebruiker',status:'afwezig',tot:'14:00',toestellen:['mob']}
];
function standaardRoute(wie,bedrijf){return{
 welkom:{aan:true,tekst:'Goedendag, je spreekt met '+bedrijf+'.',stem:'Vrouw'},
 tijden:{ma:['09:00','17:30'],di:['09:00','17:30'],wo:['09:00','17:30'],do:['09:00','17:30'],vr:['09:00','17:30'],za:null,zo:null},
 uitz:[],
 menu:{aan:false,tekst:'Voor bestellingen, toets 1. Voor iets anders, toets 2.',opties:[{toets:1,label:'Bestellingen',naar:'iedereen'},{toets:2,label:'Iets anders',naar:'iedereen'}]},
 overgaan:{wie:wie,hoe:'tegelijk',sec:20},
 geen:{wat:'voicemail',nr:''},
 dicht:{tekst:'We zijn nu gesloten. Spreek je naam en nummer in, dan bellen we je terug.',wat:'voicemail',nr:''}
}}
function maakVol(){
 var hoofd=standaardRoute(['sanne','ruben','joyce'],'Bakkerij Van Dongen');
 hoofd.tijden={ma:['07:00','17:30'],di:['07:00','17:30'],wo:['07:00','17:30'],do:['07:00','17:30'],vr:['07:00','17:30'],za:['07:30','16:00'],zo:null};
 hoofd.uitz=[{wanneer:'25 en 26 december',wat:'Dicht'}];
 hoofd.dicht.tekst='Je belt buiten onze openingstijden. Morgen vanaf 7 uur zijn we er weer. Spreek gerust iets in.';
 var best=standaardRoute(['joyce','sanne'],'Bakkerij Van Dongen');
 best.welkom.aan=false;
 best.tijden={ma:['07:00','12:00'],di:['07:00','12:00'],wo:['07:00','12:00'],do:['07:00','12:00'],vr:['07:00','12:00'],za:['07:30','12:00'],zo:null};
 best.overgaan.hoe='beurt';
 best.dicht.tekst='Bestellen kan tot 12 uur. Spreek je bestelling in, dan bevestigen we die morgenochtend.';
 return{
  bedrijf:'Bakkerij Van Dongen',ik:'sanne',dicht:false,nieuw:false,
  team:kloon(TEAM_VOL),
  nummers:[{id:'hoofd',nr:'076 204 31 18',naam:'Hoofdnummer',route:hoofd},{id:'best',nr:'076 204 31 19',naam:'Bestellijn',route:best}],
  gebruikers:3,
  gesprekken:[
   {id:1,dag:0,t:'10:16',type:'in',naam:'Hotel De Klok',nr:'076 522 18 40',via:'hoofd',door:'ruben',duur:'4:51'},
   {id:2,dag:0,t:'10:02',type:'gemist',naam:'',nr:'06 41 87 22 09',via:'hoofd',klaar:false},
   {id:3,dag:0,t:'09:47',type:'vm',naam:'Marieke Smits',nr:'06 28 11 90 43',via:'best',duur:'0:38',nieuw:true,tekst:'Hoi, met Marieke. Ik wil graag voor zaterdag twee taarten bestellen voor een verjaardag, een slagroom en een appel. Wil je me even terugbellen? Dank je wel.'},
   {id:4,dag:0,t:'09:30',type:'in',naam:'Café \'t Pleintje',nr:'076 514 33 02',via:'hoofd',door:'sanne',duur:'2:14'},
   {id:5,dag:0,t:'09:12',type:'uit',naam:'Molenaar Hoeks',nr:'0162 45 19 70',door:'sanne',duur:'6:40'},
   {id:6,dag:0,t:'08:55',type:'gemist',naam:'Restaurant Vane',nr:'076 587 21 10',via:'best',klaar:false},
   {id:7,dag:0,t:'08:41',type:'in',naam:'',nr:'06 51 23 87 66',via:'best',door:'joyce',duur:'1:05'},
   {id:8,dag:0,t:'08:20',type:'vm',naam:'Groothandel Bos',nr:'040 291 77 05',via:'hoofd',duur:'0:52',nieuw:true,tekst:'Goedemorgen, met Peter van Groothandel Bos. De levering van morgen schuift naar donderdag. Bel even als dat een probleem is.'},
   {id:9,dag:0,t:'07:58',type:'in',naam:'Basisschool De Wilg',nr:'076 531 40 82',via:'hoofd',door:'ruben',duur:'3:20'},
   {id:10,dag:0,t:'07:31',type:'in',naam:'',nr:'06 19 44 30 12',via:'best',door:'sanne',duur:'0:48'},
   {id:11,dag:1,t:'16:44',type:'in',naam:'Hotel De Klok',nr:'076 522 18 40',via:'hoofd',door:'joyce',duur:'2:02'},
   {id:12,dag:1,t:'15:20',type:'gemist',naam:'Fietsenmaker Jansen',nr:'076 541 09 87',via:'hoofd',klaar:true},
   {id:13,dag:1,t:'12:31',type:'vm',naam:'',nr:'06 33 70 18 45',via:'best',duur:'0:21',nieuw:false,tekst:'Ja hallo, ik bel over de bestelling van vanochtend, die is al opgehaald. Fijne dag.'},
   {id:14,dag:1,t:'11:05',type:'uit',naam:'Groothandel Bos',nr:'040 291 77 05',door:'sanne',duur:'3:48'},
   {id:15,dag:1,t:'09:12',type:'in',naam:'Café \'t Pleintje',nr:'076 514 33 02',via:'best',door:'joyce',duur:'1:30'}
  ],
  facturen:[{nr:'2026-1207',datum:'1 december 2026',bedrag:53.5},{nr:'2026-1103',datum:'1 november 2026',bedrag:53.5},{nr:'2026-1011',datum:'1 oktober 2026',bedrag:36.5}]
 };
}
function maakNieuw(){
 var t=[kloon(TEAM_VOL[0])];
 return{bedrijf:'Bakkerij Van Dongen',ik:'sanne',dicht:false,nieuw:true,team:t,
  nummers:[{id:'hoofd',nr:'076 204 31 18',naam:'Hoofdnummer',route:standaardRoute(['sanne'],'Bakkerij Van Dongen')}],
  gebruikers:1,gesprekken:[],facturen:[]};
}

/* koppelpunt: hier komt later het platform van de telefonieleverancier achter */
var api={
 laad:function(){return Promise.resolve(D)},
 bewaarRoute:function(nrId,route){var n=nummer(nrId);n.route=route;return Promise.resolve(n)},
 zetStatus:function(id,s,tot){var p=lid(id);p.status=s;p.tot=tot||'';return Promise.resolve(p)},
 zetDicht:function(aan){D.dicht=aan;return Promise.resolve()},
 nodigUit:function(p){D.team.push(p);D.gebruikers=D.team.length;return Promise.resolve(p)},
 nummerErbij:function(n){D.nummers.push(n);return Promise.resolve(n)},
 afgehandeld:function(id){var g=D.gesprekken.find(function(x){return x.id===id});if(g){g.klaar=true;g.nieuw=false}return Promise.resolve()},
 zetGebruikers:function(n){D.gebruikers=n;return Promise.resolve()}
};

var D=maakVol();
function lid(id){return D.team.find(function(p){return p.id===id})}
function nummer(id){return D.nummers.find(function(n){return n.id===id})}
function voornaam(id){var p=lid(id);return p?p.naam.split(' ')[0]:id}
function av(p,extra){return '<span class="av '+(extra||'')+'" style="--c:'+p.kleur+'" data-s="'+p.status+'" title="'+esc(p.naam)+'">'+p.kort+'</span>'}

/* route-logica */
function tijdenTekst(t){
 var groepen=[],i=0;
 while(i<7){var v=t[DAGEN[i]],j=i;while(j+1<7&&JSON.stringify(t[DAGEN[j+1]])===JSON.stringify(v))j++;groepen.push({van:i,tot:j,v:v});i=j+1}
 var open=groepen.filter(function(g){return g.v});
 if(!open.length)return 'Altijd dicht';
 return open.map(function(g){var d=g.van===g.tot?DAGEN[g.van]:DAGEN[g.van]+(g.tot-g.van>1?' t/m ':' en ')+DAGEN[g.tot];return d+' '+hhmm(g.v[0])+' tot '+hhmm(g.v[1])}).join(', ');
}
function isOpen(r,dag,min){var v=r.tijden[DAGEN[dag]];return !!v&&min>=naarMin(v[0])&&min<naarMin(v[1])}
function openTot(r){var v=r.tijden[DAGEN[NU.dag]];return v?hhmm(v[1]):''}
function volgendeOpen(r){for(var k=1;k<=7;k++){var d=(NU.dag+k)%7,v=r.tijden[DAGEN[d]];if(v)return (k===1?'morgen':DAGNAAM[d])+' om '+hhmm(v[0])}return ''}
function beschikbaar(ids){return ids.filter(function(id){var p=lid(id);return p&&p.status!=='afwezig'&&p.status!=='uitgenodigd'})}
function geenTekst(g,kort){if(g.wat==='door')return 'Doorschakelen naar '+(g.nr||'een ander nummer');if(g.wat==='ophangen')return 'Bericht en ophangen';return kort?'Voicemail':'Voicemail inspreken, je krijgt die per mail'}
function overgaanTekst(o){return lijstNamen(o.wie.map(voornaam))}

/* shell */
var NAV=[['overzicht','huis','Overzicht','k-in'],['gesprekken','lijst','Gesprekken','k-vm'],['nummers','nr','Nummers','k-uit'],['team','team','Team','k-team'],['abonnement','bon','Abonnement','k-welkom']];
function teller(){return D.gesprekken.filter(function(g){return (g.type==='gemist'&&!g.klaar)||(g.type==='vm'&&g.nieuw)}).length}
function shell(act){
 var n=teller();
 $('#nav').innerHTML=NAV.map(function(x){return '<a href="#'+x[0]+'" class="'+(act===x[0]?'on':'')+'"><span class="ri '+x[3]+'">'+ico(x[1])+'</span>'+x[2]+(x[0]==='gesprekken'&&n?'<span class="tel">'+n+'</span>':'')+'</a>'}).join('');
 $('#tabs').innerHTML=NAV.map(function(x){return '<a href="#'+x[0]+'" class="'+(act===x[0]?'on':'')+'">'+ico(x[1])+x[2]+(x[0]==='gesprekken'&&n?'<span class="tel">'+n+'</span>':'')+'</a>'}).join('');
 var ik=lid(D.ik),st={beschikbaar:'Bereikbaar',ingesprek:'In gesprek',afwezig:'Afwezig'+(ik.tot?' tot '+ik.tot:''),nietstoren:'Niet storen'}[ik.status];
 $('#ik-knop').innerHTML=av(ik)+'<span><b>'+esc(ik.naam)+'</b><span>'+st+'</span></span>'+ico('neer');
 $('#ik-knop-m').innerHTML=av(ik)+ico('neer');
 $$('[data-merk]').forEach(function(e){e.textContent=MERK});
}

/* overzicht */
function vOverzicht(){
 var hoofd=D.nummers[0],r=hoofd.route,open=!D.dicht&&isOpen(r,NU.dag,NU.min);
 var wie=beschikbaar(r.overgaan.wie),weg=r.overgaan.wie.filter(function(id){return wie.indexOf(id)<0});
 var staat;
 if(D.dicht){
  staat='<section class="vlak staat dicht"><div><h2><span class="puls"></span>Je nummers staan op dicht</h2><p>Bellers horen je bericht voor buiten openingstijden en kunnen inspreken. <b>'+cap(volgendeOpen(r))+'</b> gaat alles vanzelf weer open.</p></div><div class="staat-acties"><button class="btn wit" data-act="open">Weer open</button></div></section>';
 }else if(open){
  staat='<section class="vlak staat"><div><h2><span class="puls"></span>Je bent bereikbaar</h2><p>Open tot '+openTot(r)+'. Wie '+hoofd.nr+' belt, komt uit bij <b>'+lijstNamen(wie.map(voornaam))+'</b>.'+(weg.length?' '+lijstNamen(weg.map(function(id){var p=lid(id);return voornaam(id)+(p.tot?' (afwezig tot '+p.tot+')':' (afwezig)')}))+' krijgt nu geen gesprekken.':'')+'</p></div><div class="staat-acties"><button class="btn" data-act="dicht">'+ico('maan')+'Even dicht</button><a class="btn wit" href="#nummer/hoofd">Belroute bekijken</a></div></section>';
 }else{
  staat='<section class="vlak staat dicht"><div><h2><span class="puls"></span>Nu gesloten</h2><p>Bellers horen je bericht voor buiten openingstijden. <b>'+cap(volgendeOpen(r))+'</b> ben je weer bereikbaar.</p></div><div class="staat-acties"><a class="btn wit" href="#nummer/hoofd">Belroute bekijken</a></div></section>';
 }
 var gemist=D.gesprekken.filter(function(g){return g.type==='gemist'&&!g.klaar});
 var vm=D.gesprekken.filter(function(g){return g.type==='vm'&&g.nieuw});
 var vandaag=D.gesprekken.filter(function(g){return g.dag===0});
 var gm='<section class="vlak"><div class="vlak-kop"><h2>Terugbellen'+(gemist.length+vm.length?' <span class="pill miss">'+(gemist.length+vm.length)+'</span>':'')+'</h2><a href="#gesprekken">Alle gesprekken</a></div>'+
  (gemist.length+vm.length?gemist.concat(vm).sort(function(a,b){return b.t.localeCompare(a.t)}).map(rijTerug).join(''):leeg('vink','Niemand wacht op je','Gemiste gesprekken en nieuwe voicemails komen hier te staan.'))+'</section>';
 var per={},mis={};for(var u=7;u<=18;u++){per[u]=0;mis[u]=0}
 vandaag.forEach(function(g){if(g.type==='uit')return;var h=+g.t.split(':')[0];per[h]++;if(g.type!=='in')mis[h]++});
 var max=Math.max.apply(null,Object.keys(per).map(function(k){return per[k]}).concat([4]));
 var bars='';for(var h=7;h<=18;h++){bars+='<i class="'+(h===10?'nu':'')+'" style="height:'+(per[h]?Math.max(8,per[h]/max*100):3)+'%">'+(mis[h]?'<em style="height:'+(mis[h]/per[h]*100)+'%"></em>':'')+'</i>'}
 var inkomend=vandaag.filter(function(g){return g.type!=='uit'});
 var opg=inkomend.filter(function(g){return g.type==='in'}).length;
 var vd='<section class="vlak"><div class="vlak-kop"><h2>Vandaag</h2><span class="mute small">'+cap(DAGNAAM[NU.dag])+' '+tijd(NU.min)+'</span></div>'+
  (inkomend.length?'<div class="vandaag"><div class="cijfers"><div><b>'+inkomend.length+'</b><span>gebeld</span></div><div><b>'+opg+'</b><span>opgenomen</span></div><div><b>'+(inkomend.length-opg)+'</b><span>gemist of ingesproken</span></div></div><div class="uren">'+bars+'</div><div class="uur-as"><span>7:00</span><span>12:00</span><span>18:00</span></div></div>':leeg('nr','Nog geen gesprekken vandaag','Bel jezelf vanaf een ander toestel, dan zie je hier meteen hoe het werkt.'))+'</section>';
 var tm='<section class="vlak teamnu"><div class="vlak-kop"><h2>Team</h2><a href="#team">Beheren</a></div>'+D.team.map(function(p){return '<div class="rij">'+av(p)+'<div class="wie"><b>'+esc(p.naam)+(p.ik?' <span class="mute small">(jij)</span>':'')+'</b><span>'+statusTekst(p)+'</span></div></div>'}).join('')+(D.team.length<2?'<div class="rij"><a class="btn s" href="#team" data-act="nieuwlid">'+ico('plus')+'Collega toevoegen</a></div>':'')+'</section>';
 return kop('Goedemorgen, '+voornaam(D.ik),D.bedrijf)+'<div class="ov">'+staat+'<div style="display:grid;gap:18px;align-content:start">'+gm+(D.nieuw?'<section class="vlak"><div class="vlak-kop"><h2>Eerste stappen</h2></div><div class="rij"><span class="ri k-in">'+ico('mob')+'</span><div class="wie"><b>Zet de app op je telefoon</b><span>Dan gaat je nummer ook onderweg over</span></div><a class="btn s" href="#start">Bekijk</a></div><div class="rij"><span class="ri k-team">'+ico('team')+'</span><div class="wie"><b>Collega\'s toevoegen</b><span>Laat het ook bij hen overgaan</span></div><button class="btn s" data-act="nieuwlid">Toevoegen</button></div><div class="rij"><span class="ri k-uit">'+ico('door')+'</span><div class="wie"><b>Huidige nummer meenemen</b><span>Je oude nummer blijft werken tot het over is</span></div><button class="btn s" data-act="nrerbij-mee">Regelen</button></div></section>':'')+'</div><div style="display:grid;gap:18px;align-content:start">'+vd+tm+'</div></div>';
}
function cap(s){return s?s[0].toUpperCase()+s.slice(1):s}
function statusTekst(p){return {beschikbaar:'Beschikbaar',ingesprek:'In gesprek sinds '+p.sinds,afwezig:'Afwezig'+(p.tot?' tot '+p.tot:''),nietstoren:'Niet storen',uitgenodigd:'Uitnodiging verstuurd'}[p.status]}
function kop(t,sub,rechts){return '<div class="kop"><div><h1>'+t+'</h1>'+(sub?'<p>'+sub+'</p>':'')+'</div>'+(rechts||'')+'</div>'}
function leeg(i,t,s){return '<div class="leeg">'+ico(i)+'<b>'+t+'</b><span>'+s+'</span></div>'}
function wieTekst(g){return g.naam?esc(g.naam):g.nr}
function viaNaam(g){var n=g.via&&nummer(g.via);return n?n.naam:''}
function rijTerug(g){
 var vm=g.type==='vm';
 return '<div class="rij"><span class="ri '+(vm?'vm':'miss')+'">'+ico(vm?'vm':'mis')+'</span><div class="wie"><b>'+wieTekst(g)+'</b><span>'+(vm?'Voicemail, '+g.duur:'Gemist')+(g.naam?' · '+g.nr:'')+' · '+viaNaam(g)+'</span></div><time>'+g.t+'</time><button class="btn s" data-bel="'+g.id+'">'+ico('nr')+'<span class="kn">Bel terug</span></button></div>'+
  (vm?'<div class="vm-tekst">'+speler(g)+'<p>'+esc(g.tekst)+'</p></div>':'');
}
function speler(g){var bars='';for(var i=0;i<38;i++){var h=20+Math.abs(Math.sin(i*1.7+g.id))*70;bars+='<i style="height:'+h+'%"></i>'}return '<div class="speler" style="padding:0 0 8px">'+'<button class="btn rond" data-speel="'+g.id+'" aria-label="Afspelen">'+ico('play')+'</button><div class="golf" data-golf="'+g.id+'">'+bars+'</div><span class="mute small">'+g.duur+'</span></div>'}

/* nummers */
function vNummers(){
 var k=D.nummers.map(function(n){
  var r=n.route,open=!D.dicht&&isOpen(r,NU.dag,NU.min),overstap=n.overstap;
  return '<a class="vlak nr-kaart" href="#nummer/'+n.id+'"><div style="display:flex;justify-content:space-between;align-items:center;gap:10px"><span class="mute small" style="font-weight:600">'+esc(n.naam)+'</span>'+(overstap?'<span class="pill warn">Overstap loopt</span>':'<span class="pill '+(open?'ok':'')+'">'+(open?'Nu open':'Nu dicht')+'</span>')+'</div><div class="nr">'+n.nr+'</div><div class="samen">'+
   '<div><span class="ri sm k-tijd">'+ico('klok')+'</span><span>'+tijdenTekst(r.tijden)+'</span></div>'+
   '<div><span class="ri sm k-team">'+ico('team')+'</span><span>Gaat over bij '+overgaanTekst(r.overgaan)+'</span></div>'+
   '<div><span class="ri sm k-vm">'+ico('vm')+'</span><span>Daarna: '+geenTekst(r.geen,true).toLowerCase()+'</span></div></div><span class="btn s" style="justify-self:start">Belroute aanpassen</span></a>';
 }).join('');
 return kop('Nummers','Per nummer stel je in waar een gesprek heen gaat.')+'<div class="nrs">'+k+'<button class="nr-nieuw" data-act="nrerbij">'+ico('plus')+'Nummer erbij<span class="mute small" style="font-weight:400">Nieuw nummer of je huidige meenemen</span></button></div>';
}

/* belroute */
var open=null;
function vNummer(id){
 var n=nummer(id);if(!n)return vNummers();
 var r=n.route;
 var KL={binnen:'k-in',welkom:'k-welkom',tijden:'k-tijd',menu:'k-menu',overgaan:'k-team',geen:'k-vm',dichtbericht:'k-dicht',dichtwat:'k-vm'};
 var blok=function(key,icon,titel,samen,sub,edit,uit,extra){return '<div class="stap" data-stap="'+key+'"><span class="nd"></span><div class="blok'+(uit?' uit':'')+(open===key?' open':'')+'" data-blok="'+key+'"><button class="blok-kop" type="button" data-klap="'+key+'"><span class="ri '+KL[key]+'">'+ico(icon)+'</span><span class="wat"><small>'+titel+'</small><b>'+samen+'</b>'+(sub?'<span>'+sub+'</span>':'')+(extra||'')+'</span>'+(edit?'<span class="pas">'+(open===key?'Sluiten':'Aanpassen')+'</span>':'')+'</button>'+(edit?'<div class="edit">'+edit+'</div>':'')+'</div></div>'};
 var week='<div class="week">'+DAGEN.map(function(d,i){var v=r.tijden[d];return '<div class="'+(v?'':'x')+(i===NU.dag?' vd':'')+'"><b></b>'+d+'</div>'}).join('')+'</div>';
 var h='';
 h+=blok('binnen','nr','Inkomend','Iemand belt '+n.nr,'','',false);
 h+=blok('welkom','bericht','Welkomstbericht',r.welkom.aan?'"'+esc(r.welkom.tekst)+'"':'Geen welkomstbericht',r.welkom.aan?'Ingesproken door een '+(r.welkom.stem==='Man'?'mannen':'vrouwen')+'stem':'Bellers horen meteen de telefoon overgaan',edWelkom(r),!r.welkom.aan);
 h+=blok('tijden','klok','Openingstijden',tijdenTekst(r.tijden),r.uitz.length?r.uitz.map(function(u){return u.wat+' op '+u.wanneer}).join(', '):'',edTijden(r),false,week);
 var menuSamen=r.menu.aan?r.menu.opties.map(function(o){return o.toets+' '+esc(o.label)}).join(' · '):'Geen keuzemenu';
 var openTak=
  blok('menu','menu','Keuzemenu',menuSamen,r.menu.aan?'"'+esc(r.menu.tekst)+'"':'Bellers komen direct bij je team uit',edMenu(r),!r.menu.aan)+
  blok('overgaan','team','Gaat over bij',overgaanTekst(r.overgaan),(r.overgaan.hoe==='tegelijk'?'Allemaal tegelijk':'Om de beurt, in deze volgorde')+', '+r.overgaan.sec+' seconden'+(r.menu.aan?' (bij keuze ‘iedereen’)':''),edOvergaan(r),false,'<span class="mini-avs" style="margin-top:8px">'+r.overgaan.wie.map(function(id){return av(lid(id))}).join('')+'</span>')+
  blok('geen','vm','Niemand neemt op',geenTekst(r.geen),'',edGeen(r.geen,'geen'),false);
 var dichtTak=
  blok('dichtbericht','maan','Bericht','"'+esc(r.dicht.tekst)+'"','',edDichtBericht(r),false)+
  blok('dichtwat','vm','Daarna',geenTekst({wat:r.dicht.wat,nr:r.dicht.nr}),'',edGeen({wat:r.dicht.wat,nr:r.dicht.nr},'dichtwat'),false);
 h+='<div class="split" id="split"><div class="tak open"><div class="tak-kop"><span class="stip"></span>Als je open bent</div>'+openTak+'</div><div class="tak dicht"><div class="tak-kop"><span class="stip"></span>Als je dicht bent</div>'+dichtTak+'</div></div>';
 var test='<aside class="vlak test"><h3>'+ico('test')+'Probeer je route</h3><p class="mute small">Kies een moment en zie wat een beller meemaakt.</p>'+
  '<div class="dagen" id="t-dag">'+DAGEN.map(function(d,i){return '<button type="button" data-d="'+i+'" aria-pressed="'+(i===T.dag)+'">'+d+'</button>'}).join('')+'</div>'+
  '<div><div class="rng"><span>Tijd</span><b id="t-tijd">'+tijd(T.min)+'</b></div><input type="range" id="t-min" min="0" max="1425" step="15" value="'+T.min+'"></div>'+
  '<label class="lbl-rij"><span>Iedereen is in gesprek</span><span class="schakel"><input type="checkbox" id="t-bezet"'+(T.bezet?' checked':'')+'><i></i></span></label>'+
  (r.menu.aan?'<label class="veld"><span>Beller toetst</span><select id="t-toets"><option value="">Niets</option>'+r.menu.opties.map(function(o){return '<option value="'+o.toets+'"'+(String(T.toets)===String(o.toets)?' selected':'')+'>'+o.toets+', '+esc(o.label)+'</option>'}).join('')+'</select></label>':'')+
  '<div class="uitkomst" id="t-uit"></div></aside>';
 return '<a class="terug" href="#nummers">'+ico('pijl')+'Nummers</a><div class="route-kop"><h1>'+n.nr+'</h1><span class="pill">'+esc(n.naam)+'</span>'+(n.overstap?'<span class="pill warn">Overstap loopt, '+esc(n.overstap)+'</span>':'')+'</div><p class="mute" style="margin-bottom:22px">Klik op een stap om hem aan te passen. Wat je opslaat, werkt meteen.</p><div class="route-wrap"><div class="route" id="route" data-nr="'+id+'">'+h+'</div>'+test+'</div>';
}
var T={dag:NU.dag,min:600,bezet:false,toets:''};
function voet(){return '<div class="edit-voet"><span class="mute">Werkt meteen na opslaan</span><button class="btn s" type="button" data-klap="">Annuleren</button><button class="btn s p" type="button" data-bewaar>Opslaan</button></div>'}
function edWelkom(r){return '<label class="lbl-rij"><span>Welkomstbericht afspelen</span><span class="schakel"><input type="checkbox" name="aan"'+(r.welkom.aan?' checked':'')+'><i></i></span></label><label class="veld"><span>Wat hoort de beller?</span><textarea name="tekst">'+esc(r.welkom.tekst)+'</textarea></label><div class="lbl-rij"><span>Stem</span><div class="seg" data-seg="stem">'+['Vrouw','Man','Eigen opname'].map(function(s){return '<button type="button" aria-pressed="'+(r.welkom.stem===s)+'">'+s+'</button>'}).join('')+'</div></div><div><button class="btn s" type="button" data-luister>'+ico('play')+'Beluister</button></div>'+voet()}
function edTijden(r){
 return '<div class="tijden">'+DAGEN.map(function(d){var v=r.tijden[d];return '<div class="tijd'+(v?'':' x')+'" data-dag="'+d+'"><b>'+d+'</b><span class="schakel"><input type="checkbox" name="o-'+d+'"'+(v?' checked':'')+' aria-label="'+d+' open"><i></i></span><input type="text" inputmode="numeric" maxlength="5" class="tijdveld" name="v-'+d+'" value="'+(v?v[0]:'09:00')+'"><em>tot</em><input type="text" inputmode="numeric" maxlength="5" class="tijdveld" name="t-'+d+'" value="'+(v?v[1]:'17:30')+'"></div>'}).join('')+'</div><div><button class="btn s kaal" type="button" data-kopieer>Maandag overnemen voor di t/m vr</button></div>'+
 '<div style="display:grid;gap:8px"><b class="small">Uitzonderingen</b>'+r.uitz.map(function(u,i){return '<div class="uitz">'+ico('kal')+'<span style="flex:1">'+esc(u.wat)+' op '+esc(u.wanneer)+'</span><button class="btn s kaal" type="button" data-weg="'+i+'">Weghalen</button></div>'}).join('')+'<div style="display:flex;gap:8px"><input type="text" name="uitz" placeholder="Bijv. 31 december"><button class="btn s" type="button" data-uitz>Dicht op die dag</button></div></div>'+voet()}
function edMenu(r){
 var keuzes=[['iedereen','Iedereen (zoals hieronder)']].concat(D.team.map(function(p){return [p.id,p.naam]}));
 return '<label class="lbl-rij"><span>Keuzemenu gebruiken</span><span class="schakel"><input type="checkbox" name="aan"'+(r.menu.aan?' checked':'')+'><i></i></span></label><label class="veld"><span>Wat hoort de beller?</span><textarea name="tekst">'+esc(r.menu.tekst)+'</textarea></label><div class="opties">'+r.menu.opties.map(function(o,i){return '<div class="optie"><span class="toets">'+o.toets+'</span><input type="text" name="l-'+i+'" value="'+esc(o.label)+'" aria-label="Omschrijving"><select name="n-'+i+'" aria-label="Gaat naar">'+keuzes.map(function(k){return '<option value="'+k[0]+'"'+(o.naar===k[0]?' selected':'')+'>'+esc(k[1])+'</option>'}).join('')+'</select><button class="btn rond kaal" type="button" data-optieweg="'+i+'" aria-label="Weghalen">'+ico('x')+'</button></div>'}).join('')+'</div><div><button class="btn s kaal" type="button" data-optie>'+ico('plus')+'Keuze toevoegen</button></div>'+voet()}
function edOvergaan(r){
 return '<div class="wie-lijst">'+D.team.map(function(p){return '<label class="chk"><input type="checkbox" name="w-'+p.id+'"'+(r.overgaan.wie.indexOf(p.id)>=0?' checked':'')+'>'+av(p)+'<span style="flex:1"><b style="font-weight:600">'+esc(p.naam)+'</b><br><span class="mute small">'+statusTekst(p)+'</span></span></label>'}).join('')+'</div><div class="lbl-rij"><span>Hoe</span><div class="seg" data-seg="hoe"><button type="button" data-v="tegelijk" aria-pressed="'+(r.overgaan.hoe==='tegelijk')+'">Tegelijk</button><button type="button" data-v="beurt" aria-pressed="'+(r.overgaan.hoe==='beurt')+'">Om de beurt</button></div></div><label class="lbl-rij"><span>Hoe lang laten overgaan</span><select name="sec" style="width:auto">'+[10,15,20,25,30,40].map(function(s){return '<option'+(s===r.overgaan.sec?' selected':'')+' value="'+s+'">'+s+' seconden</option>'}).join('')+'</select></label><p class="mute small">Wie afwezig staat, slaan we vanzelf over.</p>'+voet()}
function edGeen(g,k){return '<div class="wie-lijst">'+[['voicemail','Voicemail inspreken','Je krijgt het bericht ook per mail'],['door','Doorschakelen','Bijvoorbeeld naar je eigen mobiel of een collega'],['ophangen','Bericht en ophangen','De beller hoort je bericht, verder niets']].map(function(o){return '<label class="chk"><input type="radio" name="wat-'+k+'" value="'+o[0]+'"'+(g.wat===o[0]?' checked':'')+'><span><b style="font-weight:600">'+o[1]+'</b><br><span class="mute small">'+o[2]+'</span></span></label>'}).join('')+'</div><label class="veld"><span>Doorschakelen naar</span><input type="tel" name="nr" value="'+esc(g.nr)+'" placeholder="06 12 34 56 78"></label>'+voet()}
function edDichtBericht(r){return '<label class="veld"><span>Wat hoort de beller buiten openingstijden?</span><textarea name="tekst">'+esc(r.dicht.tekst)+'</textarea></label><div><button class="btn s" type="button" data-luister>'+ico('play')+'Beluister</button></div>'+voet()}

function bewaarBlok(key){
 var nrId=$('#route').dataset.nr,n=nummer(nrId),r=kloon(n.route),b=$('[data-blok="'+key+'"] .edit');
 var v=function(nm){var e=b.querySelector('[name="'+nm+'"]');return e?(e.type==='checkbox'?e.checked:e.value):null};
 var seg=function(nm){var e=b.querySelector('[data-seg="'+nm+'"] [aria-pressed=true]');return e?(e.dataset.v||e.textContent):null};
 if(key==='welkom'){r.welkom.aan=v('aan');r.welkom.tekst=v('tekst');r.welkom.stem=seg('stem')}
 if(key==='tijden'){var fout=DAGEN.some(function(d){return v('o-'+d)&&(!/^\d{1,2}:\d{2}$/.test(v('v-'+d))||!/^\d{1,2}:\d{2}$/.test(v('t-'+d))||naarMin(v('v-'+d))>=naarMin(v('t-'+d)))});if(fout){toast('Controleer de tijden, bijv. 09:00 tot 17:30');return}DAGEN.forEach(function(d){r.tijden[d]=v('o-'+d)?[v('v-'+d),v('t-'+d)]:null});r.uitz=n.route._uitz||r.uitz;delete r._uitz}
 if(key==='menu'){r.menu.aan=v('aan');r.menu.tekst=v('tekst');r.menu.opties=r.menu.opties.map(function(o,i){return{toets:o.toets,label:v('l-'+i)||o.label,naar:v('n-'+i)||o.naar}})}
 if(key==='overgaan'){var w=D.team.filter(function(p){return v('w-'+p.id)}).map(function(p){return p.id});if(!w.length){toast('Kies minstens één persoon');return}r.overgaan.wie=w;r.overgaan.hoe=seg('hoe');r.overgaan.sec=+v('sec')}
 if(key==='geen'||key==='dichtwat'){var wat=(b.querySelector('[name="wat-'+key+'"]:checked')||{}).value,nr=v('nr');if(wat==='door'&&!nr){toast('Vul het nummer in waar het heen moet');return}if(key==='geen'){r.geen={wat:wat,nr:nr}}else{r.dicht.wat=wat;r.dicht.nr=nr}}
 if(key==='dichtbericht'){r.dicht.tekst=v('tekst')}
 api.bewaarRoute(nrId,r).then(function(){open=null;teken();toast('Opgeslagen, werkt meteen')});
}

function simuleer(){
 var nrId=$('#route').dataset.nr,r=nummer(nrId).route,uit=$('#t-uit');if(!uit)return;
 var stappen=[],pad=['binnen'];
 if(r.welkom.aan){stappen.push('Hoort je welkomstbericht.');pad.push('welkom')}
 pad.push('tijden');
 var op=isOpen(r,T.dag,T.min),split=$('#split');
 split.classList.toggle('pad-open',op);split.classList.toggle('pad-dicht',!op);
 $('.tak.open',split).classList.toggle('uitpad',!op);$('.tak.dicht',split).classList.toggle('uitpad',op);
 if(op){
  var wie=r.overgaan.wie;
  if(r.menu.aan){pad.push('menu');var o=r.menu.opties.find(function(x){return String(x.toets)===String(T.toets)});
   if(o){stappen.push('Hoort het keuzemenu en toetst '+o.toets+' ('+esc(o.label)+').');if(o.naar!=='iedereen')wie=[o.naar]}else stappen.push('Hoort het keuzemenu en kiest niets.')}
  pad.push('overgaan');
  var kan=beschikbaar(wie),weg=wie.filter(function(id){return kan.indexOf(id)<0});
  stappen.push(kan.length?'Telefoon gaat over bij '+lijstNamen(kan.map(voornaam))+(kan.length>1?(r.overgaan.hoe==='tegelijk'?', tegelijk':', om de beurt'):'')+'.'+(weg.length?' '+lijstNamen(weg.map(voornaam))+' staat afwezig en wordt overgeslagen.':''):'Er is niemand beschikbaar.');
  if(T.bezet||!kan.length){pad.push('geen');stappen.push((kan.length?'Na '+r.overgaan.sec+' seconden: ':'Meteen: ')+geenTekst(r.geen).toLowerCase()+'.')}
  else stappen.push('Iemand neemt op.');
 }else{
  pad.push('dichtbericht','dichtwat');
  stappen.push('Je bent dan dicht, dus hoort je bericht voor buiten openingstijden.');
  stappen.push(geenTekst({wat:r.dicht.wat,nr:r.dicht.nr})+'.');
 }
 $$('.stap',$('#route')).forEach(function(s){s.classList.toggle('pad',pad.indexOf(s.dataset.stap)>=0)});
 uit.innerHTML='<b>'+cap(DAGNAAM[T.dag])+' '+tijd(T.min)+'</b>, de beller:<ol>'+stappen.map(function(s){return '<li>'+s+'</li>'}).join('')+'</ol>';
}

/* gesprekken */
var F={soort:'alles',q:'',open:null};
function vGesprekken(){
 var l=D.gesprekken.filter(function(g){
  if(F.soort==='gemist'&&g.type!=='gemist')return false;
  if(F.soort==='vm'&&g.type!=='vm')return false;
  if(F.q){var q=F.q.toLowerCase();return (g.naam+' '+g.nr.replace(/\s/g,'')).toLowerCase().indexOf(q.replace(/\s/g,''))>=0||g.naam.toLowerCase().indexOf(q)>=0}
  return true});
 var kopR='';
 var f='<div class="filter"><div class="seg" id="g-seg">'+[['alles','Alles'],['gemist','Gemist'],['vm','Voicemail']].map(function(s){return '<button type="button" data-s="'+s[0]+'" aria-pressed="'+(F.soort===s[0])+'">'+s[1]+'</button>'}).join('')+'</div><input type="search" id="g-zoek" placeholder="Zoek op naam of nummer" value="'+esc(F.q)+'"></div>';
 var body;
 if(!D.gesprekken.length)body=leeg('nr','Nog geen gesprekken','Zodra iemand je nummer belt, zie je dat hier. Ook als je niet opneemt.');
 else if(!l.length)body=leeg('zoek','Niets gevonden',F.q?'Geen gesprek met “'+esc(F.q)+'”.':'Hier staat nu niets.');
 else{
  body='';[0,1].forEach(function(d){var x=l.filter(function(g){return g.dag===d});if(!x.length)return;body+='<div class="dag">'+(d?'Gisteren':'Vandaag')+'</div>'+x.map(rijGesprek).join('')});
 }
 return kop('Gesprekken','Alles wat binnenkwam en wat je zelf belde, op al je nummers.',kopR)+f+'<section class="vlak lijst">'+body+'</section>';
}
function rijGesprek(g){
 var ic={in:['in','in'],uit:['uit','uit'],gemist:['miss','mis'],vm:['vm','vm']}[g.type];
 var door=g.type==='in'?'Opgenomen door '+voornaam(g.door):g.type==='uit'?voornaam(g.door)+' belde':g.type==='gemist'?(g.klaar?'Gemist, afgehandeld':'Gemist'):'Voicemail'+(g.nieuw?', nieuw':'');
 var det='<div class="det'+(F.open===g.id?' open':'')+'">'+(g.type==='vm'?speler(g)+'<p>'+esc(g.tekst)+'</p>':'')+'<div class="acties"><button class="btn s p" data-bel="'+g.id+'">'+ico('nr')+'Bellen</button>'+((g.type==='gemist'&&!g.klaar)||(g.type==='vm'&&g.nieuw)?'<button class="btn s" data-klaar="'+g.id+'">'+ico('vink')+'Afgehandeld</button>':'')+'</div></div>';
 return '<div class="rij" data-open="'+g.id+'"><span class="ri '+ic[0]+'">'+ico(ic[1])+'</span><div class="wie"><b>'+wieTekst(g)+'</b><span>'+(g.naam?g.nr+' · ':'')+(g.via?viaNaam(g):'Uitgaand')+'</span></div><span class="via">'+door+'</span><time>'+g.t+'</time><span class="duur">'+(g.duur||'')+'</span></div>'+det;
}

/* team */
function vTeam(){
 var rows=D.team.map(function(p){
  var nrs=D.nummers.filter(function(n){return n.route.overgaan.wie.indexOf(p.id)>=0}).map(function(n){return n.naam});
  var pill=p.status==='uitgenodigd'?'<span class="pill warn">Uitnodiging verstuurd</span>':p.status==='beschikbaar'?'<span class="pill ok">Beschikbaar</span>':p.status==='ingesprek'?'<span class="pill miss">In gesprek</span>':'<span class="pill">'+statusTekst(p)+'</span>';
  return '<tr><td><div class="naam">'+av(p,'lg')+'<div><b>'+esc(p.naam)+(p.ik?' <span class="mute small">(jij)</span>':'')+'</b><span>'+p.rol+'</span></div></div></td><td>'+pill+'</td><td class="dv"><span class="dev">'+p.toestellen.map(function(t){return '<span title="'+{mob:'App op mobiel',pc:'Computer',toestel:'Bureautoestel'}[t]+'">'+ico(t)+'</span>'}).join('')+'</span></td><td class="verb">'+(nrs.length?nrs.join(', '):'<span class="mute">Nog nergens</span>')+'</td></tr>';
 }).join('');
 return kop('Team','Wie er bij jullie belt en gebeld wordt.','<button class="btn p" data-act="nieuwlid">'+ico('plus')+'Collega toevoegen</button>')+'<section class="vlak"><table class="team-tab"><thead><tr><th>Naam</th><th>Status</th><th>Belt met</th><th>Gaat over op</th></tr></thead><tbody>'+rows+'</tbody></table></section><p class="mute small" style="margin-top:14px">Bij welk nummer iemand overgaat, stel je in bij <a href="#nummers">de belroute</a> van dat nummer.</p>';
}

/* abonnement */
function vAbonnement(){
 var extra=Math.max(0,D.nummers.length-1),tot=D.gebruikers*PRIJS.zaak+extra*PRIJS.extraNr;
 var plan='<section class="vlak plan"><div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px"><div><span class="mute small" style="font-weight:600">Je pakket</span><h2 style="font-size:24px;margin-top:2px">Zaak</h2></div><span class="pill ok">Actief</span></div><div class="prijs" id="a-prijs">'+eur(tot)+' <small>per maand, excl. btw</small></div><div class="regels">'+
  '<div><span>Gebruikers</span><span class="teller"><button type="button" data-tel="-1" aria-label="Minder">−</button><output id="a-geb">'+D.gebruikers+'</output><button type="button" data-tel="1" aria-label="Meer">+</button></span></div>'+
  '<div><span>Per gebruiker</span><span>'+eur(PRIJS.zaak)+'</span></div>'+
  '<div><span>Nummers</span><span>'+D.nummers.length+(extra?' (1 inbegrepen, '+extra+' × '+eur(PRIJS.extraNr)+')':' (inbegrepen)')+'</span></div>'+
  '<div><span>Betaalperiode</span><span>Per maand · <a href="#abonnement" data-act="jaar">per jaar is 10% goedkoper</a></span></div>'+
  '<div><span>Volgende factuur</span><span>1 januari 2027</span></div>'+
  '<div><span>Betaalwijze</span><span>Automatische incasso</span></div></div></section>';
 var nrs='<section class="vlak"><div class="vlak-kop"><h2>Nummers</h2><button class="btn s" data-act="nrerbij">'+ico('plus')+'Nummer erbij</button></div>'+D.nummers.map(function(n,i){return '<div class="rij"><span class="ri">'+ico('nr')+'</span><div class="wie"><b>'+n.nr+'</b><span>'+esc(n.naam)+'</span></div><span class="mute small">'+(i?eur(PRIJS.extraNr):'Inbegrepen')+'</span></div>'}).join('')+'</section>';
 var f='<section class="vlak" style="grid-column:1/-1"><div class="vlak-kop"><h2>Facturen</h2></div>'+(D.facturen.length?'<table class="team-tab fact"><thead><tr><th>Factuur</th><th>Datum</th><th>Bedrag</th><th>Status</th><th></th></tr></thead><tbody>'+D.facturen.map(function(x){return '<tr><td>'+x.nr+'</td><td>'+x.datum+'</td><td>'+eur(x.bedrag)+'</td><td><span class="pill ok">Betaald</span></td><td style="text-align:right"><button class="btn s kaal" data-pdf="'+x.nr+'">'+ico('down')+'PDF</button></td></tr>'}).join('')+'</tbody></table>':leeg('bon','Nog geen facturen','Je eerste factuur komt op 1 januari. Je betaalt alleen voor de dagen dat je nummer actief was.'))+'</section>';
 return kop('Abonnement','Je pakket, je nummers en je facturen.')+'<div class="abo">'+plan+nrs+f+'</div>';
}

/* eerste keer */
function vStart(){
 var n=D.nummers[0],r=n.route;
 return '<div class="start"><section class="vlak start-kaart"><div style="display:grid;gap:10px"><span class="pill ok" style="justify-self:start">'+ico('vink')+'Je nummer is actief</span><h1>Welkom, '+voornaam(D.ik)+'. Je kunt gebeld worden.</h1></div><div class="groot">'+n.nr+'</div><p class="mute">We hebben alles al zo ingesteld dat je meteen bereikbaar bent. Wil je iets anders, pas het dan aan. Dat kan later ook.</p>'+
  '<div class="al">'+
   '<div>'+ico('vink')+'<span><b>Gaat over op je mobiel</b><p>Via de app, ook als je niet op de zaak bent.</p></span><a href="#nummer/hoofd" data-openblok="overgaan">Aanpassen</a></div>'+
   '<div>'+ico('vink')+'<span><b>Open '+tijdenTekst(r.tijden)+'</b><p>Daarbuiten hoort de beller dat je dicht bent.</p></span><a href="#nummer/hoofd" data-openblok="tijden">Aanpassen</a></div>'+
   '<div>'+ico('vink')+'<span><b>Welkomstbericht</b><p>"'+esc(r.welkom.tekst)+'"</p></span><a href="#nummer/hoofd" data-openblok="welkom">Aanpassen</a></div>'+
   '<div>'+ico('vink')+'<span><b>Niet opgenomen of dicht? Voicemail</b><p>Je krijgt elk bericht ook in je mail.</p></span><a href="#nummer/hoofd" data-openblok="geen">Aanpassen</a></div>'+
  '</div><div class="nu-doen"><div><h3>Zet de app op je telefoon</h3><p class="small">Log in met je e-mailadres. Daarna gaat je zakelijke nummer over op je mobiel.</p><div class="winkels"><button class="btn s" data-winkel>App Store</button><button class="btn s" data-winkel>Google Play</button></div></div><div><h3>Bel jezelf even</h3><p class="small">Bel '+n.nr+' vanaf een ander toestel. Dan hoor je precies wat je klanten horen.</p></div></div><div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap"><button class="btn kaal" data-act="nrerbij-mee">Toch je huidige nummer meenemen?</button><a class="btn p" href="#overzicht">Naar mijn overzicht</a></div></section></div>';
}

/* laden (zijpanelen) */
function lade(html){$('#lade').innerHTML=html;document.body.classList.add('lade-open');$('#lade').setAttribute('aria-hidden','false');var f=$('#lade input,#lade select,#lade textarea');if(f&&matchMedia('(min-width:901px)').matches)f.focus()}
function ladeDicht(){document.body.classList.remove('lade-open');$('#lade').setAttribute('aria-hidden','true')}
function ladeKop(t){return '<div class="lade-kop"><h2>'+t+'</h2><button class="btn rond kaal" data-ladeweg aria-label="Sluiten">'+ico('x')+'</button></div>'}
function ladeStatus(){
 var ik=lid(D.ik);
 lade(ladeKop('Jouw status')+'<div class="lade-in"><div class="wie-lijst">'+[['beschikbaar','Bereikbaar','Gesprekken gaan bij je over'],['nietstoren','Niet storen','Je krijgt even geen gesprekken'],['afwezig','Afwezig','Bijvoorbeeld lunch of een klus']].map(function(o){return '<label class="chk"><input type="radio" name="st" value="'+o[0]+'"'+(ik.status===o[0]?' checked':'')+'><span><b style="font-weight:600">'+o[1]+'</b><br><span class="mute small">'+o[2]+'</span></span></label>'}).join('')+'</div><label class="veld"><span>Tot</span><select name="tot"><option value="">Tot ik het weer aanzet</option><option>11:00</option><option>12:00</option><option>13:30</option><option>17:30</option></select></label><p class="mute small">Collega\'s zien je status, en de belroute slaat je over zolang je niet bereikbaar bent.</p></div><div class="lade-voet"><button class="btn" data-ladeweg>Annuleren</button><button class="btn p" data-act="status-ok">Opslaan</button></div>');
}
function ladeLid(){
 lade(ladeKop('Collega toevoegen')+'<div class="lade-in"><label class="veld"><span>Naam</span><input type="text" name="naam" placeholder="Voor- en achternaam"></label><label class="veld"><span>E-mailadres</span><input type="email" name="mail" placeholder="naam@bedrijf.nl"></label><div class="veld"><span>Laat overgaan op</span><div class="wie-lijst">'+D.nummers.map(function(n,i){return '<label class="chk"><input type="checkbox" name="nr-'+n.id+'"'+(i===0?' checked':'')+'><span><b style="font-weight:600">'+esc(n.naam)+'</b> <span class="mute small">'+n.nr+'</span></span></label>'}).join('')+'</div></div><div class="lbl-rij"><span>Rechten</span><div class="seg" data-seg="rol"><button type="button" aria-pressed="true">Gebruiker</button><button type="button" aria-pressed="false">Beheerder</button></div></div><p class="mute small">Je collega krijgt een mail met een link om de app te installeren. Vanaf dat moment kost het '+eur(PRIJS.zaak)+' per maand extra.</p></div><div class="lade-voet"><button class="btn" data-ladeweg>Annuleren</button><button class="btn p" data-act="lid-ok">Uitnodiging sturen</button></div>');
}
var NN={soort:'nieuw',regio:'076'};
var REGIO=[['076','Breda'],['013','Tilburg'],['0165','Roosendaal'],['010','Rotterdam'],['020','Amsterdam'],['030','Utrecht'],['040','Eindhoven']];
function vrijeNummers(nn){var b={'076':['204 31 26','204 31 40','204 32 00','204 35 55'],'013':['207 18 30','207 18 44','207 19 00','207 20 20'],'0165':['72 40 18','72 40 31','72 41 00','72 44 44'],'010':['307 52 10','307 52 66','307 53 00','307 55 50'],'020':['308 91 24','308 91 70','308 92 00','308 95 95'],'030':['207 64 12','207 64 38','207 65 00','207 66 66'],'040':['209 37 15','209 37 42','209 38 00','209 39 39']}[nn];return b.map(function(x){return nn+' '+x})}
function ladeNummer(mee){
 if(mee)NN.soort='mee';
 var body=NN.soort==='nieuw'?
  '<label class="veld"><span>Netnummer</span><select name="regio">'+REGIO.map(function(r){return '<option value="'+r[0]+'"'+(NN.regio===r[0]?' selected':'')+'>'+r[1]+' ('+r[0]+')</option>'}).join('')+'</select></label><div class="veld"><span>Kies een nummer</span><div class="nr-keus">'+vrijeNummers(NN.regio).map(function(x,i){return '<label><input type="radio" name="nr" value="'+x+'"'+(i===0?' checked':'')+'><span>'+x+'</span></label>'}).join('')+'</div></div><label class="veld"><span>Naam voor dit nummer</span><input type="text" name="naam" placeholder="Bijv. Bestellijn of Service"></label><p class="mute small">Het nummer werkt direct en gaat in eerste instantie over bij jou. Kost '+eur(PRIJS.extraNr)+' per maand.</p>':
  '<label class="veld"><span>Welk nummer wil je meenemen?</span><input type="tel" name="oud" placeholder="Bijv. 076 123 45 67"></label><label class="veld"><span>Huidige aanbieder</span><input type="text" name="aanbieder" placeholder="Bij wie zit het nu?"></label><label class="veld"><span>Wanneer overzetten?</span><select name="wanneer"><option>Zo snel mogelijk</option><option>Op een vaste datum</option></select></label><label class="veld"><span>Naam voor dit nummer</span><input type="text" name="naam" placeholder="Bijv. Hoofdnummer"></label><p class="mute small">Je nummer blijft gewoon werken tot het over is. Je oude abonnement voor dit nummer stopt bij de overstap.</p>';
 lade(ladeKop('Nummer erbij')+'<div class="lade-in"><div class="seg" id="nn-seg"><button type="button" data-v="nieuw" aria-pressed="'+(NN.soort==='nieuw')+'">Nieuw nummer</button><button type="button" data-v="mee" aria-pressed="'+(NN.soort==='mee')+'">Bestaand meenemen</button></div>'+body+'</div><div class="lade-voet"><button class="btn" data-ladeweg>Annuleren</button><button class="btn p" data-act="nr-ok">'+(NN.soort==='nieuw'?'Nummer nemen':'Overstap aanvragen')+'</button></div>');
}

/* toast */
var tt;function toast(t){var e=$('#toast');$('span',e).textContent=t;e.classList.add('ja');clearTimeout(tt);tt=setTimeout(function(){e.classList.remove('ja')},2400)}

/* router */
function teken(){
 var h=(location.hash||'#overzicht').slice(1).split('/'),v=h[0],m=$('#main');
 var act=v==='nummer'?'nummers':v==='start'?'overzicht':v;
 shell(act);
 m.innerHTML=v==='nummers'?vNummers():v==='nummer'?vNummer(h[1]):v==='gesprekken'?vGesprekken():v==='team'?vTeam():v==='abonnement'?vAbonnement():v==='start'?vStart():vOverzicht();
 if(v==='nummer'&&$('#route'))simuleer();
}
var vorige='';
window.addEventListener('hashchange',function(){ladeDicht();var h=location.hash;if(h.split('/')[0]!==vorige.split('/')[0]||h!==vorige){if(!/^#nummer/.test(h))open=null;}vorige=h;teken();window.scrollTo(0,0)});

/* klikken */
var speelt=null;
document.addEventListener('click',function(e){
 var t=e.target.closest('button,a,[data-open]');if(!t)return;
 var d=t.dataset;
 if(d.ladeweg!==undefined){ladeDicht();return}
 if(t.id==='ik-knop'||t.id==='ik-knop-m'){ladeStatus();return}
 if(d.demo){D=d.demo==='nieuw'?maakNieuw():maakVol();$$('#demo button').forEach(function(b){b.setAttribute('aria-pressed',b===t)});open=null;if(location.hash===(d.demo==='nieuw'?'#start':'#overzicht'))teken();else location.hash=d.demo==='nieuw'?'#start':'#overzicht';return}
 if(d.openblok){open=d.openblok;return}
 if(d.act){
  var a=d.act;
  if(a==='dicht'){api.zetDicht(true).then(function(){teken();toast('Je nummers staan op dicht')})}
  if(a==='open'){api.zetDicht(false).then(function(){teken();toast('Je bent weer bereikbaar')})}
  if(a==='nieuwlid'){e.preventDefault();ladeLid()}
  if(a==='nrerbij'){NN.soort='nieuw';ladeNummer()}
  if(a==='nrerbij-mee'){ladeNummer(true)}
  if(a==='jaar'){e.preventDefault();toast('Overstappen op jaarbetaling kan per 1 januari')}
  if(a==='status-ok'){var s=($('#lade [name=st]:checked')||{}).value,tot=$('#lade [name=tot]').value;api.zetStatus(D.ik,s,s==='beschikbaar'?'':tot).then(function(){ladeDicht();teken();toast('Status aangepast')})}
  if(a==='lid-ok'){
   var nm=$('#lade [name=naam]').value.trim(),ml=$('#lade [name=mail]').value.trim();
   if(!nm||!/.+@.+\..+/.test(ml)){toast('Vul een naam en e-mailadres in');return}
   var id='p'+Date.now(),kort=nm.split(/\s+/).map(function(w){return w[0]}).filter(function(c){return c&&c===c.toUpperCase()}).slice(0,2).join('')||nm.slice(0,2).toUpperCase();
   var kl=['#7a5ab5','#c0477a','#2c8a9e'][D.team.length%3];
   api.nodigUit({id:id,naam:nm,kort:kort,kleur:kl,rol:($('#lade [data-seg=rol] [aria-pressed=true]')||{}).textContent||'Gebruiker',status:'uitgenodigd',toestellen:['mob']}).then(function(){
    D.nummers.forEach(function(n){if($('#lade [name="nr-'+n.id+'"]').checked)n.route.overgaan.wie.push(id)});
    ladeDicht();teken();toast('Uitnodiging verstuurd naar '+nm.split(' ')[0])});
  }
  if(a==='nr-ok'){
   var naam=$('#lade [name=naam]').value.trim();
   if(NN.soort==='nieuw'){var nr=$('#lade [name=nr]:checked').value;api.nummerErbij({id:'n'+Date.now(),nr:nr,naam:naam||'Extra nummer',route:standaardRoute([D.ik],D.bedrijf)}).then(function(){ladeDicht();teken();toast(nr+' is klaar voor gebruik')})}
   else{var oud=$('#lade [name=oud]').value.trim();if(!oud){toast('Vul het nummer in dat je wilt meenemen');return}api.nummerErbij({id:'n'+Date.now(),nr:oud,naam:naam||'Meegenomen nummer',overstap:'verwacht binnen 5 werkdagen',route:standaardRoute([D.ik],D.bedrijf)}).then(function(){ladeDicht();location.hash='#nummers';teken();toast('Overstap aangevraagd')})}
  }
  return;
 }
 if(d.klap!==undefined){open=d.klap&&open!==d.klap?d.klap:null;var y=window.scrollY;teken();window.scrollTo(0,y);return}
 if(d.bewaar!==undefined){bewaarBlok(t.closest('[data-blok]').dataset.blok);return}
 if(d.luister!==undefined){toast('Speelt af');return}
 if(d.kopieer!==undefined){var b=t.closest('.edit'),v=$('[name=v-ma]',b).value,w=$('[name=t-ma]',b).value,o=$('[name=o-ma]',b).checked;['di','wo','do','vr'].forEach(function(x){$('[name=v-'+x+']',b).value=v;$('[name=t-'+x+']',b).value=w;$('[name=o-'+x+']',b).checked=o;$('[data-dag='+x+']',b).classList.toggle('x',!o)});return}
 if(d.uitz!==undefined){var inp=$('[name=uitz]',t.closest('.edit'));if(!inp.value.trim())return;var n=nummer($('#route').dataset.nr);n.route.uitz.push({wanneer:inp.value.trim(),wat:'Dicht'});teken();toast('Uitzondering toegevoegd');return}
 if(d.weg!==undefined){var n2=nummer($('#route').dataset.nr);n2.route.uitz.splice(+d.weg,1);teken();return}
 if(d.optie!==undefined){var n3=nummer($('#route').dataset.nr),op=n3.route.menu.opties;if(op.length>=9)return;op.push({toets:op.length+1,label:'',naar:'iedereen'});teken();return}
 if(d.optieweg!==undefined){var n4=nummer($('#route').dataset.nr);n4.route.menu.opties.splice(+d.optieweg,1);n4.route.menu.opties.forEach(function(o,i){o.toets=i+1});teken();return}
 if(t.closest('[data-seg]')&&t.tagName==='BUTTON'){$$('button',t.parentNode).forEach(function(x){x.setAttribute('aria-pressed',x===t)});return}
 if(t.closest('#t-dag')){T.dag=+d.d;$$('#t-dag button').forEach(function(x){x.setAttribute('aria-pressed',x===t)});simuleer();return}
 if(t.closest('#g-seg')){F.soort=d.s;teken();return}
 if(t.closest('#nn-seg')){NN.soort=d.v;ladeNummer();return}
 if(d.bel){var g=D.gesprekken.find(function(x){return x.id===+d.bel});toast('Bellen naar '+(g.naam||g.nr)+' via de app');return}
 if(d.klaar){api.afgehandeld(+d.klaar).then(function(){teken();toast('Afgehandeld')});return}
 if(d.speel){var id=+d.speel,golf=$('[data-golf="'+id+'"]',t.parentNode),bars=$$('i',golf);
  if(speelt&&speelt.id===id){clearInterval(speelt.iv);speelt=null;t.innerHTML=ico('play');return}
  if(speelt){clearInterval(speelt.iv)}
  var k=0;t.innerHTML=ico('pauze');bars.forEach(function(x){x.classList.remove('af')});
  speelt={id:id,iv:setInterval(function(){if(k<bars.length){bars[k++].classList.add('af')}else{clearInterval(speelt.iv);speelt=null;t.innerHTML=ico('play');var g2=D.gesprekken.find(function(x){return x.id===id});if(g2&&g2.nieuw){g2.nieuw=false;shell(location.hash.indexOf('gesprekken')>=0?'gesprekken':'overzicht')}}},120)};return}
 if(d.pdf){toast('Factuur '+d.pdf+' wordt gedownload');return}
 if(d.winkel!==undefined){toast('Opent de app-winkel');return}
 if(d.open&&!e.target.closest('.det')){var gid=+d.open;F.open=F.open===gid?null:gid;teken();return}
});
document.addEventListener('input',function(e){
 var t=e.target;
 if(t.id==='t-min'){T.min=+t.value;$('#t-tijd').textContent=tijd(T.min);simuleer()}
 if(t.id==='g-zoek'){F.q=t.value;var pos=t.selectionStart;teken();var z=$('#g-zoek');z.focus();z.setSelectionRange(pos,pos)}
});
document.addEventListener('change',function(e){
 var t=e.target;
 if(t.id==='t-bezet'){T.bezet=t.checked;simuleer()}
 if(t.id==='t-toets'){T.toets=t.value;simuleer()}
 if(t.name&&/^o-/.test(t.name)){t.closest('.tijd').classList.toggle('x',!t.checked)}
 if(t.name==='regio'){NN.regio=t.value;ladeNummer()}
});
$('#lade-bg').addEventListener('click',ladeDicht);
document.addEventListener('keydown',function(e){if(e.key==='Escape')ladeDicht()});
api.laad().then(teken);
})();
