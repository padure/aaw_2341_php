        </main>
        <footer class="mx-auto flex max-w-[1440px] flex-col gap-1 border-t border-line px-5 py-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
            <span>Atelier <span class="px-1 text-[#c2beb5]">·</span> Evidența echipamentelor</span>
            <span>Un spațiu de lucru mai bine organizat.</span>
        </footer>
    </div>
</div>
<script>
    const sidebar = document.getElementById('sidebar');
    document.querySelector('[data-sidebar-open]')?.addEventListener('click', () => sidebar.classList.remove('hidden'));
    document.querySelector('[data-sidebar-close]')?.addEventListener('click', () => sidebar.classList.add('hidden'));

    const search = document.querySelector('[data-equipment-search]');
    if (search) {
        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('ro');
            document.querySelectorAll('[data-equipment-row]').forEach((row) => {
                row.hidden = !row.dataset.search.toLocaleLowerCase('ro').includes(query);
            });
            const emptySearch = document.querySelector('[data-search-empty]');
            if (emptySearch) {
                emptySearch.hidden = document.querySelectorAll('[data-equipment-row]:not([hidden])').length > 0;
            }
        });
    }

    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm('Sigur dorești să elimini acest echipament?')) {
                event.preventDefault();
            }
        });
    });
</script>
</body>
</html>
