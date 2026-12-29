<?php

namespace Bayfront\BonesService\Api\Tests;

use Bayfront\BonesService\Api\Schemas\CursorPaginationObject;
use PHPUnit\Framework\TestCase;

class CursorPaginationObjectTest extends TestCase
{

    public function testHasMore(): void
    {

        foreach ([true, false] as $has_more) {

            $pagination = [
                'results' => ['current' => 2, 'has_more' => $has_more],
                'cursor' => ['first' => 'MQ==', 'last' => 'Mg==']
            ];

            $this->assertSame($pagination, CursorPaginationObject::create($pagination + ['invalid' => true]));

        }

    }

    public function testWithoutHasMore(): void
    {

        $pagination = [
            'results' => ['current' => 0],
            'cursor' => ['first' => null, 'last' => null]
        ];

        $this->assertSame($pagination, CursorPaginationObject::create($pagination));

    }

}
