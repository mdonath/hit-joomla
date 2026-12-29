<?php

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\HTML\HTMLHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Plaats\HtmlView $this */

// config
$params = ComponentHelper::getParams('com_kampinfo');

$plaats = $this->plaats;

?>
<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <h1>HIT <?= $plaats->naam ?></h1>
    </div>

    <div class="com-content-article__body">
        <?php if (!empty($plaats)) : ?>
            <div class="ki ki-plaats">
                <div class="ki-plaats-top">
                    <div class="ki-plaats-intro">
                        <?= $plaats->paginaIntro ?>
                        <div class="ki-plaats-photos">
                            <?php if (!empty($plaats->paginaFoto1)) : ?>
                                <img src="<?= $plaats->paginaFoto1 ?>" alt="<?= $plaats->paginaFoto1Alt ?>" loading="lazy">
                            <?php endif; ?>
                            <?php if (!empty($plaats->paginaFoto2)) : ?>
                                <img src="<?= $plaats->paginaFoto2 ?>" alt="<?= $plaats->paginaFoto2Alt ?>" loading="lazy">
                            <?php endif; ?>
                            <?php if (!empty($plaats->paginaFoto3)) : ?>
                                <img src="<?= $plaats->paginaFoto3 ?>" alt="<?= $plaats->paginaFoto3Alt ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ki-plaats-card"><img class="ki-plaats-logo" src="<?= $plaats->paginaLogo ?>" alt="Logo HIT <?= $plaats->naam ?>" width="196" height="392">
                        <p class="ki-plaats-where">
                            <span>Waar</span>
                            <strong><?= $plaats->paginaTerrein ?></strong>
                            <br><?= $plaats->paginaTerreinPlaats ?>, <?=  $plaats->paginaRegio ?>
                        </p>
                        <p class="ki-plaats-actions">
                            <a class="ki-plaats-btn" href="#route">Route en locatie</a>
                            <a class="ki-plaats-btn ki-plaats-btn-line" href="#contact">Contact</a>
                        </p>
                        <p class="ki-plaats-social">
                            <?php if (!empty($plaats->socialmediaInstagram)) : ?>
                                <a href="<?= $plaats->socialmediaInstagram ?>" title="HIT <?= $plaats->naam ?> op Instagram" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r=".6"></circle></svg></a>
                            <?php endif; ?>
                            <?php if (!empty($plaats->socialmediaFacebook)) : ?>
                                <a href="<?= $plaats->socialmediaFacebook ?>" title="HIT <?= $plaats->naam ?> op Facebook" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V10H6.5v3.5H9V21h3.5v-7.5H15l.5-3.5h-3V7a1 1 0 0 1 1-1H15z"></path></svg></a>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <div class="ki-plaats-kampen-head">
                    <h2>De kampen in <?= $plaats->naam ?></h2>
                    <p>Klik op een kamp voor alle informatie.</p>
                </div> 
                <div class="ki-plaats-kampen">
                    <?= HTMLHelper::_(
                        'content.prepare',
                        $this->createPluginString($plaats),
                        '', // Optional: Registry/params object
                        'com_kampinfo.plaats'
                    );
                    ?>
                </div>
                <div class="ki-plaats-info">
                    <?php if (!empty($plaats->paginaRoute)) : ?>
                        <section id="route">
                            <h2>Route en locatie</h2>
                            <?= $plaats->paginaRoute ?>
                        </section>
                    <?php endif; ?>
                    <section id="contact">
                        <h2>Contact</h2>

                        <h3>Vóór de HIT</h3>
                        <p>Vragen over een bepaalde HIT? Neem contact op met de contactpersoon van die HIT.</p>
                        <p>Algemene vragen en vragen over inschrijven: de <a href="/contact/hit-helpdesk">HIT-helpdesk van Scouting Nederland</a>.</p>
                        <?php if (!empty($plaats->paginaEmail)) : ?>
                            <p>Algemene vragen over HIT <?= $plaats->naam ?>: 
                                <?= HTMLHelper::_('email.cloak', $plaats->paginaEmail, 1, $plaats->paginaEmailLabel, 0) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($plaats->paginaContact)) : ?>
                            <h3>Tijdens de HIT</h3>
                            <?= $plaats->paginaContact ?>
                        <?php endif; ?>
                    </section>
                </div>
            </div>
            <?php else : ?>
                <p>Deze HIT is niet gevonden.</p>
            <?php endif; ?>
    </div>
</div>