<?php

declare(strict_types=1);

namespace nexadb\Properties\Options\Items;

use nexadb\Properties\Options\OptionsPropertyOneItem;

/**
 * Single property item class of type messageOnly
 */
class MessageOnlyPropertyItem extends OptionsPropertyOneItem
{
    /**
     * Returns the property item type of either an instance of
     *  - nexadb\Properties\Options\OptionsPropertyOneItem ( f.e. "bool",
     *  "text", "radio", etc ) or
     *  - nexadb\Properties\Options\OptionsPropertyGroup   ( "root", "main"
     *  or "subgroup" )
     *  - nexadb\Properties\Plugins\PluginPropertyItem     ( "export", "import", "transformations" )
     *
     * @return string
     */
    public function getItemType()
    {
        return 'messageOnly';
    }
}
