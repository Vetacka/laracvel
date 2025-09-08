@extends('layouts.main')
@section('content')
<div class = "container"></div>
<table class="table table-striped">
Журнал наблюдения за температурой и осадками: 
<tr><td>Город</td><td>Дата</td><td>Макс.темп.</td><td>Мин.темп.</td><td>Кол-во осадков</td></tr>
@php

foreach($records as $row)
	{
		echo '<tr><td>'.$row['city'].'</td><td>'.$row['date'].'</td><td>'.$row['max'].'</td><td>'.$row['min'].'</td><td>'.$row['osadki'].'</td><td><a class="btn btn-primary" href="'.route('weather.edit',$row['id']).'">Изменить</a></td><td></tr>';
	}
@endphp

	
	
</table>
 <a class="btn btn-primary" href="{{ route('weather.create') }}">Сделать запись</a>
</div>
@endsection