@extends('layouts.app')

@section('title', $product['name'] . ' | مطبعة الورق')

@section('content')
<div class="bg-white border rounded p-4">
    <h1 class="h3 mb-3">{{ $product['name'] }}</h1>
    <dl>
        <dt>رقم المطبوعة</dt>
        <dd>{{ $product['id'] }}</dd>
        <dt>التصنيف</dt>
        <dd>{{ $categories[$product['category']] }}</dd>
        <dt>السعر</dt>
        <dd>{{ $product['price'] }} شيكل</dd>
        <dt>الوصف</dt>
        <dd>{{ $product['description'] }}</dd>
    </dl>
    <a class="btn btn-outline-primary" href="{{ route('products.index') }}">رجوع للقائمة</a>
</div>
@endsection
