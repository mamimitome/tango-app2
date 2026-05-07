<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語登録</title>
</head>
<body>
    <h1>単語登録</h1>
    <form action="{{ route('words.store') }}" method="POST">
        @csrf
        <div>
            <label>英単語</label>
            <input type="text" name="english" value="{{ old('english') }}">
        </div>
        <div>
            <label>日本語訳</label>
            <input type="text" name="japanese" value="{{ old('japanese') }}">
        </div>
        <div>
            <label>例文（任意）</label>
            <textarea name="example_sentence">{{ old('example_sentence') }}</textarea>
        </div>
        <div>
            <label>難易度</label>
        <select name="difficulty">
            <option value="easy">easy</option>
            <option value="medium" selected>medium</option>
            <option value="hard">hard</option>
        </select>
        <button type="submit">登録する</button>
    </form>
</body>
</html>
