@extends('layouts.clinic')
@section('title', 'سجلات المرضى')
@section('heading', 'سجلات المرضى')
@section('content')
<div class="page-toolbar"><p class="page-intro">قاعدة بيانات المرضى ومعلوماتهم الطبية الأساسية.</p><a class="btn-primary" href="{{ route('patients.create') }}">＋ تسجيل مريض</a></div>
<div class="panel table-panel">
    <form class="search-form" method="GET" action="{{ route('patients.index') }}"><div class="search-box"><span>⌕</span><input name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو رقم الهاتف..."></div><button class="btn-dark" type="submit">بحث</button>@if($search)<a class="btn-quiet" href="{{ route('patients.index') }}">مسح</a>@endif</form>
    @include('patients._table', ['patients' => $patients])
</div>
<div class="pagination-wrap">{{ $patients->links() }}</div>
@endsection
