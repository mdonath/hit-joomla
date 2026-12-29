<?php

namespace HITScoutingNL\Component\KampInfo\Site\Model;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Factory;

use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;

/**
 * KampInfo Iconen Model
 */
class IconenModel extends AbstractKampInfoModel {

    public function getIconen() {
        $result = $this->getIconenMap();
        $result['info'] = (object)
        [
            'bestandsnaam' => 'info',
            'tekst' => 'Contactpersoon van deze HIT (mail of telefoon)',
            'volgorde' => 0,
            'soort' => 'S',
            'groep' => 'kamppagina'
        ];
        $result['web'] = (object)
        [
            'bestandsnaam' => 'web',
            'tekst' => 'Website over dit HIT-onderdeel',
            'volgorde' => 0,
            'soort' => 'S',
            'groep' => 'kamppagina'
        ];
        return $result;
    }

    public function getGroepen() {
        return KampInfoHelper::getHitIconGroepOptions();
    }

    public function getActiviteitengebieden() {
        return KampInfoHelper::getActivityAreaOptions();
    }

}
