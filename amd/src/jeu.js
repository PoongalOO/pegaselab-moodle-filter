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
 * Jeu d'un parcours du catalogue PégaseLab dans la page. Même fonctionnement que les plugins SPIP et WordPress.
 *
 * Bouton [data-pegaselab-jouer] de la carte (templates/carte.mustache) :
 * - article : l'iframe du jeu est créée au clic (le portail n'est contacté qu'à ce moment), sous la carte ; un second
 *   clic la ferme ;
 * - pleinecran : même iframe, affichée en plein écran ;
 * - onglet : lien simple, rien à faire ici. Sans script, chaque bouton reste un lien qui ouvre le jeu dans un onglet.
 *
 * Hauteur : le lecteur intégré envoie {type: 'pegaselab:hauteur', hauteur} ; seuls les messages venus d'une iframe de
 * jeu, et de l'origine de son adresse, sont pris en compte.
 *
 * @module     filter_pegaselab/jeu
 * @copyright  2026 Poongaloo
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const MESSAGE_HAUTEUR = 'pegaselab:hauteur';

let actif = false;

/**
 * Ouvre le jeu sous la carte, ou le ferme s'il est déjà ouvert (mode article)
 *
 * @param {HTMLAnchorElement} bouton bouton « Jouer » de la carte
 * @param {string} mode article ou pleinecran
 * @returns {boolean} faux si la carte n'a pas de zone de jeu : le lien s'ouvre alors normalement
 */
const ouvrir = (bouton, mode) => {
    const carte = bouton.closest('[data-pegaselab-carte]');
    const zone = carte && carte.querySelector('[data-pegaselab-zone]');
    if (!zone) {
        return false;
    }
    let iframe = zone.querySelector('iframe');
    if (iframe && mode === 'article') {
        // Second clic : fermer le jeu.
        zone.hidden = true;
        zone.removeChild(iframe);
        bouton.textContent = bouton.getAttribute('data-pegaselab-libelle') || bouton.textContent;
        bouton.setAttribute('aria-expanded', 'false');
        return true;
    }
    if (!iframe) {
        iframe = document.createElement('iframe');
        iframe.src = bouton.href;
        iframe.title = bouton.getAttribute('data-pegaselab-titre') || '';
        iframe.height = bouton.getAttribute('data-pegaselab-hauteur') || '600';
        iframe.setAttribute('allow', 'fullscreen; geolocation; camera; autoplay');
        iframe.setAttribute('allowfullscreen', '');
        iframe.setAttribute('referrerpolicy', 'origin');
        iframe.setAttribute('data-pegaselab-iframe', '');
        zone.appendChild(iframe);
    }
    zone.hidden = false;
    if (mode === 'pleinecran' && zone.requestFullscreen) {
        zone.requestFullscreen().catch(() => {
            // Plein écran refusé : le jeu reste dans la page.
        });
    }
    if (mode === 'article') {
        bouton.setAttribute('data-pegaselab-libelle', bouton.textContent);
        bouton.textContent = bouton.getAttribute('data-pegaselab-fermer') || bouton.textContent;
        bouton.setAttribute('aria-expanded', 'true');
    }
    iframe.focus();
    return true;
};

/**
 * Clic sur un bouton « Jouer »
 *
 * @param {MouseEvent} evenement
 */
const cliquer = (evenement) => {
    const bouton = evenement.target.closest && evenement.target.closest('[data-pegaselab-jouer]');
    if (!bouton || evenement.button !== 0 || evenement.ctrlKey || evenement.metaKey || evenement.shiftKey) {
        return;
    }
    const mode = bouton.getAttribute('data-pegaselab-jouer');
    if ((mode === 'article' || mode === 'pleinecran') && ouvrir(bouton, mode)) {
        evenement.preventDefault();
    }
};

/**
 * Hauteur envoyée par le jeu
 *
 * @param {MessageEvent} evenement
 */
const recevoir = (evenement) => {
    const donnees = evenement.data;
    if (!donnees || donnees.type !== MESSAGE_HAUTEUR || typeof donnees.hauteur !== 'number') {
        return;
    }
    const iframes = document.querySelectorAll('iframe[data-pegaselab-iframe]');
    for (const iframe of iframes) {
        if (iframe.contentWindow === evenement.source && new URL(iframe.src, location.href).origin === evenement.origin) {
            const hauteur = Math.max(300, Math.min(4000, Math.round(donnees.hauteur)));
            if (!document.fullscreenElement) {
                iframe.style.height = hauteur + 'px';
            }
            return;
        }
    }
};

/**
 * Active les boutons « Jouer » de la page, une seule fois même si plusieurs cartes le demandent
 */
export const init = () => {
    if (actif) {
        return;
    }
    actif = true;
    document.addEventListener('click', cliquer);
    window.addEventListener('message', recevoir);
};
