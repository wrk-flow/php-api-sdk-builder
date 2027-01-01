<?php declare(strict_types=1);

use LaraStrict\Conventions\PHPStan\ClassPlacementExtension;
use LaraStrict\Conventions\PHPStan\ParameterNameRule;
use StrictPhp\Conventions\PHPStan\ClassPlacementExtension as StrictPhpPlacement;

$includes = [__DIR__ . '/extension.neon'];

if (interface_exists(StrictPhpPlacement::class)) {
    $includes[] = __DIR__ . '/strictphp.neon';
}

if (interface_exists(ClassPlacementExtension::class)) {
    $includes[] = __DIR__ . '/larastrict.neon';
}

if (interface_exists(ClassPlacementExtension::class) && class_exists(ParameterNameRule::class)) {
    foreach ((new ReflectionMethod(ParameterNameRule::class, '__construct'))->getParameters() as $parameter) {
        if ($parameter->getName() === 'additionalComponentNamespaces') {
            $includes[] = __DIR__ . '/injection.neon';

            break;
        }
    }
}

return [
    'includes' => $includes,
];
