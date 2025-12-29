<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بطاقاتي</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    },
                    colors: {
                        'brand-orange': '#FF7235',
                        'brand-yellow': '#FFC800',
                        'brand-dark': '#333333',
                        'bg-beige': '#FFF8F0',
                    }
                }
            }
        }
    </script>

    <style>
        /* إضافة انميشن للنص داخل الموقع */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* تطبيق الأنميشن على العنصر */
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
        }

        /* Custom shapes for the card background (uses clip-path) */
        .clip-top {
            clip-path: polygon(0 20%, 100% 0, 100% 85%, 0 45%);
        }
        .clip-bottom-yellow {
            clip-path: polygon(0 40%, 100% 80%, 100% 100%, 0 100%);
        }
        .clip-bottom-gray {
            clip-path: polygon(0 30%, 100% 70%, 100% 85%, 0 45%);
        }
    </style>
</head>
<body class="bg-bg-beige min-h-screen flex flex-col font-sans text-brand-dark">

    <!-- Header -->
    {{-- <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row justify-between items-center gap-4"> --}}
        <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">

        <div class="flex items-center gap-4">
            <!-- Hide unnecessary navigation for viewing purpose -->
        </div>

        <div class="flex items-center gap-2">
            <span class="text-3xl font-black tracking-tighter">بطاقاتي</span>
            <div class="w-10 h-10 md:w-12 md:h-12 text-black">
               <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center justify-center p-4 gap-8">
        <div class="w-full max-w-6xl p-4 flex flex-col md:flex-row items-center justify-between gap-12">

            <!-- Left Section: Card Gallery -->
            <div class="flex justify-center items-center w-full md:w-1/2 relative h-96 md:h-auto">
    {{-- Three Card Previews as shown in the design --}}
    <div class="absolute w-56 h-80 bg-white rounded-2xl shadow-xl transform -rotate-12 -translate-x-24 -translate-y-8 opacity-70 hover:scale-105 hover:opacity-100 transition-all duration-300">
        <!-- Card 1 with image -->
        <img src="{{ asset('img/1.png') }}" alt="بطاقة 1" class="w-full h-full object-cover rounded-2xl">
    </div>
    <div class="absolute w-56 h-80 bg-white rounded-2xl shadow-2xl transform rotate-6 translate-x-12 translate-y-4 hover:scale-105 hover:opacity-100 transition-all duration-300">
        <!-- Card 2 with image -->
        <img src="{{ asset('img/3.webp') }}" alt="بطاقة 2" class="w-full h-full object-cover rounded-2xl">
    </div>
    <div class="relative w-56 h-80 bg-white rounded-2xl shadow-2xl hover:scale-105 hover:opacity-100 transition-all duration-300">
        <!-- Card 3 with image and text -->
        <img src="{{ asset('img/7.png') }}" alt="بطاقة 3" class="w-full h-full object-cover rounded-2xl">

</div>

        </div>

            <!-- Right Section: Call to Action -->
            <div class="w-full md:w-1/2 text-center md:text-right animate-fade-in-up"> <!-- إضافة الأنميشن هنا -->

                <h1 class="text-4xl md:text-5xl font-extrabold text-brand-dark leading-tight mb-4">
                    انضم إلى المنصة
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                    صمم بطاقتك الرقمية الشخصية بسهولة تامة، واختر من بين المئات من القوالب الجاهزة.
                </p>

                <!-- Focus on the join button -->
                {{-- <button class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-xl hover:bg-orange-600 transition-all inline-block">
                    انضم إلينا
                </button> --}}
                <!-- Focus on the join button -->
                <!-- زر "انضم إلينا" ضمن نموذج (form) -->
                <form action="{{route('login')}}" method="get">
                    <button type="submit" class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-lg hover:bg-orange-600 transition-all inline-block">
                        انضم إلينا
                    </button>
                </form>
                <form action="{{route('registr')}}" method="get">
                    <button type="submit" class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-lg hover:bg-orange-600 transition-all inline-block mt-4">
                       صمم بطاقتك الشخصية الآن..
                    </button>
                </form>
                <!-- Focus on the join button -->



            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-brand-orange/30 mt-auto py-4">
        <div class="max-w-6xl mx-auto px-4 flex flex-col-reverse md:flex-row justify-between items-center gap-4">
            <div class="flex gap-6 text-2xl text-gray-600">
                <!-- Optional: Leave social icons, or link them to actual accounts -->
                <a href="https://github.com/Ziyad0-Ali" class="hover:text-black transition-colors"><i class="fa-brands fa-github"></i></a>
                <a href="https://www.youtube.com/watch?v=B6Ni6rSW_Nk" class="text-red-600 hover:text-red-700 transition-colors"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.linkedin.com/" class="text-blue-600 hover:text-blue-700 transition-colors"><i class="fa-brands fa-linkedin"></i></a>
            </div>
            <div class="text-gray-600 font-medium text-sm md:text-base">
                جميع الحقوق محفوظة لدى شركة زياد علي القابضة @
            </div>
        </div>
    </footer>

</body>
</html>
