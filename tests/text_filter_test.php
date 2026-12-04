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
 * Tests du filtre PégaseLab.
 *
 * Aucune requête vers le portail : les fiches sont posées dans le cache, et le portail configuré (localhost) est refusé
 * par la protection cURL de Moodle, ce qui simule un portail injoignable.
 *
 * @package    filter_pegaselab
 * @category   test
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(text_filter::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(carte::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(portail::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(reglages::class)]
final class text_filter_test extends \advanced_testcase {
    /** Portail des tests : jamais contacté */
    const PORTAIL = 'http://localhost';

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        set_config('portail', self::PORTAIL, 'filter_pegaselab');
        set_config('curlsecurityblockedhosts', 'localhost');
    }

    /**
     * Fiche v1 d'essai
     *
     * @param string $code
     * @return array
     */
    private function fiche(string $code = '27xwn'): array {
        return [
            'version' => 1,
            'code' => $code,
            'nom' => 'Le trésor <du> château',
            'langue' => 'fr',
            'activite' => ['code' => 'jeudepiste', 'nom' => 'Jeu de piste'],
            'description' => 'Une description',
            'auteur' => 'Camille',
            'image' => null,
            'categories' => [['id' => 5, 'libelle' => 'Mathématiques']],
            'niveaux' => [['id' => 3, 'libelle' => 'Collège'], ['id' => 99, 'libelle' => 'Niveau inconnu']],
            'classes' => [],
            'motsCles' => [],
            'licence' => ['id' => 1, 'libelle' => 'CC BY-SA', 'texte' => ''],
            'jouableEnIframe' => true,
            'liens' => [
                'jouer' => self::PORTAIL . '/integrer/' . $code,
                'catalogue' => self::PORTAIL . '/catalogue/#/fiche/' . $code,
                'qrcode' => self::PORTAIL . '/qrcode/' . $code . '.png',
                'lecteur' => 'javascript:alert(1)',
            ],
        ];
    }

    /**
     * Pose une fiche dans le cache, lue il y a $age secondes
     *
     * @param string $code
     * @param array $fiche
     * @param int $age
     */
    private function cacher(string $code, array $fiche, int $age = 0): void {
        $cache = \cache::make('filter_pegaselab', 'fiches');
        $cache->set(md5(self::PORTAIL . '|' . $code), ['fiche' => $fiche, 'lu' => time() - $age]);
    }

    /**
     * Texte filtré dans le contexte système
     *
     * @param string $texte
     * @return string
     */
    private function filtrer(string $texte): string {
        $filtre = new text_filter(\context_system::instance(), []);

        return $filtre->filter($texte);
    }

    public function test_attributs(): void {
        $this->assertSame(['code' => '27xwn'], text_filter::attributs(' code=27xwn'));
        $this->assertSame(['code' => '27xwn', 'mode' => 'onglet'], text_filter::attributs(' code="27xwn" mode=\'onglet\''));
        $this->assertSame(['code' => '27xwn', 'jeu' => 'non'], text_filter::attributs(' code=&quot;27xwn&quot; jeu=“non”'));
        $this->assertSame(['code' => '27xwn', 'hauteur' => '700'], text_filter::attributs(' CODE = « 27xwn » hauteur=700'));
    }

    public function test_texte_sans_raccourci(): void {
        $texte = '<p>Rien à remplacer [pegasus] ici.</p>';
        $this->assertSame($texte, $this->filtrer($texte));
    }

    public function test_carte(): void {
        $this->setAdminUser();
        $this->cacher('27xwn', $this->fiche());
        $html = $this->filtrer('<p>Avant</p><p>[pegase code=27xwn]</p><p>Après</p>');

        $this->assertStringContainsString('class="pegaselab-carte"', $html);
        // Le paragraphe du raccourci est remplacé par la carte.
        $this->assertStringNotContainsString('<p><div', $html);
        $this->assertStringContainsString('<p>Avant</p>', $html);
        $this->assertStringContainsString('<p>Après</p>', $html);
        // Textes du portail échappés.
        $this->assertStringContainsString('Le trésor &lt;du&gt; château', $html);
        $this->assertStringNotContainsString('<du>', $html);
        // Libellés traduits par identifiant, libellé de la fiche à défaut.
        $this->assertStringContainsString('Lower secondary school, Niveau inconnu', $html);
        $this->assertStringContainsString('Mathematics', $html);
        // Bouton de jeu dans la page (mode par défaut), zone de jeu.
        $this->assertStringContainsString('data-pegaselab-jouer="article"', $html);
        $this->assertStringContainsString('href="' . self::PORTAIL . '/integrer/27xwn"', $html);
        $this->assertStringContainsString('data-pegaselab-zone', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_options_du_raccourci(): void {
        $this->cacher('27xwn', $this->fiche());

        $html = $this->filtrer('<p>[pegase code=27xwn jeu=non]</p>');
        $this->assertStringContainsString('pegaselab-carte', $html);
        $this->assertStringNotContainsString('data-pegaselab-jouer', $html);
        $this->assertStringNotContainsString('data-pegaselab-zone', $html);

        $html = $this->filtrer('<p>[pegase code=27xwn mode=onglet]</p>');
        $this->assertStringContainsString('data-pegaselab-jouer="onglet"', $html);
        $this->assertStringContainsString('Play (new tab)', $html);
        $this->assertStringNotContainsString('data-pegaselab-zone', $html);

        $html = $this->filtrer('<p>[pegase code=27xwn hauteur=50]</p>');
        $this->assertStringContainsString('data-pegaselab-hauteur="300"', $html);
    }

    public function test_reglages(): void {
        $this->cacher('27xwn', $this->fiche());
        set_config('mode', 'pleinecran', 'filter_pegaselab');
        set_config('couleur', '#C0392B', 'filter_pegaselab');
        set_config('arrondi', '0', 'filter_pegaselab');
        set_config('elements', 'image,description', 'filter_pegaselab');

        $html = $this->filtrer('[pegase code=27xwn]');
        $this->assertStringContainsString('data-pegaselab-jouer="pleinecran"', $html);
        $this->assertStringContainsString('style="--pegaselab-accent: #c0392b; --pegaselab-arrondi: 0px"', $html);
        $this->assertStringNotContainsString('Camille', $html);
        $this->assertStringNotContainsString('pegaselab-carte__qrcode', $html);
        $this->assertStringNotContainsString('pegaselab-lien', $html);
        $this->assertStringContainsString('Une description', $html);
    }

    public function test_code_dans_du_code(): void {
        $this->cacher('27xwn', $this->fiche());
        $texte = '<pre>[pegase code=27xwn]</pre><p>Exemple : <code>[pegase code=27xwn]</code></p>';
        $this->assertSame($texte, $this->filtrer($texte));
    }

    public function test_messages(): void {
        $this->cacher('absent1', ['erreur' => 'absent']);

        // Un élève : message discret.
        $this->setUser($this->getDataGenerator()->create_user());
        $html = $this->filtrer('[pegase code=absent1] [pegase code=mauvais!] [pegase]');
        $this->assertSame(2, substr_count($html, 'This trail is not available at the moment.'));
        $this->assertStringNotContainsString('absent1', $html);

        // Un administrateur : la raison.
        $this->setAdminUser();
        $html = $this->filtrer('[pegase code=absent1]');
        $this->assertStringContainsString('PégaseLab trail “absent1” not displayed.', $html);
        $this->assertStringContainsString('This trail is not in the PégaseLab catalogue', $html);
        $html = $this->filtrer('[pegase code=mauvais!]');
        $this->assertStringContainsString('Invalid trail code', $html);
    }

    public function test_portail_injoignable(): void {
        $this->setAdminUser();

        // Sans fiche connue : message.
        $this->assertStringContainsString('The PégaseLab portal is not responding', $this->filtrer('[pegase code=27xwn]'));

        // Fiche connue mais périmée : elle sert encore.
        $this->cacher('27xwn', $this->fiche(), 2 * HOURSECS);
        $this->assertStringContainsString('pegaselab-carte', $this->filtrer('[pegase code=27xwn]'));

        // Au-delà de la durée de conservation : plus de carte.
        $this->cacher('27xwn', $this->fiche(), 31 * DAYSECS);
        $this->assertStringContainsString('The PégaseLab portal is not responding', $this->filtrer('[pegase code=27xwn]'));

        // Moodle signale chaque adresse bloquée par la protection cURL : attendu ici.
        $this->resetDebugging();
    }

    public function test_portail(): void {
        global $CFG;
        set_config('portail', '', 'filter_pegaselab');
        $this->assertSame('https://pegaselab.org', reglages::portail());
        $CFG->filter_pegaselab_portail = 'https://essai.example.org/';
        $this->assertSame('https://essai.example.org', reglages::portail());
        set_config('portail', 'http://autre.example.org', 'filter_pegaselab');
        $this->assertSame('http://autre.example.org', reglages::portail());
        set_config('portail', 'ftp://mauvais', 'filter_pegaselab');
        $this->assertSame('https://essai.example.org', reglages::portail());
    }

    public function test_image_hors_portail(): void {
        $this->assertSame('', portail::image_locale('https://ailleurs.example.org/image.png'));
        $this->assertSame('', portail::image_locale(self::PORTAIL . '/image.svg'));
    }
}
