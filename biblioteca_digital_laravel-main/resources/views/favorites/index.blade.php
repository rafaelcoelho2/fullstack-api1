<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Favoritos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow mb-8">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600">📚 Biblioteca Digital</h1>
            <div class="flex gap-4 items-center">
                <a href="{{ route('books.search') }}" class="text-gray-600 hover:text-indigo-600">Buscar</a>
                <a href="{{ route('favorites.index') }}" class="text-gray-600 hover:text-indigo-600">Favoritos</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-600 hover:text-red-500">Sair</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">Meus Favoritos</h2>

        {{-- Mensagem de sucesso --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($favorites->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($favorites as $book)
                <div class="bg-white rounded shadow p-4 flex flex-col items-center text-center">

                    @if($book->cover_url && !str_contains($book->cover_url, 'id/-M'))
                        <img src="{{ $book->cover_url }}"
                             class="w-24 h-36 object-cover rounded mb-3">
                    @else
                        <div class="w-24 h-36 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-400 text-sm">
                            Sem capa
                        </div>
                    @endif

                    <h3 class="font-semibold text-sm text-gray-800 mb-1">{{ Str::limit($book->title, 50) }}</h3>
                    <p class="text-xs text-gray-500 mb-1">{{ $book->author ?? 'Autor desconhecido' }}</p>
                    <p class="text-xs text-gray-400 mb-3">{{ $book->year ?? '' }}</p>

                    <form method="POST" action="{{ route('favorites.destroy', $book->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-400 text-white text-xs px-4 py-1 rounded hover:bg-red-500">
                            🗑 Remover
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-400 text-lg mb-4">Você ainda não tem favoritos.</p>
                <a href="{{ route('books.search') }}" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    Buscar livros
                </a>
            </div>
        @endif

    </div>
</body>
</html>