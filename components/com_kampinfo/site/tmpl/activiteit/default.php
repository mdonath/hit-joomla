<?php

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Date\Date;
use Joomla\CMS\HTML\HTMLHelper;

use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;
use HITScoutingNL\Library\KampInfo\Helper\KampInfoUrlHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Activiteit\HtmlView $this */

// config
$params = ComponentHelper::getParams('com_kampinfo');
$inschrijfLink = $params->get('inschrijfLink', 'https://hit.scoutingportal.nl/inschrijven/?event_year=2027&event_slug={0}');

// model
$timezone = KampInfoHelper::getTimezone();
$activiteit = $this->activiteit;

$start = new Date($activiteit->startDatumTijd);
$start->setTimezone($timezone);

$eind = new Date($activiteit->eindDatumTijd);
$eind->setTimezone($timezone);

$heeftEenYoutubeFilmpje = !empty($activiteit->youtube);
$isGeannuleerd = $activiteit->geannuleerd === 1;

function replaceVariables($text, $act)
{
    foreach ($act as $key => $value) {
        if (!\is_array($value) && isset($value)) {
            $text = \str_replace('${' . $key . '}', $value, $text);
        }
    }
    return $text;
}

function createInschrijfFormulierLink($template, $id)
{
    return str_replace('{0}', $id, $template);
}
?>

<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <!-- Hoofd header -->
        <h1><?= HTMLHelper::_('kamp.naam', $activiteit) ?></h1>
    </div>

    <div class="com-content-article__body">
        <div class="ki ki-kamp">
            <div class="ki-kamp-tekst">
                <!-- Subtitel -->
                <?php if (\strtolower($activiteit->titeltekst) === \strtolower($activiteit->naam)) : ?>
                    <h3 class="ki-kamp-subtitel"></h3>
                <?php else : ?>
                    <h3 class="ki-kamp-subtitel"><?= $activiteit->titeltekst ?></h3>
                <?php endif; ?>

                <!-- De complete artikeltekst -->
                <div class="ki-kamp-artikeltekst">
                    <?= $activiteit->websiteTekst ?>
                </div>

                <!-- Een eventueel Youtube filmpje -->
                <?php if ($heeftEenYoutubeFilmpje) : ?>
                    <iframe width="100%" height="435" src="https://www.youtube.com/embed/<?= $activiteit->youtube ?>" frameborder="0" allowfullscreen></iframe>
                <?php endif; ?>

                <!-- Meer weten-blok met contactinformatie -->
                <?php if (!empty($activiteit->websiteContactTelefoonnummer) or !empty($activiteit->websiteContactEmailadres) or !empty($activiteit->websiteAdres)) : ?>
                    <div class="ki-kamp-meerweten">
                        <h3>Meer weten over het kamp?</h3>
                        <table>
                            <tbody>
                                <?php if (!empty($activiteit->websiteContactTelefoonnummer) or !empty($activiteit->websiteContactEmailadres)) : ?>
                                    <tr>
                                        <td><?= HTMLHelper::_('icoon.specifiek', 'info', 'large', 'Meer informatie? Mail of bel naar de contactpersoon van deze HIT') ?></td>
                                        <td>
                                            <?php if (!empty($activiteit->websiteContactTelefoonnummer)) { ?>
                                                Bel bij vragen <?= $activiteit->websiteContactpersoon ?>: <?= $activiteit->websiteContactTelefoonnummer ?><br />
                                            <?php } ?>
                                            <?php if (!empty($activiteit->websiteContactEmailadres)) { ?>
                                                <?= HTMLHelper::_('email.cloak', $activiteit->websiteContactEmailadres, 1, 'Mail naar ' . $activiteit->websiteContactEmailadres, 0) ?>
                                                <br />
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($activiteit->websiteAdres)) : ?>
                                    <tr>
                                        <td><?= HTMLHelper::_('icoon.specifiek', 'web', 'large', 'Link naar een website over dit HIT onderdeel') ?></td>
                                        <td>
                                            <a href="<?= $activiteit->websiteAdres ?>"><?= $activiteit->websiteAdres ?></a><br />
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <p>Neem voor vragen over de inschrijving contact op met de <a href="contact/hit-helpdesk">helpdesk</a>.</p>
                    </div>
                <?php endif; ?>

                <div class="ki-kamp-aanvullende-info">
                    <h3>Aanvullende info:</h3>
                    <?php if ($isGeannuleerd) : ?>
                        <p>Dit kamp gaat helaas niet door.
                    <?php else : ?>
                        <p>
                            <?php if (KampInfoUrlHelper::isVol($activiteit)) : ?>
                                <?= HTMLHelper::_('icoon.specifiek', KampInfoUrlHelper::volOfLoterij($activiteit), 'small', KampInfoUrlHelper::fuzzyIndicatieVol($activiteit)) ?>
                            <?php endif; ?>
                            <span><?= KampInfoUrlHelper::fuzzyIndicatieVol($activiteit) ?></span>

                            <?php if (!empty($activiteit->maximumAantalUitEenGroep)) : ?>
                                Er mogen maximaal <?= $activiteit->maximumAantalUitEenGroep ?> leden uit dezelfde Scoutinggroep meedoen.
                            <?php endif; ?>

                            Er kunnen maximaal <?= $activiteit->maximumAantalDeelnemers ?> deelnemers meedoen aan deze activiteit.

                            <?php if ($activiteit->subgroepsamenstellingExtra > '1') : ?>
                                Er zijn speciale eisen aan de koppelgrootte, het aantal mensen moet een veelvoud zijn van <?= $activiteit->subgroepsamenstellingExtra ?>.
                            <?php endif; ?>

                            <?php
                            $startDTF = $start->format('l j F \o\m H:i \u\u\r', true);
                            $eindDTF = $eind->format('l j F H:i \u\u\r', true);
                            ?>
                            Dit HIT-onderdeel start op <?= $startDTF ?> en duurt tot en met <?= $eindDTF ?>.

                            <?php if ($activiteit->startElders === 1) : ?>
                                Dit kamp start niet op de hoofdlocatie.
                            <?php endif; ?>
                            <?php if (!empty($activiteit->sublocatie)) : ?>
                                Dit kamp vindt niet plaats op de hoofdlocatie, maar <?= $activiteit->sublocatie ?>.
                            <?php endif; ?>
                        </p>

                        <?php if ($activiteit->isouderkind === 1) : ?>
                            <?= replaceVariables($activiteit->ouderkind, $activiteit) ?>
                        <?php endif; ?>

                        <!-- Inschrijfknop(pen) -->
                        <?php if (KampInfoHelper::isInschrijvingActief($activiteit) && !KampInfoHelper::isLoterijActief($activiteit)) : ?>
                            <p>
                                <a class="btn btn-primary" href="<?= createInschrijfFormulierLink($inschrijfLink, $activiteit->id) ?>" target="_self">Inschrijven</a>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="ki-kamp-zij">
                <!-- Activiteitengebieden -->
                <div><?= HTMLHelper::_('kamp.activiteitengebieden', $activiteit) ?></div>

                <div class="ki-kamp-detail">
                    <!-- Icoontjes-deel2 -->
                    <p class="icoontjes"><?= HTMLHelper::_('kamp.icoontjes', $activiteit, 'large') ?></p>

                    <!-- Detailgegevens -->
                    <dl class="ki-kamp-feiten">
                        <dt>Plaats:</dt>
                        <dd><?= $activiteit->plaats ?></dd>
                        <dt>Datum:</dt>
                        <dd><?= $start->format('j F', true) ?> t/m <?= $eind->format('j F', true) ?></dd>
                        <dt>Leeftijd:</dt>
                        <dd>
                            <?php if ($activiteit->isouderkind == '1') : ?>
                                <?= $activiteit->minimumLeeftijd ?> t/m <?= $activiteit->maximumLeeftijd ?>,
                                <?= $activiteit->minimumLeeftijdOuder ?> t/m <?= $activiteit->maximumLeeftijdOuder ?> (ouder) jaar
                            <?php else : ?>
                                <?= $activiteit->minimumLeeftijd ?> t/m <?= $activiteit->maximumLeeftijd ?> jaar
                            <?php endif; ?>
                        </dd>
                        <dt>Groep:</dt>
                        <dd>
                            <?php
                                $subgroepMin = $activiteit->subgroepsamenstellingMinimum;
                                $subgroepMax = $activiteit->subgroepsamenstellingMaximum;
                                if ($subgroepMin == 0 || $subgroepMax == 0) {
                                    echo '&nbsp;';
                                } elseif ($subgroepMin == $subgroepMax) {
                                    echo "$subgroepMin pers.";
                                } else {
                                    echo "$subgroepMin - $subgroepMax pers.";
                                }
                            ?></dd>
                        <dt>Prijs:</dt>
                        <dd>€ <?= $activiteit->deelnamekosten ?>
                            <?php if ($activiteit->isouderkind == '1') { ?>
                                p.p.
                            <?php } ?>
                        </dd>
                    </dl>
                </div>

                <!-- Foto's -->
                <div class="ki-kamp-photos">
                    <?php if (!KampInfoUrlHelper::isEmptyUrl($activiteit->webadresFoto1)) : ?>
                        <img src="<?= $activiteit->webadresFoto1 ?>" alt="" border="0" width="100%" /><br /><br />
                    <?php endif; ?>
                    <?php if (!KampInfoUrlHelper::isEmptyUrl($activiteit->webadresFoto2)) : ?>
                        <img src="<?= $activiteit->webadresFoto2 ?>" alt="" border="0" width="100%" /><br /><br />
                    <?php endif; ?>
                    <?php if (!KampInfoUrlHelper::isEmptyUrl($activiteit->webadresFoto3)) : ?>
                        <img src="<?= $activiteit->webadresFoto3 ?>" alt="" border="0" width="100%" /><br /><br />
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</div>
