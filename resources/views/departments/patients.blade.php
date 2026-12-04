@extends('layouts.clinic')
@section('title', 'مرضى القسم')
@section('heading', 'مرضى قسم '.$department->name)
@section('content')
<div class="page-toolbar"><p class="page-intro">المرضى المسجلون ضمن هذا القسم فقط.</p><a class="btn-primary" href="{{ route('patients.create') }}">＋ تسجيل مريض</a></div>
<div class="panel table-panel">
    <div class="panel-heading"><div><span class="eyebrow">القسم الطبي</span><h3>{{ $department->name }}</h3></div><span class="count-pill">{{ $patients->total() }} سجل</span></div>
    @include('patients._table', ['patients' => $patients])
</div>
<div class="pagination-wrap">{{ $patients->links() }}</div>
@endsection
