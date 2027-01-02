# Spotifuj — slobodni radio

Internet radio koji pušta slobodnu, copyleft muziku (CC BY-SA). Bez servera, bez reklama, bez praćenja.

## Kako radi

- Sajt je obična statična stranica: `index.html` + `playlist.js`. Font Archivo (licenca OFL) je u `fonts/`, pa pregledač ne kontaktira Google.
- Muzika se pušta direktno sa Internet Archive-a, ništa ne hostujemo sami.
- Svaki slušalac dobija svoju nasumičnu plejlistu: sajt pretražuje kolekcije Netlabels i Jamendo (`jamendo-albums`) na Internet Archive-u, uzima samo izdanja pod CC BY, CC BY-SA ili CC0 (NC i ND važe samo za izvođače koji se sami prijave: upisani su u `HOME` ili `AI`, izdanje je u `ODOBRENA` ili ima oznaku `spotifuj`) i pušta po dve nasumične pesme sa svakog.
- `logo.svg` je logo (kaseta koja se plazi: kalemovi su oči, a traka je jezik); koristi se i kao ikonica u tabu pregledača.
- `playlist.js` je rezervna plejlista koja se pušta ako pretraga Internet Archive-a ne radi ili ne odgovori za 8 sekundi (`WAIT_SECONDS`). U njemu je i spisak pesama za žanr Domaćica (`HOME_TRACKS`), da taj žanr krene odmah.
- Pesma koja svira se preuzima cela, a čim stigne, unapred se preuzima i sledeća, pa između njih nema pauze i kratak prekid veze se ne čuje. Ako se red promeni (drugi žanr, dislajk, klik na pesmu), preuzima se nova sledeća. U memoriji stoji najviše oko 30 MB po pesmi (`MAX_TAPE`).
- Kad veza pukne, preuzimanje se nastavlja od istog mesta. Na sporoj vezi plejer jednom sačeka da skupi zalihu (`REFILL`), umesto da secka.
- Ako nova pesma ne može da se učita ili 10 sekundi stoji u mestu, plejer prelazi na sledeću. Pesma koja je već svirala, ili čiji podaci ipak stižu, dobija 45 sekundi. Radio nikad ne stane sam: bez interneta čeka i nastavlja čim se veza vrati.
- Sajt sam preuzima mp3 i predaje ga plejeru deo po deo (MediaSource), jer običan `<audio>` sa adresom Internet Archive-a ume da ostane na 0:00. Gde pregledač to ne podržava (iPhone, Firefox), prva pesma ide preko obične adrese, a sledeće iz memorije ako su stigle cele.
- Naslovna strana je kaseta koja svira: pesma piše na nalepnici, traka se s levog kalema odmotava na desni kako pesma odmiče, a oči su dugmad: levo pušta i pauzira, desno prelazi na sledeću pesmu. Usta su vremenska linija. Na isplaženom jeziku su deljenje, jačina (osim na iPhone-u, gde je menjaju samo dugmad telefona) i plejlista. Pored nje su žanrovi, nacrtani kao male kasete, i razgovor slušalaca, nacrtan kao papirni omot kasete na koji se upisuju poruke.
- „Uber sexy mod“ je ista kaseta u mraku, preko celog ekrana: dimljeno staklo ispred crvene svile (WebGL), poluzatvorene oči koje trepnu i traka koja gori dokle je pesma stigla. Kad se miš smiri, dugmad nestanu, a dok muzika svira ekran se ne gasi. Izlazi se na X u ćošku ili tasterom Esc.
- Uz pesmu koja svira i uz one koje slede piše i žanr, najviše dva. Čita se iz oznaka izdanja, po spisku `GENRES`, a izabrani žanr ide prvi; kad nijedna oznaka ne odgovara, ne piše ništa.
- Klik na pesmu u „Sledeće na traci“ pušta je odmah. Ostale ostaju na traci i idu posle nje.
- Premotavanje namerno ne postoji.
- Dugme „Podeli“ daje link ka pesmi koja svira: `?pesma=<izdanje na Internet Archive-u>/<oznaka fajla>`. Ko ga otvori vidi tu pesmu, a posle nje kreće njegova plejlista. Na telefonu se otvara sistemski meni za deljenje, na računaru mali meni na sajtu. Signal ne prima gotovu poruku preko linka, pa se tu pesma kopira i samo se otvori njegov prozor (`sgnl://show-window`). Važe samo pesme sa slobodnom licencom iz istih kolekcija ili iz rezervne plejliste.
- U razgovoru dugme „Pesma koja svira“ ubacuje isti takav link. Klik na njega pušta tu pesmu odmah, u plejeru na istoj strani; posle nje se nastavlja plejlista. Ostali linkovi se otvaraju u novom tabu.
- Stranica „Šta sam slušao?“ pokazuje sve što je slušalac čuo, grupisano po izvođaču, sa omotom izdanja i deljenjem svake pesme. Klik na pesmu je pušta u plejeru, a posle nje se nastavlja plejlista; pesma puštena sa spiska ostaje na svom mestu. Spisak (najviše 300 pesama) čuva se samo u pregledaču i može da se obriše. Uz svaku pesmu piše žanr, a ispod imena izvođača stoje godine i broj izdanja; na „više“ su opis, izdavač i broj preuzimanja. Ti podaci se uzimaju sa Internet Archive-a tek kad izvođač dođe na ekran i pamte se 30 dana; izdanja kolekcije Netlabels sa manje od 150 preuzimanja (`RARE`) imaju traku „Retko“.
- Srce u plejeru i pored svake pesme pravi favorite. Lista stoji na vrhu stranice „Šta sam slušao?“ i čuva se samo u pregledaču (`spotifujFavoriti`), bez naloga i servera, odvojeno od spiska slušanih pesama. Pregledač može da je obriše (Safari posle sedam dana korišćenja bez posete sajtu), pa može da se sačuva kao fajl i vrati, i na drugom uređaju. Vraćanje dodaje pesme, ne briše postojeće.
- Palac dole u plejeru i pored svake pesme na stranici „Šta sam slušao?“ je dislajk: radio tu pesmu tom slušaocu više ne bira (a ako baš svira, odmah je preskače), ni u jednom žanru, ni sa drugog izdanja. Čuva se kao i favoriti, samo u pregledaču (`spotifujDislajkovi`), i ide u isti fajl. Spisak je na dnu stranice „Šta sam slušao?“, gde dislajk može da se skine. Klik na samu pesmu ili podeljen link je i dalje pušta.
- Stranica „Nahrani kasetu“ je kaseta iz logoa u velikom: forma je njen jezik, oči gledaju u polje koje se popunjava, a kad muzika stigne, kaseta uvuče jezik.
- Slušalac može da izabere žanr (Ambijent, Elektronika, Hip-hop…). Izbor se pamti u pregledaču. Žanr se traži po oznakama (subject) izdanja na Internet Archive-u; spisak oznaka za svaki žanr je u `GENRES` na vrhu skripte u `index.html`. Prvih petnaest sa spiska su male kasete, a ostali su u meniju „Još žanrova“. Rezervna plejlista nema žanrove.
- Žanr „Domaćica“ su domaći bendovi, za sada Ne Tamo. Njihova izdanja se nalaze na Internet Archive-u po oznaci `domaćica` i imenu iz spiska `HOME`, pa se novo izdanje pojavi samo. Iste pesme se mešaju i u „Sve“, „Rok i indi“ i „Fank i soul“ (`home: true` u `GENRES`). Domaće i odobrene pesme (vidi „Pesme preko oznake spotifuj“) su zajedno otprilike svaka deseta. U Domaćici isti izvođač sme da ide zaredom, a kad se sve pesme izvrte, kreću ispočetka.
- Žanr „AI ’zika“ su izvođači čiju muziku pravi veštačka inteligencija, za sada Multiversum Mind. Sajt sam nalazi sva njihova izdanja po imenu iz spiska `AI`. Te pesme sviraju samo tu, ni uz oznaku `spotifuj` ni uz odobrenje ne ulaze u ostale žanrove.
- Isti izvođač ne svira dvaput zaredom, osim u žanrovima Domaćica, Sveže i AI ’zika: između dve njegove pesme uvek prođu bar dve pesme drugih izvođača. Ista pesma se ne pušta dvaput.
- Za pretraživače: `slobodna-muzika/` je obična strana sa svojom adresom i stilom u `strana.css`. Ako dodaš još neku takvu, upiši je i u `sitemap.xml`. Početna namerno nema `og:url` ni upisan `canonical` (dodaje ga skripta), inače bi Facebook link ka pesmi pretvorio u link ka početnoj. Fajl sa dugim imenom od slova i brojeva je ključ za IndexNow, kojim se Bing-u javlja da je nešto promenjeno.
- Promena žanra ne prekida pesmu koja svira: ona ide do kraja (ili dok slušalac ne pritisne „Sledeća“), a novi žanr kreće od sledeće.

## Isprobavanje

Otvorite `index.html` u pregledaču (dvoklik). Za muziku je potreban internet.

## Pesme preko oznake spotifuj

Ko na Internet Archive postavi svoju muziku pod bilo kojom Creative Commons licencom i doda joj oznaku (Subject Tags) `spotifuj`, svira u žanru „Sveže“ čim arhiva uvrsti izdanje u pretragu. Žanr se ne vidi dok nema nijedne takve pesme. Kad se sveže pesme izvrte, u njemu ide sve ostalo.

O ostatku odlučuje `izdanja.js`. U njega se lepe linkovi, sa Archive.org ili iz dugmeta „Podeli“, i važe za celo izdanje:

- `ODOBRENA`: svira i u „Sve“, u žanrovima čiju oznaku ima (`rock`, ali i `rok`) i, uz oznaku `domaćica`, u Domaćici. Radi i za izdanja bez oznake `spotifuj`.
- `SKLONJENA`: ne svira nigde, ni preko podeljenog linka. Jača je od odobrenja.

Ako je `izdanja.js` pokvaren, oznaka `spotifuj` ne važi dok se ne popravi, da se sklonjeno izdanje ne bi vratilo.

## Dodavanje pesme u rezervnu plejlistu

U `playlist.js` dodajte jedan red:

```js
{"item": "identifikator-sa-archive-org", "file": "ime-fajla.mp3", "title": "Naslov", "artist": "Izvođač", "album": "Album", "len": 245.3, "license": "CC BY-SA", "licenseUrl": "https://creativecommons.org/licenses/by-sa/4.0/"},
```

- `item` je deo adrese posle `archive.org/details/`.
- `file` i `len` (trajanje u sekundama) nalaze se na `https://archive.org/metadata/<item>` u listi `files`.
- Uzimajte samo izdanja čija licenca je CC BY ili CC BY-SA (bez „NC“ i bez obrada tuđih pesama).

`tools/make_playlist.py` je skripta kojom je napravljena prva plejlista; može i ručno.

## Podešavanja

Na vrhu skripte u `index.html`:

- `SERVER` — adresa fascikle sa PHP skriptama za razgovor i slanje muzike.
- `SITE` — adresa sajta u linkovima ka pesmama; promenite je ako radio stavljate na svoj domen.
- `COLLECTION` — Internet Archive kolekcije iz kojih se bira muzika (sada `netlabels` i `jamendo-albums`).
- `HOME` — domaći bendovi i strana na koju vodi ime svakog. Za novi bend dodajte red, a izdanju na Internet Archive-u oznaku `domaćica` i Creative Commons licencu.
- `AI` — izvođači za žanr „AI ’zika“ i strana na koju vodi ime svakog. Ime mora biti isto kao „Creator“ na Internet Archive-u.
- `HOME_EVERY` — na koliko izdanja dođe jedna domaća ili odobrena pesma u ostalim žanrovima.
- `FRESH_TAG`, `FRESH_MAX` — oznaka za žanr „Sveže“ i koliko najnovijih izdanja ulazi u njega.
- `POOL_PAGES` — koliko izdanja najviše ulazi u izbor (× 100). Internet Archive ne daje više od 100 stranica.
- `GENRES` — spisak žanrova i oznaka po kojima se traže, redom kojim se prikazuju.
- `TOP_GENRES` — koliko prvih žanrova sa spiska (računajući i „Sve“) se prikazuje kao male kasete; ostali idu u meni „Još žanrova“. Na telefonu i ekranima užim od 960 piksela svi žanrovi su u jednom meniju na vrhu.

## Server (razgovor i slanje muzike)

Fajlovi iz `server/spotifuj-chat/` idu na PHP hosting. `chat.php` čuva razgovor, a `muzika.php` šalje formu „Nahrani kasetu“ na mejl.

Na serveru kopirajte `config.sample.php` u `config.php` i upišite adresu primaoca i nasumičan niz. `config.php` je u `.gitignore`: adresa se ne objavljuje. Isto tako, prave vrednosti `ADMIN_KEY` i `SALT` za `chat.php` postoje samo na serveru.

## Objavljivanje na vašem domenu (besplatno)

**Cloudflare Pages:** dash.cloudflare.com → Workers & Pages → Create → Pages → Upload assets → prevucite ovu fasciklu. Zatim Custom domains → dodajte svoj domen.

**GitHub Pages:** napravite repozitorijum, ubacite fajlove, Settings → Pages → Deploy from branch `main`. Za domen dodajte fajl `CNAME` sa imenom domena i kod registrara napravite CNAME zapis ka `<korisnik>.github.io`.

## Licenca

Kod sajta: MIT (vidi `LICENSE`). Fontovi: OFL (vidi `fonts/`). Muzika: svaka pesma nosi licencu svog autora, navedenu u plejeru.
