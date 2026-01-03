<?php
namespace api\controllers;

use Yii;
use yii\rest\Controller;
use common\models\User;
use Firebase\JWT\JWT;
use yii\web\BadRequestHttpException;

class AuthController extends Controller
{
    public function verbs() { return ['login' => ['POST']]; }

    public function actionLogin()
    {
        $body = Yii::$app->request->bodyParams;
        $email = $body['email'] ?? null;
        $password = $body['password'] ?? null;
        if (!$email || !$password) {
            throw new BadRequestHttpException('Email and password required.');
        }
        $user = User::findByEmail($email);
        if (!$user || !$user->validatePassword($password)) {
            return $this->asJson(['error' => 'Invalid credentials']);
        }
        $now = time();
        $payload = [
            'iss' => Yii::$app->request->hostInfo,
            'iat' => $now,
            'exp' => $now + 3600 * 24 * 7,
            'sub' => $user->id,
            'role' => $user->role,
        ];
        $secret = Yii::$app->params['jwtSecret'] ?? null;
        if (!$secret) {
            throw new \RuntimeException('JWT secret not configured.');
        }
        $token = JWT::encode($payload, $secret, 'HS256');
        return $this->asJson(['token' => $token, 'user' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role]]);
    }
}

