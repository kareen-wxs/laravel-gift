<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id','desc')->get();
        return view('admin.gifts.index', compact('products'));
    }

    public function create()
    {
        return view('admin.gifts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|url'
        ]);

        $data['slug'] = Str::slug($data['name']);
        // ensure unique slug
        $original = $data['slug'];
        $i = 1;
        while(Product::where('slug', $data['slug'])->exists()){
            $data['slug'] = $original . '-' . $i++;
        }

        Product::create($data);

        return redirect()->route('admin.gifts')->with('success','Товар создан');
    }

    public function edit(Product $product)
    {
        return view('admin.gifts.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|url'
        ]);

        if($product->name !== $data['name']){
            $data['slug'] = Str::slug($data['name']);
            $original = $data['slug'];
            $i = 1;
            while(Product::where('slug', $data['slug'])->where('id','<>',$product->getKey())->exists()){
                $data['slug'] = $original . '-' . $i++;
            }
        }

        $product->update($data);

        return redirect()->route('admin.gifts')->with('success','Товар обновлён');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.gifts')->with('success','Товар удалён');
    }
}
