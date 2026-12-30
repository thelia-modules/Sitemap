<?php
/*************************************************************************************/
/*      This file is part of the Thelia package.                                     */
/*                                                                                   */
/*      Copyright (c) OpenStudio                                                     */
/*      email : dev@thelia.net                                                       */
/*      web : http://www.thelia.net                                                  */
/*                                                                                   */
/*      For the full copyright and license information, please view the LICENSE.txt  */
/*      file that was distributed with this source code.                             */
/*************************************************************************************/

namespace Sitemap;

use Propel\Runtime\Connection\ConnectionInterface;
use Sitemap\Model\SitemapPriority;
use Sitemap\Model\SitemapPriorityQuery;
use Symfony\Component\DependencyInjection\Loader\Configurator\ServicesConfigurator;
use Symfony\Component\Finder\Finder;
use Thelia\Core\Install\Database;
use Thelia\Module\BaseModule;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service_locator;

class Sitemap extends BaseModule
{
    /** @var string */
    const DOMAIN_NAME = 'sitemap';

    const DEFAULT_PRIORITY_HOME_VALUE = 1;

    const DEFAULT_PRIORITY_BRAND_VALUE = 0.6;

    const DEFAULT_PRIORITY_CATEGORY_VALUE = 0.9;

    const DEFAULT_PRIORITY_PRODUCT_VALUE = 0.8;

    const DEFAULT_PRIORITY_FOLDER_VALUE = 0.6;

    const DEFAULT_FREQUENCY_UPDATE = 'weekly';

    public function postActivation(?ConnectionInterface $con = null): void
    {
        if (!self::getConfigValue('is_initialized',null)){
            $database = new Database($con->getWrappedConnection());
            $database->insertSql(null, array(__DIR__ . '/Config/thelia.sql'));
            self::setConfigValue('is_initialized', 1);
        }
    }


    public function update($currentVersion, $newVersion, ?ConnectionInterface $con = null): void
    {
        $finder = (new Finder)
            ->files()
            ->name('#.*?\.sql#')
            ->sortByName()
            ->in(__DIR__ . DS . 'Config' . DS . 'update' . DS . 'sql');

        $database = new Database($con);

        /** @var \Symfony\Component\Finder\SplFileInfo $updateSQLFile */
        foreach ($finder as $updateSQLFile) {
            if (version_compare($currentVersion, str_replace('.sql', '', $updateSQLFile->getFilename()), '<')) {
                $database->insertSql(
                    null,
                    [
                        $updateSQLFile->getPathname()
                    ]
                );
            }
        }
    }

    public static function configureServices(ServicesConfigurator $servicesConfigurator): void
    {
        $servicesConfigurator->load(self::getModuleCode().'\\', __DIR__)
            ->exclude([
                __DIR__ . '/I18n/*',
                __DIR__ . '/Config/**/*.php',
                __DIR__ . '/Tests/*',
                __DIR__ . '/Sitemap.php',
            ])
            ->autowire(true)
            ->autoconfigure(true);
    }
}
