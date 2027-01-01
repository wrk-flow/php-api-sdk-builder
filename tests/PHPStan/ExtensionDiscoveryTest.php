<?php declare(strict_types=1);

namespace WrkFlow\ApiSdkBuilderTests\PHPStan;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/**
 * Test PHPStan discovery in isolated processes with different optional dependencies.
 */
final class ExtensionDiscoveryTest extends TestCase
{
    public function testConstructorRuleLoadsWithoutConventions(): void
    {
        $this->assertConfiguration('', ['extension.neon']);
    }

    public function testFrameworkIndependentPlacement(): void
    {
        $this->assertConfiguration(
            'namespace StrictPhp\Conventions\PHPStan { interface ClassPlacementExtension {} }',
            ['extension.neon', 'strictphp.neon'],
        );
    }

    public function testOlderConventionsKeepPlacementWithoutUnsupportedInjectionSettings(): void
    {
        $this->assertConfiguration(<<<'PHP_WRAP'
namespace LaraStrict\Conventions\PHPStan {
    interface ClassPlacementExtension {}
    class ParameterNameRule { public function __construct() {} }
}
PHP_WRAP
            , ['extension.neon', 'larastrict.neon']);
    }

    public function testBothPlacementAdaptersAndCompatibleInjectionSettings(): void
    {
        $this->assertConfiguration(<<<'PHP_WRAP'
namespace StrictPhp\Conventions\PHPStan { interface ClassPlacementExtension {} }
namespace LaraStrict\Conventions\PHPStan {
    interface ClassPlacementExtension {}
    class ParameterNameRule { public function __construct(array $additionalComponentNamespaces) {} }
}
PHP_WRAP
            , ['extension.neon', 'strictphp.neon', 'larastrict.neon', 'injection.neon']);
    }

    /**
     * @param list<string> $files
     */
    private function assertConfiguration(string $declarations, array $files): void
    {
        $script = $declarations . ' namespace { echo json_encode(require $argv[1]); }';
        $directory = dirname(__DIR__, 2) . '/phpstan/';
        $process = new Process([PHP_BINARY, '-r', $script, $directory . 'extension.php']);
        $process->setTimeout(10);
        $process->run();

        self::assertSame(0, $process->getExitCode(), $process->getErrorOutput());
        self::assertSame([
            'includes' => array_map(static fn (string $file): string => $directory . $file, $files),
        ], json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR));
    }
}
