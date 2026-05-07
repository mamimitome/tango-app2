<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語一覧</title>
</head>
<body>
    <h1>単語一覧</h1>
    <a href="{{ route('words.create') }}">新規登録</a>

    <table border="1">
        <thead>
            <tr>
                <th>英単語</th>
                <th>日本語訳</th>
                <th>難易度</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($words as $word)
            <tr>
                <td>{{ $word->english }}</td>
                <td>{{ $word->japanese }}</td>
                <td>{{ $word->difficulty }}</td>
                <td>
                    <a href="{{ route('words.show', $word->id) }}">詳細</a>
                    <a href="{{ route('words.edit', $word->id) }}">編集</a>
                    <form action="{{ route('words.destroy', $word->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">削除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
