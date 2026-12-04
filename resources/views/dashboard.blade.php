@extends('layouts.clinic')
@section('title', 'نظرة عامة')
@section('heading', 'نظرة عامة')
@section('content')
<div class="welcome-panel">
    <div><span class="eyebrow light">لوحة التحكم</span><h2>رعاية أفضل تبدأ بتنظيم أدق.</h2><p>تابع الأقسام الطبية وسجلات المرضى من مكان واحد.</p></div>
    <div class="welcome-orbit">✳</div>
</div>
<div class="stats-grid">
    <article class="stat-card"><span class="stat-icon mint">▦</span><span class="stat-label">الأقسام الطبية</span><strong>{{ $departmentsCount }}</strong><small>قسم مسجل في النظام</small></article>
    <article class="stat-card"><span class="stat-icon gold">♧</span><span class="stat-label">إجمالي المرضى</span><strong>{{ $patientsCount }}</strong><small>سجل مريض محفوظ</small></article>
    <article class="stat-card"><span class="stat-icon lavender">⌁</span><span class="stat-label">متوسط المرضى لكل قسم</span><strong>{{ $departmentsCount ? number_format($patientsCount / $departmentsCount, 1) : '0' }}</strong><small>مؤشر توزيع السجلات</small></article>
</div>
<div class="content-grid">
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">آخر التحديثات</span><h3>أحدث المرضى</h3></div><a class="text-link" href="{{ route('patients.index') }}">كل المرضى ←</a></div>
        @forelse($recentPatients as $patient)
            <div class="recent-row"><span class="patient-avatar">{{ mb_substr($patient->full_name, 0, 1) }}</span><div class="recent-info"><b>{{ $patient->full_name }}</b><small>{{ $patient->department->name }}</small></div><span class="muted">{{ $patient->created_at->format('Y/m/d') }}</span></div>
        @empty
            <div class="empty-state">لا توجد سجلات بعد. ابدأ بإضافة أول مريض.</div>
        @endforelse
    </section>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">توزيع الرعاية</span><h3>الأقسام الطبية</h3></div><a class="text-link" href="{{ route('departments.index') }}">إدارة الأقسام ←</a></div>
        @forelse($departments as $department)
            <div class="department-line"><div><b>{{ $department->name }}</b><small>{{ $department->patients_count }} مريض</small></div><span class="mini-bar"><i style="width: {{ $patientsCount ? min(100, ($department->patients_count / $patientsCount) * 100) : 0 }}%"></i></span></div>
        @empty
            <div class="empty-state">لم تتم إضافة أقسام بعد.</div>
        @endforelse
    </section>
</div>
@endsection
