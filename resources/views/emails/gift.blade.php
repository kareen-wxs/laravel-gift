<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
    </head>
    <body style="font-family:system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial; background:#f7fafc; color:#1f2937; padding:24px;">
        <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 10px 30px rgba(2,6,23,0.08);">
            <div style="padding:24px;border-bottom:1px solid #eef2f7;background:linear-gradient(90deg,#6366f1 0%,#8b5cf6 100%);color:#fff">
                <h1 style="margin:0;font-size:20px">Ваш подарок от Gift App</h1>
            </div>

            <div style="display:flex;gap:16px;padding:20px;align-items:center;">
                <img src="{{ $product->image_url ?? 'https://via.placeholder.com/160?text=No+image' }}" alt="{{ $product->name }}" style="width:120px;height:120px;object-fit:cover;border-radius:8px;flex:0 0 120px;">
                <div style="flex:1;">
                    <h2 style="margin:0 0 6px;font-size:18px;color:#111827">{{ $product->name }}</h2>
                    <p style="margin:0 0 6px;color:#6b7280">Цена: <strong>{{ number_format($product->price, 2) }} руб.</strong></p>
                    <p style="margin:0 0 12px;color:#6b7280">Описание: {{ $product->description ?? '—' }}</p>
                    <a href="{{ url('/product/' . $product->id) }}" style="display:inline-block;padding:10px 14px;background:#6366f1;color:#fff;border-radius:8px;text-decoration:none">Посмотреть товар</a>
                </div>
            </div>

            <div style="padding:18px;border-top:1px solid #eef2f7;font-size:13px;color:#6b7280">
                <p style="margin:0">Спасибо, что участвуете в нашей акции. Удачи!</p>
            </div>
        </div>
    </body>
</html>