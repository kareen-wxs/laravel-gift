@csrf

<div class="space-y-4">
    <div>
        <label class="block mb-1 font-medium text-gray-700">Название</label>
        <input name="name" type="text" value="{{ old('name', $product->name ?? '') }}" 
               class="border border-gray-300 px-4 py-2 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">Описание</label>
        <textarea name="description" rows="3" 
                  class="border border-gray-300 px-4 py-2 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">Цена</label>
        <input name="price" type="text" value="{{ old('price', $product->price ?? '') }}" 
               class="border border-gray-300 px-4 py-2 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>

    <div>
        <label class="block mb-1 font-medium text-gray-700">Изображение (URL)</label>
        <input name="image_url" type="text" value="{{ old('image_url', $product->image_url ?? '') }}" 
               class="border border-gray-300 px-4 py-2 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>

    <div class="pt-2">
        <button type="submit" 
                class="w-full px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
            {{ $buttonText ?? 'Сохранить' }}
        </button>
    </div>
</div>
