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
       <div class="beetwin main">
        <div>
           <img src="{{ Vite::asset('resources/images/bag.png') }}" alt="">
        </div>
        <div>
            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since 1966, when designers at Letraset and James Mosley, the librarian at St Bride Printing Library in London, took a 1914 Cicero translation and scrambled it to make dummy text for Letraset's Body Type sheets. It has survived not only many decades, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised thanks to these sheets and more recently with desktop publishing software like Aldus PageMaker and Microsoft Word including versions of Lorem Ipsum.</p>
        </div>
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