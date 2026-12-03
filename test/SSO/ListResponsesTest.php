<?php

namespace FastComments\Client\Test\SSO;

use FastComments\Client\Api\DefaultApi;
use FastComments\Client\Configuration;
use GuzzleHttp\Client;
use PHPUnit\Framework\TestCase;

/**
 * Real records often lack optional fields, so these check that they parse.
 */
class ListResponsesTest extends TestCase
{
    private DefaultApi $api;
    private string $tenantId;

    protected function setUp(): void
    {
        $apiKey = getenv('FASTCOMMENTS_API_KEY');
        $tenantId = getenv('FASTCOMMENTS_TENANT_ID');
        if (empty($apiKey) || empty($tenantId)) {
            $this->markTestSkipped('FASTCOMMENTS_API_KEY and FASTCOMMENTS_TENANT_ID are required');
        }
        $this->tenantId = $tenantId;
        $this->api = new DefaultApi(new Client(), (new Configuration())->setApiKey('x-api-key', $apiKey));
    }

    private function assertAllHaveIds(array $items): void
    {
        foreach ($items as $item) {
            $this->assertNotEmpty($item->getId());
        }
    }

    public function testSSOUsers(): void
    {
        $users = $this->api->getSSOUsers($this->tenantId)->getUsers();
        $this->assertNotEmpty($users);
        $this->assertAllHaveIds($users);
    }

    public function testBadgeProgress(): void
    {
        $progresses = $this->api->getUserBadgeProgressList($this->tenantId)->getUserBadgeProgresses();
        $this->assertNotEmpty($progresses);
        $this->assertAllHaveIds($progresses);
    }

    public function testTenantUsersPackagesAndNotifications(): void
    {
        $users = $this->api->getTenantUsers($this->tenantId)->getTenantUsers();
        $packages = $this->api->getTenantPackages($this->tenantId)->getTenantPackages();
        $notifications = $this->api->getNotifications($this->tenantId)->getNotifications();
        $this->assertIsArray($users);
        $this->assertAllHaveIds(array_merge($users, $packages, $notifications));
    }
}
