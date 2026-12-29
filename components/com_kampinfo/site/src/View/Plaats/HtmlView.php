<?php

namespace HITScoutingNL\Component\KampInfo\Site\View\Plaats;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

use HITScoutingNL\Component\KampInfo\Site\Model\PlaatsModel;


/**
 * HTML View class voor het tonen van de gegevens van een HIT plaats en de kampen die daar georganiseerd worden.
 */
class HtmlView extends BaseHtmlView {

    public $plaats;

    public function display($tpl = null) {
        /** @var PlaatsModel $model */
        $model      = $this->getModel();
        /** @var CMSApplication $app */
        $app        = Factory::getApplication();
        $document   = $app->getDocument();

        $this->plaats = $model->getPlaats();

        $document->getWebAssetManager()->useStyle('com_kampinfo.style.common');
        $document->getWebAssetManager()->useStyle('com_kampinfo.style.plaats');

        $document->setTitle('HIT ' . $this->plaats->naam);

        parent::display($tpl);
    }

    public function createPluginString($plaats): string {
        return '{kampinfo jaar="'. $plaats->jaar. '" type="plaats" plaats="'. $plaats->naam . '" volgorde="leeftijd" icons=1 hitcourant=1}';
    }

}
