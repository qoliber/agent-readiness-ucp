<?php
declare(strict_types=1);

namespace Qoliber\AgentReadinessUcp\Model;

use Qoliber\AgentReadiness\Api\Data\DiscoveryResource;
use Qoliber\AgentReadiness\Api\DiscoveryProviderInterface;
use Qoliber\Ucp\Model\Config;
use Qoliber\Ucp\Model\Protocol;
use Qoliber\Ucp\Model\ProtocolException;

class UcpDiscovery implements DiscoveryProviderInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly Protocol $protocol
    ) {
    }

    public function getResources(int $storeId, string $baseUrl): array
    {
        if (parse_url($baseUrl, PHP_URL_SCHEME) !== 'https' || !$this->config->isEnabled($storeId)) {
            return [];
        }

        try {
            $profile = $this->protocol->profile($baseUrl . '/ucp')['ucp'];
        } catch (ProtocolException) {
            return [];
        }

        $profileUrl = $baseUrl . '/.well-known/ucp';
        return [
            new DiscoveryResource(
                id: 'ucp:catalog',
                name: 'Universal Commerce Protocol catalog',
                description: 'Read public product data through the store’s UCP catalog service.',
                endpoint: $profileUrl,
                artifactUrl: $profileUrl,
                representativeQueries: [
                    'Search the store’s public product catalog.',
                    'Look up public details for a specific product.',
                ],
                capabilities: array_keys($profile['capabilities']),
                version: $profile['version']
            ),
        ];
    }
}
