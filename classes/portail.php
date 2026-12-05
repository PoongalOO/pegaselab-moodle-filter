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
 * Échanges avec le portail PégaseLab (contrat v1, docs/INTEGRATION-API.md du dépôt PégaseLab).
 *
 * - Fiche d'un parcours, gardée dans le cache de Moodle (MUC, définition « fiches ») : relue au plus une fois par heure,
 *   et la dernière fiche connue sert encore si le portail ne répond pas.
 * - Copie de l'image du parcours dans les fichiers de Moodle, servie par pluginfile.php : les visiteurs ne contactent
 *   pas le portail en affichant la carte.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class portail {
    /** Version du filtre, pour l'agent utilisateur des requêtes (même valeur que $plugin->release de version.php) */
    const VERSION = '1.0.0';

    /** Durée de cache d'une fiche, en secondes */
    const CACHE = HOURSECS;

    /** Durée de cache d'une réponse « parcours absent » (non intégrable), en secondes */
    const CACHE_ABSENT = 5 * MINSECS;

    /** Une fiche connue reste disponible ce temps-là quand le portail ne répond pas */
    const CONSERVATION = 30 * DAYSECS;

    /** Taille maximale d'une réponse ou d'une image, en octets */
    const TAILLE_MAX = 2000000;

    /** Zone de fichiers des images copiées (contexte système) */
    const ZONE_IMAGES = 'images';

    /** Types d'image acceptés, par extension */
    const IMAGES = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif',
        'webp' => 'image/webp'];

    /**
     * Code de parcours valide (lettres, chiffres, tiret et souligné), chaîne vide sinon
     *
     * @param string $code
     * @return string
     */
    public static function code(string $code): string {
        $code = trim($code);

        return preg_match('/^[0-9A-Za-z_-]{1,40}$/', $code) ? $code : '';
    }

    /**
     * Fiche d'un parcours intégrable, au catalogue ou en intégration web (format v1), ou
     * ['erreur' => 'code'|'absent'|'reseau']
     *
     * @param string $code
     * @return array
     */
    public static function fiche(string $code): array {
        $code = self::code($code);
        if ($code === '') {
            return ['erreur' => 'code'];
        }
        $portail = reglages::portail();
        $cache = \cache::make('filter_pegaselab', 'fiches');
        $cle = md5($portail . '|' . $code);

        $copie = $cache->get($cle);
        if (
            is_array($copie) && isset($copie['fiche'], $copie['lu']) && is_array($copie['fiche'])
                && time() - (int) $copie['lu'] < self::CONSERVATION
        ) {
            $delai = isset($copie['fiche']['erreur']) ? self::CACHE_ABSENT : self::CACHE;
            if (time() - (int) $copie['lu'] < $delai) {
                return $copie['fiche'];
            }
        } else {
            $copie = null;
        }

        [$statut, $contenu] = self::lire($portail . '/api/integration/v1/parcours/' . rawurlencode($code));
        if ($statut === 200) {
            $fiche = json_decode($contenu, true);
            if (is_array($fiche) && (int) ($fiche['version'] ?? 0) === 1 && ($fiche['code'] ?? '') !== '') {
                $cache->set($cle, ['fiche' => $fiche, 'lu' => time()]);

                return $fiche;
            }
        }
        if ($statut === 404) {
            $absent = ['erreur' => 'absent'];
            $cache->set($cle, ['fiche' => $absent, 'lu' => time()]);

            return $absent;
        }

        // Portail injoignable : la dernière fiche connue plutôt qu'une carte vide.
        if ($copie !== null && !isset($copie['fiche']['erreur'])) {
            return $copie['fiche'];
        }

        return ['erreur' => 'reseau'];
    }

    /**
     * Copie locale de l'image d'un parcours, servie par Moodle : adresse de la copie, chaîne vide si l'image ne vient pas
     * du portail configuré ou ne peut pas être copiée
     *
     * @param string $url
     * @return string
     */
    public static function image_locale(string $url): string {
        $extension = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (!isset(self::IMAGES[$extension]) || strpos($url, reglages::portail() . '/') !== 0) {
            return '';
        }
        $contexte = \context_system::instance();
        $nom = md5($url) . '.' . $extension;
        $fichiers = get_file_storage();
        $fichier = $fichiers->get_file($contexte->id, 'filter_pegaselab', self::ZONE_IMAGES, 0, '/', $nom);

        if (!$fichier) {
            [$statut, $contenu] = self::lire($url);
            $infos = ($statut === 200 && $contenu !== '') ? @getimagesizefromstring($contenu) : false;
            if (!$infos || ($infos['mime'] ?? '') !== self::IMAGES[$extension]) {
                return '';
            }
            try {
                $fichiers->create_file_from_string([
                    'contextid' => $contexte->id,
                    'component' => 'filter_pegaselab',
                    'filearea' => self::ZONE_IMAGES,
                    'itemid' => 0,
                    'filepath' => '/',
                    'filename' => $nom,
                ], $contenu);
            } catch (\Exception $erreur) {
                // Image copiée entre-temps par une autre requête, ou stockage impossible : la carte reste sans image.
                if (!$fichiers->file_exists($contexte->id, 'filter_pegaselab', self::ZONE_IMAGES, 0, '/', $nom)) {
                    return '';
                }
            }
        }

        return \moodle_url::make_pluginfile_url($contexte->id, 'filter_pegaselab', self::ZONE_IMAGES, 0, '/', $nom)->out(false);
    }

    /**
     * Requête GET vers le portail configuré
     *
     * @param string $url
     * @return array [statut HTTP (0 si pas de réponse), contenu]
     */
    private static function lire(string $url): array {
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');

        $curl = new \curl();
        $curl->setHeader(['Accept: application/json, image/*']);
        $contenu = $curl->get($url, [], [
            'CURLOPT_TIMEOUT' => 10,
            'CURLOPT_CONNECTTIMEOUT' => 5,
            'CURLOPT_MAXREDIRS' => 2,
            'CURLOPT_USERAGENT' => 'PegaseLab-Moodle/' . self::VERSION . '; ' . $CFG->wwwroot,
        ]);
        $info = $curl->get_info();
        if ($curl->get_errno() || !is_string($contenu) || strlen($contenu) > self::TAILLE_MAX) {
            return [0, ''];
        }

        return [(int) ($info['http_code'] ?? 0), $contenu];
    }
}
