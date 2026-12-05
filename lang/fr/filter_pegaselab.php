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
 * Filtre PégaseLab : chaînes françaises.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['arrondi'] = 'Arrondi des angles (pixels)';
$string['arrondi_desc'] = 'Entre 0 et 40.';
$string['auteur_libelle'] = 'Auteur :';
$string['cachedef_fiches'] = 'Données des parcours PégaseLab intégrés';
$string['categorie1'] = 'Français';
$string['categorie10'] = 'Histoire-géographie et citoyenneté';
$string['categorie11'] = 'Arts et culture';
$string['categorie12'] = 'Documentation';
$string['categorie13'] = 'Sciences économiques et sociales';
$string['categorie14'] = 'Activités physiques et sportives';
$string['categorie15'] = 'Enseignement professionnel';
$string['categorie16'] = 'Éducation aux médias et à l\'information';
$string['categorie17'] = 'Éducation au développement durable';
$string['categorie18'] = 'Autre';
$string['categorie2'] = 'Littérature';
$string['categorie3'] = 'Philosophie';
$string['categorie4'] = 'Langues';
$string['categorie5'] = 'Mathématiques';
$string['categorie6'] = 'Physique-chimie';
$string['categorie7'] = 'Sciences de la Vie et de la Terre';
$string['categorie8'] = 'Technologie';
$string['categorie9'] = 'Informatique';
$string['classe1'] = 'PS';
$string['classe10'] = '5e';
$string['classe11'] = '4e';
$string['classe12'] = '3e';
$string['classe13'] = '2de';
$string['classe14'] = '1re';
$string['classe15'] = 'Terminale';
$string['classe16'] = 'Post-bac';
$string['classe17'] = 'Autre';
$string['classe2'] = 'MS';
$string['classe3'] = 'GS';
$string['classe4'] = 'CP';
$string['classe5'] = 'CE1';
$string['classe6'] = 'CE2';
$string['classe7'] = 'CM1';
$string['classe8'] = 'CM2';
$string['classe9'] = '6e';
$string['code'] = 'Code';
$string['couleur'] = 'Couleur principale';
$string['couleur_desc'] = 'Couleur du bouton « Jouer » et des liens de la carte.';
$string['couleur_texte'] = 'Couleur du texte des boutons';
$string['element_auteur'] = 'Auteur';
$string['element_catalogue'] = 'Lien « Voir au catalogue »';
$string['element_categories'] = 'Disciplines';
$string['element_description'] = 'Description';
$string['element_image'] = 'Image';
$string['element_licence'] = 'Licence';
$string['element_niveaux'] = 'Niveaux';
$string['element_qrcode'] = 'QR code pour ouvrir le parcours dans l\'application PégaseLab';
$string['elements'] = 'Éléments affichés';
$string['elements_desc'] = 'Pour aller plus loin : redéfinir les variables CSS de la carte (.pegaselab-carte {--pegaselab-accent: …}) dans le thème, ou copier le gabarit templates/carte.mustache du filtre dans theme/&lt;thème&gt;/templates/filter_pegaselab/carte.mustache pour le modifier.';
$string['erreur_absent'] = 'Ce parcours ne peut pas être intégré : code inconnu, parcours hors ligne, ou son auteur ne propose plus de l\'intégrer. Un parcours en ligne est intégrable s\'il est au catalogue PégaseLab, ou si son auteur a coché « Intégration web » dans l\'onglet Diffusion.';
$string['erreur_code'] = 'Code de parcours invalide : lettres, chiffres, tiret et souligné seulement, par exemple code=27xwn.';
$string['erreur_reseau'] = 'Le portail PégaseLab ne répond pas pour l\'instant. La carte apparaîtra dès qu\'il sera de nouveau joignable.';
$string['fermer'] = 'Fermer le jeu';
$string['filtername'] = 'PégaseLab';
$string['hauteur'] = 'Hauteur du jeu (pixels)';
$string['hauteur_desc'] = 'Hauteur de départ du jeu dans la page, entre 300 et 2000. Elle s\'ajuste ensuite au contenu du jeu. Un texte peut choisir autrement avec hauteur=700.';
$string['indisponible'] = 'Ce parcours n\'est pas disponible pour l\'instant.';
$string['jouer'] = 'Jouer';
$string['jouer_onglet'] = 'Jouer (nouvel onglet)';
$string['mode'] = 'Où se joue le parcours';
$string['mode_article'] = 'Dans la page, sous la carte';
$string['mode_desc'] = 'Par défaut ; un texte peut choisir autrement avec mode=article, mode=pleinecran ou mode=onglet.';
$string['mode_onglet'] = 'Dans un nouvel onglet';
$string['mode_pleinecran'] = 'En plein écran';
$string['niveau1'] = 'Maternelle';
$string['niveau2'] = 'Élémentaire';
$string['niveau3'] = 'Collège';
$string['niveau4'] = 'Lycée';
$string['niveau5'] = 'Autre';
$string['niveau6'] = 'Enseignement supérieur';
$string['niveaux_libelle'] = 'Niveaux :';
$string['nonaffiche'] = 'Parcours PégaseLab « {$a} » non affiché.';
$string['pluginname'] = 'PégaseLab';
$string['portail'] = 'Adresse du portail PégaseLab';
$string['portail_desc'] = 'Sans chemin, par exemple https://pegaselab.org. Laisser vide pour pegaselab.org.';
$string['presentation'] = 'Dans tout texte de Moodle (page, étiquette, forum, description…), le raccourci [pegase code=27xwn] affiche la carte d\'un parcours PégaseLab, auquel les participants peuvent jouer sans quitter Moodle. Paramètres facultatifs : jeu=non (carte seule), mode=article|pleinecran|onglet, hauteur=700. Un parcours est intégrable s\'il est au catalogue PégaseLab, ou si son auteur a choisi l\'intégration web (case « Intégration web » de l\'onglet Diffusion).';
$string['privacy:metadata'] = 'Le filtre PégaseLab n\'enregistre aucune donnée personnelle. Le serveur Moodle lit les données du parcours sur le portail PégaseLab ; le navigateur du participant ne contacte le portail que s\'il clique sur « Jouer », et le portail compte alors la partie avec le domaine du site Moodle.';
$string['qrcode_aide'] = 'Scannez ce QR code avec l\'application PégaseLab pour ajouter le parcours sur votre appareil.';
$string['qrcode_alt'] = 'QR code du parcours pour l\'application PégaseLab';
$string['qrcode_ouvrir'] = 'Ouvrir dans l\'application PégaseLab';
$string['titre_apparence'] = 'Apparence de la carte';
$string['titre_jeu'] = 'Jeu';
$string['titre_portail'] = 'Portail';
$string['voir_catalogue'] = 'Voir au catalogue';
