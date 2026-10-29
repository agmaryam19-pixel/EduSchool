<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('page-description', 'Administration scolaire EduSchool.')">
    <title>@yield('page-title', 'Administration') | EduSchool</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#f6f1e7] font-['DM_Sans'] text-[#203b50] antialiased">
<div class="min-h-screen lg:pl-72">
    @include('admin.partials.sidebar')

    <div class="flex min-h-screen min-w-0 flex-col">
        <div class="min-w-0 flex-1">
            @yield('content')
        </div>
        <footer class="mx-auto mt-7 w-full max-w-7xl border-t border-[#e5dfd3] px-4 py-5 text-center text-xs text-[#8b96a1] sm:px-7 lg:px-10">
            EduSchool · Espace d’administration
        </footer>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const badges = document.querySelectorAll('[data-messages-unread-badge]');
        const counters = document.querySelectorAll('[data-messages-unread-count]');
        const alerts = document.querySelectorAll('[data-messages-unread-alert]');

        const updateUnreadCount = function (count) {
            const nombre = Number.isFinite(Number(count)) ? Number(count) : 0;

            badges.forEach(function (badge) {
                badge.textContent = nombre > 99 ? '99+' : String(nombre);
                badge.setAttribute('aria-label', nombre + ' message(s) non lu(s)');
                badge.classList.toggle('hidden', nombre === 0);
                badge.classList.toggle('inline-flex', nombre > 0);
            });

            counters.forEach(function (counter) {
                counter.textContent = String(nombre);
            });

            alerts.forEach(function (alert) {
                alert.classList.toggle('hidden', nombre === 0);
            });
        };

        const refreshUnreadCount = function () {
           fetch(@json(route('admin.messages.index')), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            })
                .then(function (response) {
                    return response.ok ? response.json() : null;
                })
                .then(function (data) {
                    if (data && typeof data.count !== 'undefined') {
                        updateUnreadCount(data.count);
                    }
                })
                .catch(function () {
                    // Le compteur sera actualisé au prochain chargement de page.
                });
        };

        window.setInterval(refreshUnreadCount, 30000);
    });
</script>
</body>
</html>
