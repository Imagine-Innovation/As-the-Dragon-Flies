<?php

namespace frontend\controllers;

use common\components\AppStatus;
use common\components\ContextManager;
use common\components\gameplay\ActionManager;
use common\components\gameplay\QuestManager;
use common\components\gameplay\OutcomeManager;
use common\components\gameplay\TavernManager;
use common\components\AccessRightsManager;
use common\helpers\AjaxHelper;
use common\helpers\FindModelHelper;
use common\helpers\LanguageHelper;
use common\helpers\MergeHelper;
use common\models\events\EventFactory;
use common\models\Outcome;
use common\models\Player;
use common\models\Quest;
use common\models\QuestPlayer;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Request;
use yii\web\Response;

/**
 * GameController implements the CRUD actions for Quest model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class GameController extends Controller
{

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['actions' => ['*'], 'allow' => false, 'roles' => ['?']],
                    [
                        'actions' => [
                            'view',
                            'ajax-actions', 'ajax-dialog', 'ajax-get-outcomes', 'ajax-mission', 'ajax-next-turn',
                            'ajax-player', 'ajax-quit', 'ajax-turn'
                        ],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return AccessRightsManager::isRouteAllowed($action->controller);
                        },
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }

    /**
     * Displays quest details
     *
     * Shows comprehensive information about a specific quest instance
     * in a virtual tabletop (VTT) layout
     *
     * A finished quest has no more QuestProgress in progress and would render
     * with an empty mission context (empty hidden fields); the JS snippet checks
     * the quest status on page load and sends the browser to the quest summary.
     *
     * @param string $uuid Quest UUID to view
     * @return string Rendered view page
     * @throws NotFoundHttpException if quest not found
     */
    public function actionView(string $uuid): string
    {
        $this->layout = 'game';

        $quest = Quest::findOne(['uuid' => $uuid]);
        if ($quest === null) {
            throw new NotFoundHttpException("The quest ({$uuid}) you are looking for does not exist.");
        }
        $nbPlayers = QuestPlayer::find()
                ->where(['quest_id' => $quest->id])
                ->andWhere(['<>', 'status', AppStatus::LEFT->value])
                ->count();

        return $this->render('view', [
                    'quest' => $quest,
                    'nbPlayers' => $nbPlayers,
        ]);
    }

    /**
     * Ajax GET request to retrieve the localized turn description message
     *
     * @return array{error: bool, msg: string, turnMessage?: string}
     */
    public function actionAjaxTurn(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $id = AjaxHelper::getQueryInt(Yii::$app->request, 'questProgressId', null, 0);
        if (!$id) {
            return ['error' => true, 'msg' => 'Missing quest progress ID'];
        }

        $questProgress = FindModelHelper::findQuestProgress(['id' => $id]);
        $currentPlayer = $questProgress->currentPlayer;
        $playerId = Yii::$app->session->get('playerId');

        $turnMessage = ($questProgress->current_player_id === $playerId) ?
                Yii::t('app/game', 'Your turn to play') :
                Yii::t('app/game', '{nextPlayerName} turn to play', ['nextPlayerName' => $currentPlayer->name ?? '']);

        return [
            'error' => false,
            'msg' => '',
            'turnMessage' => $turnMessage,
        ];
    }

    /**
     * Handles AJAX request to retreive the player's current health
     *
     * @return array{error: bool, msg: string, content?: string} JSON response containing tavern state
     *   - error: boolean indicating request status
     *   - msg: string message for client
     *   - content: HTML content for tavern update
     */
    public function actionAjaxPlayer(?int $id): array
    {
        // Configure JSON response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $playerId = $id ?? Yii::$app->session->get('playerId');

        //$player = FindModelHelper::findPlayer(['id' => $playerId]);
        $player = Player::find()
                ->where(['id' => $playerId])
                ->with('abilities')
                ->one();

        $render = $this->renderPartial('ajax/player', ['player' => $player]);
        return ['error' => false, 'msg' => '', 'content' => $render];
    }

    /**
     * Ajax POST request to handle player's quitting the game
     *
     * @param string $reason
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxQuit(string $reason): array
    {
        // Configure response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $player = Player::findOne(Yii::$app->session->get('playerId'));
        if (!$player) {
            return ['error' => true, 'msg' => 'Player not found'];
        }

        $quest = Quest::findOne(Yii::$app->session->get('questId'));
        if (!$quest) {
            return ['error' => true, 'msg' => 'Quest not found'];
        }

        // Process player offboarding
        $tavernManager = new TavernManager(['quest' => $quest]);
        $withdraw = $tavernManager->withdrawPlayerFromQuest($player, $reason);
        if ($withdraw['error']) {
            return ['error' => true, 'msg' => $withdraw['message']];
        }

        ContextManager::updateQuestContext(null);

        return ['error' => false, 'msg' => "Player {$player->name} successfully withdrown from quest {$quest->name}"];
    }

    /**
     * Ajax GET request to get the mission description layout
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxMission(int $missionId): array
    {
        // Configure JSON response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $mission = FindModelHelper::findMission(['id' => $missionId]);
        $render = $this->renderPartial('ajax/mission', ['mission' => $mission]);
        return ['error' => false, 'msg' => '', 'content' => $render, 'title' => $mission->name];
    }

    /**
     * Ajax GET request to retreive the eligible actions for a player
     *
     * @param int $questProgressId
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxActions(int $questProgressId): array
    {
        // Configure JSON response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $questProgress = FindModelHelper::findQuestProgress(['id' => $questProgressId]);

        if ($questProgress->current_player_id !== Yii::$app->session->get('playerId')) {
            return ['error' => true, 'msg' => 'Not your turn'];
        }

        $remainingActions = $questProgress->remainingActions;

        if ($remainingActions) {
            $render = $this->renderPartial('ajax/actions', ['questActions' => $remainingActions]);
            return ['error' => false, 'msg' => '', 'content' => $render];
        }

        // There are no more actions remaining, this mission is considered complete,
        // we move on to the next default mission.
        $questManager = new QuestManager(['questProgress' => $questProgress]);
        return $questManager->moveToNextDefaultMission();
    }

    /**
     * Ajax GET request to manage the dialog between a player and a NPC
     *
     * @param int $replyId
     * @param int $playerId
     * @param int $storyId
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxDialog(int $replyId, int $playerId, int $storyId, ?string $dialogLog = null): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }
        $story = FindModelHelper::findStory(['id' => $storyId]);
        $reply = FindModelHelper::findReply(['id' => $replyId]);
        $dialog = $reply->nextDialog;
        $npc = $dialog->npc;
        $npcName = LanguageHelper::defaultName('Npc', $npc->name, $story->language);

        $player = FindModelHelper::findPlayer(['id' => $playerId]);
        $playerName = LanguageHelper::defaultName('Player', $player->name, $story->language);

        $content = $this->renderPartial('ajax/dialog', [
            'storyId' => $storyId,
            'playerName' => $playerName,
            'reply' => $reply,
            'dialog' => $dialog,
        ]);

        $updatedDialogLog = $this->updateDialogLog($playerName, $npcName, $reply->text, $dialog->text, $dialogLog);

        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
            'text' => $dialog->text,
            'audio' => $dialog->audio,
            'dialogLog' => $updatedDialogLog,
        ];
    }

    /**
     *
     * @param string $playerName
     * @param string $npcName
     * @param string|null $playerDialog
     * @param string|null $npcDialog
     * @param string|null $dialogLog
     * @return string
     */
    protected function updateDialogLog(string $playerName, string $npcName, ?string $playerDialog = null, ?string $npcDialog = null, ?string $dialogLog = null): string
    {
        $lines = [];
        $firstLine = $this->getFirstLine($playerName, $dialogLog);
        if ($firstLine !== null) {
            $lines[] = $firstLine;
        }

        $playerLog = $this->formatDialog($playerName, $playerDialog);
        if ($playerLog !== null) {
            $lines[] = $playerLog;
        }

        $npcLog = $this->formatDialog($npcName, $npcDialog);
        if ($npcLog !== null) {
            $lines[] = $npcLog;
        }
        $updatedDialogLog = implode("\n", $lines);

        return $updatedDialogLog;
    }

    /**
     *
     * @param string $name
     * @param string|null $text
     * @return string|null
     */
    protected function formatDialog(string $name, ?string $text): ?string
    {
        $trimedText = trim($text);
        if ($text === null || $trimedText === '') {
            return null;
        }
        return "- [{$name}](#) - {$trimedText}";
    }

    /**
     *
     * @param string $playerName
     * @param string|null $dialogLog
     * @return string|null
     */
    protected function getFirstLine(string $playerName, ?string $dialogLog = null): ?string
    {
        if ($dialogLog !== null && trim($dialogLog) !== '') {
            return trim($dialogLog);
        }

        $actionId = AjaxHelper::getQueryInt($this->request, 'actionId');
        if ($actionId === null) {
            return null;
        }

        $action = FindModelHelper::findAction(['id' => $actionId]);
        if ($action->description === null || trim($action->description) === '') {
            return null;
        }

        $firstLine = trim(MergeHelper::merge($action->description, ['playerName' => $playerName]));
        return $firstLine;
    }

    /**
     * Retrieves the POST parameters, evaluates the results of the completed action, and triggers a "game-action" event.
     *
     * @param Request $getRequest
     * @return array<string, mixed> An associative array that contains what should be displayed
     */
    protected function getActionResultLog(Request $getRequest): array
    {
        $questProgressId = AjaxHelper::getQueryInt($getRequest, 'questProgressId');
        $actionId = AjaxHelper::getQueryInt($getRequest, 'actionId');
        if ($questProgressId === null || $actionId === null) {
            return ['error' => true, 'msg' => 'Invalid quest progress or action ID'];
        }
        $param = [
            'quest_progress_id' => $questProgressId,
            'action_id' => $actionId,
        ];
        $dialogLog = $getRequest->get('dialogLog');
        Yii::debug("*** debug *** - getActionResultLog - param=" . print_r($param, true));
        $questAction = FindModelHelper::findQuestAction($param);
        $outcomeManager = new OutcomeManager(['questAction' => $questAction, 'dialogLog' => $dialogLog]);
        /** @var array{payload: array<string, mixed>, log: array<string, mixed>} $actionOutcome */
        $actionOutcome = $outcomeManager->evaluateActionResult();
        $outcomeManager->logQuestAction($actionOutcome['log']);

        /** @var array{
         *   action: \common\models\Action,
         *   status: AppStatus,
         *   outcomes: array<\common\models\Outcome>,
         *   diceRoll: string,
         *   hpLoss: string,
         *   isFree: bool,
         *   canReplay: bool,
         *   questProgressId: int,
         *   missionId: int,
         *   nextMissionId: int|null,
         *   storyId: int,
         *   playerName: string,
         *   language: string
         * } $payload */
        $payload = $actionOutcome['payload'];

        // Update state flow
        $actionManager = new ActionManager(['questAction' => $questAction]);
        $actionManager->endCurrentAction($payload['status'], $payload['canReplay']);
        $actionManager->unlockNextActions($payload['status']);

        try {
            $this->createGameActionEvent($questAction->action->name, $payload);
        } catch (\Exception $e) {
            // Gains are already committed: the acting player must still receive
            // the response so that it can refresh its equipment list.
            Yii::error("Failed to broadcast 'game-action' event: {$e->getMessage()}");
        }

        $log = $actionOutcome['log'];
        $log['hasItemOutcome'] = self::hasItemOutcome($payload['outcomes']);
        return $log;
    }

    /**
     *
     * @param array<Outcome> $outcomes
     * @return bool
     */
    private static function hasItemOutcome(array $outcomes): bool
    {
        foreach ($outcomes as $outcome) {
            if ($outcome->item_id !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * Ajax POST request that evaluates the action and get the outcomes of the completed action
     *
     * @return array{error: bool, msg: string, content?: string, hasItemOutcome?: bool} Json encoded associative array with error status, internal message, and content to display
     */
    public function actionAjaxGetOutcomes(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $actionLog = $this->getActionResultLog(Yii::$app->request);
        if ($actionLog['error'] ?? false) {
            return ['error' => true, 'msg' => 'Invalid quest progress or action ID'];
        }
        Yii::debug($actionLog);
        $content = $this->renderPartial('ajax/outcomes', $actionLog);
        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
            'questProgressId' => $actionLog['questProgressId'],
            'hasItemOutcome' => $actionLog['hasItemOutcome'] ?? false,
        ];
    }

    /**
     * Ajax POST request to handle moving to the next turn
     *
     * @return array{error: bool, msg: string, content?: string} Json encoded associative array with error status, internal message, and content to display
     */
    public function actionAjaxNextTurn(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $questProgressId = AjaxHelper::getPostedInt($request, 'questProgressId', null, 0);
        if ($questProgressId === null) {
            return ['error' => true, 'msg' => 'Invalid quest progress ID'];
        }
        $questProgress = FindModelHelper::findQuestProgress(['id' => $questProgressId]);

        // Set the context of the QuestManager to the current QuestProgress
        $questManager = new QuestManager(['questProgress' => $questProgress]);
        $missionIds = self::validateMissionIds($request);
        if ($missionIds['error']) {
            return ['error' => true, 'msg' => $missionIds['msg']];
        }
        $nextMissionId = $missionIds['nextMissionId'];
        $currentMissionId = $missionIds['currentMissionId'];

        $remainingActions = $questProgress->remainingActions;
        if ($remainingActions) {
            if ($nextMissionId && $nextMissionId !== $currentMissionId) {
                // One of the results of the previous action indicates
                // that you should move on to another mission.
                // This takes over the processing of the remaining actions.
                return $questManager->moveToNextMission($nextMissionId);
            }
            return $questManager->nextPlayer();
        }
        // Move to the next mission
        return $questManager->moveToNextMission($nextMissionId);
    }

    /**
     * Validates the optional mission ID parameters of the next-turn request:
     * a supplied but malformed ID is rejected, while an omitted or empty ID
     * keeps its previous behavior (null next mission, 0 current mission).
     *
     * @return array{error: bool, msg: string, nextMissionId: int|null, currentMissionId: int}
     */
    private static function validateMissionIds(Request $request): array
    {
        $nextMissionId = AjaxHelper::getPostedInt($request, 'nextMissionId');
        if ($nextMissionId === null && self::isSuppliedNonEmpty($request, 'nextMissionId')) {
            return ['error' => true, 'msg' => 'Invalid next mission ID', 'nextMissionId' => null, 'currentMissionId' => 0];
        }
        $currentMissionId = AjaxHelper::getPostedInt($request, 'missionId', 0);
        if ($currentMissionId === null && self::isSuppliedNonEmpty($request, 'missionId')) {
            return ['error' => true, 'msg' => 'Invalid mission ID', 'nextMissionId' => $nextMissionId, 'currentMissionId' => 0];
        }
        return ['error' => false, 'msg' => '', 'nextMissionId' => $nextMissionId, 'currentMissionId' => $currentMissionId ?? 0];
    }

    /**
     * Checks whether a POST parameter was supplied with a non-empty value:
     * jQuery serializes null form values as empty strings, which optional
     * parameters must keep treating as omitted.
     */
    private static function isSuppliedNonEmpty(Request $request, string $key): bool
    {
        $value = $request->post($key);
        return $value !== null && $value !== '';
    }

    /**
     *
     * @param string $actionName
     * @param array<string, mixed> $actionResult
     * @return bool
     * @throws \Exception
     */
    protected function createGameActionEvent(string $actionName, array $actionResult = []): bool
    {
        $player = Player::findOne(Yii::$app->session->get('playerId'));
        $quest = Quest::findOne(Yii::$app->session->get('questId'));
        $data = [];
        try {
            $data['action'] = $actionName;
            $data['detail'] = [
                'diceRoll' => $actionResult['diceRoll'],
                'status' => $actionResult['status'],
                'outcomes' => $actionResult['outcomes'],
                'hpLoss' => $actionResult['hpLoss'],
            ];
            $event = EventFactory::createEvent('game-action', $player, $quest, $data);
            $event->process();
            return true;
        } catch (\Exception $e) {
            Yii::error("Failed to broadcast 'game-action' event: {$e->getMessage()}");
            $errorMessage = 'Error: ' . $e->getMessage() . '<br />Stack Trace:<br />' . nl2br($e->getTraceAsString());
            throw new \Exception($errorMessage);
        }
    }
}
