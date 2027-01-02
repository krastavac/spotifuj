# Generates playlist.js from a hand-checked track list (Internet Archive, CC BY-SA).
import json, random
A = {
 "badpanda023": ("Psykbryt / Vilse (Bad Panda)", "https://creativecommons.org/licenses/by-sa/3.0/", ""),
 "MNF033_AFM--Sometimes_EP": ("Sometimes EP", "https://creativecommons.org/licenses/by-sa/4.0/", "Eksperimentalno, tehno"),
 "dmitriy-samoylenko-life-we-dance": ("The Life We Dance", "https://creativecommons.org/licenses/by-sa/3.0/", "Ambijent, džez"),
 "RAR005_Derek_Scott_Tomorrow_EP": ("Tomorrow EP", "https://creativecommons.org/licenses/by-sa/2.5/", "Tehno, haus i dens"),
 "alma-sententia": ("Sententia", "https://creativecommons.org/licenses/by-sa/3.0/", "Ambijent, lo-fi i čilaut"),
 "ConcordantOpposition": ("Concordant Opposition", "https://creativecommons.org/licenses/by-sa/3.0/", "Rok i indi"),
 "EastCoastCoalition": ("East Coast Coalition", "https://creativecommons.org/licenses/by-sa/3.0/", ""),
 "GoodCopBadCop-robotbody": ("Who Are You Who Slips Into My Robot Body?", "https://creativecommons.org/licenses/by-sa/1.0/", "Eksperimentalno"),
}
T = """badpanda023|Ep1-Slutet-Tuner.mp3|Tuner|Slutet|282.73
badpanda023|Ep3-Slutet-Vilse.mp3|Vilse|Slutet|392.88
badpanda023|Ep4-Slutet-501028-4072-hjartslag.mp3|Hjärtslag|Slutet|259.09
badpanda023|Slutet-01-Psykbryt.mp3|Psykbryt|Slutet|527.57
badpanda023|SplitEp-01-K0ng-BreatheInBreatheOut.mp3|Breathe In, Breathe Out|k0NG|269.35
badpanda023|SplitEp-02-K0ng-AnotherSunday.mp3|Another Sunday|k0NG|191.32
badpanda023|SplitEp-04-Slutet-Slutsymfoni.mp3|Slutsymfoni|Slutet|488.91
MNF033_AFM--Sometimes_EP|01_AFM_-_Kerfuffle.mp3|Kerfuffle|AFM|408.19
MNF033_AFM--Sometimes_EP|02_AFM_-_Sometimes.mp3|Sometimes|AFM|424.44
MNF033_AFM--Sometimes_EP|03_AFM_-_Shukaku.mp3|Shukaku|AFM|411.69
MNF033_AFM--Sometimes_EP|04_AFM_-_Black_Strings.mp3|Black Strings|AFM|449.33
MNF033_AFM--Sometimes_EP|09_AFM_-_Sometimes_Dsum_Remix.mp3|Sometimes (Dsum Remix)|AFM|394.48
dmitriy-samoylenko-life-we-dance|01.Holding Together.mp3|Holding Together|Dmitriy Samoylenko|256.55
dmitriy-samoylenko-life-we-dance|02.Pattern One.mp3|Pattern One|Dmitriy Samoylenko|334.03
dmitriy-samoylenko-life-we-dance|03.Simple Day as a Miracle.mp3|Simple Day as a Miracle|Dmitriy Samoylenko|360.05
dmitriy-samoylenko-life-we-dance|04.Seven Sleeping Dogs.mp3|Seven Sleeping Dogs|Dmitriy Samoylenko|322.04
dmitriy-samoylenko-life-we-dance|06.Solar Drift.mp3|Solar Drift|Dmitriy Samoylenko|671.06
dmitriy-samoylenko-life-we-dance|08.Some Kind of an EWI World.mp3|Some Kind of an EWI World|Dmitriy Samoylenko|370.08
RAR005_Derek_Scott_Tomorrow_EP|RAR005_01_Derek_Scott_Tomorrow_EP_ultra_hd.mp3|Ultra HD|Derek Scott|254.53
RAR005_Derek_Scott_Tomorrow_EP|RAR005_02_Derek_Scott_Tomorrow_EP_autodrive.mp3|Autodrive|Derek Scott|232.9
RAR005_Derek_Scott_Tomorrow_EP|RAR005_03_Derek_Scott_Tomorrow_EP_2055.mp3|2055|Derek Scott|225.54
alma-sententia|01.Forest Pleasure.mp3|Forest Pleasure|AlmA|245.39
alma-sententia|02.Morning Has Come.mp3|Morning Has Come|AlmA|254.48
alma-sententia|04.Between the Evening and the Night.mp3|Between the Evening and the Night|AlmA|210.1
alma-sententia|06.Returning to the Sea Coast.mp3|Returning to the Sea Coast|AlmA|261.41
alma-sententia|07.Stars are Shining Now.mp3|Stars are Shining Now|AlmA|344.06
alma-sententia|09.Endless Universe.mp3|Endless Universe|AlmA|180.77
ConcordantOpposition|CO2FeatValdo.mp3|CO2 feat. Valdo|NoiseCollector|284.62
ConcordantOpposition|CirlcesOfMadness.mp3|Circles of Madness|NoiseCollector|263.83
ConcordantOpposition|ConcordantOppostion.mp3|Concordant Opposition|NoiseCollector|283.89
ConcordantOpposition|Elevation.mp3|Elevation|NoiseCollector|227.52
ConcordantOpposition|PrecognitionAfterImage.mp3|Precognition After Image|NoiseCollector|249.93
ConcordantOpposition|TravellingExistence.mp3|Travelling Existence|NoiseCollector|258.76
ConcordantOpposition|WindsOfEuphoria.mp3|Winds of Euphoria|NoiseCollector|130.66
EastCoastCoalition|ChillsValdo.mp3|Chills (Valdo)|NoiseCollector|328.51
EastCoastCoalition|Tripped.mp3|Tripped|NoiseCollector|379.42
EastCoastCoalition|WeiderpolkaFunk.mp3|Weiderpolka Funk|NoiseCollector|474.14
GoodCopBadCop-robotbody|01-theme_from_good_cop_bad.mp3|Theme From… Good Cop Bad Cop|Good Cop Bad Cop|87.77
GoodCopBadCop-robotbody|02-not_a_love_story.mp3|Not a Love Story|Good Cop Bad Cop|335.61
GoodCopBadCop-robotbody|03-late_night_black_lace_stat.mp3|Late Night Black Lace Station|Good Cop Bad Cop|207.85
GoodCopBadCop-robotbody|04-syrinx.mp3|Syrinx|Good Cop Bad Cop|145.37
GoodCopBadCop-robotbody|07-the_priest_and_the_matador.mp3|The Priest and the Matador|Good Cop Bad Cop|259.19
GoodCopBadCop-robotbody|10-trois_gymnopedies_cynoceph.mp3|Trois Gymnopédies Cynocéphales|Good Cop Bad Cop|410.54
GoodCopBadCop-robotbody|14-who_are_you_who_slips_into.mp3|Who Are You Who Slips Into My Robot Body?|Good Cop Bad Cop|387.84"""
rows=[]
for l in T.splitlines():
    i,f,t,a,d=l.split("|"); al,lic,g=A[i]
    rows.append(dict(item=i,file=f,title=t,artist=a,album=al,genre=g,len=float(d),license="CC BY-SA",licenseUrl=lic))
# Spread artists apart: deterministic shuffle, then avoid same artist back-to-back.
random.seed(7); random.shuffle(rows)
out=[]
while rows:
    k=next((j for j,r in enumerate(rows) if not out or r["artist"]!=out[-1]["artist"]),0)
    out.append(rows.pop(k))
js = "// Plejlista radija. Da dodate pesmu, dodajte jedan red u ovaj niz.\n// item = Internet Archive identifikator, file = ime mp3 fajla, len = trajanje u sekundama, genre = žanr koji se ispisuje pored pesme.\nwindow.TRACKS = [\n" + ",\n".join("  "+json.dumps(r,ensure_ascii=False) for r in out) + "\n];\n"
open("/home/claude/spotifuj/playlist.js","w").write(js)
print(len(out), "pesama,", round(sum(r["len"] for r in out)/3600,2), "sati")
