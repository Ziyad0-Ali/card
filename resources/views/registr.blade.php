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

        function completeRegistration() {
            showMessage("تم حفظ بياناتك! جارٍ التوجيه لاختيار القالب.", "success");
            window.location.href = "{{route('card_temp')}}"; // الانتقال إلى الرابط الذي ذكرته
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
    <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <form action="{{route('welcome')}}" method="get">
                <button type="submit" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors hidden sm:block">
                   الصفحة الرئيسية
                </button>
            </form>

            {{-- <form action="{{route('singin')}}" method="get">
                <button type="submit" class="text-sm font-semibold bg-brand-orange text-white px-4 py-1 rounded-full hover:bg-orange-600 transition-colors">
                   تسجيل الدخول
                </button>
            </form> --}}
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
        <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden p-8 md:p-10">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-brand-dark mb-1">أكمل بياناتك</h1>
                <p class="text-gray-500">نحن بحاجة لبعض المعلومات الأساسية لإنشاء بطاقتك.</p>
            </div>

            <form action="{{ route('card_temp') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf  <!-- حماية ضد CSRF في Laravel -->

                <!-- Full Name Input -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">الاسم الكامل</label>
                    <input type="text" id="full_name" name="full_name" placeholder="فيصل بن احمد الغزاوي" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Job Title Input -->
                <div>
                    <label for="job_title" class="block text-sm font-medium text-gray-700 mb-1">المسمى الوظيفي</label>
                    <input type="text" id="job_title" name="job_title" placeholder="إمام وخطيب المسجد الحرام" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                </div>

                <!-- Card ID (Year Range) -->
                <div class="flex gap-4">
                    <div class="w-1/2">
                        <label for="start_year" class="block text-sm font-medium text-gray-790 mb-1">سنة (هـ)</label>
                        <select id="start_year" name="start_year" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange transition duration-150">
                            <option value="" disabled selected>اختر السنة</option>
                            <option value="1440">1440 هـ</option>
                            <option value="1441">1441 هـ</option>
                            <option value="1442">1442 هـ</option>
                            <option value="1443">1443 هـ</option>
                            <option value="1444">1444 هـ</option>
                            <option value="1445">1445 هـ</option>
                            <option value="1446">1446 هـ</option>
                            <option value="1447">1447 هـ</option>
                            <option value="1448">1448 هـ</option>
                        </select>
                    </div>
                </div>

                <!-- Profile Image Upload -->
                <div>
                    <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-1">صورة الملف الشخصي</label>
                    <input type="file" id="profile_photo" name="profile_photo" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-yellow file:text-brand-dark hover:file:bg-yellow-400">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-brand-orange text-white text-xl font-bold py-3 rounded-xl shadow-lg hover:bg-orange-600 transition-all mt-8">
                    إكمال "التالي"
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
