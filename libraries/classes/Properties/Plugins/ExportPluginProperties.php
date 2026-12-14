<?php
/**
 * Properties class for the export plug-in
 */

declare(strict_types=1);

namespace nexadb\Properties\Plugins;

/**
 * Defines possible options and getters and setters for them.
 *
 * @todo    modify descriptions if needed, when the plug-in properties are integrated
 */
class ExportPluginProperties extends PluginPropertyItem
{
    /**
     * Whether each plugin has to be saved as a file
     *
     * @var bool
     */
    private $forceFile = false;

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
        return 'export';
    }

    /**
     * Gets the force file parameter
     */
    public function getForceFile(): bool
    {
        return $this->forceFile;
    }

    /**
     * Sets the force file parameter
     */
    public function setForceFile(bool $forceFile): void
    {
        $this->forceFile = $forceFile;
    }
}
