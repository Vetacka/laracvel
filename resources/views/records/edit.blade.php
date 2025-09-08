@extends('layouts.main')
@section('content')
<div class = "container">
<form action="{{route('weather.update', $record->id)}}" method = "post">
    @csrf
    @method('patch')
            <p><label>Город</label>
            <input type = "text" name = "city" placeholder="Введите название города" value="{{$record->city}}"></p>
            <p><label>Дата</label>
            <input type = "date" name = "date" placeholder="Введите дату" value="{{$record->date}}"></p>
            <p><label>Макс.температура</label>
            <input type="text" name="max" placeholder="Введите макс. температуру" maxlength="2" value="{{$record->max}}"> </p>
            <p><label>Мин.температура</label>
            <input type="text" name="min" placeholder="Введите макс. температуру" maxlength="2" value="{{$record->min}}"> </p>
            <p><label>Количество осадков</label>
            <input type="text" name="osadki" placeholder="Введите кол-во осадков" maxlength="3" value="{{$record->osadki}}"> </p>
            <Br>
            <div class = container><button type="submit" class="btn btn-primary">Обновить</button></div>
            
        </form>
    <form action="{{route('weather.delete', $record->id)}}" method="post">
        @csrf
        @method('delete')
        <input type="submit" value ="Удалить" class="btn btn-danger">
    </form>
    </div>

@endsection
        
