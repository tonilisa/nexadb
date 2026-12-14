<?php
/**
 * Properties class for the schema export plug-in
 */

declare(strict_types=1);

namespace nexadb\Properties\Plugins;

/**
 * Defines possible options and getters and setters for them.
 */
class SchemaPluginProperties extends PluginPropertyItem
{
    /**
     * Returns the property item type of either an instance of
     *  - nexadb\Properties\Options\OptionsPropertyOneItem ( f.e. "bool", "text", "radio", etc ) or
     *  - nexadb\Properties\Options\OptionsPropertyGroup   ( "root", "main" or "subgroup" )
     *  - nexadb\Properties\Plugins\PluginPropertyItem     ( "export", "import", "transformations" )
     *
     * @return string
     */
    public function getItemType()
    {
        return 'schema';
    }

    public function getForceFile(): bool
    {
        return true;
    }
}
