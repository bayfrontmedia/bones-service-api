<?php

namespace Bayfront\BonesService\Api\Tests;

use Bayfront\ArrayHelpers\Arr;
use Bayfront\Bones\Application\Services\Events\EventService;
use Bayfront\BonesService\Api\ApiService;
use Bayfront\BonesService\Api\Events\ApiServiceEvents;
use Bayfront\BonesService\Orm\OrmService;
use Bayfront\BonesService\Rbac\RbacService;
use Bayfront\CronScheduler\Cron;
use Bayfront\SimplePdo\Db;
use PHPUnit\Framework\TestCase;

class ApiServiceEventsTest extends TestCase
{

    /**
     * Schedule API jobs with a given unverified user expiration.
     *
     * @param int $expiration
     * @param Db $db
     * @return Cron
     */
    private function scheduleApiJobs(int $expiration, Db $db): Cron
    {

        $events = $this->createMock(EventService::class);

        $ormService = $this->createMock(OrmService::class);
        $ormService->events = $events;
        $ormService->db = $db;
        $ormService->method('getConfig')->willReturnArgument(1);

        $rbacService = $this->createMock(RbacService::class);
        $rbacService->ormService = $ormService;
        $rbacService->method('getTableName')->willReturnArgument(0);
        $rbacService->method('getConfig')->willReturnCallback(function (string $key = '', mixed $default = null): mixed {
            return Arr::get(['user' => ['require_verification' => true]], $key, $default);
        });

        $apiService = $this->createMock(ApiService::class);
        $apiService->events = $events;
        $apiService->rbacService = $rbacService;
        $apiService->method('getConfig')->willReturnCallback(function (string $key = '', mixed $default = null) use ($expiration): mixed {
            return Arr::get(['user' => ['unverified' => ['expiration' => $expiration]]], $key, $default);
        });

        $scheduler = new Cron();

        $apiServiceEvents = new ApiServiceEvents($apiService, $scheduler);
        $apiServiceEvents->scheduleApiJobs();

        return $scheduler;

    }

    public function testUnverifiedExpirationIsInMinutes(): void
    {

        $datetime = '';

        $db = $this->createMock(Db::class);
        $db->expects($this->once())->method('select')->willReturnCallback(function (string $query, array $params = []) use (&$datetime): array {
            $datetime = $params['datetime'];
            return [];
        });

        $jobs = $this->scheduleApiJobs(10080, $db)->getJobs();

        $this->assertArrayHasKey('delete-unverified-users', $jobs);

        $callable = $jobs['delete-unverified-users']['call'] ?? null;

        $this->assertIsCallable($callable);

        $callable();

        $this->assertIsString($datetime);
        $this->assertEqualsWithDelta(time() - (7 * 24 * 60 * 60), strtotime($datetime), 5);

    }

    public function testUnverifiedExpirationOfZeroDisablesJob(): void
    {

        $jobs = $this->scheduleApiJobs(0, $this->createMock(Db::class))->getJobs();

        $this->assertArrayNotHasKey('delete-unverified-users', $jobs);

    }

}
