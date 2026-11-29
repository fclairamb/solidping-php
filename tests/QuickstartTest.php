<?php

declare(strict_types=1);

namespace SolidPing\Tests;

/**
 * The README samples, extracted from the fenced `php` blocks and executed unchanged against the
 * test server. The one adaptation: the explicit-configuration sample names a made-up server, org
 * and token, which are replaced by the test values; the `acme` org of the escape-hatch sample is
 * replaced by the test org. Nothing else is touched.
 */
final class QuickstartTest extends ServerTestCase
{
    /** @return list<string> */
    private static function samples(): array
    {
        $readme = file_get_contents(__DIR__ . '/../README.md');
        self::assertIsString($readme);
        preg_match_all('/```php\n(.*?)```/s', $readme, $matches);

        return $matches[1];
    }

    /** @return array<string, mixed> */
    private static function execute(string $code): array
    {
        ob_start();
        try {
            $vars = (static fn(): array => eval($code . "\nreturn get_defined_vars();"))();
            $vars['__output'] = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        return $vars;
    }

    public function testThereAreThreeSamples(): void
    {
        self::assertCount(3, self::samples());
    }

    public function testQuickstart(): void
    {
        foreach ($this->sp->checks->list() as $check) {
            if ($check->name === 'Website') {
                $this->sp->checks->delete((string) $check->uid);
            }
        }

        $vars = self::execute(self::samples()[0]);

        self::assertMatchesRegularExpression('/^http-acme-com\S* \S+\n/', (string) $vars['__output']);
        self::assertInstanceOf(\SolidPing\Generated\Model\CheckListItem::class, $vars['check'], 'the loop variable of the second sample');
        foreach ($vars['sp']->incidents->list(['state' => 'active']) as $incident) {
            self::assertNotNull($incident->acknowledgedAt, 'every active incident is acknowledged');
        }
    }

    public function testExplicitConfigurationAndErrors(): void
    {
        $code = self::samples()[1];
        $code = str_replace("'https://solidping.acme.com'", var_export((string) getenv('SOLIDPING_URL'), true), $code);
        $code = str_replace("'acme'", var_export((string) getenv('SOLIDPING_ORG'), true), $code);
        $code = str_replace("'...'", var_export((string) getenv('SOLIDPING_TOKEN'), true), $code);

        $vars = self::execute($code);

        self::assertSame("no such check\n", $vars['__output']);
    }

    public function testEscapeHatch(): void
    {
        $code = str_replace('/orgs/acme/', '/orgs/' . getenv('SOLIDPING_ORG') . '/', self::samples()[2]);

        $vars = self::execute('$sp = new \SolidPing\Client();' . "\n" . $code);

        self::assertIsArray($vars['regions']);
        self::assertArrayHasKey('data', $vars['regions']);
    }
}
