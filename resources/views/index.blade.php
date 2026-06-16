<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        <div>
            <h2>
                REST API сервис коротких ссылок
            </h2>
        </div>
        <div>
            <b> 1. Создание короткой ссылки </b>
            <p>
                По запросу POST /api/links
                { "url": "https://example.com/some/very/long/path" }
                будет возвращён ответ формана json
                { "code": "abc123", "short_url": "http://localhost/abc123" }.
            </p>
            <p>
                Поле URL обзятельно и должно быть валидно. Если URl уже сокращали раньше, то возвращается существующий код.
            </p>
            <p> <b>2. Редирект по короткому коду</b></p>
            <p>
                По запросу GET /{code}
                будет осуществлён редирект на оригинальный URL.
            </p>
            <p>
                - 302-редирект на оригинальный URL,
            </p>
            <p>
                - 404, если кода не существует,
            </p>
            <p>
                - Каждый редирект увеличиавет счётчик перехода на 1.
            </p>
            <p>
                 <b> 3. Статистика </b>
            </p>
            <p>
                По запросу GET /api/links/{code}/stats
                будет возвращён ответ формана json 
                {
                "url":        "https://example.com/...",
                "code":       "abc123",
                "clicks":     42,
                "created_at": "2025-06-03T12:34:56Z"
                }, или 404, если кода нет.
            </p>
        </div>
    </div>
</body>
</html>