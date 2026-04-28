# Gavio — Design System

> Identite de marque et systeme de design Apple-like pour Gavio, e-commerce hi-tech multi-produits francais.
> Reference visuelle : apple.com, nothing.tech, dyson.com, framework.com, sonos.com.
> Stack cible : WordPress + WooCommerce + Astra Pro, Tailwind CSS, CSS variables.
> Mobile-first, light theme uniquement, francais.

---

## 1. Identite verbale

### Nom
**Gavio**

Court, deux syllabes, terminaison ouverte sur "-io" qui rappelle l'ecosysteme tech moderne (audio, studio, portfolio). Pas d'acronyme, pas de symbolique : un mot autonome, comme Sonos, Dyson, Bose.

### Tagline (3 propositions)

1. **"L'objet, magnifie."**
   Echo direct du minimalisme Apple ("Think different.", "Designed by Apple."). Met le produit au centre. Court, 3 mots, rythme ternaire.

2. **"Plus essentiel."**
   Comparatif elliptique. Suggere une montee en gamme silencieuse, pas une promesse criee. Ton Dyson/Nothing.

3. **"Le quotidien, autrement pense."**
   Plus narrative, pour les pages corporate. Inverse syntaxique a la francaise (Citroen, Hermes), donne un appui premium.

**Tagline retenue par defaut** : `L'objet, magnifie.` (header, OG meta, hero homepage).

### Mission / positioning (1 phrase)
> Gavio selectionne et distribue en France une gamme restreinte d'objets hi-tech concus pour durer, reconnus pour leur design et choisis pour leur utilite reelle au quotidien.

### Tone of voice (5 traits)

1. **Sobre** — Phrases courtes. Pas d'adjectifs empiles. Un point. Un autre. Suffit.
2. **Precis** — On ne dit pas "incroyable autonomie", on dit "jusqu'a 38 heures". Chiffres avant superlatifs.
3. **Confiant sans arrogance** — On ne se compare pas. On affirme. "Concu pour durer." pas "Le meilleur du marche."
4. **Francais cultive** — Vouvoiement, accords corrects, pas d'anglicismes evitables ("livraison" pas "delivery", "garantie" pas "warranty"). Le terme technique anglais reste si standard du metier (USB-C, Bluetooth).
5. **Pragmatique** — Le client achete pour usage. On parle usage : "Tient dans une poche.", "Se charge en 90 minutes.", "Une seule prise."

**Anti-patterns a bannir** : points d'exclamation, emojis dans le copy produit, "incontournable", "revolutionnaire", "le meilleur", "vous allez adorer", "decouvrez", capitales partout.

---

## 2. Palette de couleurs

> Philosophie : 90% de blancs et de gris froids, 10% d'accents quasi-imperceptibles. L'accent ne doit jamais "pop" : il doit reposer l'oeil. Le seul element qui doit ressortir, c'est la photo produit.

### Surfaces (fonds)

| Variable CSS | Hex | Nom | Usage |
|---|---|---|---|
| `--surface-pure` | `#ffffff` | White Pure | Cards produits, modals, lightbox, dropdowns. Le blanc absolu, reserve aux elements flottants. |
| `--surface-page` | `#fafafa` | Off-White Principal | Background body global. C'est la couleur que l'utilisateur voit le plus longtemps. |
| `--surface-soft` | `#f5f5f7` | Surface Soft | Sections alternees, banners hero, footer light, hover sur cards. Le gris Apple emblematique. |
| `--surface-secondary` | `#eeeef0` | Surface Secondary | Pre-headers, breadcrumbs, table headers, separators epais. |

### Texte

| Variable CSS | Hex | Nom | Usage |
|---|---|---|---|
| `--text-display` | `#0a0a0a` | Black Display | Titres display-xl et display-l (hero produit, section heros). Plus profond que pur noir, evite l'effet "carbone". |
| `--text-primary` | `#1d1d1f` | Primary Text | H1, H2, H3, body lead. Le noir Apple officiel. |
| `--text-secondary` | `#424245` | Secondary Text | Body courant, descriptions, paragraphes longs. Repose la lecture sur des longs blocs. |
| `--text-muted` | `#86868b` | Muted | Captions, labels secondaires, prix barre, mentions legales, "a partir de", placeholders. |

### Accents

| Variable CSS | Hex | Nom | Usage |
|---|---|---|---|
| `--accent-primary` | `#1d6f5c` | Sauge Profonde | CTA primaires, links inline survoles, badges "En stock", ring focus. Vert sauge desature, lisible mais discret. Choisi plutot que bleu Apple steel pour se differencier de Apple/Sonos sans tomber dans le startup-tech. |
| `--accent-primary-hover` | `#175548` | Sauge Profonde Hover | Hover des CTA primary. Plus sombre, jamais plus sature. |
| `--accent-secondary` | `#a85a3a` | Cuivre Mat | Pre-orders, "nouveaute", labels editoriaux. Utilise tres parcimonieusement (1 par page max). |
| `--accent-error` | `#9b2c1a` | Rouge Brique | Erreurs form, ruptures de stock, alertes critiques. Volontairement feutre, pas de #e53935 criard. |
| `--accent-success` | `#1d6f5c` | Sauge (alias) | Confirmations checkout, "Ajoute au panier". Reutilise l'accent primary. |

### Borders

| Variable CSS | Hex | Opacite RGBA | Usage |
|---|---|---|---|
| `--border-subtle` | `#000000` 6% | `rgba(0,0,0,0.06)` | Separators dans listes, dividers footer, table cells. Quasi invisible. |
| `--border-default` | `#000000` 10% | `rgba(0,0,0,0.10)` | Cards produit, inputs, boutons ghost. Le standard. |
| `--border-strong` | `#000000` 18% | `rgba(0,0,0,0.18)` | Inputs focus, cards hover, modals. Quand on veut delimiter clairement sans tracer un trait noir. |

### Tailwind config (extrait)

```js
// tailwind.config.js
theme: {
  extend: {
    colors: {
      surface: {
        pure: '#ffffff',
        page: '#fafafa',
        soft: '#f5f5f7',
        secondary: '#eeeef0',
      },
      text: {
        display: '#0a0a0a',
        primary: '#1d1d1f',
        secondary: '#424245',
        muted: '#86868b',
      },
      accent: {
        DEFAULT: '#1d6f5c',
        hover: '#175548',
        copper: '#a85a3a',
        error: '#9b2c1a',
      },
      border: {
        subtle: 'rgba(0,0,0,0.06)',
        DEFAULT: 'rgba(0,0,0,0.10)',
        strong: 'rgba(0,0,0,0.18)',
      },
    },
  },
}
```

---

## 3. Typographie

### Choix des fonts

- **Display + Body unifie** : **Inter** (Google Fonts, gratuit, libre). Variable font, 9 poids, hinting impeccable a toutes tailles, optimisee pour ecran. C'est le choix le plus proche de SF Pro sans piratage de la font Apple. Permet de tenir l'ensemble de la marque avec une seule famille (cohesion + perf).
- **Display alternatif (en option pour plus de personnalite)** : **General Sans** (Fontshare/ITF, gratuit). Geometrie plus tranchee que Inter, parfait pour wordmark logo et display-xl. A reserver aux titres heros si besoin d'un cran supplementaire de premium.

**Decision retenue** : `Inter` partout (display + body), avec `font-feature-settings: 'cv11', 'ss01', 'ss03'` actives pour des chiffres et un "a" plus geometriques (l'astuce qui rapproche Inter de SF Pro).

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

```css
:root {
  --font-display: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}

body {
  font-family: var(--font-body);
  font-feature-settings: 'cv11', 'ss01', 'ss03';
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
}
```

### Echelle typographique (7 niveaux)

| Niveau | Font-size | Line-height | Font-weight | Letter-spacing | Color | Usage |
|---|---|---|---|---|---|---|
| **display-xl** | `5.5rem` (88px) — desktop ; `3rem` (48px) — mobile | `1.05` (92px / 50px) | `700` | `-0.04em` | `--text-display` | Hero homepage, page produit hero ("MagCharge Pro"). Un par page max. |
| **display-l** | `3.5rem` (56px) — desktop ; `2.25rem` (36px) — mobile | `1.1` (62px / 40px) | `600` | `-0.03em` | `--text-display` | Sections heros secondaires ("Specifications", "Avis"). |
| **h1** | `2.25rem` (36px) — desktop ; `1.75rem` (28px) — mobile | `1.2` (43px / 34px) | `600` | `-0.02em` | `--text-primary` | Titres de page (categorie, panier, compte). |
| **h2** | `1.5rem` (24px) | `1.3` (31px) | `600` | `-0.015em` | `--text-primary` | Sous-sections, cards titres. |
| **h3** | `1.125rem` (18px) | `1.4` (25px) | `600` | `-0.01em` | `--text-primary` | Labels forts, table headers, accordeon titres. |
| **body** | `1rem` (16px) | `1.6` (26px) | `400` | `0` | `--text-secondary` | Paragraphes courants, descriptions produit longues. |
| **small** | `0.8125rem` (13px) | `1.5` (20px) | `400` | `0.01em` | `--text-muted` | Captions, mentions, prix barre, timestamps, footer links. |

### Regles typographiques

- **Letter-spacing negatif** sur display + h1 (style Apple). Pas sur le body.
- **Pas de all-caps** sauf sur eyebrow labels (small + `letter-spacing: 0.08em` + `font-weight: 500`).
- **Tabular numerals** sur prix : `font-variant-numeric: tabular-nums` (les chiffres alignes verticalement).
- **Weights utilises** : 400, 500, 600, 700. Jamais 800/900 dans le body. Jamais 300 sauf hero display geant.
- **Mesure de ligne** : 65 caracteres max sur paragraphes longs (`max-width: 65ch`).

---

## 4. Echelle d'espacement

> Base : 4px. Toutes les marges et paddings utilisent ces valeurs et seulement ces valeurs.

| Token | Valeur | Tailwind | Usage |
|---|---|---|---|
| `space-1` | `4px` | `space-1` | Gap entre icone et label, fine ligne entre prix et devise. |
| `space-2` | `8px` | `space-2` | Padding chips, gap entre tags, espacement intra-input. |
| `space-3` | `12px` | `space-3` | Padding boutons compacts, gap items list compact. |
| `space-4` | `16px` | `space-4` | Padding card interieur petit, gap stack par defaut. |
| `space-6` | `24px` | `space-6` | Padding card standard, gap entre champs form. |
| `space-8` | `32px` | `space-8` | Padding card large, gap H2-paragraphe. |
| `space-12` | `48px` | `space-12` | Padding section mobile, gap entre blocks majeurs. |
| `space-16` | `64px` | `space-16` | Padding section tablet, separator entre sections d'une meme page. |
| `space-24` | `96px` | `space-24` | **Section spacing desktop standard** (entre 2 sections distinctes). |
| `space-32` | `128px` | `space-32` | Section spacing aere (hero -> contenu suivant). |
| `space-48` | `192px` | `space-48` | Section spacing dramatique (rare, fin de page produit, footer top). |
| `space-64` | `256px` | `space-64` | Reserve. Hero pleine page exceptionnel. |

### Regles d'usage

- **Sections** desktop : `padding-block: 96px` (space-24) par defaut. `128px` (space-32) entre hero et contenu. `192px` (space-48) avant le footer.
- **Sections** mobile : diviser par 2 sur < 768px → 48px / 64px / 96px.
- **Container max-width** : `1280px` (max-w-[1280px]). `980px` (max-w-[980px]) sur les pages de contenu editorial. Padding lateral : `24px` mobile / `48px` desktop.
- **Grid gap** produits : `space-8` (32px) desktop, `space-4` (16px) mobile.

---

## 5. Composants UI

### 5.1 Bouton primary

```css
.btn-primary {
  background: var(--accent-primary);            /* #1d6f5c */
  color: #ffffff;
  font-family: var(--font-body);
  font-size: 0.9375rem;                          /* 15px */
  font-weight: 500;
  letter-spacing: -0.005em;
  padding: 12px 28px;                            /* h ~46px */
  border-radius: 980px;                          /* full pill, signature Apple */
  border: none;
  cursor: pointer;
  transition: background-color 200ms cubic-bezier(0.4, 0, 0.2, 1),
              transform 200ms cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-primary:hover {
  background: var(--accent-primary-hover);      /* #175548 */
}

.btn-primary:active {
  transform: scale(0.98);
}

.btn-primary:focus-visible {
  outline: 2px solid var(--accent-primary);
  outline-offset: 3px;
}
```

Tailles : `compact` (h-9, padding 8px 18px, font 13px) et `large` (h-14, padding 18px 36px, font 17px).

### 5.2 Bouton ghost

```css
.btn-ghost {
  background: transparent;
  color: var(--text-primary);
  border: 1px solid var(--border-default);
  border-radius: 980px;
  padding: 12px 28px;
  font-size: 0.9375rem;
  font-weight: 500;
  transition: border-color 200ms cubic-bezier(0.4, 0, 0.2, 1),
              background-color 200ms cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-ghost:hover {
  border-color: var(--border-strong);
  background: var(--surface-soft);
}
```

### 5.3 Card produit

```css
.card-product {
  background: var(--surface-soft);              /* #f5f5f7 — pas blanc pur, signature Apple grid */
  border-radius: 18px;
  padding: 32px;
  position: relative;
  overflow: hidden;
  transition: transform 300ms cubic-bezier(0.4, 0, 0.2, 1),
              box-shadow 300ms cubic-bezier(0.4, 0, 0.2, 1);
}

.card-product:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
}

.card-product__image {
  aspect-ratio: 1 / 1;
  width: 100%;
  object-fit: contain;
  margin-bottom: 24px;
  transition: transform 400ms cubic-bezier(0.4, 0, 0.2, 1);
}

.card-product:hover .card-product__image {
  transform: scale(1.02);
}

.card-product__title {
  font-size: 1.125rem;       /* 18px */
  font-weight: 600;
  color: var(--text-primary);
  letter-spacing: -0.01em;
  margin-bottom: 4px;
}

.card-product__price {
  font-size: 0.9375rem;
  color: var(--text-secondary);
  font-variant-numeric: tabular-nums;
}
```

**Regle** : pas d'ombre par defaut. L'ombre n'apparait qu'au hover, et tres legere. La carte est definie par sa couleur de fond differente du body, pas par un trait.

### 5.4 Input form

```css
.input {
  background: var(--surface-pure);
  border: 1px solid var(--border-default);
  border-radius: 12px;
  padding: 14px 16px;
  font-size: 1rem;
  font-family: var(--font-body);
  color: var(--text-primary);
  transition: border-color 200ms cubic-bezier(0.4, 0, 0.2, 1),
              box-shadow 200ms cubic-bezier(0.4, 0, 0.2, 1);
  width: 100%;
}

.input::placeholder {
  color: var(--text-muted);
}

.input:focus {
  outline: none;
  border-color: var(--accent-primary);
  box-shadow: 0 0 0 4px rgba(29, 111, 92, 0.12);
}

.input:invalid {
  border-color: var(--accent-error);
}

.input__label {
  display: block;
  font-size: 0.8125rem;
  font-weight: 500;
  color: var(--text-secondary);
  margin-bottom: 6px;
  letter-spacing: 0;
}
```

### 5.5 Navigation (header)

**Structure** : sticky top, transparent en haut de page, devient blanc + blur en scroll.

```css
.nav {
  position: sticky;
  top: 0;
  z-index: 100;
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 48px;
  background: rgba(250, 250, 250, 0);          /* transparent au top */
  backdrop-filter: blur(0);
  border-bottom: 1px solid transparent;
  transition: background-color 250ms cubic-bezier(0.4, 0, 0.2, 1),
              backdrop-filter 250ms cubic-bezier(0.4, 0, 0.2, 1),
              border-color 250ms cubic-bezier(0.4, 0, 0.2, 1);
}

.nav.is-scrolled {
  background: rgba(250, 250, 250, 0.72);       /* off-white translucide */
  backdrop-filter: saturate(180%) blur(20px);
  -webkit-backdrop-filter: saturate(180%) blur(20px);
  border-bottom: 1px solid var(--border-subtle);
}

.nav__logo {
  font-size: 1.25rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  color: var(--text-display);
}

.nav__links {
  display: flex;
  gap: 32px;
}

.nav__link {
  font-size: 0.875rem;          /* 14px, plus discret que le body */
  font-weight: 400;
  color: var(--text-primary);
  opacity: 0.88;
  transition: opacity 200ms cubic-bezier(0.4, 0, 0.2, 1);
}

.nav__link:hover {
  opacity: 1;
}

.nav__cart {
  position: relative;
}

.nav__cart-badge {
  position: absolute;
  top: -4px;
  right: -8px;
  background: var(--accent-primary);
  color: #fff;
  font-size: 0.6875rem;          /* 11px */
  font-weight: 600;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}
```

**Mobile** : nav devient hamburger sur < 768px. Slide-in panel pleine hauteur, fond blanc pur, links display-l, animation 300ms.

### 5.6 Footer

```css
.footer {
  background: var(--surface-soft);              /* #f5f5f7 */
  padding: 96px 48px 48px;
  color: var(--text-secondary);
  font-size: 0.8125rem;
  line-height: 1.7;
}

.footer__columns {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 64px;
  max-width: 1280px;
  margin: 0 auto;
}

.footer__col-title {
  font-size: 0.8125rem;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 16px;
  letter-spacing: 0;
}

.footer__link {
  display: block;
  color: var(--text-secondary);
  padding: 4px 0;
  transition: color 200ms cubic-bezier(0.4, 0, 0.2, 1);
}

.footer__link:hover {
  color: var(--text-primary);
}

.footer__bottom {
  margin-top: 64px;
  padding-top: 24px;
  border-top: 1px solid var(--border-subtle);
  display: flex;
  justify-content: space-between;
  font-size: 0.75rem;
  color: var(--text-muted);
}
```

---

## 6. Photo & Imagery

### Style produit

- **Fond** : blanc pur (`#ffffff`) ou off-white (`#f5f5f7`) selon la card. Jamais de degrade. Jamais de fond colore.
- **Eclairage** : studio cyclorama, 3 sources : key 45 deg, fill 30 deg opposite, hair light arriere haut. Eclairage doux, large softbox 120cm minimum.
- **Ombre** : ombre portee douce, courte, 25-35% d'opacite max. Ombre sous l'objet, pas derriere. Type "produit pose sur table".
- **Angle** : 3/4 face de preference, packshot pur reserve aux specs et thumbs grille. Pas d'angle plongeant ou contre-plongee dramatique.
- **Composition** : objet centre verticalement, leger overshoot vers le haut sur les heros (objet aux 40% verticaux pour laisser respirer le bas).

### Formats

| Usage | Format | Resolution mini | Notes |
|---|---|---|---|
| Hero produit page detail | 16:9 paysage ou 4:3 | 2880x1620 (16:9) ou 2400x1800 (4:3) | Affiche en width:100% du container, max 1280px de large rendu. |
| Card grille catalogue | 1:1 carre | 1200x1200 | Object-fit: contain dans la card avec padding 32px. |
| Galerie produit (lightbox) | Mix : 1:1 + 4:5 + 16:9 | 2400px cote long mini | Permet zoom natif. |
| OG / social | 1200x630 | 1200x630 | Produit decadre a gauche, wordmark Gavio en bas a droite. |
| Lifestyle / contexte | 16:9 | 2880x1620 | Tres rare. Reserve aux pages categorie ou about. |

### Traitement post-prod

- **Tres legere desaturation** : -8 a -12 sur saturation globale. Pas de noir et blanc.
- **Blacks pas trop noirs** : niveau noir releve a `#0e0e10` plutot que `#000`. Donne un rendu "tirage offset premium" plutot qu'ecran satur.
- **Whites tenus** : ne pas cramer. Background reste a `#ffffff` ou `#fdfdfd`, pas `#ffffff` cramoise par over-exposition.
- **Sharpening** : leger, sur le produit uniquement (masque). Jamais d'unsharp global.
- **Pas de mockups exageres** : pas de "smartphone flottant en levitation 3D", pas de reflets ajoutes au compositing. Photo reelle, eventuellement retouchee, jamais composee from scratch.

### Anti-patterns

- Pas de filigrane Gavio sur les photos.
- Pas de packaging en arriere plan flou (sauf section "Dans la boite" specifique).
- Pas de banderoles "PROMO -50%" sur l'image.
- Pas de figurants tenant le produit (sauf cas particulier audio/wearable + lifestyle dedie).

---

## 7. Animations

### Courbe et duree

```css
:root {
  --ease-standard: cubic-bezier(0.4, 0, 0.2, 1);     /* equivalent ease-out Material */
  --ease-emphasized: cubic-bezier(0.32, 0.72, 0, 1); /* signature Apple, plus expressif */

  --duration-fast: 150ms;     /* changements d'etat (color, opacity) */
  --duration-base: 200ms;     /* hover, focus, button states */
  --duration-medium: 300ms;   /* card hover, accordeon, dropdowns */
  --duration-slow: 600ms;     /* fade-up scroll-triggered, page transitions */
}
```

### Patterns

**Fade-up scroll-triggered** (sections qui apparaissent au scroll) :

```css
.fade-up {
  opacity: 0;
  transform: translateY(16px);
  transition: opacity 600ms var(--ease-emphasized),
              transform 600ms var(--ease-emphasized);
}

.fade-up.is-visible {
  opacity: 1;
  transform: translateY(0);
}
```

Stagger : 80ms entre chaque element d'une grille (max 6 elements staggered, au-dela tout simultanement).

**Hover card** : `translateY(-2px)` + box-shadow 0 8px 24px rgba(0,0,0,0.04). Duree 300ms.

**Hover image dans card** : `scale(1.02)`. Duree 400ms `--ease-standard`. Pas plus, sinon c'est shopping mall.

**Hover lien text** : opacity 0.88 → 1. Pas de underline anime.

**Click button** : `transform: scale(0.98)` instantane sur :active.

**Page transition** : pas de transition full-page (cause des problemes WordPress, perte SEO). Juste fade in du content sur DOM ready :

```css
body { opacity: 0; transition: opacity 200ms var(--ease-standard); }
body.is-loaded { opacity: 1; }
```

### Regles

- **Ne jamais animer** : rotation continue, parallax exagere, scale > 1.05, slides horizontaux automatiques.
- **Toujours respecter** `prefers-reduced-motion` :

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 8. Logo concept

### Forme

Wordmark **uniquement**. Pas de pictogramme, pas de symbole, pas de monogramme "G". Une marque hi-tech moderne se reconnait au mot, pas a l'icone (Sonos, Bose, Dyson, Nothing).

### Construction

- **Texte** : `gavio` — tout en minuscules.
- **Font** : Inter ExtraBold (800), letter-spacing serre `-0.06em`. La compression du tracking donne l'aspect "bloc" caracteristique des wordmarks tech (Stripe, Nothing, Linear).
- **Alternative envisageable** : General Sans Bold (700) avec tracking `-0.04em`, geometrie un cran plus tranchee, ideal pour print et tres grand format.
- **Color** : noir profond `#0a0a0a` (`--text-display`). Sur fond sombre (rare) : blanc pur `#ffffff`.
- **Pas d'inclinaison, pas de degrade, pas d'effet, pas de point sur le i decore.** Le i garde son point standard.

### Tailles d'usage

| Contexte | Taille | Notes |
|---|---|---|
| Header desktop | hauteur 24px (≈ font-size 22px) | space-12 padding lateral autour. |
| Header mobile | hauteur 22px | Idem. |
| Footer | hauteur 32px | Plus genereux, marque la signature. |
| Favicon | 32x32 / 16x16 / svg | Lettres "g" + "a" tronquees = simple "ga" minuscule en bold sur fond `#0a0a0a` blanc, OU svg pleine wordmark si lisible. Tester. |
| OG meta | 1200x630, wordmark a 80px en bas droite | Sur fond `#fafafa`. |
| Print / facture | hauteur 40px en haut a gauche | Noir pur. |

### Espace de protection

Autour du wordmark, reserver un espace egal a la hauteur du `g` minuscule sur les 4 cotes. Aucun element autorise dans cette zone.

### Variations

1. **Primary** : `gavio` noir `#0a0a0a` sur fond clair (`#fafafa` / `#ffffff`). C'est l'usage 99% du temps.
2. **Inverted** : `gavio` blanc `#ffffff` sur fond `#1d1d1f` (page erreur, email signature dark, packaging interne). Reserve.
3. **Mono petit format** : meme construction, jamais d'autre poids ni d'autre famille. **Ne pas creer de version stylisee.**

---

## 9. Exemple page produit (mockup descriptif)

> Cas pratique : page produit `Gavio Aether Drone X1` (drone consumer hi-ticket type DJI Mini 4 Pro), prix indicatif `899 €`. La structure ci-dessous est generalisable a tous les produits hi-ticket Gavio.

### Section 1 — Hero produit (full bleed, 100vh sur desktop)

- **Layout desktop** : split 50/50. Image produit a **droite**, texte a gauche. Inverse a la convention (Apple inverse souvent), donne plus de poids au texte de marque.
  - Colonne gauche : padding `96px` left, vertical-center.
    - **Eyebrow** (small all-caps tracking 0.08em, color `--text-muted`) : `NOUVEAU — DRONE`
    - Marge bas `24px`.
    - **Display-xl** : `Aether X1.` puis retour ligne `Le ciel, plus pres.` (88px / line-height 1.05 / weight 700 / tracking -0.04em / color `--text-display`).
    - Marge bas `32px`.
    - **Body lead** (font-size 19px, line-height 1.5, color `--text-secondary`, max-width 480px) : `Capteur 1 pouce, 4K HDR a 60 i/s, 38 minutes d'autonomie, 249 grammes. Concu pour partir leger.`
    - Marge bas `48px`.
    - **Prix** : `<span class="price">899 €</span>` font-size 24px weight 600 color `--text-primary`. A cote en small muted : `ou 75 €/mois sur 12 mois sans frais`.
    - Marge bas `32px`.
    - **CTAs** stack horizontal gap 12px : `[Acheter]` btn-primary large + `[En savoir plus]` btn-ghost large.
  - Colonne droite : background `--surface-soft` `#f5f5f7` pleine hauteur. Image produit format 4:3, centree, padding 64px tout autour. Object-fit: contain.
- **Layout mobile** : stack vertical. Image en haut (aspect 4:3, fond `--surface-soft`), texte en dessous, padding 24px lateral. Display-xl reduit a 48px. CTAs full-width stack vertical gap 12px.

### Section 2 — Specifications cles (3 chiffres heros)

- Background : `--surface-pure` `#ffffff` (rupture du gris precedent).
- Padding section : `128px` top/bottom.
- Container 1280px, grid 3 colonnes desktop, 1 colonne mobile, gap 64px.
- Chaque cellule :
  - **Chiffre geant** display-l 88px weight 700 color `--text-display` : `4K`, `38 min`, `249 g`.
  - Marge bas 12px.
  - **Label** small color `--text-muted` weight 500 tracking 0.04em uppercase : `VIDEO HDR 60 i/s`, `AUTONOMIE EN VOL`, `POIDS DECOLLAGE`.
- Pas de bordures entre cellules. Pas d'icones. Le chiffre suffit.

### Section 3 — Description longue editoriale

- Background : `--surface-page` `#fafafa`.
- Padding section : `128px` top/bottom.
- Container 980px (plus etroit pour favoriser la lecture).
- Layout : 2 sous-sections successives, chacune image + texte alterne.

**Sous-section 3a** :
- Image plein largeur 16:9, `border-radius: 18px`, photo lifestyle drone en vol au coucher du soleil avec post-prod feutree.
- Marge bas 64px.
- **H2** (24px) tracking -0.015em : `Capteur 1 pouce. La difference se voit.`
- Marge bas 16px.
- **Body** (16px line-height 1.6 max-width 65ch color `--text-secondary`) : 2-3 paragraphes courts.

**Sous-section 3b** :
- Idem, sujet different ("Pliable. 249 grammes. Voyageur.").

Espacement entre sous-sections : 96px.

### Section 4 — Specifications techniques (table)

- Background : `--surface-soft` `#f5f5f7`.
- Padding section : `96px` top/bottom.
- Container 980px.
- **H1** : `Caracteristiques.` (36px, color `--text-primary`).
- Marge bas 48px.
- Table :
  - 100% width, no border externe.
  - Chaque row : padding-block 18px, separator bottom `1px solid --border-subtle`.
  - 2 colonnes : label gauche (small color `--text-muted` weight 500, 240px width), valeur droite (body color `--text-primary` weight 400, font-variant-numeric tabular-nums).
  - Exemple : `Capteur` | `CMOS 1 pouce, 20 Mpx`. `Resolution video` | `4K HDR a 60 i/s`. `Autonomie` | `Jusqu'a 38 min`. `Poids` | `249 g (avec batterie)`. `Portee transmission` | `Jusqu'a 20 km`. Etc.
  - Pas de stripe alternee. Juste les separators.
- En bas de table, lien `Telecharger la fiche technique (PDF, 480 ko)` color `--accent-primary` underline-on-hover.

### Section 5 — Galerie produit (4 photos)

- Background : `--surface-pure`.
- Padding section : `96px` top/bottom.
- Grid : 2x2 desktop, 1 colonne mobile. Gap 16px.
- Chaque photo : aspect-ratio variable (1:1 pour 2 cells, 4:3 pour les 2 autres pour casser le rythme). Border-radius 18px.
- Fond image : `#f5f5f7`.
- Hover : scale image 1.02, lightbox au click (galerie photo native, navigation arrows).

### Section 6 — Avis clients

- Background : `--surface-page` `#fafafa`.
- Padding section : `128px` top/bottom.
- Container 1280px.
- **Display-l** : `Plebiscite.` (56px weight 600).
- Marge bas 16px.
- **Body lead** : `4,8 / 5 — base sur 247 avis verifies.` (color `--text-secondary`, 19px).
- Marge bas 64px.
- Grid 3 colonnes desktop, scroll horizontal mobile (snap mandatory).
- Chaque card avis :
  - Background `--surface-pure`, border `1px solid --border-subtle`, border-radius 18px, padding 32px.
  - Etoiles : 5 etoiles SVG, fill `#1d1d1f`, height 14px. (PAS dorees, PAS rouges. Style minimaliste.)
  - Marge bas 16px.
  - Citation body 16px line-height 1.5 color `--text-primary` italic supprime, simple guillemets francais : « Plus leger que ma trousse de toilette. Et le 4K HDR claque. »
  - Marge bas 24px.
  - Auteur : nom small weight 600 color `--text-primary`, ligne suivante small color `--text-muted` : ville + date.

### Section 7 — Cross-sell / accessoires

- Background : `--surface-pure`.
- Padding section : `96px` top/bottom.
- Container 1280px.
- **H1** : `Avec votre Aether X1.`
- Marge bas 48px.
- Grid 3 cards produit (composant 5.3) : `Batterie supplementaire — 89 €`, `Kit helices de rechange — 24 €`, `Sac de transport — 119 €`.

### Section 8 — CTA sticky bottom (mobile + desktop scroll-triggered)

- Apparait apres scroll au-dela du hero.
- Position : `fixed bottom 0 left 0 right 0`.
- Height 72px.
- Background : `rgba(255, 255, 255, 0.85)` + `backdrop-filter: saturate(180%) blur(20px)`.
- Border-top : `1px solid --border-subtle`.
- Layout horizontal : a gauche miniature produit 48x48 + nom h3 + prix. A droite : btn-primary `Acheter`.
- Padding lateral 24px mobile / 48px desktop.
- Animation entree : `translateY(100%) → 0` 300ms `--ease-emphasized`.

### Section 9 — Footer

Composant 5.6, 4 colonnes : `Boutique` (categories), `Service client` (livraison, retours, garantie, contact), `Entreprise` (a propos, presse, recrutement), `Newsletter` (input email + btn-primary `S'inscrire`).

Bottom : `© 2026 Gavio. Tous droits reserves.` + liens `CGV / Mentions legales / Politique de confidentialite / Cookies`.

---

## Annexe — Tokens recapitulatifs (CSS variables)

```css
:root {
  /* Surfaces */
  --surface-pure: #ffffff;
  --surface-page: #fafafa;
  --surface-soft: #f5f5f7;
  --surface-secondary: #eeeef0;

  /* Text */
  --text-display: #0a0a0a;
  --text-primary: #1d1d1f;
  --text-secondary: #424245;
  --text-muted: #86868b;

  /* Accents */
  --accent-primary: #1d6f5c;
  --accent-primary-hover: #175548;
  --accent-copper: #a85a3a;
  --accent-error: #9b2c1a;

  /* Borders */
  --border-subtle: rgba(0, 0, 0, 0.06);
  --border-default: rgba(0, 0, 0, 0.10);
  --border-strong: rgba(0, 0, 0, 0.18);

  /* Typography */
  --font-display: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

  /* Spacing (4px base) */
  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-6: 24px;
  --space-8: 32px;
  --space-12: 48px;
  --space-16: 64px;
  --space-24: 96px;
  --space-32: 128px;
  --space-48: 192px;
  --space-64: 256px;

  /* Motion */
  --ease-standard: cubic-bezier(0.4, 0, 0.2, 1);
  --ease-emphasized: cubic-bezier(0.32, 0.72, 0, 1);
  --duration-fast: 150ms;
  --duration-base: 200ms;
  --duration-medium: 300ms;
  --duration-slow: 600ms;

  /* Radius */
  --radius-input: 12px;
  --radius-card: 18px;
  --radius-pill: 980px;

  /* Shadows */
  --shadow-card-hover: 0 8px 24px rgba(0, 0, 0, 0.04);
  --shadow-modal: 0 24px 64px rgba(0, 0, 0, 0.12);

  /* Layout */
  --container-default: 1280px;
  --container-editorial: 980px;
  --reading-width: 65ch;
}
```

---

## Annexe — Checklist de revue avant publication d'une page

- [ ] Pas plus d'un display-xl par page.
- [ ] Une seule couleur d'accent visible par viewport.
- [ ] Section spacing = 96px ou 128px sur desktop, jamais entre deux.
- [ ] Tous les CTA primary sont border-radius pill (980px).
- [ ] Toutes les images produit ont fond `#f5f5f7` ou `#ffffff`.
- [ ] Aucun emoji, aucun point d'exclamation dans le copy.
- [ ] Prix avec tabular-nums.
- [ ] Pas de underline sur les liens en etat repos (uniquement hover).
- [ ] Header devient blur+blanc au scroll.
- [ ] Footer en `--surface-soft`, pas en blanc pur.
- [ ] Test `prefers-reduced-motion`.
- [ ] Test contraste WCAG AA minimum (text-secondary sur surface-page = 8.4:1, OK).
