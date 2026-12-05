# Filtre PégaseLab pour Moodle

Ce filtre affiche, dans n'importe quel texte de Moodle, la carte d'un parcours [PégaseLab](https://pegaselab.org) :
un parcours publié au catalogue, ou un parcours dont l'auteur a choisi l'intégration web. Les participants peuvent y
jouer sans quitter Moodle.

```
[pegase code=27xwn]
```

- **Compatibilité :** Moodle 4.1 et suivants, dont 4.5 LTS et 5.x ; PHP 7.4 et suivants. Testé sur Moodle 4.1.22
  (PHP 7.4) et 5.3.1 (PHP 8.3).
- **Licence :** GPL-3.0-or-later.
- **Langues :** anglais et français.
- **Dépôt :** [pegaselab-moodle-filter](https://github.com/PoongalOO/pegaselab-moodle-filter).
- **Plugins équivalents :** [SPIP](https://github.com/PoongalOO/plugin_spip_pegaselab) et
  [WordPress](https://github.com/PoongalOO/pegaselab-plugin-wordpress).

## Installation

1. Copier le dossier du filtre dans `filter/pegaselab/` (Moodle 4.1 à 5.0) ou `public/filter/pegaselab/` (Moodle 5.1
   et suivants), ou l'installer depuis **Administration du site > Plugins > Installer des plugins**.
2. Lancer la mise à jour de Moodle (page **Notifications**, ou `php admin/cli/upgrade.php`).
3. **Activer le filtre** dans **Administration du site > Plugins > Filtres > Gestion des filtres** : « Activé », ou
   « Désactivé, mais disponible » pour le laisser activer cours par cours.
4. Le régler si besoin dans **Administration du site > Plugins > Filtres > PégaseLab**.

## Utilisation

Le raccourci fonctionne dans tout texte filtré par Moodle : page, étiquette, forum, description de cours ou d'activité,
bloc texte… Il peut être seul dans son paragraphe (le cas habituel) ou au milieu d'une phrase.

| Raccourci | Effet |
| --- | --- |
| `[pegase code=27xwn]` | Carte et bouton « Jouer », selon les réglages |
| `[pegase code=27xwn jeu=non]` | Carte seule, sans bouton « Jouer » |
| `[pegase code=27xwn mode=article]` | Le jeu s'ouvre dans la page, sous la carte |
| `[pegase code=27xwn mode=pleinecran]` | Le jeu s'ouvre en plein écran |
| `[pegase code=27xwn mode=onglet]` | Le jeu s'ouvre dans un nouvel onglet |
| `[pegase code=27xwn hauteur=700]` | Hauteur de départ du jeu, en pixels (de 300 à 2000) |

- **Guillemets :** les valeurs peuvent être écrites avec ou sans guillemets (`code="27xwn"` aussi fonctionne), y
  compris quand l'éditeur les transforme en guillemets typographiques.
- **Montrer le raccourci en exemple :** dans un bloc de code ou du texte préformaté (`<code>`, `<pre>`), il est
  laissé tel quel.
- **Trouver le code d'un parcours :** il figure sur sa fiche dans le catalogue PégaseLab. Le bouton « Intégrer » de la
  fiche donne aussi le raccourci à copier. Pour un parcours qui n'est pas au catalogue, son auteur trouve le raccourci
  dans l'onglet **Diffusion** de l'éditeur, une fois la case **« Intégration web »** cochée.

**Quels parcours peut-on intégrer ?** Un parcours en ligne, si son auteur l'a mis **au catalogue** ou a coché
**« Intégration web »** dans l'onglet Diffusion : jeu de piste, escape game, ExpressLab, visite guidée, et les parcours
des extensions qui le proposent (codes `ext-…`, comme Escape Place ou Diaporama). L'intégration est libre et gratuite.
Un parcours inconnu, hors ligne, ou dont l'auteur ne propose plus l'intégration n'est pas affiché :
- les participants voient « Ce parcours n'est pas disponible pour l'instant » ;
- les enseignants et les gestionnaires (capacité `moodle/course:manageactivities`) voient aussi la raison.

## Personnaliser la carte

On peut personnaliser la carte à trois niveaux, du plus simple au plus complet.

### 1. Les réglages du filtre

Dans **Administration du site > Plugins > Filtres > PégaseLab**, on règle :
- l'adresse du portail ;
- le mode de jeu par défaut et la hauteur du jeu ;
- la couleur principale, la couleur du texte des boutons et l'arrondi des angles ;
- les éléments affichés : image, description, auteur, niveaux, disciplines, licence, QR code et lien vers le catalogue
  (seulement pour un parcours au catalogue).

### 2. Les variables CSS

Dans le CSS du thème (par exemple **Présentation > Thèmes > Boost > Réglages avancés > SCSS brut**) :

```css
.pegaselab-carte {
    --pegaselab-accent: #c0392b;        /* couleur principale */
    --pegaselab-accent-texte: #ffffff;  /* texte des boutons */
    --pegaselab-fond: #fffaf0;
    --pegaselab-texte: #222;
    --pegaselab-discret: #666;
    --pegaselab-bordure: #e5d9c3;
    --pegaselab-arrondi: 4px;
    --pegaselab-ombre: none;
    --pegaselab-largeur-image: 180px;
}
```

Une couleur ou un arrondi changés dans les réglages sont posés sur la carte elle-même (attribut `style`), et l'emportent
sur ces variables. Tant qu'ils gardent leur valeur par défaut, ce sont les variables du thème qui s'appliquent.

### 3. Le gabarit

Copier `templates/carte.mustache` du filtre dans le thème, sous `templates/filter_pegaselab/carte.mustache`, puis le
modifier : c'est le mécanisme habituel de Moodle pour remplacer un gabarit. Les variables disponibles sont décrites en
tête du gabarit, avec un exemple. Mustache échappe les textes : garder `{{…}}`, jamais `{{{…}}}`, pour les données du
parcours.

**Jouer dans la page.** Le script du filtre (`amd/src/jeu.js`) fait fonctionner tout lien qui porte
`data-pegaselab-jouer="article"` (ou `"pleinecran"`), à condition que la même carte (`[data-pegaselab-carte]`) contienne
une zone `[data-pegaselab-zone]`. Le script y crée l'iframe du jeu au clic, puis ajuste sa hauteur à celle qu'envoie le
jeu. Sans script, ce lien ouvre simplement le jeu dans un nouvel onglet.

## Vie privée et cache

- **La carte est construite par le serveur Moodle.** La fiche du parcours est lue sur le portail, puis gardée une
  heure dans le cache de Moodle (définition `filter_pegaselab/fiches`). L'image est copiée dans les fichiers de
  Moodle et servie par `pluginfile.php`, sans connexion demandée, comme au catalogue. Afficher la carte ne fait donc
  pas contacter le portail par les participants.
- **Le portail n'est contacté par le participant que s'il lance le jeu :** l'iframe n'est créée qu'au clic sur
  « Jouer ». Le portail compte alors la partie à part, avec le domaine du site, jamais l'adresse de la page. Cela permet
  à l'auteur du parcours de voir sur quels sites son parcours est joué. Seule exception : l'image du QR code, si elle
  est affichée, vient du portail.
- **Si le portail ne répond pas,** la dernière fiche connue continue de servir pendant trente jours.
- **Aucune donnée personnelle n'est enregistrée** (API de confidentialité : `null_provider`).
- **Portail par défaut dans `config.php`, si besoin :** `$CFG->filter_pegaselab_portail = 'https://…';`. Le réglage du
  filtre, s'il est rempli, l'emporte.
- **À la désinstallation,** Moodle supprime les réglages, le cache et les copies des images. Les textes gardent leurs
  raccourcis, qui s'affichent alors tels quels.

## Pour les développeurs

- **Deux classes de filtre :** depuis Moodle 4.5, le filtre est `\filter_pegaselab\text_filter`
  (`classes/text_filter.php`) ; avant, Moodle lit `filter.php`, qui en fait un alias sous le nom `filter_pegaselab`.
- **Script :** `amd/src/jeu.js` est compilé dans `amd/build/` par l'outil de Moodle, depuis la racine d'un Moodle
  installé avec ses dépendances de développement (`npm ci`) :

  ```sh
  npx grunt amd --root=public/filter/pegaselab   # filter/pegaselab avant Moodle 5.1
  ```

- **Tests :** `vendor/bin/phpunit public/filter/pegaselab/tests/text_filter_test.php`, après l'initialisation habituelle
  de PHPUnit dans Moodle. Les tests ne contactent pas le portail.
- **Style :** le code suit le standard `moodle` de [moodle-cs](https://github.com/moodlehq/moodle-cs) (`phpcs --standard=moodle`).
- **Traductions :** les chaînes anglaises sont dans `lang/en/`. La traduction française est livrée dans `lang/fr/` ;
  pour le répertoire des plugins Moodle, elle passera par AMOS, l'outil de traduction de Moodle.
- **Contrat du portail :** la fiche JSON, la page de jeu `/integrer/{code}` et le message de hauteur
  `pegaselab:hauteur` sont décrits dans `docs/INTEGRATION-API.md`, dans le dépôt de PégaseLab.
