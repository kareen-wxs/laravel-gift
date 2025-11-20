@extends('admin.layout')

@section('title','Настройки Подарок')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold mb-4">Настройки плагина «Подарок для вас»</h2>

        <form method="POST" action="{{ route('admin.settings.gift.update') }}">
            @csrf
            <div class="mb-3">
                <label class="block mb-1">Список ID товаров (через запятую или JSON-массив)</label>
                <textarea name="ids" rows="4" class="border p-2 w-full">{{ old('ids', $ids) }}</textarea>
            </div>

            <div>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded">Сохранить</button>
            </div>
        </form>
    </div>
@endsection
