<?php

namespace backend\controllers;

use common\components\AppStatus;
use common\components\AccessRightsManager;
use common\helpers\Status;
use common\models\Player;
use common\models\QuestPlayer;
use common\components\AjaxRequest;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * PlayerController implements the CRUD actions for Player model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class PlayerController extends Controller
{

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
                            'delete',
                            'index',
                            'restore',
                            'update',
                            'validate',
                            'view',
                            'ajax',
                            'ajax-top10',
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
                    'restore' => ['POST'],
                    'validate' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjax(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $statuses = AjaxRequest::postedStatuses(
                $this->request->post('applications'),
                AppStatus::getValuesForPlayer(),
        );

        $param = [
            'modelName' => 'Player',
        ];
        if ($statuses !== null) {
            $param['filter'] = ['status' => $statuses];
        }
        $ajaxRequest = new AjaxRequest($param);

        if ($ajaxRequest->makeResponse(Yii::$app->request)) {
            return $ajaxRequest->response;
        }
        return ['error' => true, 'msg' => 'Error encountered'];
    }

    /**
     * Displays a single Player model.
     *
     * @param string|null $uuid UUID
     * @return string
     */
    public function actionView(?string $uuid = null): string
    {
        return $this->render('view', [
                    'model' => $this->findModel($this->resolveIdentifier($uuid)),
        ]);
    }

    /**
     * Updates an existing Player model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param string|null $uuid UUID
     * @return string|\yii\web\Response
     */
    public function actionUpdate(?string $uuid = null): string|Response
    {
        $model = $this->findModel($this->resolveIdentifier($uuid));
        $modelUuid = (string) $model->uuid;
        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $modelUuid) !== 1) {
            throw new NotFoundHttpException('Invalid player identifier.');
        }
        return $this->redirect(['player-builder/update', 'uuid' => $modelUuid]);
    }

    /**
     * Deletes an existing Player model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string|null $uuid UUID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete(?string $uuid = null): Response
    {
        $model = $this->findModel($this->resolveIdentifier($uuid));
        if (Status::changeStatus($model, AppStatus::DELETED->value)) {
            return $this->redirect(['index']);
        }
        throw new NotFoundHttpException('Could not delete this player');
    }

    /**
     *
     * @param string|null $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionValidate(?string $uuid = null): Response
    {
        $model = $this->findModel($this->resolveIdentifier($uuid));
        if (Status::changeStatus($model, AppStatus::ACTIVE->value)) {
            return $this->redirect('index');
        }
        throw new NotFoundHttpException('Could not validate this player');
    }

    /**
     *
     * @param string|null $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionRestore(?string $uuid = null): Response
    {
        $model = $this->findModel($this->resolveIdentifier($uuid));
        if (Status::changeStatus($model, AppStatus::INACTIVE->value)) {
            return $this->redirect(['index']);
        }
        throw new NotFoundHttpException('Could not restore this player');
    }

    /**
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxTop10(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax request'];
        }

        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('/site/ajax/top10-players', [
                'topPlayers' => self::getTop10Players(),
            ]),
        ];
    }

    /**
     * @return Player[]
     */
    public static function getTop10Players(): array
    {
        $subQuery = QuestPlayer::find()
                ->select(['player_id', 'COUNT(quest_id) AS quest_count'])
                ->where(['<>', 'status', AppStatus::LEFT->value])
                ->groupBy('player_id');

        return Player::find()
                        ->select(['player.*', 'IFNULL(stats.quest_count, 0) AS quest_count'])
                        ->leftJoin(['stats' => $subQuery], 'stats.player_id = player.id')
                        ->with(['class', 'race'])
                        ->orderBy([
                            'quest_count' => SORT_DESC,
                            'experience_points' => SORT_DESC,
                            'name' => SORT_ASC,
                        ])
                        ->limit(10)
                        ->all();
    }

    /**
     * Resolves the player identifier from the UUID route param or legacy id query param.
     *
     * @param string|null $uuid UUID route parameter
     * @return string The UUID to look up
     * @throws NotFoundHttpException if no identifier is provided or the player is not found
     */
    private function resolveIdentifier(?string $uuid): string
    {
        if ($uuid !== null) {
            return $uuid;
        }
        $id = $this->request->get('id');
        if ($id !== null && is_numeric($id)) {
            $player = Player::findOne(['id' => (int) $id]);
            if ($player !== null && $player->uuid !== null) {
                return $player->uuid;
            }
        }
        throw new NotFoundHttpException('No player identifier provided.');
    }

    /**
     * Finds the Player model based on its UUID.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $uuid UUID
     * @return Player the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(string $uuid): Player
    {
        $query = Player::find()
                ->with(['race', 'class', 'background', 'playerAbilities', 'playerSkills', 'playerTraits'])
                ->where(['uuid' => $uuid]);

        $user = Yii::$app->user->identity;
        if (!$user->is_admin) {
            $query->andWhere(['user_id' => $user->id]);
        }

        if (($model = $query->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The player you are looking for does not exist.');
    }
}
