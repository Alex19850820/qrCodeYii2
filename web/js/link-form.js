$(function() {
    $('#shortenForm').on('submit', function(e) {
        e.preventDefault();

        // Очистка сообщений
        $('#error').hide().empty();
        $('#result').hide();

        // Индикатор загрузки
        const $submitBtn = $('#submitBtn');
        const originalText = $submitBtn.text();
        $submitBtn.prop('disabled', true).text('Обрабатывается...');

        // Получение данных формы (включая CSRF)
        const formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'), // Берём URL из action формы
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    $('#error').text(response.error).show();
                } else if (response.success) {
                    // Показываем результат
                    const $shortUrl = $('#shortUrl');
            $shortUrl.attr('href', response.short_url).text(response.short_url);
            $('#qrCode').attr('src', response.qr_code);
            $('#result').show();

            // Настраиваем кнопку скачивания
            $('#downloadQr').data('src', response.qr_code).show();
        } else {
            $('#error').text('Произошла ошибка. Попробуйте ещё раз.').show();
        }
            },
            error: function() {
                $('#error').text('Произошла ошибка соединения. Проверьте интернет и попробуйте ещё раз.').show();
            },
            complete: function() {
                // Восстанавливаем кнопку
                $submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Скачать QR‑код
    $('#downloadQr').on('click', function() {
        const src = $(this).data('src');
        if (!src) return;

        const link = document.createElement('a');
        link.href = src;
        link.download = 'qr-code.png';
        link.click();
    });
});