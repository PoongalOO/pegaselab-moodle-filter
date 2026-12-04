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

namespace filter_pegaselab;

/**
 * Réglages du filtre (Administration du site > Plugins > Filtres > PégaseLab), complétés par les valeurs par défaut.
 *
 * Le portail par défaut peut aussi être fixé dans config.php : $CFG->filter_pegaselab_portail = 'https://…';
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class reglages {
    /** Portail PégaseLab par défaut */
    const PORTAIL = 'https://pegaselab.org';

    /** Modes de jeu : dans la page sous la carte, en plein écran, dans un nouvel onglet */
    const MODES = ['article', 'pleinecran', 'onglet'];

    /** Éléments de la carte qu'on peut masquer */
    const ELEMENTS = ['image', 'description', 'auteur', 'niveaux', 'categories', 'licence', 'qrcode', 'catalogue'];

    /** Valeurs par défaut */
    const DEFAUT = [
        'mode' => 'article',
        'hauteur' => 600,
        'couleur' => '#0086a1',
        'couleur_texte' => '#ffffff',
        'arrondi' => 12,
    ];

    /**
     * Un réglage, ou sa valeur par défaut s'il n'est pas défini
     *
     * @param string $cle
     * @return mixed
     */
    public static function valeur(string $cle) {
        $valeur = get_config('filter_pegaselab', $cle);

        return ($valeur === false || $valeur === null || $valeur === '') ? (self::DEFAUT[$cle] ?? '') : $valeur;
    }

    /**
     * Adresse du portail, sans barre finale : celle des réglages, sinon celle de config.php, sinon pegaselab.org
     *
     * @return string
     */
    public static function portail(): string {
        global $CFG;
        foreach ([get_config('filter_pegaselab', 'portail'), $CFG->filter_pegaselab_portail ?? ''] as $portail) {
            $portail = rtrim(trim((string) $portail), '/');
            if (preg_match('~^https?://[^/?#\s]+$~i', $portail)) {
                return $portail;
            }
        }

        return self::PORTAIL;
    }

    /**
     * Mode de jeu : celui du raccourci, sinon celui des réglages ; aucun avec jeu=non
     *
     * @param string $mode
     * @param string $jeu
     * @return string article, pleinecran, onglet, ou chaîne vide sans bouton « Jouer »
     */
    public static function mode(string $mode, string $jeu = ''): string {
        if (in_array(strtolower($jeu), ['non', 'no', '0', 'false'], true)) {
            return '';
        }
        if (in_array($mode, self::MODES, true)) {
            return $mode;
        }
        $defaut = (string) self::valeur('mode');

        return in_array($defaut, self::MODES, true) ? $defaut : 'article';
    }

    /**
     * Hauteur de départ du jeu, en pixels (300 à 2000) : celle du raccourci, sinon celle des réglages
     *
     * @param string $hauteur
     * @return int
     */
    public static function hauteur(string $hauteur): int {
        $hauteur = (int) $hauteur ?: (int) self::valeur('hauteur');

        return max(300, min(2000, $hauteur ?: 600));
    }

    /**
     * Élément de la carte à afficher d'après les réglages (tous par défaut)
     *
     * @param string $element
     * @return bool
     */
    public static function afficher(string $element): bool {
        $elements = get_config('filter_pegaselab', 'elements');
        if ($elements === false || $elements === null) {
            return true;
        }

        return in_array($element, explode(',', (string) $elements), true);
    }

    /**
     * Variables CSS tirées des réglages, pour l'attribut style de la carte : seulement celles qui diffèrent des valeurs par
     * défaut, pour que les variables CSS du thème s'appliquent tant qu'elles n'ont pas été changées
     *
     * @return string
     */
    public static function style(): string {
        $style = [];
        foreach (['couleur' => '--pegaselab-accent', 'couleur_texte' => '--pegaselab-accent-texte'] as $cle => $variable) {
            $couleur = strtolower(trim((string) self::valeur($cle)));
            if ($couleur !== self::DEFAUT[$cle] && preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/', $couleur)) {
                $style[] = $variable . ': ' . $couleur;
            }
        }
        $arrondi = (int) self::valeur('arrondi');
        if ($arrondi !== self::DEFAUT['arrondi'] && $arrondi >= 0 && $arrondi <= 40) {
            $style[] = '--pegaselab-arrondi: ' . $arrondi . 'px';
        }

        return implode('; ', $style);
    }
}
