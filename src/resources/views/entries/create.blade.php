<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業登録</title>
</head>
<body>
    <h1>授業登録</h1>

    <form action="/entries" method="POST">
        @csrf

        <p>
            曜日：
            <select name="day" required>
                <option value="1">月曜日</option>
                <option value="2">火曜日</option>
                <option value="3">水曜日</option>
                <option value="4">木曜日</option>
                <option value="5">金曜日</option>
            </select>
        </p>

        <p>
            時限：
            <input type="number" name="period"
                   min="1" max="6" required>
        </p>

        <p>
            授業名：
            <input type="text" name="title" required>
        </p>

        <p>
            教室：
            <input type="text" name="room" required>
        </p>

        <button type="submit">登録する</button>
    </form>

    <a href="/entries">一覧に戻る</a>
</body>
</html>