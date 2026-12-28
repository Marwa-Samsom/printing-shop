@extends('layouts.app')

@section('content')
<div class="bg-white border rounded p-4">
    <h1 class="h3">أهلا في مطبعة الورق</h1>
    <p>عنا ملصقات وكتيبات وبطاقات. من صفحة المطبوعات بتقدر تشوف الأسعار وتفاصيل كل نوع.</p>
    <a class="btn btn-primary" href="{{ route('products.index') }}">شوف المطبوعات</a>
</div>
@endsection
