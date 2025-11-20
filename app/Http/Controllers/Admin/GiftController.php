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
        if ($idsRaw) {
            $ids = json_decode($idsRaw, true) ?: array_filter(array_map('trim', explode(',', $idsRaw)));
        }


        if (empty($ids)) {
            return response()->json(['error' => 'Список товаров для акции пуст.'], 422);
        }


        $product = Product::whereIn('id', $ids)->inRandomOrder()->first();
        if (!$product) {
            return response()->json(['error' => 'Товары не найдены.'], 404);
        }


        return response()->json(['product' => $product]);
    }


    public function sendEmail(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'email' => 'required|email'
        ]);


        $product = Product::findOrFail($data['product_id']);


        // Отправляем письмо
        Mail::to($data['email'])->send(new GiftMail($product));


        return response()->json(['success' => true]);
    }
}