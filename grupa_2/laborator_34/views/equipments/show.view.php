<?php
$pageTitle = $equipment->name . ' · Atelier';
$pageSection = 'Echipamente / Detalii';
require __DIR__ . '/../components/nav.view.php';
$status = (string) ($equipment->status ?? '');
$statusClass = in_array($status, ['Disponibil', 'Funcțional', 'Functional', 'În uz'], true)
    ? 'bg-[#eaf1e9] text-[#56745c]'
    : (in_array($status, ['În mentenanță', 'În service', 'Service'], true)
        ? 'bg-[#fbf0dc] text-[#9b7635]'
        : 'bg-[#f1efeb] text-[#77766f]');
$purchaseDate = $equipment->purchase_date ? substr((string) $equipment->purchase_date, 0, 10) : '';
?>
<div class="mb-8">
    <a href="/equipments" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-muted transition hover:text-ink">
        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="m14.5 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Înapoi la inventar
    </a>
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex items-center gap-4">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-[#f7e9e1] text-terracotta">
                <svg viewBox="0 0 24 24" fill="none" class="size-7" aria-hidden="true"><rect x="4" y="4" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 20h8m-4-4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </span>
            <div>
                <p class="mb-1 text-xs font-semibold uppercase tracking-[.16em] text-terracotta">Fișă echipament</p>
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl"><?= e($equipment->name) ?></h1>
                <p class="mt-1 text-sm text-muted">Cod de inventar: <?= e($equipment->inventory_code) ?></p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>/edit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-white px-4 py-2.5 text-sm font-medium transition hover:bg-[#f8f6f2]">
                <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="m14 5 5 5M4 20l4.3-.9L19 8.4a2.1 2.1 0 0 0-3-3L5.3 16.1 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Editează
            </a>
            <form action="/equipments/<?= rawurlencode((string) $equipment->id) ?>" method="post" data-confirm-delete>
                <input type="hidden" name="_METHOD" value="DELETE">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#f1d8ce] bg-[#fffaf8] px-4 py-2.5 text-sm font-medium text-[#a95135] transition hover:bg-[#faeee8]">
                    <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M4.5 7h15m-13.5 0 .8 13h10.4L18 7M9 7V4h6v3m-5 4v5m4-5v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Elimină
                </button>
            </form>
        </div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-[minmax(0,1.5fr)_minmax(260px,.8fr)]">
    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <div class="mb-6 flex items-center justify-between border-b border-line pb-5">
            <div>
                <h2 class="font-semibold">Informații despre echipament</h2>
                <p class="mt-1 text-sm text-muted">Datele disponibile în registrul laboratorului.</p>
            </div>
            <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-medium <?= $statusClass ?>"><?= e($status !== '' ? $status : 'Nespecificată') ?></span>
        </div>
        <dl class="grid gap-x-8 sm:grid-cols-2">
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Denumire</dt>
                <dd class="mt-2 text-sm font-medium"><?= e($equipment->name) ?></dd>
            </div>
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Cod de inventar</dt>
                <dd class="mt-2 text-sm font-medium"><?= e($equipment->inventory_code) ?></dd>
            </div>
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Categorie</dt>
                <dd class="mt-2 text-sm font-medium"><?= e($equipment->category) ?></dd>
            </div>
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Cantitate înregistrată</dt>
                <dd class="mt-2 text-sm font-medium"><?= (int) $equipment->quantity ?> <span class="font-normal text-muted">bucăți</span></dd>
            </div>
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Preț unitar</dt>
                <dd class="mt-2 text-sm font-medium"><?= $equipment->unit_price !== null && $equipment->unit_price !== '' ? number_format((float) $equipment->unit_price, 2, ',', '.') . ' lei' : 'Nespecificat' ?></dd>
            </div>
            <div class="border-b border-line py-4">
                <dt class="text-xs font-medium uppercase tracking-wide text-muted">Data achiziției</dt>
                <dd class="mt-2 text-sm font-medium"><?= $purchaseDate !== '' ? e($purchaseDate) : 'Nespecificată' ?></dd>
            </div>
        </dl>
    </section>

    <aside class="space-y-5">
        <section class="rounded-2xl border border-line bg-white p-5 sm:p-6">
            <p class="text-sm font-semibold">Pe scurt</p>
            <div class="mt-4 rounded-xl bg-[#f8f6f2] p-4">
                <p class="text-xs text-muted">Valoare estimată</p>
                <p class="mt-1 text-2xl font-semibold tracking-tight"><?= $equipment->unit_price !== null && $equipment->unit_price !== '' ? number_format((float) $equipment->unit_price * (int) $equipment->quantity, 2, ',', '.') . ' lei' : '—' ?></p>
                <p class="mt-1 text-xs text-muted">preț unitar × cantitate</p>
            </div>
            <div class="mt-4 flex items-center justify-between border-b border-line py-3 text-sm">
                <span class="text-muted">Înregistrat</span>
                <span class="font-medium">#<?= e($equipment->id) ?></span>
            </div>
            <div class="flex items-center justify-between py-3 text-sm">
                <span class="text-muted">Stare actuală</span>
                <span class="font-medium"><?= e($status !== '' ? $status : 'Nespecificată') ?></span>
            </div>
        </section>
        <div class="rounded-2xl bg-[#e9eee7] p-5">
            <p class="text-sm font-semibold text-[#465d49]">Sfat pentru inventar</p>
            <p class="mt-2 text-sm leading-6 text-[#657467]">Păstrează codul de inventar vizibil pe echipament pentru o identificare mai rapidă.</p>
        </div>
    </aside>
</div>
<?php require __DIR__ . '/../components/footer.view.php'; ?>
