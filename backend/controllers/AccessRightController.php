<?php

namespace backend\controllers;

use common\components\AccessRightsManager;
use common\helpers\AjaxHelper;
use common\helpers\SaveHelper;
use common\models\AccessRight;
use common\components\AjaxRequest;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * AccessRightController implements the CRUD actions for AccessRight model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class AccessRightController extends Controller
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
                        'actions' => ['index', 'create', 'view', 'update',
                            'ajax', 'ajax-set-access-right',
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
                ],
            ],
        ]);
    }

    /**
     * Lists all AccessRight models.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AccessRight::find(),
                /*
                 * 'pagination' => [
                 * 'pageSize' => 50
                 * ],
                 * 'sort' => [
                 * 'defaultOrder' => [
                 * 'id' => SORT_DESC,
                 * ]
                 * ],
                 */
        ]);

        return $this->render('index', [
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all AccessRight models via Ajax.
     * Supports an optional application filter (values restricted to the
     * APP_BACKEND and APP_FRONTEND constants) and an optional route search text.
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjax(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $applications = array_values(array_intersect(
                array_map('strval', (array) $request->post('applications', [])),
                [AccessRightsManager::APP_BACKEND, AccessRightsManager::APP_FRONTEND],
        ));
        $search = trim((string) $request->post('search', ''));

        $filter = ['and'];
        if ($applications !== []) {
            $filter[] = ['application' => $applications];
        }
        if ($search !== '') {
            $filter[] = ['or', ['like', 'route', $search], ['like', 'action', $search]];
        }

        $param = [
            'modelName' => 'AccessRight',
        ];
        if (count($filter) > 1) {
            $param['filter'] = $filter;
        }

        $ajaxRequest = new AjaxRequest($param);

        if ($ajaxRequest->makeResponse($request)) {
            return $ajaxRequest->response;
        }
        return ['error' => true, 'msg' => 'Error encountered'];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSetAccessRight(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $id = AjaxHelper::getPostedInt($request, 'id');
        if ($id === null) {
            return ['error' => true, 'msg' => 'Invalid access right ID'];
        }
        $model = AccessRight::findOne(['id' => $id]);
        if (!$model) {
            return ['error' => true, 'msg' => "Access right id {$id} not found!"];
        }

        $access = $request->post('access');
        $status = AjaxHelper::getPostedBool($request, 'status');
        if ($status === null) {
            return ['error' => true, 'msg' => 'Invalid status value'];
        }
        $status = $status ? 1 : 0;

        if (AccessRightsManager::isValidAttribute($access ?? 'null') === false) {
            return ['error' => true, 'msg' => "Invalid access attribute {$access} specified."];
        }
        $model->$access = $status;

        $successfullySaved = SaveHelper::save($model, false);
        if ($successfullySaved) {
            return [
                'error' => false,
                'msg' =>
                "Access right {$access} has been "
                . ($status === 1 ? 'granted' : 'revoked')
                . " to route {$model->route}",
            ];
        }
        return [
            'error' => true,
            'msg' =>
            'Unable to '
            . ($status === 1 ? 'grant' : 'revoke')
            . " Access right {$access} to route {$model->route}",
        ];
    }

    /**
     * Displays a single AccessRight model.
     * @param int $id Primary key
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new AccessRight model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate(): string|Response
    {
        $model = new AccessRight();

        if ($this->request->isPost) {
            $post = (array) $this->request->post();
            if ($model->load($post) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing AccessRight model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id Primary key
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        $post = (array) $this->request->post();
        if ($this->request->isPost && $model->load($post) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing AccessRight model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id Primary key
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AccessRight model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id Primary key
     * @return AccessRight the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): AccessRight
    {
        if (($model = AccessRight::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The access right you are looking for does not exist.');
    }
}
