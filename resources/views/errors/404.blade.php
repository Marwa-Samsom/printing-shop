@extends('layouts.app')

@section('title', 'الصفحة غير موجودة | مطبعة الورق')

@section('content')
<div class="bg-white border rounded p-4">
    <h1 class="h3">الصفحة غير موجودة</h1>
    <p>الرابط اللي فتحته مش موجود بالموقع. (404)</p>
    <a class="btn btn-outline-primary" href="{{ route('home') }}">رجوع للرئيسية</a>
</div>
@endsection
