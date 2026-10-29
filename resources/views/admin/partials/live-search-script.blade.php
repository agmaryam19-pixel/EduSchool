<script>
    document.querySelectorAll('[data-live-search]').forEach(function (form) {
        const input = form.querySelector('input[name="q"]');
        const results = document.querySelector(form.dataset.searchResults);
        const queryLabel = document.getElementById('search-query-label');
        const clearButton = form.querySelector('[data-clear-search]');
        let timer;
        let request;

        if (!input || !results) {
            return;
        }

        function updateClearButton() {
            if (clearButton) {
                clearButton.classList.toggle('hidden', input.value.trim() === '');
            }
        }

        updateClearButton();

        function search() {
            const term = input.value.trim();

            if (form.dataset.liveSearch === 'dashboard' && term === '') {
                if (request) {
                    request.abort();
                }
                results.innerHTML = '';
                results.classList.add('hidden');
                return;
            }

            const url = new URL(form.action);
            url.searchParams.set('q', term);

            if (queryLabel) {
                queryLabel.textContent = term ? 'Recherche : ' + term : 'Recherche vide';
            }

            if (request) {
                request.abort();
            }
            request = new AbortController();
            results.setAttribute('aria-busy', 'true');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: request.signal
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('La recherche a echoue.');
                    }
                    return response.text();
                })
                .then(function (html) {
                    results.innerHTML = html;
                    results.classList.remove('hidden');
                    if (form.dataset.liveSearch === 'page') {
                        window.history.replaceState({}, '', url);
                    }
                })
                .catch(function (error) {
                    if (error.name !== 'AbortError') {
                        results.innerHTML = '<p class="rounded-xl border border-[#f0d8d4] bg-white p-4 text-sm text-[#b6534d]">Impossible de charger les resultats. Reessayez.</p>';
                        results.classList.remove('hidden');
                    }
                })
                .finally(function () {
                    results.removeAttribute('aria-busy');
                });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(timer);
            search();
        });

        if (clearButton) {
            clearButton.addEventListener('click', function () {
                input.value = '';
                updateClearButton();
                search();
                input.focus();
            });
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            updateClearButton();
            if (input.value.trim() === '') {
                search();
                return;
            }
            timer = setTimeout(search, 300);
        });
    });
</script>

