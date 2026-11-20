<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isEquipmentSection = $currentPath === '/equipments' || strpos($currentPath, '/equipments/') === 0;

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#faf8f5">
    <title><?= e($pageTitle ?? 'Atelier · Inventar') ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-cream: #faf8f5;
            --color-ink: #292a27;
            --color-muted: #85867f;
            --color-terracotta: #c66d4e;
            --color-sage: #718777;
            --color-line: #ebe8e2;
        }
        @layer base {
            body { @apply bg-cream text-ink antialiased; }
            button, a, input, select, textarea { @apply focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta; }
        }
    </style>
</head>
<body class="min-h-screen">
<div class="min-h-screen">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-line bg-white px-5 py-6 lg:flex">
        <div class="mb-10 flex items-center justify-between px-2">
            <a href="/" class="flex items-center gap-3" aria-label="Atelier, pagina principală">
                <span class="grid size-10 place-items-center rounded-2xl bg-[#f7e9e1] text-terracotta">
                    <svg viewBox="0 0 24 24" fill="none" class="size-6" aria-hidden="true"><path d="M8 3h8M10 3v6l-5.5 9.2A1.8 1.8 0 0 0 6 21h12a1.8 1.8 0 0 0 1.5-2.8L14 9V3M8 14h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.5 16.5h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
                <span>
                    <span class="block text-base font-semibold tracking-tight">Atelier</span>
                    <span class="block text-xs text-muted">Laborator de informatică</span>
                </span>
            </a>
            <button type="button" class="rounded-lg p-2 text-muted hover:bg-cream lg:hidden" data-sidebar-close aria-label="Închide meniul">
                <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>

        <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[.18em] text-[#a2a198]">Spațiul tău</p>
        <nav class="space-y-1" aria-label="Navigare principală">
            <a href="/" class="<?= $currentPath === '/' ? 'bg-[#f8eee8] text-[#a95135]' : 'text-[#6e706b] hover:bg-cream hover:text-ink' ?> flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition">
                <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="m3.5 10 8.5-7 8.5 7v9.5a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1V10Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 20.5v-7h6v7" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                Prezentare
            </a>
            <a href="/equipments" class="<?= $isEquipmentSection ? 'bg-[#f8eee8] text-[#a95135]' : 'text-[#6e706b] hover:bg-cream hover:text-ink' ?> flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition">
                <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><rect x="3.5" y="4" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 21h8m-4-4v4M7.5 8h4m-4 3h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                Echipamente
                <span class="ml-auto size-1.5 rounded-full bg-[#d49a7e]"></span>
            </a>
        </nav>

        <div class="mt-auto rounded-2xl bg-[#f7f4ee] p-4">
            <div class="mb-2 flex size-8 items-center justify-center rounded-xl bg-white text-sage">
                <svg viewBox="0 0 24 24" fill="none" class="size-[18px]" aria-hidden="true"><path d="M12 3.5a8.5 8.5 0 1 0 8.5 8.5M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.5 3.5h4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <p class="text-sm font-semibold">Totul la locul lui.</p>
            <p class="mt-1 text-xs leading-5 text-muted">Ține evidența resurselor laboratorului într-un singur loc.</p>
        </div>
    </aside>

    <div class="lg:ml-64">
        <header class="sticky top-0 z-30 flex h-[68px] items-center justify-between border-b border-line bg-cream/90 px-5 backdrop-blur-md sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" data-sidebar-open class="grid size-9 place-items-center rounded-xl border border-line bg-white text-muted lg:hidden" aria-label="Deschide meniul">
                    <svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
                <p class="text-xs text-muted"><span class="hidden sm:inline">Laborator</span><span class="hidden px-2 sm:inline">/</span><span class="font-medium text-ink"><?= e($pageSection ?? 'Prezentare') ?></span></p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden items-center gap-2 rounded-full border border-line bg-white px-3 py-1.5 text-xs text-[#6e706b] sm:flex">
                    <span class="size-1.5 rounded-full bg-[#7c9b80]"></span>
                    Inventar actualizat
                </span>
                <span class="grid size-9 place-items-center rounded-full bg-[#e7e9df] text-xs font-semibold text-[#59695b]" aria-label="Responsabil laborator">RL</span>
            </div>
        </header>
        <main class="mx-auto w-full max-w-[1440px] px-5 py-8 sm:px-8 lg:px-10 lg:py-10">
