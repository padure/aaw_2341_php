<?php
$equipment = $equipment ?? null;
$value = static function (string $field, $default = '') use ($equipment): string {
    return e($equipment ? ($equipment->{$field} ?? $default) : $default);
};
$currentStatus = $equipment ? (string) ($equipment->status ?? '') : 'Disponibil';
$statuses = ['Disponibil', 'În mentenanță', 'Retras'];
if ($currentStatus !== '' && !in_array($currentStatus, $statuses, true)) {
    $statuses[] = $currentStatus;
}
?>
<form action="<?= $isEditing ? '/equipments/' . rawurlencode((string) $equipment->id) : '/equipments' ?>" method="post" class="space-y-7">
    <?php if ($isEditing): ?>
        <input type="hidden" name="_METHOD" value="PUT">
    <?php endif; ?>

    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <div class="mb-6">
            <h2 class="text-base font-semibold">Identificare</h2>
            <p class="mt-1 text-sm text-muted">Informațiile folosite pentru recunoașterea echipamentului.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Denumire echipament <span class="text-terracotta">*</span></span>
                <input name="name" type="text" required maxlength="180" value="<?= $value('name') ?>" placeholder="ex. Laptop Lenovo ThinkPad" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm placeholder:text-[#b6b3ab] focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Cod de inventar <span class="text-terracotta">*</span></span>
                <input name="inventory_code" type="text" required maxlength="80" value="<?= $value('inventory_code') ?>" placeholder="ex. LAB-IT-024" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm placeholder:text-[#b6b3ab] focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Categorie <span class="text-terracotta">*</span></span>
                <input name="category" type="text" required maxlength="100" value="<?= $value('category') ?>" placeholder="ex. Laptop, periferice, rețea" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm placeholder:text-[#b6b3ab] focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Stare</span>
                <select name="status" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm text-ink focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= e($status) ?>" <?= $currentStatus === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
    </section>

    <section class="rounded-2xl border border-line bg-white p-5 sm:p-7">
        <div class="mb-6">
            <h2 class="text-base font-semibold">Detalii de achiziție</h2>
            <p class="mt-1 text-sm text-muted">Completează cantitatea și informațiile de achiziție disponibile.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Cantitate <span class="text-terracotta">*</span></span>
                <input name="quantity" type="number" min="0" step="1" required value="<?= $value('quantity', '1') ?>" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-medium">Preț unitar (lei)</span>
                <input name="unit_price" type="number" min="0" step="0.01" value="<?= $value('unit_price') ?>" placeholder="0,00" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm placeholder:text-[#b6b3ab] focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10">
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-2 block text-sm font-medium">Data achiziției</span>
                <input name="purchase_date" type="date" value="<?= e($equipment && $equipment->purchase_date ? substr((string) $equipment->purchase_date, 0, 10) : '') ?>" class="w-full rounded-xl border border-line bg-[#fdfcfb] px-3.5 py-3 text-sm text-ink focus:border-terracotta focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#c66d4e]/10 sm:max-w-[calc(50%-10px)]">
            </label>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="<?= $isEditing ? '/equipments/' . rawurlencode((string) $equipment->id) : '/equipments' ?>" class="inline-flex items-center justify-center rounded-xl border border-line bg-white px-5 py-3 text-sm font-medium text-[#686a64] transition hover:bg-[#f8f6f2]">Anulează</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#b85e40] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#a95034]">
            <svg viewBox="0 0 24 24" fill="none" class="size-4" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <?= $isEditing ? 'Salvează modificările' : 'Înregistrează echipamentul' ?>
        </button>
    </div>
</form>
