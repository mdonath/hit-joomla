<?php

namespace HITScoutingNL\Component\KampInfo\Site\Model;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Factory;

use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;

/**
 * KampInfo Courant Model
 */
class CourantModel extends AbstractKampInfoModel {

    public function getHitCourantData() {
        $input = Factory::getApplication()->getInput();
        $projectId = $input->getInt('hitproject_id', 0);

        $project = $this->getHitProject($projectId);
        $project->hitCourantOnline = !empty($project->courantLink) 
            && (empty($project->courantOnlineVanaf) || new \DateTime($project->courantOnlineVanaf) <= new \DateTime());

        if ($project->hitCourantOnline) {
            $project->plaatsen = $this->getHitPlaatsen($projectId);
        } else {
            $vorigProject = $this->getVorigHitProject($projectId);
            if (!empty($vorigProject)) {
                $project->courantVoorkant = $vorigProject->courantVoorkant;
                $project->courantLink = $vorigProject->courantLink;
            } else {
                $project->courantLink = '';
            }
        }

        return $project;
    }

}
