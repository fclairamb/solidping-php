<?php

declare(strict_types=1);

namespace SolidPing\Tests;

use PHPUnit\Framework\TestCase;
use SolidPing\Generated\Model\Check;
use SolidPing\Generated\Model\CreateCheckRequest;
use SolidPing\Generated\Model\StatusPage;

final class ModelTest extends TestCase
{
    public function testUnknownFieldIsKept(): void
    {
        $check = Check::fromArray(['uid' => 'u1', 'slug' => 'web', 'brandNewField' => ['a' => 1]]);

        self::assertSame('web', $check->slug);
        self::assertEquals(['uid' => 'u1', 'slug' => 'web', 'brandNewField' => ['a' => 1]], $check->toArray());
    }

    public function testUnknownEnumValueIsAccepted(): void
    {
        $check = Check::fromArray(['type' => 'x-gopher', 'status' => 'something-new']);

        self::assertSame('x-gopher', $check->type);
        self::assertSame('something-new', $check->status);
        self::assertSame('x-gopher', $check->toArray()['type']);
        self::assertSame('http', CreateCheckRequest::TYPE_HTTP);
    }

    public function testNestedModelsAreHydrated(): void
    {
        $page = StatusPage::fromArray([
            'slug' => 'p',
            'sections' => [['uid' => 's1', 'name' => 'API', 'slug' => 'api', 'position' => 0, 'resources' => [['uid' => 'r1', 'extra' => true]]]],
        ]);

        self::assertNotNull($page->sections);
        self::assertSame('API', $page->sections[0]->name);
        self::assertNotNull($page->sections[0]->resources);
        self::assertSame('r1', $page->sections[0]->resources[0]->uid);
        self::assertSame(true, $page->sections[0]->resources[0]->toArray()['extra']);
        self::assertSame('s1', $page->toArray()['sections'][0]['uid']);
    }

    public function testAValueOfTheWrongTypeIsKeptNotRejected(): void
    {
        $check = Check::fromArray(['slug' => 42, 'enabled' => 'yes']);

        self::assertNull($check->slug);
        self::assertSame(42, $check->toArray()['slug']);
        self::assertSame('yes', $check->toArray()['enabled']);
    }

    public function testFailQuorumAcceptsAStringOrAnInteger(): void
    {
        self::assertSame('majority', Check::fromArray(['failQuorum' => 'majority'])->failQuorum);
        self::assertSame(2, Check::fromArray(['failQuorum' => 2])->failQuorum);
    }

    public function testJsonSerialize(): void
    {
        self::assertSame('{"slug":"web"}', json_encode(Check::fromArray(['slug' => 'web'])));
    }
}
