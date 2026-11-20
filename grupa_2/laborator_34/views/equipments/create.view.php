<?php
$pageTitle = 'Adaugă echipament · Atelier';
$pageSection = 'Echipamente / Adaugă';
require __DIR__ . '/../components/nav.view.php';
$isEditing = false;
?>
<div class="mb-8">
    <a href="/equipments" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-muted transition hover:text-ink">
        <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="m14.5 18-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Înapoi la inventar
    </a>
    <div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[.16em] text-terracotta">Inventar nou</p>
        <h1 class="text-3xl font-semibold tracking-tight sm:text-[2.1rem]">Adaugă un echipament</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-muted">Înregistrează o resursă nouă pentru laborator. Câmpurile marcate cu <span class="text-terracotta">*</span> sunt obligatorii.</p>
    </div>
</div>
<?php require __DIR__ . '/../components/equipment-form.view.php'; ?>
<?php require __DIR__ . '/../components/footer.view.php'; ?>
