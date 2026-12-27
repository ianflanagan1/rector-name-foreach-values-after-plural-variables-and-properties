<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties\NameForeachValuesAfterPluralVariablesAndPropertiesRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([NameForeachValuesAfterPluralVariablesAndPropertiesRector::class]);
