<?php 

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\HTML\HTMLHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Courant\HtmlView $this */

// config
$params = ComponentHelper::getParams('com_kampinfo');

$project = $this->hitCourantData;

?> 
<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <h1>HIT Courant</h1>
    </div>

    <div class="com-content-article__body">
        <div class="ki ki-courant">
            <div class="ki-courant-main">
                <img class="ki-courant-cover" src="<?= $project->courantVoorkant ?>" width="480" height="679" alt="Voorkant van de HIT Courant">
                <div class="ki-courant-body">
                    <p class="ki-courant-label">HIT Courant <?php echo ($project->jaar); ?></p>

                    <h2>Alle HITs in één krant</h2>
                    <?php if (!$project->hitCourantOnline): ?>

                        <p class="ki-courant-warning">De HIT Courant is nog niet online. Vanaf <?= HTMLHelper::_('date', $project->courantOnlineVanaf, 'j F Y') ?> kun je hem hier bekijken.</p>
                        <?php if (!empty($project->courantLink)): ?>
                            <p class="ki-courant-warning">Wil je alvast een kijkje nemen? Bekijk dan de HIT Courant van vorig jaar.</p>
                            <p class="ki-courant-actions">
                                <a class="ki-courant-btn" href="<?= $project->courantLink ?>" target="_blank" rel="noopener">Courant van vorig jaar</a>
                            </p>
                        <?php endif; ?>

                    <?php else: ?>

                        <p>In de HIT Courant staan alle kampen van de <?= count($project->plaatsen) ?> HIT-plaatsen bij elkaar: wat je gaat doen, voor welke leeftijd en wat het kost. Handig om samen met je groep of je ouders door te bladeren en te kiezen.</p>
                        <p class="ki-courant-actions">
                            <a class="ki-courant-btn" href="<?= $project->courantLink ?>" target="_blank" rel="noopener">Bekijk de Courant (pdf)</a>
                            <a class="ki-courant-btn ki-courant-btn-line" href="/hit-activiteiten/hit-kiezer">Naar de HIT Kiezer</a>
                        </p>

                    <?php endif; ?>
                </div>
            </div>
            <p class="ki-courant-more">Liever op de site kijken? Bekijk <a href="/hit-activiteiten/overzicht">alle kampen op een rij</a> of kies eerst <a href="/hit-plaatsen/overzicht">een HIT-plaats</a>.</p>
        </div>
    </div>
</div>
