<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Rector\Set\ValueObject\SetList;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withParallel()
    ->withCache(__DIR__.'/tmp/rector')
    ->withPaths([__DIR__.'/src', __DIR__.'/tests'])
    ->withSkip([__DIR__.'/tests/phpstan/data'])
    ->withPhpVersion(PhpVersion::PHP_84)
    ->withPHPStanConfigs([__DIR__.'/phpstan-rector.neon'])
    ->withPhpSets(php84: true)
    ->withSets([
        SetList::CODE_QUALITY,
        PHPUnitSetList::COMPOSER_BASED,
    ]);
