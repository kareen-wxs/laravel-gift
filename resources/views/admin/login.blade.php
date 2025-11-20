@extends('admin.layout')

@section('title','Вход')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-indigo-600">Вход в админку</h2>

        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-100 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" 
                       class="border border-gray-300 px-3 py-2 w-full rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block mb-1 font-medium">Пароль</label>
                <input name="password" type="password" 
                       class="border border-gray-300 px-3 py-2 w-full rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <button type="submit" 
                        class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    Войти
                </button>
            </div>
        </form>

        <p class="text-sm text-gray-500 mt-4 text-center">Введите свои данные для входа в админку</p>
    </div>
</div>
@endsection
