<?php

namespace frontend\controllers;

use common\components\AppStatus;
use common\components\ContextManager;
use common\components\AccessRightsManager;
use common\helpers\SaveHelper;
use common\helpers\Status;
use common\models\Player;
use common\models\User;
use common\components\AjaxRequest;
use Yii;
use yii\filters\AccessControl;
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
                            'ajax',
                            'index',
                            'set-current',
                            'update',
                            'validate',
                            'view',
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
     * Lists all Player models.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $user = Yii::$app->user->identity;
        $players = Player::find()
                ->where(['user_id' => $user->id])
                ->andWhere(['status' => [AppStatus::ACTIVE->value, AppStatus::INACTIVE->value]])
                ->all();

        return $this->render('index', ['players' => $players]);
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

        $param = [
            'modelName' => 'Player',
            'filter' => ['user_id' => Yii::$app->user->identity->id],
        ];
        $ajaxRequest = new AjaxRequest($param);

        if ($ajaxRequest->makeResponse(Yii::$app->request)) {
            return $ajaxRequest->response;
        }
        return ['error' => true, 'msg' => 'Error encountered'];
    }

    /**
     *
     * @param string|null $uuid UUID
     * @return Response
     */
    public function actionSetCurrent(?string $uuid = null): Response
    {
        $player = $this->findModel($this->resolveIdentifier($uuid)); // findModel already checks for ownership
        $user = Yii::$app->user->identity;
        $user->current_player_id = $player->id;
        SaveHelper::save($user);
        ContextManager::updatePlayerContext($player->id);
        return $this->redirect(['site/index']);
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
     *
     * @param string|null $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionValidate(?string $uuid = null): Response
    {
        $model = $this->findModel($this->resolveIdentifier($uuid));
        if (Status::changeStatus($model, AppStatus::ACTIVE->value)) {
            $viewName = $this->request->isPost ? ['admin'] : ['index'];
            return $this->redirect($viewName);
        }
        throw new NotFoundHttpException('Could not validate this player');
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
            $user = Yii::$app->user->identity;
            $player = Player::findOne(['id' => (int) $id, 'user_id' => $user->id]);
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
        $user = Yii::$app->user->identity;

        $query = Player::find()
                ->where(['uuid' => $uuid, 'user_id' => $user->id])
                ->with(['race', 'class', 'background', 'playerAbilities', 'playerSkills', 'playerTraits']);

        if (($model = $query->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The player you are looking for does not exist.');
    }
}
