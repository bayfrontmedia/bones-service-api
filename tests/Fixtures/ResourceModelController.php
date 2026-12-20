<?php

namespace Bayfront\BonesService\Api\Tests\Fixtures;

use Bayfront\ArrayHelpers\Arr;
use Bayfront\BonesService\Api\Exceptions\Http\BadRequestException;
use Bayfront\BonesService\Api\Traits\UsesResourceModel;
use Bayfront\BonesService\Orm\Models\ResourceModel;

/**
 * Minimal class using the UsesResourceModel trait whose request body is defined in the constructor.
 */
class ResourceModelController
{

    use UsesResourceModel;

    /**
     * @param array<string, mixed> $body
     */
    public function __construct(private readonly array $body)
    {
    }

    /**
     * @param ResourceModel $resourceModel
     * @param bool $validate_required_fields
     * @param array<string, mixed> $defined_values
     * @param array<string> $disallowed_fields
     * @return array<mixed>
     * @throws BadRequestException
     */
    public function body(ResourceModel $resourceModel, bool $validate_required_fields = false, array $defined_values = [], array $disallowed_fields = []): array
    {
        return $this->getResourceBody($resourceModel, $validate_required_fields, $defined_values, $disallowed_fields);
    }

    protected function validateFieldsExist(array $array, array $keys): void
    {
        if (Arr::isMissing($array, $keys)) {
            throw new BadRequestException();
        }
    }

    protected function validateFieldsDoNotExist(array $array, array $keys): void
    {
        foreach ($keys as $key) {
            if (isset($array[$key])) {
                throw new BadRequestException();
            }
        }
    }

    protected function getJsonBody(array $rules = [], bool $allow_other = false): array
    {
        return $this->body;
    }

    protected function getPostData(array $rules = [], bool $allow_other = false, array $cast_fields = []): array
    {
        return $this->body;
    }

}
