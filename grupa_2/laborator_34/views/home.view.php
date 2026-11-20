<?php
$pageTitle = 'Prezentare · Atelier';
$pageSection = 'Prezentare';
require __DIR__ . '/components/nav.view.php';
$equipments = $equipments ?? collect();
$equipmentCount = count($equipments);
$unitCount = 0;
$inventoryValue = 0;
$serviceCount = 0;
$latestEquipments = $equipments->take(5);
foreach ($equipments as $equipment) {
    $unitCount += (int) $equipment->quantity;
    $inventoryValue += (float) $equipment->unit_price * (int) $equipment->quantity;
    if (in_array((string) $equipment->status, ['În mentenanță', 'În service', 'Service'], true)) {
        $serviceCount++;
    }
}
?>
<section class="relative mb-8 overflow-hidden rounded-[28px] bg-[#eee8dc] px-6 py-8 sm:px-9 sm:py-10 lg:px-11">
    <div class="relative z-10 max-w-2xl">
        <p class="mb-3 text-xs font-semibold uppercase tracking-[.18em] text-[#9b684d]">Bun venit în spațiul tău</p>
        <h1 class="max-w-xl text-3xl font-semibold leading-tight tracking-tight text-[#34352f] sm:text-[2.65rem]">Un laborator bine organizat începe cu o evidență clară.</h1>
        <p class="mt-4 max-w-lg text-sm leading-6 text-[#73736a] sm:text-base">Urmărește echipamentele, actualizează informațiile și păstrează resursele la îndemână.</p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="/equipments/create" class="inline-flex items-center gap-2 rounded-xl bg-[#b85e40] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#a95034]">
                <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Înregistrează echipament
            </a>
            <a href="/equipments" class="inline-flex items-center gap-2 rounded-xl border border-[#d9d2c5] bg-white/70 px-4 py-3 text-sm font-semibold text-[#51524b] transition hover:bg-white">
                Vezi inventarul
                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
    <div class="pointer-events-none absolute -right-10 -top-20 hidden size-[360px] rounded-full border border-white/50 lg:block"></div>
    <div class="pointer-events-none absolute -right-2 -top-12 hidden size-[280px] rounded-full border border-white/50 lg:block"></div>
    <div class="pointer-events-none absolute right-20 top-16 hidden size-24 rounded-[30px] bg-[#d6b49b]/40 rotate-12 lg:block"></div>
</section>

<section class="mb-8">
    <div class="mb-4 flex items-end justify-between">
        <div>
            <h2 class="text-lg font-semibold tracking-tight">Privire de ansamblu</h2>
            <p class="mt-1 text-sm text-muted">Situația actuală a resurselor din laborator.</p>
        </div>
        <a href="/equipments" class="hidden text-sm font-medium text-[#a95135] hover:text-[#873d27] sm:inline-flex sm:items-center sm:gap-1">
            Deschide inventarul <span aria-hidden="true">→</span>
        </a>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-line bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted">Tipuri înregistrate</span>
                <span class="grid size-9 place-items-center rounded-xl bg-[#f7e9e1] text-terracotta"><svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 9h8M8 13h8M8 17h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            </div>
            <p class="mt-4 text-3xl font-semibold tracking-tight"><?= $equipmentCount ?></p>
            <p class="mt-1 text-xs text-muted">în catalogul de echipamente</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted">Bucăți în total</span>
                <span class="grid size-9 place-items-center rounded-xl bg-[#e9eee7] text-sage"><svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m4.5 7.7 7.5 4.2 7.5-4.2M12 12v8.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
            </div>
            <p class="mt-4 text-3xl font-semibold tracking-tight"><?= $unitCount ?></p>
            <p class="mt-1 text-xs text-muted">resurse numărate în inventar</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted">În mentenanță</span>
                <span class="grid size-9 place-items-center rounded-xl bg-[#fbf0dc] text-[#9b7635]"><svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M14 6.5a5 5 0 0 0-6.5 6.5L4 16.5 7.5 20l3.5-3.5a5 5 0 0 0 6.5-6.5l-3 3-3-3 2.5-3.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
            </div>
            <p class="mt-4 text-3xl font-semibold tracking-tight"><?= $serviceCount ?></p>
            <p class="mt-1 text-xs text-muted">înregistrări marcate pentru service</p>
        </article>
        <article class="rounded-2xl border border-line bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted">Valoare estimată</span>
                <span class="grid size-9 place-items-center rounded-xl bg-[#f3eee1] text-[#927d48]"><svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M12 3v18m5-13H9.5a3 3 0 0 0 0 6h5a3 3 0 0 1 0 6H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
            </div>
            <p class="mt-4 text-2xl font-semibold tracking-tight"><?= number_format($inventoryValue, 2, ',', '.') ?> <span class="text-sm font-medium text-muted">lei</span></p>
            <p class="mt-1 text-xs text-muted">calculată din datele disponibile</p>
        </article>
    </div>
</section>

<section class="grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(270px,.8fr)]">
    <div class="overflow-hidden rounded-2xl border border-line bg-white">
        <div class="flex items-center justify-between border-b border-line px-5 py-4 sm:px-6">
            <div>
                <h2 class="font-semibold">Adăugate recent</h2>
                <p class="mt-1 text-xs text-muted">Ultimele echipamente din evidență.</p>
            </div>
            <a href="/equipments" class="text-sm font-medium text-[#a95135] hover:text-[#873d27]">Vezi toate</a>
        </div>
        <?php if ($latestEquipments->isEmpty()): ?>
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-medium">Încă nu există echipamente.</p>
                <p class="mt-1 text-sm text-muted">Adaugă prima resursă pentru a începe evidența.</p>
            </div>
        <?php else: ?>
            <ul class="divide-y divide-line">
                <?php foreach ($latestEquipments as $equipment): ?>
                    <li>
                        <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>" class="flex items-center gap-3 px-5 py-4 transition hover:bg-[#fdfbf8] sm:px-6">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#f7f4ee] text-[#8b806b]"><svg viewBox="0 0 24 24" fill="none" class="size-[19px]" aria-hidden="true"><rect x="4" y="4" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 20h8m-4-4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold"><?= e($equipment->name) ?></span>
                                <span class="mt-1 block truncate text-xs text-muted"><?= e($equipment->category) ?> <span class="px-1">·</span> <?= e($equipment->inventory_code) ?></span>
                            </span>
                            <span class="shrink-0 text-right">
                                <span class="block text-sm font-medium"><?= (int) $equipment->quantity ?> buc.</span>
                                <span class="mt-1 block text-xs text-muted"><?= e($equipment->status ?: 'Fără stare') ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <aside class="rounded-2xl border border-line bg-white p-5 sm:p-6">
        <div class="flex size-10 items-center justify-center rounded-xl bg-[#f8eee8] text-terracotta">
            <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M12 3.5 14.6 9l5.9.9-4.3 4.2 1 5.9-5.2-2.8-5.2 2.8 1-5.9-4.3-4.2 5.9-.9L12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
        </div>
        <h2 class="mt-4 text-base font-semibold">Evidență fără bătăi de cap</h2>
        <p class="mt-2 text-sm leading-6 text-muted">Păstrează codurile de inventar consecvente și actualizează starea echipamentelor după fiecare verificare.</p>
        <a href="/equipments/create" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#a95135] hover:text-[#873d27]">Adaugă echipament <span aria-hidden="true">→</span></a>
        <div class="mt-6 border-t border-line pt-5">
            <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#92928a]">Pași rapizi</p>
            <ol class="mt-3 space-y-3 text-sm text-[#686a64]">
                <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full bg-[#f7f4ee] text-xs font-semibold text-[#8b806b]">1</span>Înregistrează echipamentul</li>
                <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full bg-[#f7f4ee] text-xs font-semibold text-[#8b806b]">2</span>Completează codul și categoria</li>
                <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full bg-[#f7f4ee] text-xs font-semibold text-[#8b806b]">3</span>Actualizează starea când e nevoie</li>
            </ol>
        </div>
    </aside>
</section>
<?php require __DIR__ . '/components/footer.view.php'; ?>
