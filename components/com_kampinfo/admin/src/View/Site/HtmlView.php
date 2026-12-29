<?php

namespace HITScoutingNL\Component\KampInfo\Administrator\View\Site;

\defined('_JEXEC') or die('Restricted Access');

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

use HITScoutingNL\Component\KampInfo\Administrator\Model\SiteModel;


class HtmlView extends BaseHtmlView {

    public $form;
    public $item;
    public $state;

    public function display($tpl = null): void {
        /** @var SiteModel $model */
        $model       = $this->getModel();
        $this->form  = $model->getForm();
        $this->item  = $model->getItem();
        $this->state = $model->getState();

        // Check for errors.
        if (\count($errors = $this->get('Errors'))) {
            throw new GenericDataException(implode("\n", $errors), 500);
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    protected function addToolbar(): void {
        $isNew      = ($this->item->id == 0);
        $toolbar    = $this->getDocument()->getToolbar();

        ToolbarHelper::title($isNew ? 
            Text::_('COM_KAMPINFO_HITSITE_MANAGER_NEW') :
            Text::_('COM_KAMPINFO_HITSITE_MANAGER_EDIT'), 'kampinfo');

        // Button: Save
        $toolbar->apply('site.apply');
        // Button: Save & Close
        $toolbar->save('site.save');
        // Button: Overnemen
        $toolbar
            ->standardButton('overnemen', 'Plaatspagina overnemen van vorig jaar', 'site.overnemen')
            ->icon('icon-copy');
        // Button: Close
        $toolbar->cancel('site.cancel', $isNew ? 'JTOOLBAR_CANCEL' : 'JTOOLBAR_CLOSE');
    }

}
