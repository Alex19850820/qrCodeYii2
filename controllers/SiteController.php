<?php

namespace app\controllers;

use app\models\Url;
use yii\web\Controller;
use yii\helpers\Json;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class SiteController extends Controller
{
    public function actionIndex()
    {
        $model = new Url();
        return $this->render('index',['model' => $model]);
    }

    public function actionShortLink()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = new Url();

        // Проверка метода запроса
        if (!\Yii::$app->request->isPost) {
            return ['error' => 'Метод не поддерживается'];
        }

        // Загрузка данных и валидация
        if (!$model->load(\Yii::$app->request->post()) || !$model->validate()) {
            return [
                'error' => 'Некорректные данные формы',
                'details' => $model->getErrors()
            ];
        }

        $url = $model->original_url;

        // Базовая проверка URL
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return ['error' => 'Некорректный URL'];
        }

        // Проверка доступности URL через CURL
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_NOBODY => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; LinkShortenerBot/1.0)'
        ]);

        $success = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 400) {
            return [
                'error' => 'URL не доступен',
                'http_code' => $httpCode
            ];
        }

        // Генерация short_code
        $shortCode = $this->generateShortCode();
        if (empty($shortCode)) {
            return ['error' => 'Не удалось сгенерировать короткий код'];
        }

        // Подготовка пути для QR-кода
        $qrPath = "qr/{$shortCode}.png";
        $fullQrPath = \Yii::getAlias('@webroot') . '/' . $qrPath;

        // Сохранение в БД
        $model->short_code = $shortCode;
        $model->qr_path = $qrPath;

        if (!$model->save()) {
            return [
                'error' => 'Ошибка сохранения в базу данных',
                'details' => $model->getErrors()
            ];
        }

        // Генерация QR-кода
        try {
            $qrCode = \Endroid\QrCode\QrCode::create($url);
            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $result = $writer->write($qrCode);

            if (!file_put_contents($fullQrPath, $result->getString())) {
                return ['error' => 'Не удалось сохранить QR-код на сервере'];
            }
        } catch (\Exception $e) {
            \Yii::error('Ошибка генерации QR-кода: ' . $e->getMessage());
            return ['error' => 'Ошибка генерации QR-кода'];
        }

        // Формирование итогового URL
        $shortUrl = \Yii::$app->getUrlManager()->createAbsoluteUrl([
            'redirect/view', 
            'code' => $shortCode
        ]);

        return [
            'success' => true,
            'short_url' => $shortUrl,
            'qr_code' => \Yii::$app->getUrlManager()->createUrl($qrPath),
            'short_code' => $shortCode
        ];
    }

    private function generateShortCode()
    {
        do {
            $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
        } while (Url::find()->where(['short_code' => $code])->exists());
        return $code;
    }
}
