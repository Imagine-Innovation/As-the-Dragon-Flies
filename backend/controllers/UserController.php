<?php

namespace backend\controllers;

use common\components\AppStatus;
use common\components\AccessRightsManager;
use common\helpers\AjaxHelper;
use common\helpers\SaveHelper;
use common\helpers\Status;
use common\models\User;
use common\components\AjaxRequest;
use Yii;
use yii\behaviors\AttributeBehavior;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * UserController implements the CRUD actions for User model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class UserController extends Controller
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
                            'index',
                            'view',
                            'update',
                            'delete',
                            'validate',
                            'restore',
                            'ajax',
                            'ajax-set-role',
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
                    'ajax' => ['POST'],
                ],
            ],
            [
                'class' => AttributeBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => 'created_at',
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'updated_at',
                ],
                'value' => function ($event) {
                    return time();
                },
            ],
        ]);
    }

    /**
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find(),
            'sort' => [
                'defaultOrder' => [
                    'username' => SORT_DESC,
                ],
            ],
        ]);

        return $this->render('index', [
                    'dataProvider' => $dataProvider,
        ]);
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
                AppStatus::getValuesForUser(),
        );

        $param = [
            'modelName' => 'User',
            'sortOrder' => ['created_at' => SORT_DESC],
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
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSetRole(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $id = AjaxHelper::getPostedInt($request, 'id');
        if ($id === null) {
            return ['error' => true, 'msg' => 'Invalid user ID'];
        }
        $model = User::findOne(['id' => $id]);
        if (!$model) {
            return ['error' => true, 'msg' => "User id $id not found!"];
        }

        $role = $request->post('role');
        $status = AjaxHelper::getPostedBool($request, 'status');
        if ($status === null) {
            return ['error' => true, 'msg' => 'Invalid status value'];
        }
        $property = "is_{$role}";
        $model->$property = $status ? 1 : 0;

        $successfullySaved = SaveHelper::save($model, false);
        if ($successfullySaved) {
            return [
                'error' => false,
                'msg' => "Role $role has been " . ($status ? 'granted' : 'revoked') . " to user $model->username",
            ];
        }
        return [
            'error' => true,
            'msg' => 'Unable to ' . ($status ? 'grant' : 'revoke') . " role $role to user $model->username",
        ];
    }

    /**
     * Displays a single User model.
     *
     * @param string $uuid UUID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView(string $uuid): string
    {
        return $this->render('view', [
                    'model' => $this->findModel($uuid),
        ]);
    }

    /**
     *
     * @param string $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionDelete(string $uuid): Response
    {
        $model = $this->findModel($uuid);
        if (Status::changeStatus($model, AppStatus::DELETED->value)) {
            return $this->redirect(['index']);
        }
        throw new NotFoundHttpException('Could not delete this user');
    }

    /**
     *
     * @param string $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionValidate(string $uuid): Response
    {
        $model = $this->findModel($uuid);
        if (Status::changeStatus($model, AppStatus::ACTIVE->value)) {
            return $this->redirect(['index']);
        }
        throw new NotFoundHttpException('Could not validate this user');
    }

    /**
     *
     * @param string $uuid UUID
     * @return Response
     * @throws NotFoundHttpException
     */
    public function actionRestore(string $uuid): Response
    {
        $model = $this->findModel($uuid);
        if (Status::changeStatus($model, AppStatus::INACTIVE->value)) {
            return $this->redirect(['index']);
        }
        throw new NotFoundHttpException('Could not restore this user');
    }

    /**
     * Finds the User model based on its UUID.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param string $uuid UUID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(string $uuid): User
    {
        if (($model = User::findOne(['uuid' => $uuid])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The user your are looking for does not exist.');
    }
}
