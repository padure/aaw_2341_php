<!DOCTYPE html><!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creează un director</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="border-b border-emerald-900/20 bg-emerald-950 text-white">
        <div class="mx-auto flex max-w-5xl items-center px-5 py-4">
            <span class="text-sm font-semibold tracking-wide">GALERIE</span>
            <span class="mx-3 text-emerald-400" aria-hidden="true">/</span>
            <span class="text-sm text-emerald-100">Administrare directoare</span>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-5 py-12 sm:py-16">
        <div class="mx-auto max-w-xl">
            <p class="mb-2 text-sm font-semibold text-emerald-800">SPAȚIU DE LUCRU</p>
            <h1 class="text-3xl font-bold sm:text-4xl">Creează un director</h1>
            <p class="mt-3 text-slate-600">
                Alege un nume pentru noul director din galerie.
            </p>

            <section class="mt-8 border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form action="" method="post">
                    <div>
                        <label for="nume" class="mb-2 block text-sm font-semibold">
                            Numele directorului
                        </label>
                        <input
                            type="text"
                            name="nume"
                            id="nume"
                            placeholder="ex. vacanta-2026"
                            required
                            autocomplete="off"
                            class="w-full border border-slate-300 bg-white px-3 py-3 outline-none transition focus:border-emerald-700 focus:ring-2 focus:ring-emerald-700/20"
                        >
                        <p class="mt-2 text-sm text-slate-500">
                            Folosește un nume scurt, fără caractere speciale.
                        </p>
                    </div>

                    <div class="mt-6 border-l-2 border-emerald-700 bg-emerald-50 px-4 py-3">
                        <p class="text-xs font-semibold uppercase text-emerald-900">
                            Locația directorului
                        </p>
                        <p class="mt-1 break-all font-mono text-sm text-slate-700">
                            imagini/galerie/
                        </p>
                    </div>

                    <div class="mt-7 flex items-center justify-between gap-4">
                        <a href="index.php" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                            Înapoi
                        </a>
                        <button
                            type="submit"
                            class="bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2"
                        >
                            Creează directorul
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creare</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="m-auto mt-6 p-2 w-1/3 border border-gray-400">
        <h4 class="font-bold text-center">Creare directoriu</h4>
        <form action="" method="post">
            <div class="mb-4">
                <label for="nume">Nume</label>
                <input type="text" name="nume" id="nume" class="p-2 border border-gray-400 w-full">
            </div>
            <button type="submit" class="p-1 bg-gray-400 text-white">Creare</button>
        </form>
    </div>
</body>
</html>