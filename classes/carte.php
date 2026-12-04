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
 * Carte d'un parcours : données du gabarit templates/carte.mustache, que le thème peut remplacer
 * (theme/<thème>/templates/filter_pegaselab/carte.mustache).
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class carte {
    /** Nombre de mots gardés de la description */
    const MOTS_DESCRIPTION = 70;

    /** @var bool le script de jeu est déjà demandé pour la page */
    private static $script = false;

    /**
     * Carte du parcours, ou message s'il n'est pas disponible : discret pour les visiteurs, détaillé pour les personnes
     * qui peuvent modifier le contenu
     *
     * @param array<string, string> $attributs attributs du raccourci : code, jeu, mode, hauteur
     * @param \context $contexte contexte du texte filtré
     * @return string HTML
     */
    public static function rendre(array $attributs, \context $contexte): string {
        global $OUTPUT;

        $code = trim($attributs['code'] ?? '');
        $redacteur = self::redacteur($contexte);
        if ($code === '' && !$redacteur) {
            return '';
        }
        $fiche = portail::fiche($code);
        if (isset($fiche['erreur'])) {
            return self::indisponible($code, (string) $fiche['erreur'], $redacteur);
        }

        $donnees = self::donnees(
            $fiche,
            reglages::mode($attributs['mode'] ?? '', $attributs['jeu'] ?? ''),
            reglages::hauteur($attributs['hauteur'] ?? '')
        );
        if ($donnees['zone']) {
            self::script();
        }

        return $OUTPUT->render_from_template('filter_pegaselab/carte', $donnees);
    }

    /**
     * Données du gabarit carte.mustache (voir l'exemple en tête du gabarit)
     *
     * @param array $fiche fiche v1 du portail
     * @param string $mode article, pleinecran, onglet, ou chaîne vide sans bouton « Jouer »
     * @param int $hauteur hauteur de départ du jeu
     * @return array
     */
    public static function donnees(array $fiche, string $mode, int $hauteur): array {
        $code = portail::code((string) ($fiche['code'] ?? ''));
        $liens = is_array($fiche['liens'] ?? null) ? $fiche['liens'] : [];
        $licence = is_array($fiche['licence'] ?? null) ? (string) ($fiche['licence']['libelle'] ?? '') : '';

        return [
            'code' => $code,
            'nom' => (string) ($fiche['nom'] ?? ''),
            'langue' => (string) ($fiche['langue'] ?? 'fr'),
            'activite' => is_array($fiche['activite'] ?? null) ? (string) ($fiche['activite']['nom'] ?? '') : '',
            'image' => reglages::afficher('image') ? portail::image_locale((string) ($fiche['image'] ?? '')) : '',
            'niveaux' => reglages::afficher('niveaux') ? self::libelles($fiche['niveaux'] ?? [], 'niveau') : '',
            'auteur' => reglages::afficher('auteur') ? (string) ($fiche['auteur'] ?? '') : '',
            'description' => reglages::afficher('description') ? self::couper((string) ($fiche['description'] ?? '')) : '',
            'categories' => reglages::afficher('categories') ? self::libelles($fiche['categories'] ?? [], 'categorie') : '',
            'licence' => reglages::afficher('licence') ? $licence : '',
            'catalogue' => reglages::afficher('catalogue') ? self::lien($liens['catalogue'] ?? '') : '',
            'qrcode' => reglages::afficher('qrcode') ? self::lien($liens['qrcode'] ?? '') : '',
            'style' => reglages::style(),
            'jouer' => $mode !== '',
            'mode' => $mode,
            'urljouer' => reglages::portail() . '/integrer/' . rawurlencode($code),
            'hauteur' => $hauteur,
            'onglet' => $mode === 'onglet',
            'zone' => $mode === 'article' || $mode === 'pleinecran',
        ];
    }

    /**
     * Message « parcours indisponible »
     *
     * @param string $code
     * @param string $erreur code, absent ou reseau
     * @param bool $redacteur la personne peut modifier le contenu : le message donne la raison
     * @return string HTML
     */
    private static function indisponible(string $code, string $erreur, bool $redacteur): string {
        if (!$redacteur) {
            return \html_writer::div(get_string('indisponible', 'filter_pegaselab'), 'pegaselab-indisponible');
        }
        $raison = in_array($erreur, ['code', 'absent', 'reseau'], true) ? $erreur : 'reseau';

        return \html_writer::div(
            \html_writer::tag('strong', s(get_string('nonaffiche', 'filter_pegaselab', $code))) . \html_writer::empty_tag('br')
                . s(get_string('erreur_' . $raison, 'filter_pegaselab')),
            'pegaselab-indisponible pegaselab-indisponible--detail'
        );
    }

    /**
     * La personne peut modifier le contenu filtré (enseignants, gestionnaires) : elle voit la raison d'une carte absente
     *
     * @param \context $contexte
     * @return bool
     */
    private static function redacteur(\context $contexte): bool {
        return isloggedin() && !isguestuser() && has_capability('moodle/course:manageactivities', $contexte);
    }

    /**
     * Demande le script de jeu (amd/src/jeu.js), une fois par page
     */
    private static function script(): void {
        global $PAGE;
        if (!self::$script) {
            self::$script = true;
            $PAGE->requires->js_call_amd('filter_pegaselab/jeu', 'init');
        }
    }

    /**
     * Libellés traduits d'une liste de la fiche (catégories, niveaux, classes), par leur identifiant ; à défaut, le
     * libellé français de la fiche
     *
     * @param mixed $elements liste de {id, libelle}
     * @param string $prefixe préfixe des chaînes de langue : categorie, niveau ou classe
     * @return string
     */
    public static function libelles($elements, string $prefixe): string {
        if (!is_array($elements)) {
            return '';
        }
        $chaines = get_string_manager();
        $libelles = [];
        foreach ($elements as $element) {
            if (!is_array($element)) {
                continue;
            }
            $identifiant = $prefixe . (int) ($element['id'] ?? 0);
            $libelles[] = $chaines->string_exists($identifiant, 'filter_pegaselab')
                ? get_string($identifiant, 'filter_pegaselab') : (string) ($element['libelle'] ?? '');
        }

        return implode(', ', array_filter($libelles));
    }

    /**
     * Description coupée après MOTS_DESCRIPTION mots
     *
     * @param string $texte
     * @return string
     */
    public static function couper(string $texte): string {
        $mots = preg_split('/\s+/u', trim($texte), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($mots) <= self::MOTS_DESCRIPTION) {
            return implode(' ', $mots);
        }

        return implode(' ', array_slice($mots, 0, self::MOTS_DESCRIPTION)) . '…';
    }

    /**
     * Lien http(s), chaîne vide sinon
     *
     * @param mixed $url
     * @return string
     */
    public static function lien($url): string {
        $url = (string) $url;

        return preg_match('~^https?://~i', $url) ? $url : '';
    }
}
