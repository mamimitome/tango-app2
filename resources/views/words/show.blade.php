<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語詳細</title>
</head>
<body>
    <h1>単語詳細</h1>
    <table border="1">
        <tr>
            <th>英単語</th>
            <td>{{ $word->english }}</td>
        </tr>
        <tr>
            <th>日本語訳</th>
            <td>{{ $word->japanese }}</td>
        </tr>
        <tr>
            <th>例文</th>
            <td>{{ $word->example_sentence ?? 'なし' }}</td>
        </tr>
        <tr>
            <th>難易度</th>
            <td>{{ $word->difficulty }}</td>
        </tr>
    </table>
    <a href="{{ route('words.edit', $word->id) }}">編集</a>
    <a href="{{ route('words.index') }}">一覧に戻る</a>
</body>
</html>
