<?php 

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Router\Route;

use HITScoutingNL\Library\KampInfo\Helper\KampInfoUrlHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Overzicht\HtmlView $this */

// config
$params = ComponentHelper::getParams('com_kampinfo');
$useComponentUrls = $params->get('useComponentUrls') === 1;
$iconFolderSmall = $params->get('iconFolderSmall');
$iconExtension = $params->get('iconExtension');

$aantalIngeschreven = 0;
$aantalGereserveerd = 0;

$project = $this->project;

?> 
<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <h1 class="title rt-pagetitle">HIT-activiteiten <?php echo ($project->jaar); ?></h1>
    </div>

    <div class="com-content-article__body">
        <div class="ki ki-overzicht">

            <p><strong>In dit overzicht vind je alle HITs van <?php echo ($project->jaar); ?>, gesorteerd per HIT-plaats. </strong></p>
            <p>
                Vind je het moeilijk een keuze te maken? Gebruik dan de speciale <a class="ki-knop ki-knop--geel" href="hit-activiteiten/hit-kiezer">HIT-kiezer</a>!
                Hiermee kun je kijken welke HIT er bij je past, op basis van je leeftijd tijdens de HIT, je budget, en dingen die je graag
                wilt doen bij een HIT of juist liever niet.
            </p>

            <p>
                <?php foreach ($project->plaatsen as $plaats) : ?>
                    <a class="ki-knop" href="#plaats-<?= \strtolower($plaats->naam) ?>"><?= $plaats->naam ?></a>
                <?php endforeach; ?>
            </p>

            <table id="overzicht">
                <?php foreach ($project->plaatsen as $plaats) : ?>
                <thead>
                    <tr id="plaats-<?= \strtolower($plaats->naam) ?>">
                        <th class="kolom1"><a href="<?= Route::_('index.php?option=com_kampinfo&view=plaats&plaats='. $plaats->naam) ?>"><?php echo $plaats->naam;?></a></th>
                        <th class="kolom2">Leeftijd</th>
                        <th class="kolom3">Groep</th>
                        <th class="kolom4">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($plaats->kampen as $kamp) : ?>
                    <?php 
                            $aantalIngeschreven += $kamp->aantalDeelnemers;
                            $aantalGereserveerd += $kamp->gereserveerd;
                    ?>
                    <tr>
                        <td class="kolom1">
                            <a  href="<?= Route::_('index.php?option=com_kampinfo&view=activiteit&hitcamp_id='. $kamp->id) ?>"
                                title="<?= KampInfoUrlHelper::fuzzyIndicatieVol($kamp) ?>"
                            >
                                <?= HTMLHelper::_('kamp.naam', $kamp) ?>
                            </a>
                        </td>
                        <td class="kolom2"><?= $kamp->minimumLeeftijd ?>&nbsp;-&nbsp;<?= $kamp->maximumLeeftijd ?></td>
                        <td class="kolom3">
                            <?php
                                $subgroepMin = $kamp->subgroepsamenstellingMinimum;
                                $subgroepMax = $kamp->subgroepsamenstellingMaximum;
                                if ($subgroepMin == 0 || $subgroepMax == 0) {
                                    echo '&nbsp;';
                                } elseif ($subgroepMin == $subgroepMax) {
                                    echo "$subgroepMin pers.";
                                } else {
                                    echo "$subgroepMin - $subgroepMax pers.";
                                }
                            ?>
                        </td>
                        <td class="kolom4">
                            <?= HTMLHelper::_('kamp.icoontjes', $kamp) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <?php endforeach; ?>

                <tfoot>
                    <tr>
                        <th colspan="4">Totaal aantal gereserveerd: <?php echo $aantalGereserveerd; ?>, waarvan al ingeschreven: <?php echo ($aantalIngeschreven); ?>.
                        <?php if (!empty($project->laatstBijgewerktOp)) : ?>
                            Laatst bijgewerkt op: <?php echo $project->laatstBijgewerktOp; ?></th>
                        <?php endif; ?>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
