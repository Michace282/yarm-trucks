<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подтверждение email</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 480px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .header {
            background: #4361ee;
            padding: 24px;
            text-align: center;
            color: #ffffff;
            font-size: 20px;
            font-weight: bold;
        }

        .content {
            padding: 24px 28px;
            font-size: 15px;
            color: #333333;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #4361ee;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            margin: 24px 0;
            text-align: center;
        }

        .footer {
            font-size: 12px;
            color: #777;
            text-align: center;
            padding: 18px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="header">
        Подтвердите новый email
    </div>

    <div class="content">
        <p>Здравствуйте!</p>

        <p>
            Вы сменили email в личном кабинете. Чтобы подтвердить новый адрес и активировать профиль,
            нажмите на кнопку ниже.
        </p>

        <p style="text-align:center;">
            <a href="{{ $url }}" class="button">Подтвердить email</a>
        </p>

        <p>
            Если вы не запрашивали изменение email — просто проигнорируйте это письмо.
        </p>

        <p>С уважением,<br>Служба поддержки</p>
    </div>

    <div class="footer">
        Это письмо было отправлено автоматически, отвечать на него не нужно.
    </div>
</div>

</body>
</html>
