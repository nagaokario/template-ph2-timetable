<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>授業の新規登録</title>
</head>
<body>
    <h1>授業の新規登録</h1>

    <form method="POST" action="/entries">
        @csrf

        <div>
            <label for="day">曜日</label>
            <select id="day" name="day" required>
                <option value="">曜日を選択してください</option>
                @foreach ([1 => '月曜日', 2 => '火曜日', 3 => '水曜日', 4 => '木曜日', 5 => '金曜日'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('day') == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('day')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="period">時限</label>
            <select id="period" name="period" required>
                <option value="">時限を選択してください</option>
                @foreach (range(1, 6) as $period)
                    <option value="{{ $period }}" @selected(old('period') == $period)>{{ $period }}限</option>
                @endforeach
            </select>
            @error('period')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title">授業名</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" required>
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="room">教室（任意）</label>
            <input id="room" name="room" type="text" value="{{ old('room') }}" maxlength="255">
            @error('room')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">登録する</button>
    </form>

    <p><a href="/entries">授業一覧へ戻る</a></p>
</body>
</html>
