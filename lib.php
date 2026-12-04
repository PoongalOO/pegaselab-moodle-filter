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
 * Filtre PégaseLab : images des parcours copiées sur le site, servies par pluginfile.php.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Sert une image de parcours copiée par le filtre (zone « images » du contexte système).
 *
 * Ces images sont publiques, comme au catalogue PégaseLab : pas de connexion demandée.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool false si l'image n'existe pas ; sinon l'image est envoyée et le script s'arrête
 */
function filter_pegaselab_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_SYSTEM || $filearea !== \filter_pegaselab\portail::ZONE_IMAGES || count($args) !== 2) {
        return false;
    }
    [$itemid, $nom] = $args;
    $fichier = get_file_storage()->get_file($context->id, 'filter_pegaselab', $filearea, (int) $itemid, '/', $nom);
    if (!$fichier || $fichier->is_directory()) {
        return false;
    }
    send_stored_file($fichier, WEEKSECS, 0, false, $options);
}
