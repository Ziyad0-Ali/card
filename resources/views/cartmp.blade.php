<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختر تصميم بطاقتك</title>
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

        function selectTemplate(id) {
            showMessage(`تم تحديد القالب رقم ${id} بنجاح.`, "success");
        }

        function createCard() {
             showMessage("جارٍ إنشاء بطاقتك بناءً على القالب المختار...", "success");
             // navigate('dashboard_edit.html');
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
    </style>
</head>
<body class="bg-bg-beige min-h-screen flex flex-col font-sans text-brand-dark">

    <!-- Global Message Box -->
    <div id="message-box" class="fixed top-4 left-1/2 transform -translate-x-1/2 p-3 rounded-xl shadow-lg text-white font-bold opacity-0 transition-opacity duration-300 z-50"></div>

    <!-- Header -->
    {{-- <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row justify-between items-center gap-4"> --}}
        <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <form action="{{route('Digital_id')}}" method="get">
                <button type="submit" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">الصفحة الرئيسية</button>
            </form>

            {{-- <button onclick="navigate('login_page.html')" class="">مرحبًا، فيصل بن احمد الغزاوي</button> --}}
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


            <h2 class="text-3xl font-extrabold text-brand-dark mb-10">اختر القالب المناسب</h2>

            <!-- Card Template Grid -->
            <div class="flex justify-center gap-8 mt-10">
    <!-- قالب أزرق احترافي -->
    <div onclick="selectTemplate(1)" class="w-full max-w-[280px] h-[400px] cursor-pointer hover:scale-[1.03] transition-transform duration-300">
        <div class="relative w-full h-full bg-blue-600 rounded-3xl shadow-xl overflow-hidden border-4 border-transparent hover:border-blue-600 group">
            <!-- صورة الملف الشخصي -->
            <div class="relative mb-6 flex justify-center items-center mt-4">
                <div class="w-32 h-32 rounded-2xl border-4 border-yellow-500 overflow-hidden shadow-lg bg-gray-100">
                    @if($profile_photo)
                        <img src="{{ asset('storage/'.$profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- عرض البيانات -->
            <div class="w-full space-y-4 mt-6">
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">الاسم الكامل: {{ $full_name }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">المسمى الوظيفي: {{ $job_title }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">سنة الانضمام: {{ $start_year }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- قالب برتقالي مميز -->
    <div onclick="selectTemplate(2)" class="w-full max-w-[280px] h-[400px] cursor-pointer hover:scale-[1.03] transition-transform duration-300">
        <div class="relative w-full h-full bg-brand-orange rounded-3xl shadow-xl overflow-hidden border-4 border-transparent hover:border-brand-orange group">
            <!-- صورة الملف الشخصي -->
            <div class="relative mb-6 flex justify-center items-center mt-4">
                <div class="w-32 h-32 rounded-2xl border-4 border-[#FF7235] overflow-hidden shadow-lg bg-gray-100">
                    @if($profile_photo)
                        <img src="{{ asset('storage/' . $profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- عرض البيانات -->
            <div class="w-full space-y-4 mt-6">
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">الاسم الكامل: {{ $full_name }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">المسمى الوظيفي: {{ $job_title }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">سنة الانضمام: {{ $start_year }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- قالب أسود كلاسيكي -->
    <div onclick="selectTemplate(3)" class="w-full max-w-[280px] h-[400px] cursor-pointer hover:scale-[1.03] transition-transform duration-300">
        <div class="relative w-full h-full bg-gray-800 rounded-3xl shadow-xl overflow-hidden border-4 border-transparent hover:border-gray-800 group">
            <!-- صورة الملف الشخصي -->
            <div class="relative mb-6 flex justify-center items-center mt-4">
                <div class="w-32 h-32 rounded-2xl border-4 border-yellow-500 overflow-hidden shadow-lg bg-gray-100">
                    @if($profile_photo)
                        <img src="{{ asset('storage/'.$profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- عرض البيانات -->
            <div class="w-full space-y-4 mt-6">
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">الاسم الكامل: {{ $full_name }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">المسمى الوظيفي: {{ $job_title }}</span>
                </div>
                <div class="bg-[#FDFDFD] p-4 rounded-2xl border border-gray-50">
                    <span class="block text-xs font-bold text-gray-400 mb-1">سنة الانضمام: {{ $start_year }}</span>
                </div>
            </div>
        </div>
    </div>
</div>



                <form action="{{route('Digital_id')}}" method="get">
                    <button type="submit" class="bg-brand-orange text-white text-xl font-bold py-3 px-10 rounded-full shadow-lg hover:bg-orange-600 transition-all inline-block mt-10">
                        التالــي
                    </button>
                </form>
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
