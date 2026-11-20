<?php
$pageTitle = 'Editează echipament · Atelier';
$pageSection = 'Echipamente / Editează';
require __DIR__ . '/../components/nav.view.php';
$isEditing = true;
?>
<div class="mb-8">
    <a href="/equipments/<?= rawurlencode((string) $equipment->id) ?>" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-muted transition hover:text-ink">
        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="m14.5 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Înapoi la detalii
    </a>
    <div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.16em] text-terracotta">Actualizare inventar</p>
        <h1 class="text-3xl font-semibold tracking-tight sm:text-[2.1rem]">Editează echipamentul</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-muted">Actualizează informațiile despre <?= e($equipment->name) ?>.</p>
    </div>
</div>
<?php require __DIR__ . '/../components/equipment-form.view.php'; ?>
<?php require __DIR__ . '/../components/footer.view.php'; ?>
