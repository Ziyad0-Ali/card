<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المستخدم</title>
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

        function updateData() {
            showMessage("تم تعديل البيانات بنجاح!", "success");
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
        .sticky-top-10 {
            position: sticky;
            top: 2.5rem; /* 10 * 0.25rem = 2.5rem */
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
    <main class="flex-grow flex flex-col items-center justify-center p-4 gap-8">
        <div class="w-full max-w-6xl flex flex-col lg:flex-row items-start justify-center gap-10 p-4">

            <!-- Right Section: Card Preview (Sticky on desktop) -->
            <div class="w-full lg:w-1/3 flex justify-center lg:sticky-top-10">
                <!-- The Card Preview Container -->
                <div class="relative w-full max-w-[320px] h-[520px] bg-white rounded-3xl shadow-2xl overflow-hidden">

                    <!-- Top Yellow Decoration -->
                    <div class="absolute top-0 left-0 w-full h-[180px] bg-brand-yellow clip-top z-10"></div>

                    <!-- Bottom Dark Gray Stripe -->
                    <div class="absolute bottom-0 left-0 w-full h-[120px] bg-gray-700 clip-bottom-gray z-20 opacity-90"></div>

                    <!-- Bottom Yellow Decoration -->
                    <div class="absolute bottom-0 left-0 w-full h-[120px] bg-brand-yellow clip-bottom-yellow z-10"></div>

                    <!-- Card Content Container -->
                    <div class="relative z-30 flex flex-col items-center pt-16 h-full">

                        <!-- Profile Image -->
                        <div class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-white shadow-md bg-gray-200 mt-4">
                            <img src="https://i.pravatar.cc/300?img=11" alt="Profile" class="w-full h-full object-cover">
                        </div>

                        <!-- Text Content -->
                        <div class="text-center mt-4 px-4">
                            <h2 class="text-xl font-bold text-gray-800 leading-tight mb-2">
                                فيصل بن احمد<br>الغزاوي
                            </h2>

                            <h3 class="text-brand-yellow text-lg font-bold mb-1">
                                إمام وخطيب
                            </h3>
                            <h3 class="text-brand-yellow text-lg font-bold mb-4">
                                المسجد الحرام
                            </h3>

                            <div class="text-gray-600 font-bold tracking-widest text-lg">
                                1445-1447
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Left Section: Data Management Form -->
            <div class="w-full lg:w-2/3 bg-white p-6 md:p-8 rounded-3xl shadow-2xl">
                <h2 class="text-2xl font-bold text-brand-dark mb-6">تعديل بيانات البطاقة</h2>

                <form onsubmit="event.preventDefault(); saveChanges();" class="space-y-4">

                    <!-- Name Field -->
                    <div>
                        <label for="name_edit" class="block text-sm font-medium text-gray-700 mb-1">الاسم الكامل</label>
                        <input type="text" id="name_edit" name="name" value="فيصل بن احمد الغزاوي" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange">
                    </div>

                    <!-- Title Field -->
                    <div>
                        <label for="title_edit" class="block text-sm font-medium text-gray-700 mb-1">المسمى الوظيفي</label>
                        <input type="text" id="title_edit" name="title" value="إمام وخطيب المسجد الحرام" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange">
                    </div>

                    <!-- Year Range Field -->
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label for="start_year_edit" class="block text-sm font-medium text-gray-700 mb-1">سنة البدء (هـ)</label>
                            <input type="number" id="start_year_edit" name="start_year" value="1445" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange">
                        </div>
                        <div class="w-1/2">
                            <label for="end_year_edit" class="block text-sm font-medium text-gray-700 mb-1">سنة الانتهاء (هـ)</label>
                            <input type="number" id="end_year_edit" name="end_year" value="1447" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-brand-orange focus:border-brand-orange">
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label for="photo_edit" class="block text-sm font-medium text-gray-700 mb-1">تحديث الصورة</label>
                        <input type="file" id="photo_edit" name="photo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-xl file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-200 hover:file:bg-gray-300">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-brand-orange text-white text-xl font-bold py-3 rounded-xl shadow-lg hover:bg-orange-600 transition-all mt-6">
                        حفظ التعديلات
                    </button>

                    <!-- Button for navigating to another page -->
                    <button type="button" onclick="window.location.href='{{route('cartmp')}}'" class="w-full bg-brand-orange text-white text-xl font-bold py-3 rounded-xl shadow-lg hover:bg-orange-600 transition-all mt-6">
                        اختيار قالب اخرى
                    </button>

                </form>

                <script>
                    function saveChanges() {
                        // Logic for saving changes (e.g., sending data to the server)
                        // After saving, redirect to the appropriate page
                        window.location.href = '{{route('Digital_id')}}'; // Replace with your route for saving
                    }
                </script>



                {{-- <div class="mt-6 pt-4 border-t border-gray-100">
                    <button onclick="navigate('my_cards_gallery.html')" class="text-brand-orange hover:text-orange-600 font-semibold text-sm">عرض كل بطاقاتي</button>
                </div> --}}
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
