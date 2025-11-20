@extends('admin.layout')

@section('title','Редактировать товар')

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-semibold mb-4">Редактировать товар</h2>

        @if($errors->any())
            <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.gifts.update', $product) }}">
            @method('PUT')
            @include('admin.gifts.form', ['buttonText' => 'Обновить'])
        </form>
    </div>
@endsection
