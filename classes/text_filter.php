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

// Classe de base des filtres : \core_filters\text_filter depuis Moodle 4.5, \moodle_text_filter avant.
if (class_exists(\core_filters\text_filter::class)) {
    class_alias(\core_filters\text_filter::class, base_text_filter::class);
} else {
    class_alias(\moodle_text_filter::class, base_text_filter::class);
}

/**
 * Filtre PégaseLab : remplace [pegase code=27xwn] par la carte du parcours PégaseLab (au catalogue ou en intégration web).
 *
 * Paramètres facultatifs, comme le modèle SPIP et le raccourci WordPress : jeu=non, mode=article|pleinecran|onglet,
 * hauteur=600. Les valeurs peuvent être entre guillemets ou non.
 *
 * @package    filter_pegaselab
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class text_filter extends base_text_filter {
    /** Un raccourci [pegase …], seul dans son paragraphe ou non (une carte ne peut pas être dans un paragraphe) */
    const RACCOURCI = '~(<p\b[^>]*>\s*)?\[pegase\b([^\]]{0,500})\](\s*</p>)?~iu';

    /** Passages laissés tels quels : code et texte préformaté, pour pouvoir montrer le raccourci en exemple */
    const PROTEGES = '~<(pre|code)\b.*?</\1\s*>~isu';

    /**
     * Remplace les raccourcis [pegase …] du texte
     *
     * @param string $text texte HTML
     * @param array $options options de format_text
     * @return string
     */
    public function filter($text, array $options = []) {
        if (!is_string($text) || stripos($text, '[pegase') === false) {
            return $text;
        }
        $morceaux = preg_split(self::PROTEGES, $text, -1, PREG_SPLIT_OFFSET_CAPTURE);
        if ($morceaux === false) {
            return $text;
        }
        // Les morceaux hors <pre> et <code> sont filtrés, les passages protégés recopiés tels quels.
        $resultat = '';
        $position = 0;
        foreach ($morceaux as [$morceau, $debut]) {
            $resultat .= substr($text, $position, $debut - $position) . $this->remplacer($morceau);
            $position = $debut + strlen($morceau);
        }

        return $resultat;
    }

    /**
     * Remplace les raccourcis d'un morceau de texte hors code
     *
     * @param string $texte
     * @return string
     */
    private function remplacer(string $texte): string {
        if (stripos($texte, '[pegase') === false) {
            return $texte;
        }
        $resultat = preg_replace_callback(self::RACCOURCI, function (array $trouve): string {
            $carte = carte::rendre(self::attributs($trouve[2]), $this->context);
            $ouvrant = $trouve[1] ?? '';
            $fermant = $trouve[3] ?? '';
            if ($ouvrant !== '' && $fermant !== '') {
                // Raccourci seul dans son paragraphe : le paragraphe est remplacé par la carte.
                return $carte;
            }

            return $ouvrant . $carte . $fermant;
        }, $texte);

        return $resultat ?? $texte;
    }

    /**
     * Attributs d'un raccourci : code="27xwn" mode=article jeu='non'…
     *
     * Les éditeurs de Moodle peuvent écrire les guillemets en entités, ou les remplacer par des guillemets typographiques.
     *
     * @param string $texte ce qui suit « pegase » dans le raccourci
     * @return array<string, string> attributs en minuscules
     */
    public static function attributs(string $texte): array {
        $texte = html_entity_decode($texte, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $attributs = [];
        $motif = '~([a-z]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|“([^”]*)”|«\s*([^»]*?)\s*»|([^\s"\'“”«»]+))~iu';
        if (preg_match_all($motif, $texte, $trouves, PREG_SET_ORDER)) {
            foreach ($trouves as $trouve) {
                $valeur = '';
                for ($i = 2; $i <= 6; $i++) {
                    if (($trouve[$i] ?? '') !== '') {
                        $valeur = $trouve[$i];
                        break;
                    }
                }
                $attributs[strtolower($trouve[1])] = trim($valeur);
            }
        }

        return $attributs;
    }
}
