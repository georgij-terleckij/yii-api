<?php

namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\CompositeAuth;
use app\filters\JwtAuth;
use app\models\User;

class UserController extends ActiveController
{
    public $modelClass = 'app\models\User';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'only' => ['view', 'update', 'delete'],
            'authMethods' => [
                JwtAuth::class,
            ],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        unset($actions['index'], $actions['create']);

        return $actions;
    }

    public function actionView($id)
    {
        $currentUser = Yii::$app->user->identity;

        if ($currentUser->id != $id) {
            Yii::$app->response->statusCode = 403;
            return [
                'success' => false,
                'message' => 'You can only view your own profile'
            ];
        }

        $user = User::findOne($id);
        if (!$user) {
            Yii::$app->response->statusCode = 404;
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        return [
            'success' => true,
            'user' => $user
        ];
    }
}