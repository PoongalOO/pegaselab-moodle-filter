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
 * Filtre PégaseLab : réglages (Administration du site > Plugins > Filtres > PégaseLab).
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use filter_pegaselab\reglages;

if ($ADMIN->fulltree) {
    $composant = 'filter_pegaselab';

    $settings->add(new admin_setting_heading(
        'filter_pegaselab/presentation',
        '',
        get_string('presentation', $composant)
    ));

    // Portail : adresse sans chemin, vide pour pegaselab.org.
    $settings->add(new admin_setting_heading('filter_pegaselab/titre_portail', get_string('titre_portail', $composant), ''));
    $settings->add(new admin_setting_configtext(
        'filter_pegaselab/portail',
        get_string('portail', $composant),
        get_string('portail_desc', $composant),
        '',
        '/^(https?:\/\/[^\/?#\s]+\/?)?$/',
        40
    ));

    // Jeu.
    $settings->add(new admin_setting_heading('filter_pegaselab/titre_jeu', get_string('titre_jeu', $composant), ''));
    $modes = [];
    foreach (reglages::MODES as $mode) {
        $modes[$mode] = get_string('mode_' . $mode, $composant);
    }
    $settings->add(new admin_setting_configselect(
        'filter_pegaselab/mode',
        get_string('mode', $composant),
        get_string('mode_desc', $composant),
        reglages::DEFAUT['mode'],
        $modes
    ));
    $settings->add(new admin_setting_configtext(
        'filter_pegaselab/hauteur',
        get_string('hauteur', $composant),
        get_string('hauteur_desc', $composant),
        reglages::DEFAUT['hauteur'],
        '/^([3-9][0-9]{2}|1[0-9]{3}|2000)$/',
        6
    ));

    // Apparence de la carte.
    $settings->add(new admin_setting_heading('filter_pegaselab/titre_apparence', get_string('titre_apparence', $composant), ''));
    $settings->add(new admin_setting_configcolourpicker(
        'filter_pegaselab/couleur',
        get_string('couleur', $composant),
        get_string('couleur_desc', $composant),
        reglages::DEFAUT['couleur']
    ));
    $settings->add(new admin_setting_configcolourpicker(
        'filter_pegaselab/couleur_texte',
        get_string('couleur_texte', $composant),
        '',
        reglages::DEFAUT['couleur_texte']
    ));
    $settings->add(new admin_setting_configtext(
        'filter_pegaselab/arrondi',
        get_string('arrondi', $composant),
        get_string('arrondi_desc', $composant),
        reglages::DEFAUT['arrondi'],
        '/^([0-9]|[1-3][0-9]|40)$/',
        4
    ));

    $elements = [];
    foreach (reglages::ELEMENTS as $element) {
        $elements[$element] = get_string('element_' . $element, $composant);
    }
    $settings->add(new admin_setting_configmulticheckbox(
        'filter_pegaselab/elements',
        get_string('elements', $composant),
        get_string('elements_desc', $composant),
        array_fill_keys(reglages::ELEMENTS, 1),
        $elements
    ));
}
