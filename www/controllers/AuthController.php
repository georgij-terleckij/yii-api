<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\User;
use app\components\JwtHelper;

class AuthController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionLogin()
    {
        $request = Yii::$app->request->post();

        if (!isset($request['username']) || !isset($request['password'])) {
            Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'message' => 'Username and password are required'
            ];
        }

        $user = User::findOne(['username' => $request['username']]);

        if ($user && $user->validatePassword($request['password'])) {
            $token = JwtHelper::generateToken($user->id, $user->username);

            // Сохраняем токен в БД (опционально)
            $user->access_token = $token;
            $user->save(false);

            return [
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                ]
            ];
        }

        Yii::$app->response->statusCode = 401;
        return [
            'success' => false,
            'message' => 'Invalid username or password'
        ];
    }

    public function actionRegister()
    {
        $user = new User(['scenario' => 'register']);
        $user->load(Yii::$app->request->post(), '');

        if ($user->save()) {
            $token = JwtHelper::generateToken($user->id, $user->username);
            $user->access_token = $token;
            $user->save(false);

            Yii::$app->response->statusCode = 201;
            return [
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                ]
            ];
        }

        Yii::$app->response->statusCode = 422;
        return [
            'success' => false,
            'errors' => $user->errors
        ];
    }
}