@extends('admin.layout')

@section('title','Товары')

@section('content')
    <div class="bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Список товаров</h2>

        <div class="flex items-center justify-between mb-6">
            <div></div>
            <a href="{{ route('admin.gifts.create') }}" class="px-5 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                Создать товар
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $p)
                <div class="border border-gray-200 rounded-2xl p-4 bg-white shadow hover:shadow-lg transition flex flex-col">
                    <img src="{{ $p->image_url ?? 'https://via.placeholder.com/150?text=No+image' }}" alt="{{ $p->name }}" class="w-full h-40 object-cover rounded-xl mb-4">

                    <div class="flex-1 flex flex-col justify-between">
                        <div class="mb-2">
                            <div class="font-semibold text-lg text-gray-900">{{ $p->name }}</div>
                            <div class="text-sm text-gray-500 mt-1">{{ number_format($p->price,2) }} руб.</div>
                        </div>
                        <div class="text-xs text-gray-400 mb-3">ID: {{ $p->id }}</div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.gifts.edit', $p) }}" class="flex-1 text-center px-3 py-2 bg-yellow-400 text-white rounded-lg hover:bg-yellow-500 transition">
                                Ред.
                            </a>
                            <form method="POST" action="{{ route('admin.gifts.destroy', $p) }}" onsubmit="return confirm('Удалить товар?');" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Удл.
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
