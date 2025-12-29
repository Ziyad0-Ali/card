<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض بطاقاتي</title>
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

        // --- JavaScript for button actions (mock navigation) ---
        function navigate(page) {
            showMessage(`جارٍ الانتقال إلى صفحة ${page}...`, "info");
            // window.location.href = page; // Uncomment for real navigation
        }

        function showMessage(message, type) {
            const messageBox = document.getElementById('message-box');
            messageBox.textContent = message;
            let bgColor = 'bg-green-500';
            if (type === 'info') bgColor = 'bg-blue-500';
            if (type === 'error') bgColor = 'bg-red-500';
            if (type === 'success') bgColor = 'bg-green-600';

            messageBox.className = `fixed top-4 left-1/2 transform -translate-x-1/2 p-3 rounded-xl shadow-lg text-white font-bold transition-opacity duration-300 z-50 ${bgColor}`;
            messageBox.style.opacity = '1';

            setTimeout(() => {
                messageBox.style.opacity = '0';
            }, 3000);
        }
    </script>
    <style>
        /* Custom shapes for the card background (uses clip-path) */
        .clip-top {
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 45%);
        }
        .clip-bottom-yellow {
            clip-path: polygon(0 40%, 100% 80%, 100% 100%, 0 100%);
        }
        .clip-bottom-gray {
            clip-path: polygon(0 30%, 100% 70%, 100% 85%, 0 45%);
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none; /* IE and Edge */
            scrollbar-width: none; /* Firefox */
        }
    </style>
</head>
<body class="bg-bg-beige min-h-screen flex flex-col font-sans text-brand-dark">

    <!-- Global Message Box -->
    <div id="message-box" class="fixed top-4 left-1/2 transform -translate-x-1/2 p-3 rounded-xl shadow-lg text-white font-bold opacity-0 transition-opacity duration-300 z-50"></div>

    <!-- Header -->
    {{-- <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row justify-between items-center gap-4"> --}}
        <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <button onclick="navigate('landing_page.html')" class="text-sm font-semibold text-gray-700 hover:text-brand-orange transition-colors hidden sm:block">الصفحة الرئيسية</button>
            <button onclick="navigate('dashboard_edit.html')" class="text-sm font-semibold text-gray-700 hover:text-brand-orange transition-colors">لوحة التحكم</button>
            <button onclick="navigate('login_page.html')" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">تسجيل الدخول</button>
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
    <main class="flex-grow flex flex-col items-center p-4 gap-8">
        <div class="w-full max-w-6xl text-center">
            <div class="border-2 border-brand-orange rounded-full px-8 py-2 bg-white/50 backdrop-blur-sm shadow-sm inline-block mb-8">
                <h1 class="text-lg md:text-xl font-bold text-gray-800">
                    مرحبًا، فيصل بن احمد الغزاوي - بطاقاتي
                </h1>
            </div>

            <h2 class="text-3xl font-extrabold text-brand-dark mb-10">البطاقات التي قمت بإنشائها</h2>

            <!-- Card Gallery Grid (Horizontal Scroll) -->
            <div class="flex overflow-x-auto scrollbar-hide space-x-6 pb-4">

                <!-- Card Item 1 -->
                <div class="flex-shrink-0 w-[240px] h-[400px] shadow-lg rounded-3xl overflow-hidden bg-white hover:shadow-xl transition-shadow duration-300 group">
                    <div class="relative w-full h-full">
                        <div class="absolute top-0 left-0 w-full h-[120px] bg-brand-yellow clip-top z-10"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-gray-700 clip-bottom-gray z-20 opacity-90"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-brand-yellow clip-bottom-yellow z-10"></div>

                        <div class="relative z-30 flex flex-col items-center pt-8 h-full text-center">
                            <div class="w-20 h-20 rounded-xl overflow-hidden border-2 border-white shadow-md bg-gray-200 mb-2">
                                <img src="https://i.pravatar.cc/300?img=1" alt="Profile" class="w-full h-full object-cover">
                            </div>

                            <div class="px-4">
                                <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1">البطاقة الذهبية</h3>
                                <p class="text-sm text-brand-orange font-semibold">إمام وخطيب</p>
                                <div class="text-gray-600 text-xs mt-3">1445-1447</div>
                            </div>

                            <div class="mt-4 flex flex-col items-center gap-2">
                                <button onclick="navigate('single_card_view.html')" class="text-xs font-bold text-white bg-brand-orange px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">عرض البطاقة</button>
                                <button onclick="navigate('dashboard_edit.html')" class="text-xs font-medium text-gray-600 hover:text-brand-dark transition-colors">تعديل البيانات</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Item 2 -->
                <div class="flex-shrink-0 w-[240px] h-[400px] shadow-lg rounded-3xl overflow-hidden bg-white hover:shadow-xl transition-shadow duration-300 group">
                    <div class="relative w-full h-full">
                        <div class="absolute top-0 left-0 w-full h-[120px] bg-brand-orange clip-top z-10"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-gray-700 clip-bottom-gray z-20 opacity-90"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-brand-orange clip-bottom-yellow z-10"></div>

                        <div class="relative z-30 flex flex-col items-center pt-8 h-full text-center">
                            <div class="w-20 h-20 rounded-xl overflow-hidden border-2 border-white shadow-md bg-gray-200 mb-2">
                                <img src="https://i.pravatar.cc/300?img=2" alt="Profile" class="w-full h-full object-cover">
                            </div>

                            <div class="px-4">
                                <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1">بطاقة المسجد الحرام</h3>
                                <p class="text-sm text-brand-orange font-semibold">مؤذن رئيسي</p>
                                <div class="text-gray-600 text-xs mt-3">1443-1445</div>
                            </div>

                            <div class="mt-4 flex flex-col items-center gap-2">
                                <button onclick="navigate('single_card_view.html')" class="text-xs font-bold text-white bg-brand-orange px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">عرض البطاقة</button>
                                <button onclick="navigate('dashboard_edit.html')" class="text-xs font-medium text-gray-600 hover:text-brand-dark transition-colors">تعديل البيانات</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Item 3 -->
                <div class="flex-shrink-0 w-[240px] h-[400px] shadow-lg rounded-3xl overflow-hidden bg-white hover:shadow-xl transition-shadow duration-300 group">
                    <div class="relative w-full h-full">
                        <div class="absolute top-0 left-0 w-full h-[120px] bg-brand-yellow clip-top z-10"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-gray-700 clip-bottom-gray z-20 opacity-90"></div>
                        <div class="absolute bottom-0 left-0 w-full h-[80px] bg-brand-yellow clip-bottom-yellow z-10"></div>

                        <div class="relative z-30 flex flex-col items-center pt-8 h-full text-center">
                            <div class="w-20 h-20 rounded-xl overflow-hidden border-2 border-white shadow-md bg-gray-200 mb-2">
                                <img src="https://i.pravatar.cc/300?img=3" alt="Profile" class="w-full h-full object-cover">
                            </div>

                            <div class="px-4">
                                <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1">بطاقة العائلة</h3>
                                <p class="text-sm text-brand-orange font-semibold">مشرف أعمال</p>
                                <div class="text-gray-600 text-xs mt-3">1440-1442</div>
                            </div>

                            <div class="mt-4 flex flex-col items-center gap-2">
                                <button onclick="navigate('single_card_view.html')" class="text-xs font-bold text-white bg-brand-orange px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">عرض البطاقة</button>
                                <button onclick="navigate('dashboard_edit.html')" class="text-xs font-medium text-gray-600 hover:text-brand-dark transition-colors">تعديل البيانات</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <button onclick="navigate('create_card_templates.html')" class="mt-12 bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-xl hover:bg-orange-600 transition-all inline-block">
                إنشاء بطاقة جديدة
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-brand-orange/30 mt-auto py-4">
        <div class="max-w-6xl mx-auto px-4 flex flex-col-reverse md:flex-row justify-between items-center gap-4">
            <div class="flex gap-6 text-2xl text-gray-600">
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
