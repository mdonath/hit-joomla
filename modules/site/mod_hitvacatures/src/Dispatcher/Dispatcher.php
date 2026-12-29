<?php

/**
 * @package     mod_hitvacatures
 * @copyright   (C) 2026 HIT Scouting Nederland
 * @license     GNU General Public License version 2 or later
 */

namespace HITScoutingNL\Module\HitVacatures\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

\defined('_JEXEC') or die;

/**
 * Haalt de vacatures op via de helper en geeft ze door aan tmpl/default.php.
 */
class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();

        $data['vacatures'] = $this->getHelperFactory()
            ->getHelper('VacaturesHelper')
            ->getVacatures($data['params']);

        return $data;
    }
}