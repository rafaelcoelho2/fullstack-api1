<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital</title>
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

        {{-- Mensagem de sucesso --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{-- Formulário de busca --}}
        <form method="GET" action="{{ route('books.search') }}" class="flex gap-2 mb-8">
            <input
                type="text"
                name="q"
                value="{{ $query ?? '' }}"
                placeholder="Buscar livros..."
                class="flex-1 border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
            >
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                Buscar
            </button>
        </form>

        {{-- Resultados --}}
        @if(count($books) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                <div class="bg-white rounded shadow p-4 flex flex-col items-center text-center">

                    @if(isset($book['cover_i']))
                        <img src="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] }}-M.jpg"
                             class="w-24 h-36 object-cover rounded mb-3">
                    @else
                        <div class="w-24 h-36 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-400 text-sm">
                            Sem capa
                        </div>
                    @endif

                    <h3 class="font-semibold text-sm text-gray-800 mb-1">{{ Str::limit($book['title'], 50) }}</h3>
                    <p class="text-xs text-gray-500 mb-1">{{ $book['author_name'][0] ?? 'Autor desconhecido' }}</p>
                    <p class="text-xs text-gray-400 mb-3">{{ $book['first_publish_year'] ?? '' }}</p>

                    <form method="POST" action="{{ route('favorites.store') }}">
                        @csrf
                        <input type="hidden" name="ol_key" value="{{ $book['key'] }}">
                        <input type="hidden" name="title" value="{{ $book['title'] }}">
                        <input type="hidden" name="author" value="{{ $book['author_name'][0] ?? '' }}">
                        <input type="hidden" name="year" value="{{ $book['first_publish_year'] ?? '' }}">
                        <input type="hidden" name="cover_url" value="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] ?? '' }}-M.jpg">
                        <button type="submit" class="bg-yellow-400 text-white text-xs px-4 py-1 rounded hover:bg-yellow-500">
                            ⭐ Favoritar
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        @elseif($query)
            <p class="text-gray-500 text-center">Nenhum livro encontrado para "{{ $query }}".</p>
        @else
            <p class="text-gray-400 text-center">Digite algo para buscar livros.</p>
        @endif

    </div>
</body>
</html>