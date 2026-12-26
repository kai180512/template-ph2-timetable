<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>時間割の編集</title>
</head>
<body>
    <h1>時間割の編集</h1>

    <p>ID : {{ $entry->id }}</p>
    <form action="/entries/{{ $entry->id }}" method="POST">
        @csrf
        @method('PUT')
    <div>
        <label for="day">曜日</label>
        <select id="day" name="day">
            @foreach([1=> '月曜日', 2 => '火曜日', 3=>'水曜日', 4=>'木曜日', 5=>'金曜日'] as $value => $label)
            <option value="{{ $value }}" @selected(old('day', $entry->day) == $value)>
                {{$label}}
</option>
@endforeach
</select>
@error('day')
<p>{{$message}}</p>
@enderror
</div>

<div>
    <label for="period">時限</label>
    <select id="period" name="period">
        @foreach(range(1, 6) as $value)
        <option value = "{{ $value }}" @selected(old('period', $entry->period) == $value)>
            {{$value}}限
        </option>
    @endforeach
</select>
@error('period')
<p>{{$message}}</p>
@enderror
</div>
    <div>
        <label for="title">授業名</label>
        <input
        type="text"
        id="title"
        name="title"
        value="{{ old('title', $entry->title) }}"
        >

        @error('title')
        <p>{{ $message }}</p>
        @enderror
</div>

<div>
    <label for="room">教室</label>
    <input
    type="text"
    id="room"
    name="room"
    value="{{ old('room', $entry->room) }}"
    >

    @error('room')
    <p>{{ $message }}</p>
    @enderror
</div>
<button type="submit">更新</button>
</form>
</body>
</html>