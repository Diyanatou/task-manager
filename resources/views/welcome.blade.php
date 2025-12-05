<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Task Manager</title>
</head>
<body class="bg-gradient-to-r from-blue-400 via-indigo-500 to-purple-600 h-screen flex items-center justify-center">
    <div class="bg-white bg-opacity-90 p-10 rounded-3xl shadow-2xl text-center max-w-lg mx-4">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-4">Bienvenue sur Task Manager !</h1>
        <p class="text-gray-600 mb-8">Organisez vos tâches, suivez votre progression et boostez votre productivité facilement.</p>
        
            <a href="{{ route('register') }}" 
               class="px-6 py-3 border-2 border-indigo-600 text-indigo-600 font-semibold rounded-xl shadow hover:bg-indigo-50 transition">
               Commencer
            </a>
        </div>
    </div>

</body>
</html>
