<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <title>Document</title>
    
</head>
<body>
<div class = "container">
    <div class = "row">
       
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('weather.create') }}">Сделать запись</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('weather.index') }}">Посмотреть записи</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    </div>
</div>

@yield('content')
	

</body>
</html>