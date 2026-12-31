<?php

namespace frontend\controllers;

/**
 * Quest Management Controller
 *
 * Handles all quest-related operations including CRUD operations, tavern management,
 * and real-time chat functionality through AJAX endpoints.
 *
 * Key features:
 * - Quest listing and management
 * - Tavern system for quest joining
 * - Real-time chat system
 * - Access control for authenticated users
 *
 * @package frontend\controllers
 * @author François Gros
 * @version 1.0
 */
use common\components\AppStatus;
use common\components\ContextManager;
use common\components\gameplay\ChatManager;
use common\components\gameplay\EventWaiter;
use common\components\gameplay\QuestManager;
use common\components\gameplay\TavernManager;
use common\components\AccessRightsManager;
use common\helpers\AjaxHelper;
use common\helpers\FindModelHelper;
use common\helpers\SaveHelper;
use common\helpers\UserErrorMessage;
use common\models\events\EventFactory;
use common\models\Player;
use common\models\Quest;
use common\models\QuestLog;
use common\models\Story;
use common\components\AjaxRequest;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * QuestController implements the CRUD actions for Quest model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class QuestController extends Controller
{

    const DEFAULT_REDIRECT = 'story/index';

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        /** @phpstan-ignore-next-line */
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['*'],
                        'allow' => false,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => [
                            'index', 'join', 'quit', 'resume', 'start', 'summarize', 'tavern',
                            'ajax-can-start', 'ajax-get-messages', 'ajax-quest-members', 'ajax-send-message', 'ajax-welcome-messages',
                            'ajax-end-quest', 'ajax-wait-events',
                        ],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return AccessRightsManager::isRouteAllowed($action->controller);
                        },
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                    'start' => ['POST'],
                    'quit' => ['POST'],
                    'join' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     * Lists all Quest models with access control
     *
     * Administrators see all quests while regular users only see
     * quests they are participating in. Uses ActiveDataProvider for pagination.
     *
     * @return string Rendered index view with quest listing
     */
    public function actionIndex(): string
    {
        $user = Yii::$app->user->identity;

        $playerId = $user->current_player_id ?? 0;

        $query = Quest::find()
                ->alias('q')
                ->innerJoin(
                        'quest_player qp',
                        'qp.quest_id = q.id AND qp.player_id = :playerId',
                        [':playerId' => $playerId]
                );

        $dataProvider = new ActiveDataProvider(['query' => $query]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    /**     * ***************************************** */
    /**     *            Basic POST requests            */
    /**     * ***************************************** */

    /**
     * Handles tavern entry and player onboarding for a specific story
     *
     * Validates story access, creates or joins quest, and manages player onboarding flow.
     * Core entry point for quest participation.
     *
     * @param int $storyId
     * @param int|null $playerId
     * @return Response|null
     */
    public function actionJoin(int $storyId, ?int $playerId = null): ?Response
    {
        $story = $this->findValidStory($storyId);

        $tavernManager = new TavernManager(['story' => $story]);
        $tavern = $tavernManager->findTavern();
        $player = FindModelHelper::findPlayer(['id' => $playerId]);

        // Validate player eligibility
        $canJoin = $tavernManager->canPlayerJoinQuest($player);
        if ($canJoin['denied']) {
            UserErrorMessage::throw($this, 'error', $canJoin['reason'], self::DEFAULT_REDIRECT);
            return null;
        }

        // Process player onboarding
        $onboarded = $tavernManager->addPlayerToQuest($player);
        if ($onboarded['error']) {
            UserErrorMessage::throw($this, 'error', $onboarded['message'], self::DEFAULT_REDIRECT);
            return null;
        }

        /** @phpstan-ignore-next-line */
        $success = $this->createEvent('player-joining', $player, $tavern);
        if ($success) {
            return $this->redirect(['tavern', 'uuid' => $tavern->uuid]);
        }
        UserErrorMessage::throw($this, 'error', 'Could not trigger event', self::DEFAULT_REDIRECT);
        return null;
    }

    /**
     * Handles AJAX request for tavern updates
     *
     * Retrieves and returns the current tavern state for real-time updates.
     * Used for periodic polling from the frontend.
     *
     * @return array{error: bool, msg: string, content?: string} JSON response containing tavern state
     *   - error: boolean indicating request status
     *   - msg: string message for client
     *   - content: HTML content for tavern update
     */
    public function actionAjaxQuestMembers(?int $questId, ?string $render): array
    {
        // Configure JSON response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        if (!$questId) {
            return ['error' => true, 'msg' => 'Missing Quest ID'];
        }

        // Prepare Ajax request parameters
        $param = [
            'modelName' => 'Player',
            'render' => $render ?? 'tavern-members',
            'filter' => ['quest_id' => $questId],
            'with' => ['questPlayers', 'class', 'race', 'image', 'alignment'],
            'param' => ['questId' => $questId],
        ];

        // Process request and return response
        $ajaxRequest = new AjaxRequest($param);
        if ($ajaxRequest->makeResponse(Yii::$app->request)) {
            return $ajaxRequest->response;
        }

        return ['error' => true, 'msg' => 'Error encountered'];
    }

    /**
     * Handles AJAX counter updates for tavern welcome messages
     *
     * Provides real-time welcome message updates for the tavern interface.
     * Used for dynamic content refresh and player engagement tracking.
     *
     * @return array{error: bool, msg: string, content?: string} JSON response containing:
     *   - error: boolean indicating operation status
     *   - msg: status message (empty on success)
     *   - content: HTML content with welcome message
     */
    public function actionAjaxWelcomeMessages(?int $questId): array
    {
        // Configure response as JSON format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type and method
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $quest = $this->findModel($questId);

        /**
         * The (int) cast is on purpose.
         * In the Yii2 framework, the count() method of an ActiveQuery doesn't
         * strictly return an int. Under the hood, it queries the database and can return:
         * 1. A numeric string (because many database drivers return counts as
         *    strings to avoid integer overflow on 32-bit systems).
         * 2. null (in some rare edge cases or failed executions).
         * 3. An integer.
         *
         */
        $playerCount = (int) Player::find()->where(['quest_id' => $quest->id])->count();

        $tavernManager = new TavernManager(['quest' => $quest]);
        $welcomeMessage = $tavernManager->welcomeMessage($playerCount);
        $missingPlayers = $tavernManager->missingPlayers($playerCount);
        $missingClasses = $tavernManager->missingClasses();

        // Return success response with welcome message
        return [
            'error' => false,
            'msg' => '',
            'welcomeMessage' => $welcomeMessage,
            'missingPlayers' => $missingPlayers,
            'missingClasses' => $missingClasses,
        ];
    }

    /**
     * Clears the current session ID.
     *
     * @return array{error: bool, msg: string}
     */
    public function actionAjaxEndQuest(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost || !Yii::$app->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        // Clear the event store, keeping the latest game-over notification:
        // the other players are still long-polling for it when the first
        // client clears the quest data.
        EventWaiter::purgeQuestNotifications((int) Yii::$app->session->get('questId'));
        ContextManager::updateQuestContext(null);

        return ['error' => false, 'msg' => 'Session ID cleared'];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSendMessage(): array
    {
        Yii::debug('*** Debug *** actionAjaxSendMessage');
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request method and type
        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $questId = AjaxHelper::getPostedInt(Yii::$app->request, 'questId', null, 0);
        if ($questId === null && Yii::$app->request->post('questId') !== null) {
            return ['error' => true, 'msg' => 'Invalid quest ID'];
        }
        $quest = $this->findModel($questId);
        $playerId = AjaxHelper::getPostedInt(Yii::$app->request, 'playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = FindModelHelper::findPlayer(['id' => $playerId]);

        $message = Yii::$app->request->post('message');
        Yii::debug(
                "*** Debug *** actionAjaxSendMessage - Player: {$player->name}, Quest: {$quest->name}, Message: " . ($message ?? 'empty'),
        );
        if (empty($message)) {
            return ['error' => true, 'msg' => 'Message cannot be empty'];
        }

        $success = $this->createEvent('sending-message', $player, $quest, ['message' => $message]);
        return ['error' => !$success, 'msg' => "Create 'sending-message' event " . ($success ? 'succeded' : 'failed')];
    }

    /**
     *
     * @param string|null $uuid
     * @return Response|null
     */
    public function actionStart(?string $uuid = null): ?Response
    {
        $quest = $this->findModel($uuid);

        $player = $quest->initiator;

        $quest->status = AppStatus::PLAYING->value;
        $quest->current_chapter_id = (int) $quest->story->firstChapter?->id;
        $quest->started_at = time();
        SaveHelper::save($quest);

        $questManager = new QuestManager(['quest' => $quest]);
        $questManager->addFirstQuestProgress();

        $eventCreated = $this->createEvent('quest-starting', $player, $quest);
        if ($eventCreated) {
            return $this->redirect(['game/view', 'uuid' => $quest->uuid]);
        }
        UserErrorMessage::throw($this, 'error', 'Could not trigger event', self::DEFAULT_REDIRECT);
        return null;
    }

    /**
     * Retrieves latest messages for real-time chat updates
     *
     * Handles periodic polling for new messages in the tavern chat.
     * Supports message grouping by timestamp.
     *
     * @return array{error: bool, msg: string, content?: string} JSON response with latest messages
     */
    public function actionAjaxGetMessages(): array
    {
        // Configure response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        // Extract request parameters
        $request = Yii::$app->request;
        $playerId = AjaxHelper::getQueryInt($request, 'playerId', null, 0);
        $questId = AjaxHelper::getQueryInt($request, 'questId', null, 0);
        $roundedTime = AjaxHelper::getQueryInt($request, 'roundedTime');
        if ($roundedTime === null && $request->get('roundedTime') !== null) {
            return ['error' => true, 'msg' => 'Invalid rounded time'];
        }
        if ($playerId === null || $questId === null) {
            return ['error' => true, 'msg' => 'Invalid player or quest ID'];
        }

        // Fetch and render messages
        $chatManager = new ChatManager(['questId' => $questId, 'playerId' => $playerId]);
        $messages = $chatManager->getLastMessages($roundedTime);

        $content = $this->renderPartial('ajax/messages', ['messages' => $messages]);

        return ['error' => false, 'msg' => '', 'content' => $content];
    }

    /**
     * Long polling endpoint for real-time quest events.
     *
     * Replaces the external WebSocket (Ratchet) event daemon: the waiting
     * loop lives here, server-side. The request blocks until a new event
     * is persisted for the quest, or until the timeout expires. The client
     * immediately issues a new request after each response, so there is no
     * JavaScript polling timer.
     *
     * The PHP session lock is released first so that parallel requests
     * from the same player are not serialized.
     *
     * @return array{error: bool, msg: string, events?: array<int, array<string, mixed>>, after?: int}
     */
    public function actionAjaxWaitEvents(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        // Bind the polling to the player's current quest: the POSTed quest
        // id is not honored, otherwise any authenticated user could read
        // another quest's event stream by posting its id (unlisted Ajax
        // routes are allowed by default). The session quest id is set when
        // the player joins the quest, and they cannot switch it silently.
        $questId = (int) Yii::$app->session->get('questId');
        $after = AjaxHelper::getPostedInt($this->request, 'after');
        if ($after === null && $this->request->post('after') !== null) {
            return ['error' => true, 'msg' => 'Invalid event cursor'];
        }

        if ($questId <= 0) {
            return ['error' => true, 'msg' => 'Missing quest ID'];
        }

        try {
            $eventWaiter = new \common\components\gameplay\EventWaiter(['questId' => $questId]);

            return $eventWaiter->poll($after);
        } catch (\Exception $e) {
            Yii::error("Failed to wait for quest events: {$e->getMessage()}");
            return ['error' => true, 'msg' => 'Failed to wait for quest events'];
        }
    }

    /**
     * Check if the quest can start or not
     *
     * @return array{canStart: bool, msg: string}
     */
    public function actionAjaxCanStart(): array
    {
        // Configure response format
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Validate request type
        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['canStart' => false, 'msg' => 'Not an Ajax POST request'];
        }

        $quest = Quest::findOne(Yii::$app->session->get('questId'));
        $playerId = Yii::$app->session->get('playerId');

        $tavernManager = new TavernManager(['quest' => $quest]);
        return $tavernManager->questCanStart($playerId);
    }

    /**
     *
     * @param string|null $uuid
     * @return string
     */
    public function actionTavern(?string $uuid = null): string
    {
        $tavern = $this->findModel($uuid);

        ContextManager::updateQuestContext($tavern->id);

        $this->layout = 'game';
        return $this->render('tavern', [
                    'model' => $tavern,
        ]);
    }

    /**
     *
     * @param int|null $playerId
     * @param string|null $uuid
     * @return Response|null
     */
    public function actionQuit(?int $playerId, ?string $uuid = null): ?Response
    {
        $player = FindModelHelper::findPlayer(['id' => $playerId]);
        $quest = $this->findModel($uuid);
        $reason = 'Player decided to quit the quest';
        // Process player offboarding
        $tavernManager = new TavernManager(['quest' => $quest]);
        $withdraw = $tavernManager->withdrawPlayerFromQuest($player, $reason);
        if ($withdraw['error']) {
            Yii::$app->session->setFlash('error', $withdraw['message']);
            return $this->redirect(['story/index', 'id' => $quest->id]);
        }

        $success = $this->createEvent('player-quitting', $player, $quest, ['reason' => $reason]);
        if ($success) {
            return $this->redirect(['story/index']);
        }
        UserErrorMessage::throw($this, 'error', 'Could not trigger event', self::DEFAULT_REDIRECT);
        return null;
    }

    /**
     * Resumes an existing quest session
     *
     * Validates current player and quest state before allowing
     * player to rejoin their active quest.
     *
     * @param string|null $uuid
     * @return Response Redirect to tavern view or game view
     */
    public function actionResume(?string $uuid = null): Response
    {
        $quest = $this->findModel($uuid);

        if ($quest->status === AppStatus::PLAYING->value) {
            return $this->redirect(['game/view', 'uuid' => $quest->uuid]);
        }

        return $this->redirect(['tavern', 'uuid' => $quest->uuid]);
    }

    /**
     * Displays quest summary after game over
     *
     * @param string|null $uuid Quest UUID
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionSummarize(?string $uuid = null): string
    {
        $quest = $this->findModel($uuid);
        $questLogs = QuestLog::find()
                ->where(['quest_id' => $quest->id])
                ->with(['missionLog', 'chapterLog'])
                ->orderBy('round ASC, id ASC')
                ->all();

        return $this->render('summary', [
                    'quest' => $quest,
                    'logs' => $questLogs,
        ]);
    }

    /**
     * Utility method to find Quest model
     *
     * Central method for quest lookup to maintain consistency
     * and proper error handling.
     *
     * @param int|string|null $uuid Quest UUID or legacy/internal numeric ID; null uses the session quest.
     * @return Quest Found quest model
     * @throws NotFoundHttpException if quest not found
     */
    protected function findModel(int|string|null $uuid = null): Quest
    {
        $user = Yii::$app->user->identity;
        $playerId = $user->current_player_id ?? 0;

        $query = Quest::find()
                ->alias('q')
                ->innerJoin(
                        'quest_player qp',
                        'qp.quest_id = q.id AND qp.player_id = :playerId',
                        [':playerId' => $playerId]
                );

        $isUuid = is_string($uuid) && !is_numeric($uuid);
        $condition = $isUuid
            ? ['q.uuid' => $uuid]
            : ['q.id' => (int) ($uuid ?? Yii::$app->session->get('questId'))];
        $query->where($condition);

        $model = $query->one();

        if ($model !== null) {
            return $model;
        }

        $identifier = $uuid ?? Yii::$app->session->get('questId');
        throw new NotFoundHttpException("The quest ({$identifier}) you are looking for does not exist.");
    }

    /**
     *
     * @param int $storyId
     * @return Story|null
     * @throws NotFoundHttpException
     */
    protected function findValidStory(int $storyId): ?Story
    {
        if ($storyId) {
            $story = Story::findOne(['id' => $storyId, 'status' => AppStatus::PUBLISHED->value]);
            if (!$story) {
                throw new NotFoundHttpException("The story #{$storyId} you are looking for does not exist.");
            }
            return $story;
        }
        throw new NotFoundHttpException('Missing story ID');
    }

    /**
     *
     * @param string $eventType
     * @param Player $player
     * @param Quest $quest
     * @param array<string, mixed> $data
     * @return bool
     * @throws \Exception
     */
    protected function createEvent(string $eventType, Player &$player, Quest &$quest, array $data = []): bool
    {
        try {
            $event = EventFactory::createEvent($eventType, $player, $quest, $data);
            $event->process();
            return true;
        } catch (\Exception $e) {
            Yii::error("Failed to broadcast '{$eventType}' event: " . $e->getMessage());
            $errorMessage = 'Error: ' . $e->getMessage() . '<br />Stack Trace:<br />' . nl2br($e->getTraceAsString());
            throw new \Exception($errorMessage);
        }
    }
}
