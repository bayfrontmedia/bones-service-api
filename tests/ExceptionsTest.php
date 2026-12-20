<?php

namespace Bayfront\BonesService\Api\Tests;

use Bayfront\BonesService\Api\Exceptions\ApiHttpException;
use Bayfront\BonesService\Api\Exceptions\ApiServiceException;
use Bayfront\BonesService\Api\Exceptions\Http\BadRequestException;
use Bayfront\BonesService\Api\Exceptions\Http\ConflictException;
use Bayfront\BonesService\Api\Exceptions\Http\ForbiddenException;
use Bayfront\BonesService\Api\Exceptions\Http\NotFoundException;
use Bayfront\BonesService\Api\Exceptions\Http\TooManyRequestsException;
use Bayfront\BonesService\Api\Exceptions\Http\UnauthorizedException;
use Bayfront\BonesService\Api\Interfaces\ApiExceptionInterface;
use PHPUnit\Framework\TestCase;

class ExceptionsTest extends TestCase
{

    /**
     * @return array<string, array{class-string<ApiExceptionInterface>, int}>
     */
    public static function statusCodeProvider(): array
    {
        return [
            'ApiServiceException' => [ApiServiceException::class, 500],
            'ApiHttpException' => [ApiHttpException::class, 400],
            'BadRequestException' => [BadRequestException::class, 400],
            'UnauthorizedException' => [UnauthorizedException::class, 401],
            'ForbiddenException' => [ForbiddenException::class, 403],
            'NotFoundException' => [NotFoundException::class, 404],
            'ConflictException' => [ConflictException::class, 409],
            'TooManyRequestsException' => [TooManyRequestsException::class, 429]
        ];
    }

    /**
     * @dataProvider statusCodeProvider
     * @param class-string<ApiExceptionInterface> $class
     * @param int $status_code
     * @return void
     */
    public function testStatusCode(string $class, int $status_code): void
    {
        $exception = new $class();
        $this->assertSame($status_code, $exception->getHttpStatusCode());
    }

    public function testAllHttpExceptionsAreClientErrors(): void
    {

        $files = glob(__DIR__ . '/../src/Exceptions/Http/*.php');

        $this->assertNotEmpty($files);

        foreach ((array)$files as $file) {

            /** @var class-string $class */
            $class = 'Bayfront\\BonesService\\Api\\Exceptions\\Http\\' . basename((string)$file, '.php');

            $exception = new $class();

            $this->assertInstanceOf(ApiHttpException::class, $exception);

            $status_code = $exception->getHttpStatusCode();

            $this->assertGreaterThanOrEqual(400, $status_code, $class);
            $this->assertLessThan(500, $status_code, $class);

        }

    }

}
