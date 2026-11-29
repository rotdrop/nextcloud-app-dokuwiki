#!/usr/bin/env php
<?php
/**
 * Archive Manager for Nextcloud
 *
 * @author Claus-Justus Heine <himself@claus-justus-heine.de>
 * @copyright 2024, 2026 Claus-Justus Heine <himself@claus-justus-heine.de>
 * @license AGPL-3.0-or-later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *"
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <http://www.gnu.org/licenses/>.
 */

// phpcs:disable PSR1.Files.SideEffects

ini_set('display_errors', 'stderr');

$appDir = realpath(__DIR__) . '/..';
define('ROT_DROP_DEV_SCRIPTS_APP_DIR', $appDir);

try {
  $autoloader = require_once(getenv('TS_TYPES_AUTOLOAD') ?: $appDir . '/vendor-bin/php-to-typescript/vendor/autoload.php');
  require_once($appDir . '/vendor/autoload.php');
  require_once($appDir . '/vendor-scoped/autoload.php');
} catch (\Throwable $t) {
  fwrite(STDERR, 'Composer autoloads not set up: ' . $t->getMessage() . PHP_EOL);
  exit(1);
}

// can also be achieved by "autoload-dev" in composer.json
$autoloader->addPsr4(
  \OCA\DokuWiki::class . '\\',
  __DIR__ . '/../lib',
  true,
);

use OCA\DokuWiki\Scoped\OCA\RotDrop\Toolkit\Console\ConsoleOutput;
use Spatie\TypeScriptTransformer\Collectors\EnumCollector;
use OCA\RotDrop\DevScripts\PhpToTypeScript\Collectors\DTOCollector;
use OCA\RotDrop\DevScripts\PhpToTypeScript\Collectors\DefaultCollector;
use OCA\RotDrop\DevScripts\PhpToTypeScript;

$scopedNamespaces = [
  // \Doctrine::class,
  // \Carbon::class,
  // \Ramsey\Uuid::class,
];

$phpToTypeScript = new PhpToTypeScript\PhpToTypeScript(
  collectors: [
    EnumCollector::class,
    DTOCollector::class,
    DefaultCollector::class,
  ],
  devScriptsFolder: __DIR__,
  scopedNamespaces: $scopedNamespaces,
);

try {
  $phpToTypeScript->run(
    input: new \Symfony\Component\Console\Input\ArgvInput,
    output: new \Symfony\Component\Console\Output\ConsoleOutput,
  );
} catch (Throwable $t) {
  fwrite(STDERR, 'Dependency injection not set up: ' . $t->getMessage() . PHP_EOL . print_r($t->getTrace(), true) . PHP_EOL);
  exit(1);
}
