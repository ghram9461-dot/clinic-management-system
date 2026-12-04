@extends('layouts.clinic')
@section('title', 'تسجيل مريض')
@section('heading', 'تسجيل مريض جديد')
@section('content')
<div class="narrow-content"><p class="page-intro">أدخل البيانات الأساسية لإنشاء سجل مريض جديد.</p>@if($departments->isEmpty())<div class="alert danger">يجب إضافة قسم طبي واحد على الأقل قبل تسجيل المرضى. <a href="{{ route('departments.create') }}">إضافة قسم</a></div>@else<form method="POST" action="{{ route('patients.store') }}">@csrf @include('patients._form')</form>@endif</div>
@endsection
