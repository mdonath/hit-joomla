<?php

namespace HITScoutingNL\Component\KampInfo\Site\View\Plaatsen;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

use HITScoutingNL\Component\KampInfo\Site\Model\PlaatsenModel;


/**
 * HTML View class voor het tonen van een overzicht van de HIT plaatsen.
 */
class HtmlView extends BaseHtmlView {

    public string $plaatsenIntro;
    public string $plaatsenKaart;
    public array $plaatsen;

    public function display($tpl = null) {
        /** @var PlaatsenModel $model */
        $model      = $this->getModel();
        /** @var CMSApplication $app */
        $app        = Factory::getApplication();
        $document   = $app->getDocument();

        $params = ComponentHelper::getParams('com_kampinfo');
        $this->plaatsenIntro = $params->get('plaatsenIntro');
        $this->plaatsenKaart = $params->get('plaatsenKaart');

        $projectId = $params->get('huidigeActieveJaar');
        $this->plaatsen = $model->getPlaatsen($projectId);

        $document->getWebAssetManager()->useStyle('com_kampinfo.style.common');
        $document->getWebAssetManager()->useStyle('com_kampinfo.style.plaatsen');

        $document->setTitle('HIT Plaatsen');

        parent::display($tpl);
    }

}
