<?php

declare(strict_types=1);

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\components\AppStatus;
use Yii;

/**
 * Functional tests for the AJAX parameter validation performed through
 * common\helpers\AjaxHelper in the backend controllers.
 *
 * Each test logs in a dedicated user and checks that integer and boolean
 * parameters are rejected with a JSON error when they are missing, malformed
 * or of the wrong type, and that valid values reach the action.
 */
class AjaxParamsCest
{

    private const string TEST_USERNAME = 'ajax-params-backend-tester';

    private string $csrfToken = '';

    private int $testUserId = 0;

    public function _before(FunctionalTester $I): void
    {
        $this->testUserId = $this->createTestUser();
        $I->amLoggedInAs($this->testUserId);
        $I->amOnRoute('site/index');
        $this->csrfToken = (string) $I->grabAttributeFrom('input[name=_csrf-backend]', 'value');
    }

    private function createTestUser(): int
    {
        $db = Yii::$app->db;
        $pid = getmypid();
        // Unique per PHP process so parallel test workers do not collide.
        $username = self::TEST_USERNAME . '-' . $pid;
        $db->createCommand()->delete('user', ['username' => $username])->execute();
        $db->createCommand()->insert('user', [
            'uuid' => self::TEST_USERNAME . '-uuid-' . $pid,
            'username' => $username,
            'auth_key' => 'ajax-params-test-auth-key',
            'password_hash' => password_hash('password', PASSWORD_BCRYPT),
            'verification_token' => 'ajax-params-test-verification-token',
            'email' => 'ajax-params-backend-tester-' . $pid . '@example.com',
            'status' => AppStatus::ACTIVE->value,
            'is_admin' => 1,
            'is_designer' => 1,
            'is_player' => 0,
            'created_at' => time(),
            'updated_at' => time(),
        ])->execute();
        return (int) $db->getLastInsertID();
    }

    /**
     * @param array<string, mixed> $params
     */
    private function postAjax(FunctionalTester $I, string $route, array $params = []): void
    {
        $params['_csrf-backend'] = $this->csrfToken;
        $I->sendAjaxPostRequest($this->routeUrl($route), $params);
    }

    private function routeUrl(string $route): string
    {
        return (string) Yii::$app->urlManager->createUrl([$route]);
    }

    public function testItemAjaxRejectsNonNumericCurrentTab(FunctionalTester $I): void
    {
        $this->postAjax($I, 'item/ajax', ['currentTab' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid item type ID');
    }

    public function testItemAjaxRejectsArrayCurrentTab(FunctionalTester $I): void
    {
        $this->postAjax($I, 'item/ajax', ['currentTab' => ['1']]);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid item type ID');
    }

    public function testItemAjaxAcceptsValidCurrentTab(FunctionalTester $I): void
    {
        $this->postAjax($I, 'item/ajax', ['currentTab' => '5']);
        $I->seeInSource('"error":false');
    }

    public function testImageAjaxRejectsNonNumericCurrentId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax', ['currentId' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid race group ID');
    }

    public function testImageAjaxAcceptsValidCurrentId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax', ['currentId' => '5']);
        $I->seeInSource('"error":false');
    }

    public function testImageAjaxSetClassRejectsMissingParams(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax-set-class');
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid image ID, class ID, or status');
    }

    public function testImageAjaxSetClassRejectsNonNumericImageId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax-set-class', ['imageId' => 'abc', 'classId' => '1', 'status' => '1']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid image ID, class ID, or status');
    }

    public function testImageAjaxSetClassRejectsInvalidStatus(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax-set-class', ['imageId' => '1', 'classId' => '1', 'status' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid image ID, class ID, or status');
    }

    public function testImageAjaxUploadRejectsNonNumericId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'image/ajax-upload', ['id' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid image ID');
    }

    public function testAccessRightAjaxSetAccessRightRejectsNonNumericId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'access-right/ajax-set-access-right', ['id' => 'abc', 'access' => 'can_view', 'status' => '1']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid access right ID');
    }

    public function testAccessRightAjaxSetAccessRightRejectsInvalidStatus(FunctionalTester $I): void
    {
        $this->postAjax($I, 'access-right/ajax-set-access-right', ['id' => (string) $this->testUserId, 'access' => 'can_view', 'status' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid status value');
    }

    public function testUserAjaxSetRoleRejectsNonNumericId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'user/ajax-set-role', ['id' => 'abc', 'role' => 'designer', 'status' => '1']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid user ID');
    }

    public function testUserAjaxSetRoleRejectsInvalidStatus(FunctionalTester $I): void
    {
        $this->postAjax($I, 'user/ajax-set-role', ['id' => (string) $this->testUserId, 'role' => 'designer', 'status' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid status value');
    }

    public function testUserAjaxSetRoleAcceptsValidParams(FunctionalTester $I): void
    {
        $this->postAjax($I, 'user/ajax-set-role', ['id' => (string) $this->testUserId, 'role' => 'designer', 'status' => '1']);
        $I->seeInSource('"error":false');
    }
}
