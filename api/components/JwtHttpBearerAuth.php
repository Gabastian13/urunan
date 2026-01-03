<?php
namespace api\components;

use Yii;
use yii\filters\auth\AuthMethod;
use yii\web\UnauthorizedHttpException;
use Firebase\JWT\JWT;

class JwtHttpBearerAuth extends AuthMethod
{
    public $header = 'Authorization';

    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get($this->header);
        if ($authHeader === null) {
            return null;
        }
        if (preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
            $token = $matches[1];
            try {
                $secret = Yii::$app->params['jwtSecret'] ?? null;
                if (!$secret) {
                    throw new \Exception('JWT secret not configured.');
                }
                $payload = JWT::decode($token, $secret, ['HS256']);
                $userId = $payload->sub ?? null;
                if (!$userId) {
                    throw new \Exception('Invalid token payload.');
                }
                $identity = \common\models\User::findOne($userId);
                if ($identity) {
                    $user->switchIdentity($identity);
                    return $identity;
                }
            } catch (\Exception $e) {
                throw new UnauthorizedHttpException('Invalid authentication token: ' . $e->getMessage());
            }
        }
        return null;
    }
}

