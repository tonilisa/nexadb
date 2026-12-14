<?php

declare(strict_types=1);

namespace nexadb\Properties\Options\Groups;

use nexadb\Properties\Options\OptionsPropertyGroup;
use nexadb\Properties\PropertyItem;

/**
 * Group property item class of type subgroup
 */
class OptionsPropertySubgroup extends OptionsPropertyGroup
{
    /**
     * Subgroup Header
     *
     * @var PropertyItem|null
     */
    private $subgroupHeader;
    /* ~~~~~~~~~~~~~~~~~~~~ Getters and Setters ~~~~~~~~~~~~~~~~~~~~ */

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
        return 'subgroup';
    }

    /**
     * Gets the subgroup header
     *
     * @return PropertyItem|null
     */
    public function getSubgroupHeader()
    {
        return $this->subgroupHeader;
    }

    /**
     * Sets the subgroup header
     *
     * @param PropertyItem $subgroupHeader subgroup header
     */
    public function setSubgroupHeader($subgroupHeader): void
    {
        $this->subgroupHeader = $subgroupHeader;
    }
}
