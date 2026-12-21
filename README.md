# Spotifuj — slobodni radio

Internet radio koji pušta samo slobodnu, copyleft muziku (CC BY-SA). Bez servera, bez reklama, bez praćenja.

## Kako radi

- Sajt je obična statična stranica: `index.html` + `playlist.js`.
- Muzika se pušta direktno sa Internet Archive-a, ništa ne hostujemo sami.
- Svaki slušalac dobija svoju nasumičnu plejlistu: sajt pretražuje kolekciju Netlabels na Internet Archive-u, uzima samo izdanja pod CC BY, CC BY-SA ili CC0 i pušta po dve nasumične pesme sa svakog.
- `logo.svg` je logo (crveni krug sa tri vijugava talasa); koristi se i kao ikonica u tabu pregledača.
- `playlist.js` je rezervna plejlista koja se pušta ako pretraga Internet Archive-a ne radi.
- Ako neka pesma ne može da se učita, plejer prelazi na sledeću.
- Slušalac može da izabere žanr (Ambijent, Elektronika, Hip-hop…). Izbor se pamti u pregledaču. Žanr se traži po oznakama (subject) izdanja na Internet Archive-u; spisak oznaka za svaki žanr je u `GENRES` na vrhu skripte u `index.html`. Rezervna plejlista nema žanrove.
- Isti izvođač ne svira dvaput zaredom: između dve njegove pesme uvek prođu bar dve pesme drugih izvođača. Ista pesma se ne pušta dvaput.

## Isprobavanje

Otvorite `index.html` u pregledaču (dvoklik). Za muziku je potreban internet.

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

- `CONTACT` — adresa na koju izvođači šalju muziku (sada je privremena `radio@spotifuj.rs`).
- `COLLECTION` — Internet Archive kolekcija iz koje se bira muzika (sada `netlabels`).
- `POOL_PAGES` — koliko najslušanijih izdanja ulazi u izbor (× 100).
- `GENRES` — spisak žanrova i oznaka po kojima se traže.

## Objavljivanje na vašem domenu (besplatno)

**Cloudflare Pages:** dash.cloudflare.com → Workers & Pages → Create → Pages → Upload assets → prevucite ovu fasciklu. Zatim Custom domains → dodajte svoj domen.

**GitHub Pages:** napravite repozitorijum, ubacite fajlove, Settings → Pages → Deploy from branch `main`. Za domen dodajte fajl `CNAME` sa imenom domena i kod registrara napravite CNAME zapis ka `<korisnik>.github.io`.

## Licenca

Kod sajta: slobodan (predlog: GPL-3.0 ili MIT). Muzika: svaka pesma nosi licencu svog autora, navedenu u plejeru.
