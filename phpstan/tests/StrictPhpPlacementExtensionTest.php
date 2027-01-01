<?php declare(strict_types=1);

namespace WrkFlow\ApiSdkBuilderTests\PHPStan;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use StrictPhp\Conventions\PHPStan\ClassPlacementExtension;
use StrictPhp\Conventions\PHPStan\ClassPlacementRule;
use WrkFlow\PHPstan\ApiSdkBuilder\StrictPhpPlacementExtension;

/**
 * @extends RuleTestCase<ClassPlacementRule>
 */
final class StrictPhpPlacementExtensionTest extends RuleTestCase
{
    protected function setUp(): void
    {
        if (! interface_exists(ClassPlacementExtension::class)) {
            self::markTestSkipped('Requires the optional StrictPhp placement rule.');
        }

        parent::setUp();
    }

    public function testEndpointEntitiesAndSharedEntitiesAreAllowed(): void
    {
        $this->analyse([
            __DIR__ . '/Fixtures/Confirme/Sdk/Endpoints/Verifiers/DeviceEntity.php',
            __DIR__ . '/Fixtures/Confirme/Api/Endpoints/Verifiers/Nested/DeviceEntity.php',
            __DIR__ . '/Fixtures/Confirme/Entities/DeviceEntity.php',
        ], []);
    }

    public function testEndpointFolderIsRequiredAndOtherSuffixesKeepTheirRules(): void
    {
        $this->analyse([
            __DIR__ . '/Fixtures/Confirme/Sdk/Endpoints/DeviceEntity.php',
            __DIR__ . '/Fixtures/Confirme/Sdk/Endpoints/Verifiers/DeviceService.php',
        ], [
            [
                'Class DeviceEntity must be placed in Entities or Endpoints\\* because its name ends with "Entity".',
                7,
            ],
            ['Class DeviceService must be placed in Services because its name ends with "Service".', 7],
        ]);
    }

    protected function getRule(): Rule
    {
        return new ClassPlacementRule(extensions: [new StrictPhpPlacementExtension()]);
    }
}
