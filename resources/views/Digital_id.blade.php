<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بطاقاتي - My Cards</title>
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

        // --- JavaScript for button actions (using a custom message box instead of alert) ---
        function downloadCard() {
            // In a real application, this would trigger a server-side PDF/PNG generation.
            showMessage("تم طلب تنزيل البطاقة بنجاح!", "success");
        }

        function createNewCard() {
            // In a full multi-page application, this would navigate to the creation form.
            showMessage("جارٍ الانتقال لإنشاء بطاقة جديدة...", "info");
        }

        function showMessage(message, type) {
            const messageBox = document.getElementById('message-box');
            messageBox.textContent = message;

            // Set colors based on type
            let bgColor = 'bg-green-500';
            if (type === 'info') bgColor = 'bg-blue-500';
            if (type === 'error') bgColor = 'bg-red-500';
            if (type === 'success') bgColor = 'bg-green-600'; // Adjusted for better visibility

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

    <!-- Global Message Box (used instead of alert()) -->
    <div id="message-box" class="fixed top-4 left-1/2 transform -translate-x-1/2 p-3 rounded-xl shadow-lg text-white font-bold opacity-0 transition-opacity duration-300 z-50"></div>

    <!-- Header -->
    {{-- <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row justify-between items-center gap-4"> --}}
        <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">

        <!-- Welcome Message -->
        {{-- <div class="border-2 border-brand-orange rounded-full px-8 py-2 bg-white/50 backdrop-blur-sm shadow-sm">
            <h1 class="text-lg md:text-xl font-bold text-gray-800">
                مرحبًا، فيصل بن احمد الغزاوي
            </h1>
        </div> --}}

        <!-- Logo Area -->
        <div class="flex items-center gap-2">
            <span class="text-3xl font-black tracking-tighter">بطاقاتي</span>
            <!-- Logo Icon (SVG placeholder) -->
            <div class="w-10 h-10 md:w-12 md:h-12 text-black">
               <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center justify-center p-4 gap-8">
        <div class="w-full md:w-1/2 text-center md:text-right animate-fade-in-up"> <!-- إضافة الأنميشن هنا -->

                <h1 class="text-4xl md:text-5xl font-extrabold text-brand-dark leading-tight mb-4">
                   شكـــــــــــرًا لاختيارك موقع بطاقاتي
                </h1>
                <p class="text-lg text-gray-600 mb-8">
                   احدى المواقع التابعة لدى شركة زياد علي القابضة،ودمتم في رعاية الله.
                </p>



        {{-- <!-- The Card -->
        <div class="relative w-full max-w-[320px] h-[520px] bg-white rounded-3xl shadow-2xl overflow-hidden transform hover:scale-[1.01] transition-transform duration-300">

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

        <!-- Action Buttons -->
        <div class="flex flex-col md:flex-row gap-4 w-full max-w-2xl justify-center mt-4">

            <!-- Download Button -->
            <button onclick="downloadCard()" class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-lg hover:bg-orange-600 hover:shadow-xl transition-all flex items-center justify-center gap-2 min-w-[200px]">
                <span>تنزيل البطاقة</span>
            </button> --}}

            <!-- Create Another Button -->
            <form action="{{route('registr')}}" method="get">
                    <button type="submit" class="bg-brand-orange text-white text-xl font-bold py-3 px-12 rounded-full shadow-lg hover:bg-orange-600 hover:shadow-xl transition-all flex items-center justify-center gap-2 min-w-[200px]">
                      اصنع بطاقة اخرى
                    </button>
            </form>
        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-brand-orange/30 mt-8 py-4">
        <div class="max-w-6xl mx-auto px-4 flex flex-col-reverse md:flex-row justify-between items-center gap-4">

            <!-- Social Icons -->
            <div class="flex gap-6 text-2xl text-gray-600">
                <a href="https://github.com/Ziyad0-Ali" class="hover:text-black transition-colors"><i class="fa-brands fa-github"></i></a>
                <a href="https://www.youtube.com/watch?v=B6Ni6rSW_Nk" class="text-red-600 hover:text-red-700 transition-colors"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.linkedin.com/" class="text-blue-600 hover:text-blue-700 transition-colors"><i class="fa-brands fa-linkedin"></i></a>
            </div>

            <!-- Copyright -->
            <div class="text-gray-600 font-medium text-sm md:text-base">
                جميع الحقوق محفوظة لدى شركة زياد علي القابضة @
            </div>
        </div>
    </footer>

</body>
</html>
