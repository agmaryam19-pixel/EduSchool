<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — EduSchool</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#f6f1e7] font-['DM_Sans'] text-[#203b50] antialiased">
    @yield('content')

    <footer class="mx-auto max-w-7xl px-4 pb-7 sm:px-7 lg:px-10">
        <div class="border-t border-[#e7e6e1] pt-4 text-center text-xs text-[#788492]">
            EduSchool · @yield('space-name')
        </div>
    </footer>
</body>
</html>
