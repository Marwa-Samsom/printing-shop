@extends('layouts.app')

@section('title', 'المطبوعات | مطبعة الورق')

@section('content')
<h1 class="h3 mb-3">المطبوعات</h1>

<div class="mb-3 d-flex flex-wrap gap-2">
    <a @class(['btn btn-sm btn-outline-secondary', 'active' => request()->routeIs('products.index')]) href="{{ route('products.index') }}">الكل</a>
    @foreach ($categories as $key => $label)
        <a @class(['btn btn-sm btn-outline-secondary', 'active' => request()->route('name') === $key]) href="{{ route('products.category', $key) }}">{{ $label }}</a>
    @endforeach
</div>

<div class="table-responsive border rounded">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th scope="col">الترتيب</th>
                <th scope="col">المطبوعة</th>
                <th scope="col">التصنيف</th>
                <th scope="col">السعر</th>
                <th scope="col">التفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr @class(['table-primary' => $loop->first])>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        {{ $product['name'] }}
                        @if ($product['price'] < 50)
                            <span class="badge text-bg-warning">عرض خاص</span>
                        @endif
                    </td>
                    <td>{{ $categories[$product['category']] }}</td>
                    <td>{{ $product['price'] }} شيكل</td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('products.show', $product['id']) }}">التفاصيل</a></td>
                </tr>
            @empty
                <tr><td colspan="5">لا يوجد عناصر حاليا</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
