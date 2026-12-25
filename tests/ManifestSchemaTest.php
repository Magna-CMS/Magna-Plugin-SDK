<?php

declare(strict_types=1);

namespace Magna\PluginSdk\Tests;

use Magna\Plugins\Exceptions\InvalidManifestException;
use Magna\Plugins\Manifest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ManifestSchemaTest extends TestCase
{
    /** @return array<string, array{0: string, 1: bool}> */
    public static function iconProvider(): array
    {
        return [
            'svg' => ['icon.svg', true],
            'nested png' => ['resources/images/icon.png', true],
            'jpg' => ['icon.jpg', true],
            'jpeg' => ['icon.jpeg', true],
            'webp' => ['icon.webp', true],
            'empty means no icon' => ['', true],
            'traversal' => ['../icon.svg', false],
            'nested traversal' => ['resources/../../icon.svg', false],
            'absolute' => ['/icon.svg', false],
            'url' => ['https://example.com/icon.svg', false],
            'unsupported extension' => ['icon.gif', false],
            'uppercase extension' => ['icon.SVG', false],
            'no extension' => ['icon', false],
            'space' => ['my icon.svg', false],
            'backslash' => ['resources\icon.svg', false],
        ];
    }

    #[DataProvider('iconProvider')]
    public function test_the_icon_pattern_agrees_with_the_validator(string $icon, bool $accepted): void
    {
        $pattern = $this->property('icon')['pattern'];
        $this->assertIsString($pattern);

        $this->assertSame($accepted, preg_match('#'.$pattern.'#', $icon) === 1, 'schema');
        $this->assertSame($accepted, $this->validatorAccepts(['icon' => $icon]), 'validator');
    }

    public function test_uninstall_allows_settings_groups(): void
    {
        $uninstall = $this->property('uninstall');

        $this->assertSame('array', $uninstall['properties']['settingsGroups']['type']);
        $this->assertSame(['type' => 'string'], $uninstall['properties']['settingsGroups']['items']);
    }

    public function test_provides_allows_a_list_of_content_type_handles(): void
    {
        $provides = $this->property('provides');

        $this->assertSame('array', $provides['properties']['contentTypes']['type']);
        $this->assertSame(['type' => 'string'], $provides['properties']['contentTypes']['items']);
        $this->assertSame(['type' => 'boolean'], $provides['additionalProperties']);
    }

    /** @return array<string, mixed> */
    private function property(string $name): array
    {
        $schema = json_decode(
            (string) file_get_contents(dirname(__DIR__).'/schema/magna.schema.json'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $this->assertArrayHasKey($name, $schema['properties']);

        return $schema['properties'][$name];
    }

    /** @param  array<string, mixed>  $overrides */
    private function validatorAccepts(array $overrides): bool
    {
        try {
            Manifest::fromArray([
                'name' => 'acme/hello',
                'displayName' => 'Hello',
                'description' => 'An example plugin.',
                'version' => '1.0.0',
                'author' => 'Acme',
                'license' => 'MIT',
                'compat' => ['magna' => '^1.0'],
                'entry' => 'Acme\Hello\HelloPlugin',
                'permissions' => [],
                ...$overrides,
            ]);
        } catch (InvalidManifestException) {
            return false;
        }

        return true;
    }
}
