<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Главная</title>
</head>
<body>
    <header>
        <div class="beetwin">
            <div>
                <p class="logo">LOGO</p>
            </div>
            <div class="flex">
                <a href="{{ route('home') }}"><p>Главная</p></a>
                <a href="{{ route('array') }}"><p>Массивы</p></a>
            </div>
        </div>
    </header>
    <main>
        <div class="beetwin btns">
            <a class="btn" href="{{ route('shuffleArray') }}">Перемешать массив</a>
            <a class="btn" href="{{ route('sortArray') }}">Сортировать массив</a>
            <a class="btn" href="{{ route('filterArray') }}">Меньше 500 массив</a>
        </div>
       <div class="beetwin main">
        @foreach ($array as $item)
            <div>
                <img src="{{Vite::asset('resources/images/'.$item['path'])}}" alt="{{$item['title']}}">
                <h1>{{$item['title']}}</h1>
                <p>{{$item['price']}} p</p>
            </div>
        @endforeach
       </div>
    </main>
    <footer>
        <div class="beetwin">
            <div>
                <p>8(951)812-80-80</p>
            </div>
            <div>
                <p class="logo">LOGO</p>
            </div>
        </div>
    </footer>

</body>
</html>