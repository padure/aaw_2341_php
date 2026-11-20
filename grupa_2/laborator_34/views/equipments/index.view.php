<?php
$pageTitle = 'Echipamente · Atelier';
$pageSection = 'Echipamente';
require __DIR__ . '/../components/nav.view.php';
$totalUnits = 0;
foreach ($equipments as $item) {
    $totalUnits += (int) $item->quantity;
}
?>
<section class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.16em] text-terracotta">Resursele laboratorului</p>
        <h1 class="text-3xl font-semibold tracking-tight sm:text-[2.1rem]">Echipamente</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Consultă și gestionează echipamentele înregistrate în inventar.</p>
    </div>
    <div class="flex flex-col gap-3 self-start sm:flex-row sm:flex-wrap sm:items-center sm:self-auto">
        <a href="/equipments/report/pdf" class="inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-white px-4 py-3 text-sm font-semibold text-[#51524b] shadow-sm transition hover:bg-[#f8f6f2]">
            <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M14 3v6h6M8 14h8m-8 3h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            Descarcă raport PDF
        </a>
        <form action="/equipments/report/email" method="post" class="flex flex-col gap-2 sm:flex-row">
            <label class="sr-only" for="report-email">Adresa de email pentru raport</label>
            <input id="report-email" name="email" type="email" required autocomplete="email" placeholder="Adresa de email" class="min-w-0 rounded-xl border border-line bg-white px-3 py-2.5 text-sm placeholder:text-[#aaa79f] focus:border-terracotta focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10 sm:w-48">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-white px-4 py-3 text-sm font-semibold text-[#51524b] shadow-sm transition hover:bg-[#f8f6f2]">
                Trimite pe email
            </button>
        </form>
        <a href="/equipments/create" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#b85e40] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#a95034]">
            <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Adaugă echipament
        </a>
    </div>
</section>

<?php if (!empty($reportEmailSent)): ?>
    <div role="status" class="mb-6 rounded-xl border border-[#d1dfd0] bg-[#edf4eb] px-4 py-3 text-sm font-medium text-[#56745c]">
        Raportul a fost trimis cu succes.
    </div>
<?php endif; ?>

<section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <article class="rounded-2xl border border-line bg-white p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-muted">Înregistrări</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight"><?= count($equipments) ?></p>
            </div>
            <span class="grid size-10 place-items-center rounded-xl bg-[#f7e9e1] text-terracotta">
                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 9h8M8 13h8M8 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
        </div>
        <p class="mt-3 text-xs text-muted">tipuri de echipamente în catalog</p>
    </article>
    <article class="rounded-2xl border border-line bg-white p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-muted">Bucăți în inventar</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight"><?= $totalUnits ?></p>
            </div>
            <span class="grid size-10 place-items-center rounded-xl bg-[#e9eee7] text-sage">
                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v8.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
            </span>
        </div>
        <p class="mt-3 text-xs text-muted">totalul cantităților înregistrate</p>
    </article>
    <article class="rounded-2xl border border-line bg-white p-5 sm:col-span-2 xl:col-span-1">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-muted">Categorii</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight"><?= count($equipments->pluck('category')->filter()->unique()) ?></p>
            </div>
            <span class="grid size-10 place-items-center rounded-xl bg-[#f3eee1] text-[#927d48]">
                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l9 9-7 7-9-9V5.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="7.5" cy="7.5" r="1" fill="currentColor"/></svg>
            </span>
        </div>
        <p class="mt-3 text-xs text-muted">grupate după tipul resursei</p>
    </article>
</section>

<section class="overflow-hidden rounded-2xl border border-line bg-white">
    <div class="flex flex-col gap-4 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <h2 class="font-semibold">Lista echipamentelor</h2>
            <p class="mt-1 text-xs text-muted">Toate resursele introduse în inventar.</p>
        </div>
        <label class="relative block w-full sm:max-w-xs">
            <span class="sr-only">Caută în inventar</span>
            <svg viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 size-[18px] -translate-y-1/2 text-[#a2a198]" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <input data-equipment-search type="search" placeholder="Caută după nume, cod sau categorie..." class="w-full rounded-xl border border-line bg-[#fdfcfb] py-2.5 pl-10 pr-3 text-sm placeholder:text-[#aaa79f] focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
        </label>
    </div>

    <?php if (count($equipments) > 0): ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-[#fbfaf8] text-[11px] font-semibold uppercase tracking-[.12em] text-[#92928a]">
                    <tr>
                        <th class="px-6 py-3.5">Echipament</th>
                        <th class="px-5 py-3.5">Categorie</th>
                        <th class="px-5 py-3.5">Cantitate</th>
                        <th class="px-5 py-3.5">Stare</th>
                        <th class="px-5 py-3.5 text-right">Acțiuni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php foreach ($equipments as $equipment): ?>
                        <?php
                        $status = (string) ($equipment->status ?? '');
                        $statusClass = in_array($status, ['Disponibil', 'Funcțional', 'Functional', 'În uz'], true)
                            ? 'bg-[#eaf1e9] text-[#56745c]'
                            : (in_array($status, ['În mentenanță', 'În service', 'Service'], true)
                                ? 'bg-[#fbf0dc] text-[#9b7635]'
                                : 'bg-[#f1efeb] text-[#77766f]');
                        $searchText = implode(' ', [
                            $equipment->name ?? '',
                            $equipment->inventory_code ?? '',
                            $equipment->category ?? '',
                            $status
                        ]);
                        ?>
                        <tr data-equipment-row data-search="<?= e($searchText) ?>" class="transition hover:bg-[#fdfbf8]">
                            <td class="px-6 py-4">
                                <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>" class="group flex items-center gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#f7f4ee] text-[#8b806b]">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-[19px]" aria-hidden="true"><rect x="4" y="4" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 20h8m-4-4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold group-hover:text-[#a95135]"><?= e($equipment->name) ?></span>
                                        <span class="mt-1 block text-xs text-muted">Cod: <?= e($equipment->inventory_code) ?></span>
                                    </span>
                                </a>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#686a64]"><?= e($equipment->category) ?></td>
                            <td class="px-5 py-4 text-sm font-medium"><?= (int) $equipment->quantity ?> <span class="font-normal text-muted">buc.</span></td>
                            <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium <?= $statusClass ?>"><?= e($status !== '' ? $status : 'Nespecificată') ?></span></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-1">
                                    <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>" class="grid size-9 place-items-center rounded-lg text-muted transition hover:bg-[#f5f2ed] hover:text-ink" aria-label="Vezi detalii pentru <?= e($equipment->name) ?>" title="Vezi detalii">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M2.8 12s3.3-6 9.2-6 9.2 6 9.2 6-3.3 6-9.2 6-9.2-6-9.2-6Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>
                                    </a>
                                    <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>/edit" class="grid size-9 place-items-center rounded-lg text-muted transition hover:bg-[#f5f2ed] hover:text-ink" aria-label="Editează <?= e($equipment->name) ?>" title="Editează">
                                        <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="m14 5 5 5M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div data-search-empty hidden class="border-t border-line px-6 py-10 text-center">
            <p class="font-medium">Nu am găsit echipamente potrivite.</p>
            <p class="mt-1 text-sm text-muted">Încearcă un alt nume, cod de inventar sau categorie.</p>
        </div>
    <?php else: ?>
        <div class="px-6 py-16 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#f7f4ee] text-[#8b806b]">
                <svg viewBox="0 0 24 24" fill="none" class="size-7" aria-hidden="true"><rect x="4" y="4" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 20h8m-4-4v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </span>
            <h3 class="mt-4 text-base font-semibold">Inventarul este pregătit pentru primul echipament</h3>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">Adaugă o resursă și vei putea urmări rapid categoria, cantitatea și starea acesteia.</p>
            <a href="/equipments/create" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#b85e40] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a95034]">Adaugă primul echipament</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../components/footer.view.php'; ?>
