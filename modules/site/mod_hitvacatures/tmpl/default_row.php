<?php

/**
 * @package     mod_hitvacatures
 * @copyright   (C) 2026 HIT Scouting Nederland
 * @license     GNU General Public License version 2 or later
 *
 * Eén vacature. Wordt per regel ge-require'd vanuit default.php.
 *
 * @var array    $item  zie VacaturesHelper::normalise()
 * @var \Closure $e     htmlspecialchars
 */

use Joomla\CMS\Language\Text;

\defined('_JEXEC') or die;

if ($item['daysLeft'] === null) {
    $aria = Text::sprintf('MOD_HITVACATURES_ARIA_NODEADLINE', $item['title']);
} else {
    $aria = Text::sprintf('MOD_HITVACATURES_ARIA', $item['title'], $item['deadlineLabel']);
}
?>
<li data-place="<?= $e($item['place']) ?>"
    data-published="<?= (int) $item['published'] ?>"
    data-deadline="<?= $item['deadline'] === null ? '' : (int) $item['deadline'] ?>"
    data-search="<?= $e($item['search']) ?>">
    <a class="hitv-row" href="<?= $e($item['url']) ?>" target="_blank" rel="noopener" aria-label="<?= $e($aria) ?>">
        <span class="hitv-what">
            <span class="hitv-title">
                <span class="hitv-place-tag"><?= $e($item['place']) ?> · </span><?= $e($item['title']) ?>
                <?php if ($item['isNew']) : ?><span class="hitv-new"><?= Text::_('MOD_HITVACATURES_NEW') ?></span><?php endif; ?>
            </span>
            <?php if ($item['tagline'] !== '') : ?>
                <span class="hitv-tag"><?= $e($item['tagline']) ?></span>
            <?php endif; ?>
        </span>
        <span class="hitv-when<?= $item['isSoon'] ? ' is-soon' : '' ?>">
            <?php if ($item['daysLeft'] !== null) : ?>
                <?php if ($item['isSoon']) : ?>
                    <?= Text::_('MOD_HITVACATURES_APPLY') ?>
                    <b><?= $item['daysLeft'] <= 0 ? Text::_('MOD_HITVACATURES_TODAY') : Text::plural('MOD_HITVACATURES_DAYS_LEFT', $item['daysLeft']) ?></b>
                <?php else : ?>
                    <?= Text::_('MOD_HITVACATURES_APPLY_BEFORE') ?>
                    <b><?= $e($item['deadlineLabel']) ?></b>
                <?php endif; ?>
            <?php endif; ?>
        </span>
        <span class="hitv-go" aria-hidden="true">→</span>
    </a>
</li>
