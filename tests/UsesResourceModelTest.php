<?php

namespace Bayfront\BonesService\Api\Tests;

use Bayfront\BonesService\Api\Exceptions\Http\BadRequestException;
use Bayfront\BonesService\Api\Tests\Fixtures\ResourceModelController;
use Bayfront\BonesService\Orm\Models\ResourceModel;
use PHPUnit\Framework\TestCase;

class UsesResourceModelTest extends TestCase
{

    private function createResourceModel(): ResourceModel
    {

        $resourceModel = $this->createMock(ResourceModel::class);
        $resourceModel->method('getAllowedFieldsWrite')->willReturn([
            'user' => 'isString',
            'name' => 'isString'
        ]);
        $resourceModel->method('getRequiredFields')->willReturn([
            'user',
            'name'
        ]);

        return $resourceModel;

    }

    public function testDisallowedFieldThrows(): void
    {

        $controller = new ResourceModelController([
            'user' => 'another-user-id',
            'name' => 'Name'
        ]);

        $this->expectException(BadRequestException::class);

        $controller->body($this->createResourceModel(), false, [], [
            'user'
        ]);

    }

    public function testDisallowedFieldWithNullValueThrows(): void
    {

        $controller = new ResourceModelController([
            'user' => null
        ]);

        $this->expectException(BadRequestException::class);

        $controller->body($this->createResourceModel(), false, [], [
            'user'
        ]);

    }

    public function testAllowedFieldsAreReturned(): void
    {

        $controller = new ResourceModelController([
            'name' => 'Name'
        ]);

        $fields = $controller->body($this->createResourceModel(), false, [], [
            'user'
        ]);

        $this->assertSame([
            'name' => 'Name'
        ], $fields);

    }

    public function testDefinedValuesAreMerged(): void
    {

        $controller = new ResourceModelController([
            'name' => 'Name'
        ]);

        $fields = $controller->body($this->createResourceModel(), true, [
            'user' => 'user-id'
        ]);

        $this->assertSame([
            'name' => 'Name',
            'user' => 'user-id'
        ], $fields);

    }

    public function testDisallowedFieldMatchingDefinedValueIsMerged(): void
    {

        $controller = new ResourceModelController([
            'name' => 'Name'
        ]);

        $fields = $controller->body($this->createResourceModel(), true, [
            'user' => 'user-id'
        ], [
            'user'
        ]);

        $this->assertSame([
            'name' => 'Name',
            'user' => 'user-id'
        ], $fields);

    }

    public function testDisallowedFieldMatchingDefinedValueInBodyThrows(): void
    {

        $controller = new ResourceModelController([
            'user' => 'another-user-id',
            'name' => 'Name'
        ]);

        $this->expectException(BadRequestException::class);

        $controller->body($this->createResourceModel(), true, [
            'user' => 'user-id'
        ], [
            'user'
        ]);

    }

    public function testDefinedValueInBodyThrows(): void
    {

        $controller = new ResourceModelController([
            'user' => 'another-user-id',
            'name' => 'Name'
        ]);

        $this->expectException(BadRequestException::class);

        $controller->body($this->createResourceModel(), true, [
            'user' => 'user-id'
        ]);

    }

    public function testMissingRequiredFieldThrows(): void
    {

        $controller = new ResourceModelController([
            'name' => 'Name'
        ]);

        $this->expectException(BadRequestException::class);

        $controller->body($this->createResourceModel(), true);

    }

}
