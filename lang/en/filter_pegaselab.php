<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Filtre PégaseLab : chaînes anglaises.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['arrondi'] = 'Corner radius (pixels)';
$string['arrondi_desc'] = 'Between 0 and 40.';
$string['auteur_libelle'] = 'Author:';
$string['cachedef_fiches'] = 'Data of the embedded PégaseLab trails';
$string['categorie1'] = 'French';
$string['categorie10'] = 'History, geography and citizenship';
$string['categorie11'] = 'Arts and culture';
$string['categorie12'] = 'Information literacy';
$string['categorie13'] = 'Economics and social sciences';
$string['categorie14'] = 'Physical education';
$string['categorie15'] = 'Vocational education';
$string['categorie16'] = 'Media and information literacy';
$string['categorie17'] = 'Sustainable development';
$string['categorie18'] = 'Other';
$string['categorie2'] = 'Literature';
$string['categorie3'] = 'Philosophy';
$string['categorie4'] = 'Languages';
$string['categorie5'] = 'Mathematics';
$string['categorie6'] = 'Physics and chemistry';
$string['categorie7'] = 'Life and Earth sciences';
$string['categorie8'] = 'Technology';
$string['categorie9'] = 'Computer science';
$string['classe1'] = 'Nursery (3 years)';
$string['classe10'] = 'Year 8';
$string['classe11'] = 'Year 9';
$string['classe12'] = 'Year 10';
$string['classe13'] = 'Year 11';
$string['classe14'] = 'Year 12';
$string['classe15'] = 'Year 13';
$string['classe16'] = 'Post-secondary';
$string['classe17'] = 'Other';
$string['classe2'] = 'Nursery (4 years)';
$string['classe3'] = 'Reception';
$string['classe4'] = 'Year 2';
$string['classe5'] = 'Year 3';
$string['classe6'] = 'Year 4';
$string['classe7'] = 'Year 5';
$string['classe8'] = 'Year 6';
$string['classe9'] = 'Year 7';
$string['code'] = 'Code';
$string['couleur'] = 'Main colour';
$string['couleur_desc'] = 'Colour of the Play button and of the links of the card.';
$string['couleur_texte'] = 'Button text colour';
$string['element_auteur'] = 'Author';
$string['element_catalogue'] = '“See in the catalogue” link';
$string['element_categories'] = 'Subjects';
$string['element_description'] = 'Description';
$string['element_image'] = 'Image';
$string['element_licence'] = 'Licence';
$string['element_niveaux'] = 'Levels';
$string['element_qrcode'] = 'QR code to open the trail in the PégaseLab app';
$string['elements'] = 'Displayed items';
$string['elements_desc'] = 'To go further: redefine the CSS variables of the card (.pegaselab-carte {--pegaselab-accent: …}) in the theme, or copy the template templates/carte.mustache of the filter to theme/&lt;theme&gt;/templates/filter_pegaselab/carte.mustache and edit it.';
$string['erreur_absent'] = 'This trail cannot be embedded: unknown code, trail offline, or its author no longer allows embedding. An online trail can be embedded if it is in the PégaseLab catalogue, or if its author ticked “Intégration web” (web embedding) in the “Diffusion” tab.';
$string['erreur_code'] = 'Invalid trail code: letters, digits, hyphen and underscore only, for example code=27xwn.';
$string['erreur_reseau'] = 'The PégaseLab portal is not responding at the moment. The card will appear as soon as it is reachable again.';
$string['fermer'] = 'Close the game';
$string['filtername'] = 'PégaseLab';
$string['hauteur'] = 'Game height (pixels)';
$string['hauteur_desc'] = 'Initial height of the game in the page, between 300 and 2000. It then adjusts to the content of the game. A text can choose otherwise with hauteur=700.';
$string['indisponible'] = 'This trail is not available at the moment.';
$string['jouer'] = 'Play';
$string['jouer_onglet'] = 'Play (new tab)';
$string['mode'] = 'Where the trail is played';
$string['mode_article'] = 'In the page, below the card';
$string['mode_desc'] = 'By default; a text can choose otherwise with mode=article, mode=pleinecran or mode=onglet.';
$string['mode_onglet'] = 'In a new tab';
$string['mode_pleinecran'] = 'Full screen';
$string['niveau1'] = 'Nursery school';
$string['niveau2'] = 'Primary school';
$string['niveau3'] = 'Lower secondary school';
$string['niveau4'] = 'Upper secondary school';
$string['niveau5'] = 'Other';
$string['niveau6'] = 'Higher education';
$string['niveaux_libelle'] = 'Levels:';
$string['nonaffiche'] = 'PégaseLab trail “{$a}” not displayed.';
$string['pluginname'] = 'PégaseLab';
$string['portail'] = 'PégaseLab portal address';
$string['portail_desc'] = 'Without a path, for example https://pegaselab.org. Leave empty for pegaselab.org.';
$string['presentation'] = 'In any text of Moodle (page, label, forum, description…), the shortcode [pegase code=27xwn] shows the card of a PégaseLab trail, that learners can play without leaving Moodle. Optional settings: jeu=non (card only), mode=article|pleinecran|onglet, hauteur=700. A trail can be embedded if it is in the PégaseLab catalogue, or if its author chose web embedding (“Intégration web” in the “Diffusion” tab).';
$string['privacy:metadata'] = 'The PégaseLab filter stores no personal data. The Moodle server reads the trail data from the PégaseLab portal; the learner\'s browser contacts the portal only when they click Play, and the portal then counts the game with the domain of the Moodle site.';
$string['qrcode_aide'] = 'Scan this QR code with the PégaseLab app to add the trail to your device.';
$string['qrcode_alt'] = 'QR code of the trail for the PégaseLab app';
$string['qrcode_ouvrir'] = 'Open in the PégaseLab app';
$string['titre_apparence'] = 'Card appearance';
$string['titre_jeu'] = 'Game';
$string['titre_portail'] = 'Portal';
$string['voir_catalogue'] = 'See in the catalogue';
