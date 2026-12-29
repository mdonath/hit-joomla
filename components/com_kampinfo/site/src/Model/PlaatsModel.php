<?php

namespace HITScoutingNL\Component\KampInfo\Site\Model;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Factory;


/**
 * KampInfo Plaats Model
 */
class PlaatsModel extends AbstractKampInfoModel {

    public function getPlaats() {
        $input = Factory::getApplication()->getInput();
        $plaatsNaam = $input->getString('plaats', '');

        $plaats = $this->getHitPlaatsOpNaam($plaatsNaam);

        return $plaats;
    }

}
