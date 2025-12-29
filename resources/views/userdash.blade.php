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

    <style>
        /* Custom Styling */
        .button {
            background-color: #FF7235;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            margin: 5px;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #e75a29;
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-[#F8F2E4] min-h-screen flex flex-col font-sans text-[#333333]">
    <!-- Header Section -->
    {{-- <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex justify-between items-center"> --}}
        <header class="w-full max-w-6xl mx-auto p-4 md:p-6 flex flex-col-reverse md:flex-row-reverse justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <h1 class="text-xl font-bold text-gray-800">مرحبًا، فيصل بن أحمد الغزوي</h1>
        </div>

        <!-- Logo Area -->
        <div class="flex items-center gap-2">
            <span class="text-3xl font-black tracking-tighter">بطاقاتي</span>
            <div class="w-10 h-10 md:w-12 md:h-12 text-black">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Main Content Section -->
    <main class="flex-grow flex flex-col items-center justify-center p-4 gap-8">
        <div class="w-full max-w-6xl p-4">
            <!-- Card 1 -->
            <div class="flex items-center gap-4 mb-4 p-4 bg-white rounded-lg shadow-md">
                <img src="https://i.pravatar.cc/300?img=11" alt="Profile Picture" class="profile-pic">
                <div class="flex flex-col">
                    <div class="text-lg font-bold text-gray-800">بطاقة 1</div>
                    <div class="text-gray-500">تفاصيل البطاقة 1</div>
                </div>
                <div class="ml-auto flex gap-4">
                    <button class="button">تنزيل</button>
                    <button class="button">تعديل</button>
                    <button class="button">حذف</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="flex items-center gap-4 mb-4 p-4 bg-white rounded-lg shadow-md">
                <img src="https://i.pravatar.cc/300?img=12" alt="Profile Picture" class="profile-pic">
                <div class="flex flex-col">
                    <div class="text-lg font-bold text-gray-800">بطاقة 2</div>
                    <div class="text-gray-500">تفاصيل البطاقة 2</div>
                </div>
                <div class="ml-auto flex gap-4">
                    <button class="button">تنزيل</button>
                    <button class="button">تعديل</button>
                    <button class="button">حذف</button>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="flex items-center gap-4 mb-4 p-4 bg-white rounded-lg shadow-md">
                <img src="https://i.pravatar.cc/300?img=13" alt="Profile Picture" class="profile-pic">
                <div class="flex flex-col">
                    <div class="text-lg font-bold text-gray-800">بطاقة 3</div>
                    <div class="text-gray-500">تفاصيل البطاقة 3</div>
                </div>
                <div class="ml-auto flex gap-4">
                    <button class="button">تنزيل</button>
                    <button class="button">تعديل</button>
                    <button class="button">حذف</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="w-full border-t border-[#FF7235]/30 mt-8 py-4 bg-[#F1F1F1]">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center gap-4">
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
