<?php

/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'My Yii Application';
?>
<div class="site-index">
    <h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin([
    'id' => 'shortenForm',
    'action' => Url::to(['short-link']),
    'options' => [
        'class' => 'form-horizontal',
        'data-pjax' => true, // для Pjax (опционально)
        'method' => 'post',
        ],
    ]); 
?>
    <div class="mb-3">
        
        <?= $form->field($model, 'original_url')->textInput(['placeholder' => 'https://example.com']) ?>
        <!-- <input type="text" class="form-control" id="urlInput" name="url" placeholder="https://example.com"> -->
    </div>
    <div class="form-group">
    <?= Html::submitButton('Ок', [
        'class' => 'btn btn-primary'
    ]) ?>
    </div>
    <div class="form-group">
    <?= Html::submitButton('Скачать ссылку', [
        'class' => 'btn btn-primary',
        'id' => 'downloadQr',
        'style' => 'display: none;'
    ]) ?>
    </div>
<?php ActiveForm::end(); ?>

    <div id="result" class="mt-4" style="display: none;">
        <p><strong>Короткая ссылка:</strong> <span id="shortUrl"></span></p>
        <img id="qrCode" alt="QR-код" class="img-thumbnail" />
    </div>
    <bu>
    <div id="error" class="mt-4" style="display: none;">
    </div>
</div>



<?php 
$this->registerJsFile(
    '@web/js/link-form.js',
    [
        'depends' => [\yii\web\JqueryAsset::class],
        'position' => \yii\web\View::POS_END,
    ]
);
?>

