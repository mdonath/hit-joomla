<?php

/**
 * @package     mod_hitvacatures
 * @copyright   (C) 2026 HIT Scouting Nederland
 * @license     GNU General Public License version 2 or later
 *
 * Overschrijven kan via templates/<template>/html/mod_hitvacatures/default.php
 *
 * @var \Joomla\CMS\Application\SiteApplication $app
 * @var \Joomla\Registry\Registry               $params
 * @var \stdClass                               $module
 * @var array                                   $vacatures  zie VacaturesHelper::getVacatures()
 */

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use HITScoutingNL\Module\HitVacatures\Site\Helper\VacaturesHelper;

\defined('_JEXEC') or die;

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_hitvacatures');
$wa->useStyle('mod_hitvacatures')->useScript('mod_hitvacatures');

foreach (['N_VACATURES', 'N_VACATURES_1', 'OPEN', 'OPEN_1', 'NO_MATCH'] as $key) {
    Text::script('MOD_HITVACATURES_' . $key);
}

$e      = static fn($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$items  = $vacatures['items'];
$order  = $params->get('default_order', 'place');
$mail   = trim((string) $params->get('contact_email', ''));
$source = trim((string) $params->get('source_url', ''));
$rowLayout = ModuleHelper::getLayoutPath('mod_hitvacatures', $params->get('layout', 'default') . '_row');

// Volgorde zoals de bezoeker hem zonder JavaScript ziet.
if ($order === 'deadline') {
    usort($items, static fn($a, $b) => ($a['deadline'] ?? PHP_INT_MAX) <=> ($b['deadline'] ?? PHP_INT_MAX));
}

$groups = [];
if ($order === 'place') {
    foreach ($items as $item) {
        $groups[$item['place']][] = $item;
    }
    uksort($groups, [VacaturesHelper::class, 'comparePlaces']);
}
?>
<div id="hitv-<?= (int) $module->id ?>" class="hitv <?= $e($params->get('moduleclass_sfx')) ?>" data-hitv data-order="<?= $e($order) ?>">

    <?php if ($vacatures['error']) : ?>
        <p class="hitv-none"><?= Text::_('MOD_HITVACATURES_ERROR') ?></p>

    <?php elseif (!$items) : ?>
        <p class="hitv-none"><?= Text::_('MOD_HITVACATURES_NONE') ?></p>

    <?php else : ?>
        <form class="hitv-bar" role="search" hidden>
            <label class="hitv-field hitv-q">
                <span class="hitv-label"><?= Text::_('MOD_HITVACATURES_SEARCH') ?></span>
                <input type="search" placeholder="<?= $e(Text::_('MOD_HITVACATURES_SEARCH_PLACEHOLDER')) ?>" autocomplete="off">
            </label>
            <label class="hitv-field">
                <span class="hitv-label"><?= Text::_('MOD_HITVACATURES_PLACE') ?></span>
                <select class="hitv-place-select">
                    <option value=""><?= Text::sprintf('MOD_HITVACATURES_ALL_PLACES', \count($items)) ?></option>
                    <?php foreach ($vacatures['places'] as $place => $n) : ?>
                        <option value="<?= $e($place) ?>"><?= $e($place) ?> (<?= (int) $n ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="hitv-field">
                <span class="hitv-label"><?= Text::_('MOD_HITVACATURES_ORDER') ?></span>
                <select class="hitv-order">
                    <?php foreach (['place', 'new', 'deadline'] as $value) : ?>
                        <option value="<?= $value ?>" <?= $value === $order ? ' selected' : '' ?>><?= Text::_('MOD_HITVACATURES_ORDER_' . strtoupper($value)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>

        <p class="hitv-count" aria-live="polite">
            <strong><?= \count($items) ?></strong> <?= Text::plural('MOD_HITVACATURES_OPEN', \count($items)) ?>
        </p>

        <div class="hitv-out<?= $order === 'place' ? '' : ' hitv-flat' ?>">
            <?php if ($order === 'place') : ?>
                <?php foreach ($groups as $place => $placeItems) : ?>
                    <section class="hitv-group">
                        <h3 class="hitv-group-head">
                            <?= $e($place) ?>
                            <small><?= Text::plural('MOD_HITVACATURES_N_VACATURES', \count($placeItems)) ?></small>
                        </h3>
                        <ul class="hitv-rows">
                            <?php foreach ($placeItems as $item) {
                                require $rowLayout;
                            } ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            <?php else : ?>
                <ul class="hitv-rows">
                    <?php foreach ($items as $item) {
                        require $rowLayout;
                    } ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($mail !== '') : ?>
        <p class="hitv-contact">
            <?= Text::sprintf('MOD_HITVACATURES_CONTACT', HTMLHelper::_('email.cloak', $mail, true, $mail, false)) ?>
        </p>
    <?php endif; ?>

    <?php if ($source !== '') : ?>
        <p class="hitv-source">
            <?= Text::sprintf('MOD_HITVACATURES_SOURCE', '<a href="' . $e($source) . '" target="_blank" rel="noopener">' . Text::_('MOD_HITVACATURES_SOURCE_LINK') . '</a>') ?>
        </p>
    <?php endif; ?>
</div>
