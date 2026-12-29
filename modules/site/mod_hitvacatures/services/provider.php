<?php

/**
 * @package     mod_hitvacatures
 * @copyright   (C) 2026 HIT Scouting Nederland
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\Service\Provider\HelperFactory as HelperFactoryServiceProvider;
use Joomla\CMS\Extension\Service\Provider\Module as ModuleServiceProvider;
use Joomla\CMS\Extension\Service\Provider\ModuleDispatcherFactory as ModuleDispatcherFactoryServiceProvider;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class() implements ServiceProviderInterface {

    public function register(Container $container): void {
        $container->registerServiceProvider(new ModuleDispatcherFactoryServiceProvider('\\HITScoutingNL\\Module\\HitVacatures'));
        $container->registerServiceProvider(new HelperFactoryServiceProvider('\\HITScoutingNL\\Module\\HitVacatures\\Site\\Helper'));
        $container->registerServiceProvider(new ModuleServiceProvider());
    }

};
