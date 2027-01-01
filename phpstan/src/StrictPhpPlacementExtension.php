<?php declare(strict_types=1);

namespace WrkFlow\PHPstan\ApiSdkBuilder;

use StrictPhp\Conventions\PHPStan\ClassPlacementExtension;

/**
 * Allow entity classes next to their endpoint in framework-independent SDKs.
 */
final class StrictPhpPlacementExtension implements ClassPlacementExtension
{
    public function getAllowedNamespacePaths(string $suffix): array
    {
        return $suffix === 'Entity' ? [['Endpoints', '*']] : [];
    }
}
