<?php

namespace HITScoutingNL\Component\KampInfo\Site\View\Iconen;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

use  HITScoutingNL\Component\KampInfo\Site\Model\IconenModel;


/**
 * HTML View class voor het overzicht van alle iconen.
 */
class HtmlView extends BaseHtmlView {

    public $hitIconGroepen;
    public $hitIconen;
    public $activiteitengebieden;

    public function display($tpl = null) {
        /** @var IconenModel $model */
        $model      = $this->getModel();
        /** @var CMSApplication $app */
        $app        = Factory::getApplication();
        $document   = $app->getDocument();

        $this->hitIconGroepen = $model->getGroepen();
        $this->hitIconen = $model->getIconen();
        $this->activiteitengebieden = $model->getActiviteitengebieden();

        $document->getWebAssetManager()->useStyle('com_kampinfo.style.common');
        $document->getWebAssetManager()->useStyle('com_kampinfo.style.iconen');

        parent::display($tpl);
    }

}