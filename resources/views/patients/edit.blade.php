@extends('layouts.clinic')
@section('title', 'تعديل مريض')
@section('heading', 'تعديل بيانات المريض')
@section('content')
<div class="narrow-content"><p class="page-intro">تحديث السجل الطبي الأساسي للمريض {{ $patient->full_name }}.</p><form method="POST" action="{{ route('patients.update', $patient) }}">@csrf @method('PUT') @include('patients._form')</form></div>
@endsection
