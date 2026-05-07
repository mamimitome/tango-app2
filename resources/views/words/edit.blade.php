<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語編集</title>
</head>
<body>
    <h1>単語編集</h1>
    <form action="{{ route('words.update', $word->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>英単語</label>
            <input type="text" name="english"
                value="{{ old('english', $word->english) }}">
        </div>
        <div>
            <label>日本語訳</label>
            <input type="text" name="japanese"
                value="{{ old('japanese', $word->japanese) }}">
        </div>
        <div>
            <label>例文（任意）</label>
            <textarea name="example_sentence">{{ old('example_sentence', $word->example_sentence) }}</textarea>
        </div>
        <div>
            <label>難易度</label>
            <select name="difficulty">
                <option value="easy"
                    {{ $word->difficulty === 'easy' ? 'selected' : '' }}>easy</option>
                <option value="medium"
                    {{ $word->difficulty === 'medium' ? 'selected' : '' }}>medium</option>
                <option value="hard"
                    {{ $word->difficulty === 'hard' ? 'selected' : '' }}>hard</option>
            </select>
        </div>
        <button type="submit">更新する</button>
        <a href="{{ route('words.index') }}">戻る</a>
    </form>
</body>
</html>
