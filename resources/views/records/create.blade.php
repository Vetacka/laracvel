@extends('layouts.main')
@section('content')
<div class = "container">
<form action="{{route('weather.store')}}" method = "post">
    @csrf
            <p><label>Город</label>
            <input type = "text" name = "city" placeholder="Введите название города"></p>
            <p><label>Дата</label>
            <input type = "date" name = "date" placeholder="Введите дату"></p>
            <p><label>Макс.температура</label>
            <input type="text" name="max" placeholder="Введите макс. температуру" maxlength="2"> </p>
            <p><label>Мин.температура</label>
            <input type="text" name="min" placeholder="Введите макс. температуру" maxlength="2"> </p>
            <p><label>Количество осадков</label>
            <input type="text" name="osadki" placeholder="Введите кол-во осадков" maxlength="3"> </p>
            <Br>
            <input type = "submit">
        </form>
    </div>

@endsection
        
