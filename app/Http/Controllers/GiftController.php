<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;
use App\Mail\GiftMail;
use Illuminate\Support\Facades\Mail;


class GiftController extends Controller
{
    public function index()
    {
        // страница вывода
        return view('gift');
    }


    public function pick(Request $request)
    {
        // Получаем список ID из настроек (храним как CSV или JSON)
        $idsRaw = Setting::get('gift_product_ids', '');
        $ids = [];

        if ($idsRaw !== null && $idsRaw !== '') {
            // Попробуем распарсить JSON
            $decoded = json_decode($idsRaw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $ids = $decoded;
            } else {
                // Попробуем CSV (через запятую)
                $parts = array_filter(array_map('trim', explode(',', $idsRaw)));
                $ids = $parts;
            }
        }

        // Оставляем только числовые id
        $ids = array_values(array_filter(array_map(function ($v) {
            if (is_numeric($v)) return (int)$v;
            return null;
        }, $ids)));

        if (empty($ids)) {
            return response()->json(['error' => 'Список товаров для акции пуст или некорректен.'], 422);
        }

        $product = Product::whereIn('id', $ids)->inRandomOrder()->first();
        if (!$product) {
            return response()->json(['error' => 'Товары не найдены.'], 404);
        }


        return response()->json(['product' => $product]);
    }

    public function products(Request $request)
    {
        $idsRaw = Setting::get('gift_product_ids', '');
        $ids = [];

        if ($idsRaw !== null && $idsRaw !== '') {
            $decoded = json_decode($idsRaw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $ids = $decoded;
            } else {
                $parts = array_filter(array_map('trim', explode(',', $idsRaw)));
                $ids = $parts;
            }
        }

        $ids = array_values(array_filter(array_map(function ($v) {
            if (is_numeric($v)) return (int)$v;
            return null;
        }, $ids)));

        if (empty($ids)) {
            return response()->json(['products' => []]);
        }

        $products = Product::whereIn('id', $ids)->get();

        return response()->json(['products' => $products]);
    }


    public function sendEmail(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'email' => 'required|email'
        ]);


        $product = Product::findOrFail($data['product_id']);

        // Отправляем письмо — оборачиваем в try/catch чтобы вернуть понятную ошибку
        try {
            Mail::to($data['email'])->send(new GiftMail($product));
        } catch (\Exception $e) {
            // Логируем ошибку в журнал и возвращаем сообщение клиенту
            logger()->error('Mail send failed: ' . $e->getMessage());
            return response()->json(['error' => 'Не удалось отправить письмо: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true]);
    }
}
