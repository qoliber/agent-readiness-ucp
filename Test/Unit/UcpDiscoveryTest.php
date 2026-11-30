<?php
declare(strict_types=1);

namespace Qoliber\AgentReadinessUcp\Test\Unit;

use PHPUnit\Framework\TestCase;
use Qoliber\AgentReadinessUcp\Model\UcpDiscovery;
use Qoliber\Ucp\Model\Config;
use Qoliber\Ucp\Model\Protocol;

class UcpDiscoveryTest extends TestCase
{
    protected function setUp(): void
    {
        if (!class_exists(Config::class) || !class_exists(UcpDiscovery::class)) {
            self::markTestSkipped('Install the optional UCP and Agent Readiness UCP modules in the test storefront.');
        }
    }

    public function testAdvertisesTheEnabledStoreProfile(): void
    {
        $config = $this->createStub(Config::class);
        $config->method('isEnabled')->willReturnMap([[1, true], [2, false]]);
        $protocol = new Protocol();
        $provider = new UcpDiscovery($config, $protocol);

        $resources = $provider->getResources(1, 'https://example.test/shop');
        self::assertCount(1, $resources);
        self::assertSame('https://example.test/shop/.well-known/ucp', $resources[0]->artifactUrl);
        $profile = $protocol->profile('https://example.test/shop/ucp')['ucp'];
        self::assertSame($profile['version'], $resources[0]->version);
        self::assertSame(array_keys($profile['capabilities']), $resources[0]->capabilities);
        self::assertSame([], $provider->getResources(2, 'https://example.test'));
        self::assertSame([], $provider->getResources(1, 'http://example.test'));
        self::assertSame([], $provider->getResources(1, 'https:invalid'));
    }
}
