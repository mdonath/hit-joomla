<?php

namespace HITScoutingNL\Component\KampInfo\Administrator\Field;

\defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Form\Field\ListField;
use HITScoutingNL\Library\KampInfo\Helper\KampInfoHelper;


/**
 * Field voor Icongroepen.
 */
class IcongroepField extends ListField {

    /**
     * The form field type.
     * 
     * @var    string
     */
    protected $type = 'Icongroep';

    /**
     * Method to get the field options.
     *
     * @return  object[]  The field option objects.
     */
    public function getOptions() {
        return array_merge(
            parent::getOptions(),
            KampInfoHelper::getHitIconGroepOptions()
        );
    }

}
