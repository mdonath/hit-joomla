<?php

namespace HITScoutingNL\Component\KampInfo\Administrator\Controller;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\MVC\Controller\FormController;
use Joomla\CMS\Router\Route;
use HITScoutingNL\Component\KampInfo\Administrator\Model\SiteModel;


class SiteController extends FormController {

    protected function allowEdit($data = array(), $key = 'id') {
        $id = isset($data[$key] ) ? $data[$key] : 0;
        if (!empty($id)) {
            return $this->app->getIdentity()->authorise("hitsite.edit", "com_kampinfo.site." . $id );
        }

        return false;
    }

    public function overnemen() {
        $input = $this->app->input;
        $id = $input->getInt('id', 0);

        if ($id) {
            /** @var SiteModel $model */
            $model = $this->getModel();
            $aantalOvergenomen = $model->overnemenPlaatspagina($id);
            if ($aantalOvergenomen != -1) {
                $this->setMessage("Plaatspagina succesvol overgenomen van vorig jaar, {$aantalOvergenomen} eigenschappen overgenomen.");
            } else {
                $this->setMessage('Er is iets mis gegaan bij het overnemen van de plaatspagina.', 'error');
            }
        }

        $this->setRedirect(
            Route::_('index.php?option=com_kampinfo&view=site&layout=edit&id=' . (int) $id, false)
        );
    }

}
