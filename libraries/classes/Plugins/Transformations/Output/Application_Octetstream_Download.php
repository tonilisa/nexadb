<?php
/**
 * Application OctetStream Download Transformations plugin for nexadb
 */

declare(strict_types=1);

namespace nexadb\Plugins\Transformations\Output;

use nexadb\Plugins\Transformations\Abs\DownloadTransformationsPlugin;

/**
 * Handles the download transformation for application octetstream
 */
class Application_Octetstream_Download extends DownloadTransformationsPlugin
{
    /**
     * Gets the plugin`s MIME type
     *
     * @return string
     */
    public static function getMIMEType()
    {
        return 'Application';
    }

    /**
     * Gets the plugin`s MIME subtype
     *
     * @return string
     */
    public static function getMIMESubtype()
    {
        return 'OctetStream';
    }
}
