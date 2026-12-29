<!--
  Joomla: artikel 5 "Welke HIT-locatie kies jij?" · menu HIT-plaatsen → Overzicht · /hit-plaatsen/overzicht
  Opmaak: .ki-plaatsen in site/css/hit-fixes.css. Tekst = de oude tekst van deze pagina (opsomming van de namen eruit,
  die staan nu in de kaarten). Vorige versie: Joomla → Versies.
  Per kaart: sfeerfoto /images/<Plaats>/sfeer-1.jpg, logo /images/<Plaats>/logo/hit_xxx_logo_h_big.png, terrein, plaats/provincie.
  Bij een nieuw terrein (bijv. Heerenveen): ook hier aanpassen, net als in het kaartje op de plaatspagina.
  Stand: 19-11-2026.
-->
<?php

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Router\Route;

use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;

/** @var HITScoutingNL\Component\KampInfo\Site\View\Plaatsen\HtmlView $this */

$plaatsenIntro = $this->plaatsenIntro;
$plaatsenKaart = $this->plaatsenKaart;
$plaatsen = $this->plaatsen;
?>

<div class="com-content-article item-page">
    <meta itemprop="inLanguage" content="nl-NL">
    <div class="page-header">
        <h1>Welke HIT-locatie kies jij?</h1>
    </div>

    <div class="com-content-article__body">
        <div class="ki ki-plaatsen">
            <div class="ki-plaatsen-top">
                <div class="ki-plaatsen-intro"><?= $plaatsenIntro ?></div>
                <div class="ki-plaatsen-map"><img src="<?= $plaatsenKaart ?>" alt="Kaart van Nederland met alle HIT-plaatsen" width="1200" height="1370"></div>
            </div>

            <h2>De <?= KampInfoHelper::voluitgeschreven(\count($plaatsen)) ?> HIT-plaatsen</h2>
            <div class="ki-plaatsen-grid">
                <?php foreach ($plaatsen as $plaats) : ?>
                    <a class="ki-plaatsen-card" href="<?= Route::_('index.php?option=com_kampinfo&view=plaats&plaats='. $plaats->naam ) ?>">
                        <img class="ki-plaatsen-photo" src="<?= $plaats->paginaFoto1 ?>" alt="Sfeerfoto" loading="lazy">
                        <?php if (!empty($plaats->paginaLogoLiggend)) : ?>
                            <img class="ki-plaatsen-logo" src="<?= $plaats->paginaLogoLiggend ?>" alt="Logo HIT <?= $plaats->naam ?>">
                        <?php endif; ?>
                        <span class="ki-plaatsen-body">
                            <b>HIT <?= $plaats->naam ?></b>
                            <span><?= $plaats->paginaTerrein ?></span>
                            <small><?= $plaats->paginaTerreinPlaats ?>, <?= $plaats->paginaRegio ?></small>
                            <span class="ki-plaatsen-more">Bekijk HIT <?= $plaats->naam ?> →</span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>