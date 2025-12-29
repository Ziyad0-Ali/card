@php
use App\Models\User;
$user = new User();
$user = $user->get();





@endphp


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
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

        function register() {
            showMessage("تم إنشاء الحساب بنجاح! جارٍ التوجيه إلى لوحة التحكم.", "success");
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
            <a href="{{ route('welcome') }}" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors"">
               الصفحة الرئيسية
            </a>

            {{-- <button onclick="navigate('login_page.html')" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">تسجيل الدخول</button> --}}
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
        <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-brand-dark mb-1">إنشاء حساب جديد</h1>
                <p class="text-gray-500">قم بإدخال بياناتك لإنشاء حساب جديد</p>
            </div>

            <form action="{{ url('/send_user') }}" method="POST" class="space-y-6">
                @csrf <!-- إضافة توكين CSRF لتأمين الطلب -->

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">الاسم الكامل</label>
                    <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">كلمة المرور</label>
                    <input type="password" id="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">تأكيد كلمة المرور</label>
                    <input type="password" id="confirm_password" name="confirm_password" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-brand-orange text-white text-xl font-bold py-3 rounded-xl shadow-lg hover:bg-orange-600 transition-all">
                    إنشاء الحساب
                </button>
            </form>

            <div class="mt-6 text-center text-sm">
                <p class="text-gray-600">
                    لديك حساب بالفعل؟
                    <form action="{{route('login')}}" method="get">
                    <button type="submit" class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-lg hover:bg-orange-600 transition-all inline-block mt-4">
                        تسجيل الدخول الآن
                    </button>
                </form>
                    {{-- <button type="button" onclick="navigate('login_page.html')" class="text-brand-orange hover:text-orange-600 font-semibold">تسجيل الدخول الآن</button> --}}
                </p>
            </div>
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
