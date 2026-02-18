<?php

namespace app\controllers;

use app\models\Url;
use yii\web\Controller;

class RedirectController extends Controller
{
    public function actionView($code)
    {
        $model = Url::find()->where(['short_code' => $code])->one();
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Ссылка не найдена');
        }

        // Логирование IP и увеличение счётчика
        $ip = \Yii::$app->request->getUserIP();
        $model->hits++;
        
        // Добавляем IP в лог (JSON)
        $ipLog = json_decode($model->ip_log, true) ?? [];
        $ipLog[] = $ip;
        $model->ip_log = json_encode($ipLog);
        
        $model->save();

        // Редирект
        return $this->redirect($model->original_url, 301);
    }
}
