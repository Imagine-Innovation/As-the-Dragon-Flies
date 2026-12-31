<?php

declare(strict_types=1);

namespace frontend\tests\unit\controllers;

use frontend\controllers\PlayerBuilderController;
use ReflectionMethod;
use Yii;
use yii\web\Request;

class PlayerBuilderControllerTest extends \Codeception\Test\Unit
{

    /**
     * @var \frontend\tests\UnitTester
     */
    protected $tester;

    private function createControllerWithPost(array $postData): PlayerBuilderController
    {
        $reflection = new \ReflectionClass(PlayerBuilderController::class);
        $controller = $reflection->newInstanceWithoutConstructor();

        $request = $this->createMock(Request::class);
        $request->method('post')->willReturnCallback(
            fn($key = null, $default = null) => $key === null ? $postData : ($postData[$key] ?? $default)
        );

        $controller->request = $request;
        return $controller;
    }

    private function callGetPostedInt(PlayerBuilderController $controller, string $key, ?int $default = null, ?int $min = null): ?int
    {
        $method = new ReflectionMethod(PlayerBuilderController::class, 'getPostedInt');
        $method->setAccessible(true);
        return $method->invoke($controller, $key, $default, $min);
    }

    private function callGetPostedBool(PlayerBuilderController $controller, string $key, bool $default = false): bool
    {
        $method = new ReflectionMethod(PlayerBuilderController::class, 'getPostedBool');
        $method->setAccessible(true);
        return $method->invoke($controller, $key, $default);
    }

    public function testGetPostedIntValidNumericString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '42']);
        $this->assertSame(42, $this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntValidInteger(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => 42]);
        $this->assertSame(42, $this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntZeroAllowedWithMinZero(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '0']);
        $this->assertSame(0, $this->callGetPostedInt($controller, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsBelowMinimum(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '-1']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId', null, 0));
    }

    public function testGetPostedIntMissingReturnsDefault(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertSame(3, $this->callGetPostedInt($controller, 'n', 3));
    }

    public function testGetPostedIntMissingReturnsNullWithoutDefault(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsNonNumericString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => 'abc']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsArray(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => [1, 2, 3]]);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsFloatString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '3.14']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedBoolValidTrueString(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => '1']);
        $this->assertTrue($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolValidFalseString(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => '0']);
        $this->assertFalse($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolValidTrueLiteral(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => 'true']);
        $this->assertTrue($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolValidFalseLiteral(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => 'false']);
        $this->assertFalse($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolMissingReturnsDefaultFalse(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertFalse($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolMissingReturnsDefaultTrue(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertTrue($this->callGetPostedBool($controller, 'isProficient', true));
    }

    public function testGetPostedBoolRejectsInvalidReturnsDefault(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => 'maybe']);
        $this->assertFalse($this->callGetPostedBool($controller, 'isProficient'));
    }

    public function testGetPostedBoolRejectsArrayReturnsDefault(): void
    {
        $controller = $this->createControllerWithPost(['isProficient' => [1]]);
        $this->assertFalse($this->callGetPostedBool($controller, 'isProficient'));
    }
}
