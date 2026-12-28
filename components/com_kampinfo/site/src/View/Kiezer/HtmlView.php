<?php

namespace HITScoutingNL\Component\KampInfo\Site\View\Kiezer;



\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Uri\Uri;

use HITScoutingNL\Component\KampInfo\Site\Model\KiezerModel;
use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;

/**
 * HTML View class voor de HIT Kiezer.
 */
class HtmlView extends BaseHtmlView {

    protected $project;

    public function display($tpl = null) {
        /** @var KiezerModel $model */
        $model      = $this->getModel();
        /** @var CMSApplication $app */
        $app        = Factory::getApplication();
        $document   = $app->getDocument();
        $wa         = $document->getWebAssetManager();

        $this->project = $model->getProject();
        self::integerifyFields($this->project);
        self::convertAllDatesToLocal($this->project);

        $params = ComponentHelper::getParams('com_kampinfo');

        $document->addScriptOptions(
            'com_kampinfo-hitkiezer.vars',
            [
                'iconFolderLarge' => URI::root() . $params->get('iconFolderLarge'),
                'iconExtension' => $params->get('iconExtension'),
                'hit' => $this->project,
            ]
        );

        $wa ->useStyle('com_kampinfo-hitkiezer.styles')
            // ->useScript('com_kampinfo-jquery-cookies')
            ->useScript('com_kampinfo-hitkiezer.scripts')
        ;

        parent::display($tpl);
    }

    private static function convertAllDatesToLocal($project) {
        $localTz = KampInfoHelper::getTimeZone();

        $project->vrijdag = KampInfoHelper::convertFromUtcToLocal($localTz, $project->vrijdag);
        $project->maandag = KampInfoHelper::convertFromUtcToLocal($localTz, $project->maandag);

        foreach ($project->hitPlaatsen as $plaats) {
            foreach ($plaats->kampen as $kamp) {
                $kamp->startInschrijving = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->startInschrijving);
                $kamp->eindInschrijving = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->eindInschrijving);
                $kamp->startLoterij = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->startLoterij);
                $kamp->eindLoterij = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->eindLoterij);
                $kamp->startDatumTijd = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->startDatumTijd);
                $kamp->eindDatumTijd = KampInfoHelper::convertFromUtcToLocal($localTz, $kamp->eindDatumTijd);
            }
        }

    }

    /**
     * Maakt van velden (waar dat van nodig is) een integer om juiste json-encoding te krijgen.
     * Anders worden het strings en dan gaat het mis met vergelijkingen.
     * 
     * @param $project
     */
    private static function integerifyFields($project) {
        // Alle velden in een array zodat ze in een loopje omgezet kunnen worden
        $kampFields = [
            'shantiFormuliernummer',
            'ouderShantiFormuliernummer',
            'extraShantiFormuliernummer',
            'minimumLeeftijd',
            'maximumLeeftijd',
            'minimumLeeftijdOuder',
            'maximumLeeftijdOuder',
            'deelnamekosten',
            'minimumAantalDeelnemers',
            'maximumAantalDeelnemers',
            'aantalDeelnemers',
            'gereserveerd',
            'subgroepsamenstellingMinimum',
            'margeAantalDagenTeJong',
            'margeAantalDagenTeOud',
            'aantalSubgroepen',
            'maximumAantalSubgroepjes',
            'isouderkind',
        ];

        $project->jaar = \intval($project->jaar);
        foreach ($project->hitPlaatsen as $plaats) {
            foreach ($plaats->kampen as $kamp) {
                foreach ($kampFields as $field) {
                    if (property_exists($kamp, $field)) {
                        $kamp->$field = \intval($kamp->$field);
                    }
                }
            }
        }
    }

}