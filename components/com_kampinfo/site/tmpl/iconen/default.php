<?php

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\HTML\HTMLHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Iconen\HtmlView $this */

// config
$params = ComponentHelper::getParams('com_kampinfo');

$hitIconen = $this->hitIconen;
$hitIconGroepen = $this->hitIconGroepen;
$activiteitengebieden = $this->activiteitengebieden;

function filteredOnTekst(array $hitIconen, string $startsWith) {
    return array_filter($hitIconen, function ($icoon) use ($startsWith) {
        return \str_starts_with($icoon->tekst, $startsWith);
    });
}

function filteredOnGroep(array $hitIconen, string $groep) {
    return array_filter($hitIconen, function ($icoon) use ($groep) {
        return $icoon->groep === $groep;
    });
}

?>
<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <h1>Betekenis van de iconen</h1>
    </div>

    <div class="com-content-article__body">
        <div class="ki ki-iconen">
            <p class="ki-iconen-intro">Bij elke HIT staan icoontjes die laten zien wat je kunt verwachten: hoe je slaapt, hoe ver je loopt, wat je eet en wat je moet kunnen. Hieronder staat wat ze betekenen.</p>
            <p>Je kunt ook zien wat een icoon betekent als je op de website met je muispijl over het icoontje heen gaat.</p>

            <ul class="ki-iconen-nav">
                <?php foreach ($hitIconGroepen as $key => $value): ?>
                    <li><a href="#<?= $key; ?>"><?= $value; ?></a></li>
                <?php endforeach; ?>
                <li><a href="#activiteitengebieden">Activiteitengebieden</a></li>
            </ul>

            <?php foreach ($hitIconGroepen as $groep => $groepOmschrijving): ?>
                <section id="<?= $groep; ?>">
                    <h2><?= $groepOmschrijving; ?></h2>
                    <ul class="ki-iconen-grid">
                        <?php if ($groep === 'afstand') : ?>
                            <li class="ki-iconen-wide">
                                <span class="ki-iconen-row">
                                    <?php foreach (\filteredOnTekst($hitIconen, 'Totale afstand is') as $icoonNaam => $icoon): ?>
                                        <img src="/media/com_kampinfo/images/mdpi/<?= $icoonNaam ?>.png" alt="<?= $icoon->tekst ?>">
                                    <?php endforeach; ?>
                                </span>
                                <span>Totale afstand. Het getal op het icoon is het aantal kilometers.</span>
                            </li>
                            <li class="ki-iconen-wide">
                                <span class="ki-iconen-row">
                                    <?php foreach (\filteredOnTekst($hitIconen, 'Afstand per kano') as $icoonNaam => $icoon): ?>
                                        <img src="/media/com_kampinfo/images/mdpi/<?= $icoonNaam ?>.png" alt="<?= $icoon->tekst ?>">
                                    <?php endforeach; ?>
                                </span>
                                <span>Afstand per kano, in kilometers.</span>
                            </li>
                            <li class="ki-iconen-wide">
                                <span class="ki-iconen-row">
                                    <?php foreach (\filteredOnTekst($hitIconen, 'Afstand per fiets') as $icoonNaam => $icoon): ?>
                                        <img src="/media/com_kampinfo/images/mdpi/<?= $icoonNaam ?>.png" alt="<?= $icoon->tekst ?>">
                                    <?php endforeach; ?>
                                </span>
                                <span>Afstand per fiets, in kilometers.</span>
                            </li>
                        <?php else: ?>
                            <?php foreach (\filteredOnGroep($hitIconen, $groep) as $icoonNaam => $icoon): ?>
                                <li>
                                    <img src="/media/com_kampinfo/images/mdpi/<?= $icoonNaam ?>.png" alt="<?= $icoon->tekst ?>">
                                    <?= $icoon->tekst ?>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </section>
            <?php endforeach; ?>

            <section id="activiteitengebieden">
                <h2>Activiteitengebieden</h2>
                <p class="ki-iconen-intro">De ronde plaatjes bovenaan een kamppagina laten zien bij welke activiteitengebieden van Scouting het kamp hoort.</p>
                <ul class="ki-iconen-grid">
                    <?php foreach ($activiteitengebieden as $gebied): ?>
                        <li>
                            <img src="/media/com_kampinfo/images/activiteitengebieden/<?= $gebied->value ?>.png" alt="<?= $gebied->text ?>">
                            <?= $gebied->text ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>
    </div>
</div>