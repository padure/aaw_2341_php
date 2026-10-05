<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionarea formularelor</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="w-2/3 m-auto p-2 mt-[4rem]">
        <h3 class="text-md font-bold text-center">Gestionarea datelor din formular</h3>
        <form action="procesare.php" method="post" class="m-auto w-1/3 p-4 bg-gray-50/100">
            <div class="mb-4">
                <label for="oras" class="font-bold">Nume oras</label>
                <input type="text" name="oras" id="oras" class="p-2 border border-gray-300 w-full">
            </div>
            <div class="mb-4">
                <label for="populatie" class="font-bold">Numar populatie</label>
                <input type="number" name="populatie" id="populatie" class="p-2 border border-gray-300 w-full">
            </div>
            <div class="mb-4">
                <label class="font-bold">Activitati</label>
                <div>
                    <label for="sport">Sport:</label>
                    <input type="radio" name="activitate" id="sport" value="Sport">
                </div>
                <div>
                    <label for="lectura">Lectura:</label>
                    <input type="radio" name="activitate" id="lectura" value="Lectura">
                </div>
                <div>
                    <label for="concerte">Concerte:</label>
                    <input type="radio" name="activitate" id="concerte" value="Concerte">
                </div>
            </div>
            <div class="mb-4">
                <label class="font-bold">Institutii de invatamant</label>
                <div>
                    <label for="universitate">Universitate:</label>
                    <input type="checkbox" name="educatie[]" id="universitate" value="Universitate">
                </div>
                <div>
                    <label for="colegii">Colegii:</label>
                    <input type="checkbox" name="educatie[]" id="colegii" value="Colegii">
                </div>
                <div>
                    <label for="scoli_profesionale">Scoli profesionale:</label>
                    <input type="checkbox" name="educatie[]" id="scoli_profesionale" value="Scoli profesionale">
                </div>
            </div>
            <button type="submit" 
            class="bg-gray-800 text-white p-1 px-5">
                Save
            </button>
        </form>
    </div>
</body>
</html>