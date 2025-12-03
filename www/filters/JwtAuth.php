<?php

namespace app\filters;

use Yii;
use yii\filters\auth\AuthMethod;
use app\components\JwtHelper;
use app\models\User;

class JwtAuth extends AuthMethod
{
    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');

        if ($authHeader !== null && preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
            $token = $matches[1];
            $decoded = JwtHelper::validateToken($token);

            if ($decoded) {
                $identity = User::findIdentity($decoded['userId']);
                if ($identity) {
                    return $identity;
                }
            }
        }

        return null;
    }
}