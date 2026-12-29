<?php

namespace HITScoutingNL\Component\KampInfo\Site\Model;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Factory;


/**
 * KampInfo Plaatsen Model
 */
class PlaatsenModel extends AbstractKampInfoModel {

    public function getPlaatsen(int $projectId): array {
        return $this->getHitPlaatsen($projectId);
    }

}
