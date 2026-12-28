<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function products()
    {
        return [
            ['id' => 1, 'name' => 'ملصقات دائرية', 'category' => 'stickers', 'price' => 15, 'description' => 'ورقة فيها 20 ملصق دائري، مقاس الواحد 4 سم.'],
            ['id' => 2, 'name' => 'كتيبات صغيرة', 'category' => 'booklets', 'price' => 60, 'description' => 'عشر كتيبات بحجم A5، كل كتيب فيه 8 صفحات.'],
            ['id' => 3, 'name' => 'بطاقات عمل', 'category' => 'cards', 'price' => 40, 'description' => 'خمسين بطاقة عمل على ورق مقوى، طباعة على وجه واحد.'],
            ['id' => 4, 'name' => 'ملصقات أسماء', 'category' => 'stickers', 'price' => 20, 'description' => 'ورقتين ملصقات مستطيلة للأسماء على الدفاتر.'],
            ['id' => 5, 'name' => 'بطاقات دعوة', 'category' => 'cards', 'price' => 55, 'description' => 'عشرين بطاقة دعوة ملونة مع مغلفات.'],
        ];
    }

    private function categories()
    {
        return [
            'stickers' => 'ملصقات',
            'booklets' => 'كتيبات',
            'cards' => 'بطاقات',
        ];
    }

    public function index()
    {
        return view('products.index', [
            'products' => $this->products(),
            'categories' => $this->categories(),
        ]);
    }

    public function show($product)
    {
        foreach ($this->products() as $item) {
            if ((string) $item['id'] === $product) {
                return view('products.show', [
                    'product' => $item,
                    'categories' => $this->categories(),
                ]);
            }
        }

        abort(404);
    }

    public function category($name)
    {
        $products = array_filter($this->products(), function ($product) use ($name) {
            return $product['category'] === $name;
        });

        return view('products.index', [
            'products' => $products,
            'categories' => $this->categories(),
        ]);
    }
}
