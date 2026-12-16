<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>

<body class="bg-gray-100 min-h-screen">

<header style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 15px 30px; box-sizing: border-box;">

    <a href="{{ route('reports') }}">
        <x-application-logo class="w-auto" />
    </a>

    <nav style="display: flex; gap: 20px;">
        @auth
            <a href="{{ url('/dashboard') }}">Главная</a>
        @else
            <a href="{{ route('login') }}">Войти</a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}">Зарегистрироваться</a>
            @endif
        @endauth
    </nav>

</header>
    <main class="w-full px-10 py-16 mt-40">

        <div class="flex items-center justify-between gap-12">

            <!-- Левая часть: текст -->
            <div class="flex-1">

                <p class="text-3xl font-bold text-gray-800 mb-6">
                    Добро пожаловать на наш сайт!
                </p>

                <p class="text-lg text-gray-600 leading-relaxed mb-5">
                    Наш сервис предназначен для удобного взаимодействия пользователей
                    с системой обработки заявок и контроля различных нарушений.
                    Здесь каждый пользователь может сообщить о возникшей проблеме,
                    подробно описать ситуацию и отправить заявку на рассмотрение.
                </p>

                <p class="text-lg text-gray-600 leading-relaxed mb-5">
                    Мы стремимся сделать процесс подачи и обработки обращений
                    максимально простым и понятным. Для создания заявки достаточно
                    заполнить необходимые поля, указать номер автомобиля и добавить
                    описание ситуации. После отправки обращение поступает в систему,
                    где администратор может ознакомиться с информацией и принять
                    необходимые меры.
                </p>

                <p class="text-lg text-gray-600 leading-relaxed mb-5">
                    Каждая заявка проходит определённые этапы обработки. Пользователь
                    может просматривать свои обращения и следить за изменением их
                    статуса. Это позволяет всегда оставаться в курсе происходящего
                    и получать актуальную информацию о рассмотрении заявки.
                </p>

                <p class="text-lg text-gray-600 leading-relaxed">
                    Наша главная цель — обеспечить удобный, доступный и понятный
                    инструмент для работы с обращениями. Мы ценим время пользователей
                    и стараемся сделать взаимодействие с сервисом простым,
                    эффективным и комфортным.
                </p>

            </div>

            <div class="flex items-center gap-4">

                <button onclick="p()"
                    class="w-12 h-12 shrink-0 rounded-full bg-blue-500 hover:bg-blue-600
                    text-white shadow-lg transition-all duration-200
                    flex items-center justify-center">

                    <svg class="w-7 h-7" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <div class="overflow-hidden rounded-2xl shadow-xl border-4 border-white">
                    <img
                        id="slide"
                        src="{{ asset('images/images-14.jpeg') }}"
                        alt="Изображение"
                        class="w-[600px] h-[350px] object-cover"
                    >
                </div>

                <button onclick="n()"
                    class="w-12 h-12 shrink-0 rounded-full bg-blue-500 hover:bg-blue-600
                    text-white shadow-lg transition-all duration-200
                    flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

            </div>

        </div>

    </main>


    <script>
        const slides = [
            "{{ asset('images/images-12.jpeg') }}",
            "{{ asset('images/images-13.jpeg') }}",
            "{{ asset('images/images-14.jpeg') }}"
        ];

        const img = document.querySelector('#slide');

        let i = 0;

        function p() {
            i = (i - 1 + slides.length) % slides.length;
            img.src = slides[i];
        }

        function n() {
            i = (i + 1) % slides.length;
            img.src = slides[i];
        }
    </script>

    @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
    @endif
</body>
</html>