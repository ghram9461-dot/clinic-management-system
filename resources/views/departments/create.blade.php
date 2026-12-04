@extends('layouts.clinic')
@section('title', 'إضافة قسم')
@section('heading', 'إضافة قسم جديد')
@section('content')
<div class="narrow-content"><p class="page-intro">أضف تخصصاً طبياً جديداً إلى قائمة الأقسام.</p><form method="POST" action="{{ route('departments.store') }}">@csrf @include('departments._form')</form></div>
@endsection
