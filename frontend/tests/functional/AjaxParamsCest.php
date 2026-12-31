<?php

declare(strict_types=1);

namespace frontend\tests\functional;

use common\components\AppStatus;
use frontend\tests\FunctionalTester;
use Yii;

/**
 * Functional tests for the AJAX parameter validation performed through
 * common\helpers\AjaxHelper in the frontend controllers.
 *
 * Each test logs in a dedicated user and checks that integer and boolean
 * parameters are rejected with a JSON error when they are missing, malformed
 * or of the wrong type, and that valid values reach the action.
 */
class AjaxParamsCest
{

    private const string TEST_USERNAME = 'ajax-params-tester';

    private string $csrfToken = '';

    public function _before(FunctionalTester $I): void
    {
        $userId = $this->createTestUser();
        $I->amLoggedInAs($userId);
        $I->amOnRoute('site/index');
        $this->csrfToken = (string) $I->grabAttributeFrom('input[name=_csrf-frontend]', 'value');
    }

    private function createTestUser(): int
    {
        $db = Yii::$app->db;
        // Unique per PHP process so parallel test workers do not collide.
        $username = self::TEST_USERNAME . '-' . getmypid();
        $db->createCommand()->delete('user', ['username' => $username])->execute();
        $db->createCommand()->insert('user', [
            'uuid' => self::TEST_USERNAME . '-uuid-' . getmypid(),
            'username' => $username,
            'auth_key' => 'ajax-params-test-auth-key',
            'password_hash' => password_hash('password', PASSWORD_BCRYPT),
            'verification_token' => 'ajax-params-test-verification-token',
            'email' => 'ajax-params-tester@example.com',
            'status' => AppStatus::ACTIVE->value,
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
        $params['_csrf-frontend'] = $this->csrfToken;
        $I->sendAjaxPostRequest($this->routeUrl($route), $params);
    }

    private function routeUrl(string $route): string
    {
        return (string) Yii::$app->urlManager->createUrl([$route]);
    }

    public function testAjaxAlignmentRejectsMissingId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-alignment');
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid ID');
    }

    public function testAjaxAlignmentRejectsNonNumericId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-alignment', ['id' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid ID');
    }

    public function testAjaxAlignmentRejectsFloatStringId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-alignment', ['id' => '3.14']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid ID');
    }

    public function testAjaxAlignmentRejectsArrayId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-alignment', ['id' => ['1']]);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid ID');
    }

    public function testAjaxAlignmentRejectsGetRequest(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('wizard/ajax-alignment'), ['id' => '1']);
        $I->seeInSource('Not an Ajax POST request');
    }

    public function testAjaxAlignmentAcceptsValidId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-alignment', ['id' => '1']);
        $I->seeInSource('"error":false');
        $I->seeInSource('Lawful good');
    }

    public function testAjaxRaceRejectsInvalidId(FunctionalTester $I): void
    {
        $this->postAjax($I, 'wizard/ajax-race', ['id' => 'not-a-number']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid ID');
    }

    public function testAjaxGetMessagesRejectsMissingIds(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('quest/ajax-get-messages'));
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid player or quest ID');
    }

    public function testAjaxGetMessagesRejectsNonNumericPlayerId(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('quest/ajax-get-messages'), ['playerId' => 'abc', 'questId' => '1']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid player or quest ID');
    }

    public function testAjaxGetMessagesRejectsArrayQuestId(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('quest/ajax-get-messages'), ['playerId' => '1', 'questId' => ['1']]);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid player or quest ID');
    }

    public function testAjaxGetMessagesAcceptsValidIds(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('quest/ajax-get-messages'), ['playerId' => '1', 'questId' => '1']);
        $I->seeInSource('"error":false');
    }

    public function testAjaxGetMessagesRejectsMalformedRoundedTime(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('quest/ajax-get-messages'), ['playerId' => '1', 'questId' => '1', 'roundedTime' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid rounded time');
    }

    public function testAjaxTurnRejectsMalformedQuestProgressId(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('game/ajax-turn'), ['questProgressId' => 'abc']);
        $I->seeInSource('"error":true');
        $I->seeInSource('Missing quest progress ID');
    }

    public function testAjaxGetOutcomesRejectsMissingParams(FunctionalTester $I): void
    {
        $I->sendAjaxGetRequest($this->routeUrl('game/ajax-get-outcomes'));
        $I->seeInSource('"error":true');
        $I->seeInSource('Invalid quest progress or action ID');
    }
}
