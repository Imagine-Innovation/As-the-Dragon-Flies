<?php

declare(strict_types=1);

namespace common\tests\unit\helpers;

use common\helpers\AjaxHelper;
use yii\web\Request;

class AjaxHelperTest extends \Codeception\Test\Unit
{

    /**
     * @var \common\tests\UnitTester
     */
    protected $tester;

    private function createRequestWithPost(array $postData): Request
    {
        $request = $this->createMock(Request::class);
        $request->method('post')->willReturnCallback(
            fn($key = null, $default = null) => $key === null ? $postData : ($postData[$key] ?? $default)
        );
        return $request;
    }

    public function testGetPostedIntValidNumericString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '42']);
        $this->assertSame(42, AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntValidInteger(): void
    {
        $request = $this->createRequestWithPost(['playerId' => 42]);
        $this->assertSame(42, AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntZeroAllowedWithMinZero(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '0']);
        $this->assertSame(0, AjaxHelper::getPostedInt($request, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsBelowMinimum(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '-1']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsAboveMaximum(): void
    {
        $request = $this->createRequestWithPost(['n' => '11']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'n', 3, 1, 10));
    }

    public function testGetPostedIntAcceptsAtMaximum(): void
    {
        $request = $this->createRequestWithPost(['n' => '10']);
        $this->assertSame(10, AjaxHelper::getPostedInt($request, 'n', 3, 1, 10));
    }

    public function testGetPostedIntMissingReturnsDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertSame(3, AjaxHelper::getPostedInt($request, 'n', 3));
    }

    public function testGetPostedIntMissingReturnsNullWithoutDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsNonNumericString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => 'abc']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsArray(): void
    {
        $request = $this->createRequestWithPost(['playerId' => [1, 2, 3]]);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsFloatString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '3.14']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }
}
