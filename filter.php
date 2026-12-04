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
 * Filtre PégaseLab pour Moodle 4.1 à 4.4 : ces versions cherchent la classe filter_pegaselab dans ce fichier.
 *
 * Depuis Moodle 4.5, le filtre est la classe \filter_pegaselab\text_filter (classes/text_filter.php), et ce fichier
 * n'est plus lu.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

class_alias(\filter_pegaselab\text_filter::class, 'filter_pegaselab');
