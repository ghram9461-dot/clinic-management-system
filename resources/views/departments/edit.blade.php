@extends('layouts.clinic')
@section('title', 'تعديل قسم')
@section('heading', 'تعديل بيانات القسم')
@section('content')
<div class="narrow-content"><p class="page-intro">تحديث معلومات {{ $department->name }}.</p><form method="POST" action="{{ route('departments.update', $department) }}">@csrf @method('PUT') @include('departments._form')</form></div>
@endsection
