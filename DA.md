# DA — Mathurin Mollier (MOTE / portfolio)

Direction artistique commune à **MOTE**, **motefx.com**, **le portfolio** et **la refonte de Dodge la Cathédrale**, écrite pour être appliquée telle quelle à un nouveau projet (site, appli, jeu, outil).

- Les valeurs viennent du code : `trames/src/styles.css` (MOTE) et `portfolio/scss/abstracts/_variables.scss` (portfolio). Si ce fichier et le code ne sont pas d'accord, c'est le code qui fait foi.
- La version détaillée propre au portfolio (vitrine, cachet, particules…) est dans `portfolio/DA.md`.
- Fichier perso : ne pas citer d'inspirations dans un projet publié.

Le document est en trois couches :
1. **Le socle** (sections 1 à 9) — obligatoire, c'est ce qui rend un projet reconnaissable.
2. **Les gabarits** (section 10) — choisir celui qui colle au projet.
3. **Les signatures** (section 11) — optionnelles, une ou deux maximum par projet.

---

## 1. L'idée en une phrase

Une interface qui ressemble à un **outil de travail imprimé** : du blanc, du noir, une seule linéale en petites capitales, des filets d'un pixel, des numéros partout, et **l'image (ou le contenu) comme seul élément plein de l'écran**.

Les quatre règles qui priment sur tout :

1. **Pas de couleur dans l'interface.** La couleur n'arrive que par le contenu (images, vidéos, rendu 3D, coloration du code).
2. **Une seule taille d'interface : 11 px en capitales.** Tout ce qui n'est ni un titre ni un paragraphe est en 11 px capitales.
3. **Aucun décor gratuit.** Pas d'arrondi, pas d'ombre, pas de dégradé, pas d'icône dessinée, pas de cadre autour des blocs. On sépare avec de l'espace, sinon avec un filet de 1 px.
4. **Tout est numéroté.** Sections, éléments, panneaux, étapes : le numéro remplace l'icône et donne l'ordre de lecture.

---

## 2. Couleurs

Deux thèmes. **Le sombre est l'inverse exact du clair** : on n'invente aucune couleur pour le mode sombre.

Deux variantes de fond selon le type de projet :
- **Outil / appli** (MOTE) : fond blanc pur, plus « logiciel ».
- **Site à lire / vitrine** (portfolio) : fond gris très léger, moins éblouissant sur une longue lecture.

| Rôle | Variable | Outil — clair | Site — clair | Sombre (les deux) | Usage |
|---|---|---|---|---|---|
| Fond | `--fond` | `#FFFFFF` | `#F4F4F4` | `#000000` | fond général, panneaux |
| Vue | `--vue` | `#F3F3F3` | `#EAEAEA` | `#0E0E0E` | zone derrière les images, encarts |
| Encre | `--encre` | `#000000` | `#000000` | `#FFFFFF` | texte, filets forts, bouton plein, état actif |
| Muet | `--muet` | `#9B9B9B` | `#8F8F8F` | `#6E6E6E` | étiquettes, numéros, inactif, légendes |
| Pâle | `--pale` | `#CFCFCF` | `#C6C6C6` | `#343434` | pistes, lignes non survolées, rails |
| Filet | `--filet` | `#EBEBEB` | `#E1E1E1` | `#1D1D1D` | séparateurs 1 px |
| Voile | `--voile` | `rgba(255,255,255,.96)` | `rgba(244,244,244,.94)` | `rgba(0,0,0,.95)` | fond des fenêtres par-dessus la page (palette Ctrl K, menus) |
| Damier | `--damier` | `#ECECEC` | — | `#161616` | transparence (outils d'image seulement) |

Règles :
- **Jamais de couleur d'accent** pour un bouton, un lien, un état. Actif = noir plein, inactif = gris.
- Toujours des variables CSS, jamais de couleur en dur. Changer de thème = changer les variables, rien d'autre.
- Hiérarchie : `encre` (ce qu'on lit) > `muet` (ce qui accompagne) > `pale` (ce qui structure) > `filet` (ce qui sépare).
- Seule exception possible : des **teintes de catégorie** réservées à un élément décoratif (voir Calligraphie, section 11), jamais à l'interface.

---

## 3. Typographie

| Rôle | Police | Graisses | Repli |
|---|---|---|---|
| Interface + texte | **Inter Tight** | 400 (normale), 500 (forte, seulement pour le nom en haut à gauche) | Neue Montreal, Helvetica Neue, Arial, sans-serif |
| Titres | **Instrument Serif** | 400 uniquement, jamais de faux gras | Times New Roman, serif |

Deux polices, pas une de plus (hors signature Calligraphie). Un outil pur comme MOTE peut se contenter d'Inter Tight seule.

### Échelle

| Niveau | Taille | Interligne | Casse |
|---|---|---|---|
| Interface | **11 px** | 1,5 | CAPITALES, interlettrage −0,005 em |
| Bouton plein | 12 px | 1,5 | CAPITALES |
| Texte courant | 13 px | 1,5 | bas de casse |
| Chapô | 15 px | 1,4 | bas de casse |
| Cartel | 20 px | — | serif |
| Titre de ligne (liste) | 28 px (44 px en grand écran) | 0,95 | serif |
| Titre de page / fiche | 44 px (66 px s'il est centré en vedette) | 0,95 | serif |
| Titre de garde | `clamp(52px, 7.4vw, 124px)` | 0,95 | serif, 16 caractères max par ligne |

Règles :
- Titres serif : interligne **0,95**, interlettrage **−0,01 em**.
- Paragraphes : **52 à 64 caractères** de large max (`max-width: 52ch` à `64ch`).
- Italique : seulement pour un nom d'œuvre/module dans un texte, ou un élément « à venir ».
- Pas de souligné, sauf un lien **dans un paragraphe** (souligné décalé de 2 px).
- Tout aligné à gauche, chiffres en colonne à droite. Pas de texte centré (sauf un titre vedette isolé).
- Les tailles **ne changent pas sur mobile** : seul le titre de garde se réduit via `clamp()`.

---

## 4. Numérotation et signes

La numérotation est la signature visuelle.

| Forme | Usage | Exemple |
|---|---|---|
| `01/` | éléments d'une liste ou d'un menu | `01/ INDEX  02/ PROFIL  03/ CONTACT` |
| `(01)` | panneaux ou sections d'une page | `(01) PROJET  (02) RÉGLAGES` |
| `01 / 12` | position dans une série | `IMAGE 03 / 12` |

- Toujours **deux chiffres** (01, pas 1), en gris `muet`.
- `—` sépare deux infos sur une ligne : `RÉSEAU SOCIAL — 2026`.
- `·` sépare des éléments égaux : `27 FICHIERS · PHP · SQL`.
- Seuls signes autorisés : `↗` (lien externe), `←` `→` (navigation), `</>` (code), `◧` (thème). **Aucune autre icône.**
- Raccourcis clavier dans une petite case : 11 px, filet 1 px `pale`, sans fond (`CTRL K`).

---

## 5. Espacement, grille, filets

- **Unité : 4 px.** Tout espacement est un multiple de 4. Valeurs courantes : 4, 8, 12, 16, 20, 24, 28, 40, 72.
- **Gouttière : 16 px** (marges latérales des barres et panneaux). **Marge : 32 px.**
- Entre deux blocs d'un panneau : **28 px**. Entre une étiquette et son contenu : **12 px**.
- On aère plutôt que de tracer un trait. Un trait n'apparaît que pour séparer deux zones qui se touchent.
- Filets : **toujours 1 px**, couleur `filet`. Jamais 2 px, jamais pointillé. Exception : sous un en-tête de tableau, filet `encre`.

---

## 6. Composants

**Bouton texte** (90 % des cas) — pas de boîte, texte 11 px capitales noir, passe en `muet` au survol (0,18 s).

**Bouton plein** (une action principale par écran) — rectangle `encre`, texte `fond` 12 px capitales, padding 12 px, toute la largeur du panneau, libellé à gauche et `↗` ou un nombre à droite. Survol : opacité 0,75. **Un seul par écran.**

**Bouton contour** (secondaire) — même forme, fond transparent, filet 1 px `encre`.

**Onglets / interrupteur** — cases collées, filet 1 px `encre` autour et entre elles. Active = fond `encre`, texte `fond`. Quantité possible en exposant (9 px, opacité 0,6) : `VISUELS ⁴  CODE ²⁷`.

**Curseur de réglage** — grille 3 colonnes : nom (104 px) / piste / valeur (72 px, à droite). Piste = trait 1 px `pale`, poignée = **carré `encre` de 9 × 9 px**, jamais un rond.

**Chiffres clés** — 3 colonnes : valeur en serif 32 px, libellé dessous 11 px capitales `muet`.

**Fiche terme / définition** — 2 colonnes : terme `muet` (104 px), définition `encre`, 4 px entre les lignes.

**Liste / tableau** — en-tête `muet` avec filet `encre` dessous, lignes séparées par un filet, 12 px de padding vertical, titre de ligne en serif, toute la ligne cliquable. **Au survol de la liste, toutes les lignes passent en `pale` sauf celle visée.**

**Palette de commandes (Ctrl K)** — fenêtre sur `voile`, filet 1 px `encre`, champ de recherche en 11 px capitales, résultats numérotés `01/` avec le raccourci en gris à droite, ligne active en négatif. Doit exister dans tout projet qui a plus de 3 pages ou actions.

**Menu clic droit / menus déroulants** — même style que la palette : fond plein, filet `encre`, actions numérotées, survol en négatif, groupes séparés par un filet. S'ouvre en se déroulant du haut vers le bas.

**Bascule du thème** — un carré de 11 px, filet `encre`, moitié gauche pleine (◧). Pas de lune ni de soleil.

**Curseur souris** (outils) — un petit carré de 7 px en contour (par défaut), plein sur un élément cliquable. Pas de flèche ni de main.

**Sélection de texte** — fond `encre`, texte `fond`.

**Barre de défilement** — 9 px, poignée `pale`, sans piste visible.

---

## 7. Images et contenu

- L'image est **le seul aplat** de l'écran : rien ne rivalise avec elle.
- Posée sur `vue`, entière (`object-fit: contain`), centrée, avec de l'air (64 px en haut, 40 px sur les côtés, 20 px en bas).
- Ni cadre, ni ombre, ni coin arrondi, ni texte par-dessus. La légende va dessous, en 11 px capitales `muet`.
- Vignettes carrées, recadrées au centre.
- Vidéos = images : muettes, en boucle, lues seulement quand elles sont visibles. Pas de contrôles natifs : une ligne de 1 px `pale` sous la vidéo qui noircit en `encre` avec la lecture, cliquable pour se déplacer.
- Format WebP, 2600 px de large max.
- **Pour un jeu ou une scène 3D** : la scène joue le rôle de l'image (seul élément riche de l'écran) ; tout le HUD reste dans le socle (11 px capitales, numéros, filets, noir/blanc). Pas d'objet décoratif dans la scène qui ait l'air utile au jeu sans l'être.

---

## 8. Mouvement

| Jeton | Valeur | Usage |
|---|---|---|
| `--duree` | **0,18 s** | survols, boutons |
| `--duree-lente` | **0,45 s** | fondus d'images, ouverture de panneau |
| `--duree-page` | **0,9 s** | passage d'une page à l'autre |
| `--courbe` | `cubic-bezier(.2,.7,.2,1)` | interface : départ vif, arrivée douce |
| `--courbe-page` | `cubic-bezier(.77,0,.175,1)` | rideaux de page : lent, rapide, lent |
| `--courbe-sortie` | `cubic-bezier(.16,1,.3,1)` | arrive vite, se pose doucement |

- On anime **l'opacité et la position**, jamais la taille d'un texte ni une couleur vive.
- **Aucune animation décorative en boucle dans l'interface** : le mouvement répond à une action (arriver, défiler, survoler, cliquer). Les signatures (section 11) sont la seule exception.

### Apparitions (à déclarer en HTML, ex. `data-mouvement="lignes"`, avec GSAP)

| Nom | Effet | Durée | Courbe | Décalage |
|---|---|---|---|---|
| `lignes` | titre serif découpé en lignes qui montent derrière un masque (110 % → 0) | 1,1 s | `power4.out` | 0,08 s / ligne |
| `flou` | chapô : lignes qui sortent du flou (6 px → net, +6 px de montée) | 1,4 s | `power3.out` | 0,12 s / ligne |
| `apparition` | bloc d'interface : fondu + 16 px de montée | 0,9 s | `power3.out` | 0,04 s |
| `rideau` | visuel qui s'ouvre du bas (`clip-path`) en dézoomant (1,15 → 1) | 1,2 s | `expo.out` | 0,05 s |

- Sur une page qui défile, chaque élément attend d'entrer à 92 % de la hauteur de l'écran.
- Défilement doux (Lenis, interpolation 0,1) sur les pages de lecture ; défilement direct dans les panneaux d'outil.

### Transitions de page (View Transitions API)
L'ancienne page ne bouge pas : la nouvelle se pose dessus comme une planche, en 0,9 s sur `--courbe-page`. La barre du haut reste en place.
- vers le détail → par le bas ; retour → par le haut ; suivant / précédent → par la droite / la gauche (0,72 s).
- bascule du thème → le nouveau thème balaie l'écran de gauche à droite (0,63 s), comme la pastille ◧.

### Accessibilité
`prefers-reduced-motion` coupe tout (apparitions, défilement doux, transitions, signatures animées). Sans JavaScript, tout reste visible.

---

## 9. Ton des textes

- Phrases courtes, en français, à la première personne pour parler d'un projet.
- On dit **ce que ça fait et comment**, sans adjectifs vendeurs (pas d'« incroyable », « moderne », « innovant »).
- Étiquettes d'interface = des noms, pas des phrases : `PROJET`, `RÉGLAGES`, `EXPORT`, `CONTACT`.
- Typographie française : espace avant `: ; ? !`, guillemets « », tiret cadratin —, apostrophe ’.
- Des chiffres concrets plutôt que des superlatifs.

---

## 10. Gabarits de mise en page

Choisir **un** gabarit principal selon le projet.

### A. Application (outil, appli de bureau, fiche détaillée) — MOTE, fiches du portfolio

```
┌──────────────────────────────────────────────────────────┐
│ BARRE 40 px   NOM — 01/ 02/ 03/ …              CTRL K  ◧ │
├──────┬─────────────────────────────────────┬─────────────┤
│ RAIL │               SCÈNE                 │  RÉGLAGES   │
│ 76px │   (fond `vue`, contenu centré)      │   360 px    │
│      │                                     │ (01) …      │
│      │                                     │ (02) …      │
├──────┴─────────────────────────────────────┴─────────────┤
│ ÉTAT 28 px   IMAGE 03 / 12 · ZOOM 100 %            AIDE  │
└──────────────────────────────────────────────────────────┘
```
- Barre : nom à gauche (graisse 500), navigation au centre, outils à droite.
- Rail : vignettes ou outils, groupés sous de petites étiquettes.
- Réglages : filet à gauche, sections `(01)`, un seul bouton plein.
- État : infos techniques sur une ligne, filet en haut.

### B. Catalogue + vitrine (liste de choses à parcourir) — accueil du portfolio
Liste en tableau à gauche, colonne **vitrine** collée à droite qui montre l'élément survolé (le plus récent au chargement, garde le dernier quand on quitte la liste). En haut `VITRINE` et `07 / 12`, au centre l'image sur `vue`, dessous un cartel (titre serif, résumé, fiche). Sur tablette/mobile, la vitrine disparaît et l'image passe dans chaque ligne.

### C. Page de contenu (à propos, présentation, article)
Grand titre serif en tête, puis grille de **3 colonnes égales** (16 px d'écart), colonnes numérotées `01` à `04`.

### D. Jeu / scène plein écran — Dodge, jeu incrémental
La scène prend tout l'écran ; HUD réduit à une barre du haut (40 px) et une barre d'état (28 px) façon gabarit A ; menus et écrans de pause en gabarit A ou C, sur `voile`.

### Responsive
| Rupture | Largeur | Changement |
|---|---|---|
| Large | > 1440 px | rien, ça s'étire |
| Tablette | ≤ 980 px | gabarit A en une colonne (scène puis réglages) ; le menu central disparaît, il reste Ctrl K |
| Mobile | ≤ 640 px | grilles 3 colonnes → 2 ; vignettes intégrées aux lignes |

---

## 11. Signatures (optionnelles)

Les éléments qui donnent du caractère au portfolio. **Une ou deux par projet maximum**, jamais toutes : elles doivent rester des surprises, pas un décor permanent. Détails complets dans `portfolio/DA.md`.

| Signature | En bref | Convient à |
|---|---|---|
| **Calligraphie holographique** | le nom de l'élément réécrit à la main (police Ballet, −3°) sous son titre serif ; lettre transparente, trois ombres décalées (~0,02 em) façon tirage mal repéré ; feuille holographique animée ; parallaxe au curseur ; une teinte par catégorie (cuivre `#B0532B`, cobalt `#2C5CB8`, émeraude `#16865A`, versions claires en sombre) | listes de projets, titres vedettes |
| **Traits de coupe** | 4 coins hors du cadre d'un aplat : trait 6 px, à 4 px du bord, `encre` | une seule image vedette par page |
| **Barre de contrôle couleur** | 6 carrés de 9 px aux couleurs dominantes du visuel affiché, du plus sombre au plus clair, dans la barre d'état | outils d'image, galeries |
| **Cachet** | médaillon fixe en bas à droite (88 px), texte en cercle autour d'un astérisque à 8 branches, qui tourne plus vite au défilement, sert de jauge de lecture, clic = remonter | sites qui défilent |
| **Coins de lecture** | ⌜ ouvre et ⌟ ferme le paragraphe qui passe à 40 % de l'écran (1 px, 0,55 em) | pages de texte |
| **Pavé de titre** | carré `encre` de 7 px devant un intitulé de section, qui pivote en losange quand on lit la section | fiches, pages longues |
| **Particules 3D** | texte ou forme en ~180 000 particules (Three.js), uniquement des noirs/gris (ou blancs/gris en sombre), qui fuient le curseur et reviennent en spirale | une page « À propos » ou un écran-titre |
| **Sélection en traînée** | sur un titre serif sélectionné : lettre transparente + 4 ombres de plus en plus décalées, teintées encre → bleu → cuivre | sites éditoriaux |

---

## 12. Base CSS pour démarrer

À coller dans un nouveau projet. Variante **site** ; pour un **outil**, remplacer les valeurs claires par celles de la colonne « Outil » (section 2).

```css
@import url('https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500&family=Instrument+Serif&display=swap');

:root {
  --fond: #f4f4f4; --vue: #eaeaea; --encre: #000; --muet: #8f8f8f;
  --pale: #c6c6c6; --filet: #e1e1e1; --voile: rgba(244,244,244,.94);
  --u: 4px; --gouttiere: 16px; --marge: 32px;
  --duree: .18s; --duree-lente: .45s; --duree-page: .9s;
  --courbe: cubic-bezier(.2,.7,.2,1);
  --courbe-page: cubic-bezier(.77,0,.175,1);
  --courbe-sortie: cubic-bezier(.16,1,.3,1);
}
:root[data-theme='sombre'] {
  --fond: #000; --vue: #0e0e0e; --encre: #fff; --muet: #6e6e6e;
  --pale: #343434; --filet: #1d1d1d; --voile: rgba(0,0,0,.95);
}

* { box-sizing: border-box; margin: 0; padding: 0; border-radius: 0; box-shadow: none; }

body {
  background: var(--fond); color: var(--encre);
  font: 400 11px/1.5 'Inter Tight', 'Helvetica Neue', Arial, sans-serif;
  text-transform: uppercase; letter-spacing: -.005em;
  -webkit-font-smoothing: antialiased;
}
p, .texte { font-size: 13px; text-transform: none; letter-spacing: 0; max-width: 64ch; }
.chapo { font-size: 15px; line-height: 1.4; text-transform: none; max-width: 52ch; }
h1, h2, .titre {
  font: 400 44px/.95 'Instrument Serif', 'Times New Roman', serif;
  letter-spacing: -.01em; text-transform: none;
}
.garde { font-size: clamp(52px, 7.4vw, 124px); max-width: 16ch; }
.muet { color: var(--muet); }
.filet { border-top: 1px solid var(--filet); }
::selection { background: var(--encre); color: var(--fond); }

a, button {
  color: inherit; text-decoration: none; background: none; border: 0;
  font: inherit; text-transform: inherit; cursor: pointer;
  transition: color var(--duree) var(--courbe), opacity var(--duree) var(--courbe);
}
a:hover, button:hover { color: var(--muet); }
p a { text-decoration: underline; text-underline-offset: 2px; }

.bouton-plein {
  display: flex; justify-content: space-between; width: 100%;
  padding: 12px; background: var(--encre); color: var(--fond); font-size: 12px;
}
.bouton-plein:hover { color: var(--fond); opacity: .75; }
.bouton-contour { display: flex; justify-content: space-between; width: 100%;
  padding: 12px; border: 1px solid var(--encre); font-size: 12px; }

kbd { font: inherit; padding: 0 4px; border: 1px solid var(--pale); }

.image { background: var(--vue); display: grid; place-items: center; padding: 64px 40px 20px; }
.image img, .image video { max-width: 100%; max-height: 100%; object-fit: contain; }

::-webkit-scrollbar { width: 9px; }
::-webkit-scrollbar-thumb { background: var(--pale); }
::-webkit-scrollbar-track { background: transparent; }

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
}
```

---

## 13. Appliquer la DA à un nouveau projet — marche à suivre

1. **Choisir la variante** : outil (fond blanc) ou site (fond #F4F4F4).
2. **Choisir le gabarit** principal (A, B, C ou D, section 10).
3. **Coller la base CSS** (section 12) et ne plus écrire une seule couleur en dur.
4. **Tout renommer en étiquettes** : chaque zone reçoit un nom court en capitales et un numéro (`(01) RÉGLAGES`).
5. **Remplacer chaque icône par un mot** ou un des signes autorisés (section 4).
6. **Une seule action principale** par écran → bouton plein ; le reste en boutons texte.
7. **Ajouter Ctrl K** dès qu'il y a plus de 3 pages ou actions.
8. **Brancher le mouvement** (apparitions + transitions, section 8) et vérifier `prefers-reduced-motion`.
9. **Choisir 0 à 2 signatures** (section 11) qui ont un sens pour ce projet.
10. **Passer la liste de contrôle** ci-dessous.

### Prompt à donner à une IA

> Applique à ce projet la DA décrite dans `DA.md` (joint). Variante : [outil / site]. Gabarit : [A / B / C / D]. Signatures : [aucune / liste]. Respecte strictement le socle (sections 1 à 9) : aucune couleur d'interface en dehors des variables, 11 px capitales pour toute l'interface, Instrument Serif pour les titres, pas d'arrondi ni d'ombre ni d'icône, tout numéroté sur deux chiffres, espacements en multiples de 4 px, un seul bouton plein par écran. Termine en vérifiant la liste de contrôle de la section 14.

---

## 14. Liste de contrôle

- [ ] Aucune couleur d'interface hors des variables de la section 2.
- [ ] Tout le texte d'interface est en 11 px capitales ; seuls les titres sont en serif.
- [ ] Pas d'arrondi, d'ombre, de dégradé ni d'icône dessinée.
- [ ] Séparations par l'espace, sinon par un filet de 1 px.
- [ ] Sections et éléments numérotés (`01/`, `(01)`, `01 / 12`), sur deux chiffres, en gris.
- [ ] Un seul bouton plein par écran.
- [ ] L'image (ou la scène) est le seul aplat, sur `vue`, sans cadre.
- [ ] Espacements en multiples de 4 px.
- [ ] Le thème sombre marche en ne changeant que les variables.
- [ ] Durées et courbes = celles de la section 8.
- [ ] Lisible et utilisable avec « réduire les animations » et sans JavaScript.
- [ ] 2 signatures maximum.

**À ne jamais faire** : une couleur de marque sur un bouton ou un lien · une troisième police (hors calligraphie) ou du gras pour mettre en avant · des cartes avec ombre et coins arrondis · un texte centré sur toute une page · une icône (maison, enveloppe, loupe…) à la place d'un mot · un rond là où un carré suffit (poignées, curseur, pastilles).
