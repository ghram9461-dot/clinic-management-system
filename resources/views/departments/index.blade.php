@extends('layouts.clinic')
@section('title', 'الأقسام الطبية')
@section('heading', 'الأقسام الطبية')
@section('content')
<div class="page-toolbar"><div><p class="page-intro">إدارة التخصصات والوحدات الطبية في المركز.</p></div><a class="btn-primary" href="{{ route('departments.create') }}">＋ إضافة قسم</a></div>
<div class="department-grid">
@forelse($departments as $department)
    <article class="department-card">
        <div class="department-card-top"><span class="department-symbol">✳</span><span class="count-pill">{{ $department->patients_count }} مرضى</span></div>
        <h3>{{ $department->name }}</h3><p>{{ $department->description ?: 'لا يوجد وصف لهذا القسم حتى الآن.' }}</p>
        <div class="card-actions">
            <a class="btn-soft" href="{{ route('departments.patients', $department) }}">عرض المرضى ←</a>
            <a class="icon-action" title="تعديل" href="{{ route('departments.edit', $department) }}">✎</a>
            <form method="POST" action="{{ route('departments.destroy', $department) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">@csrf @method('DELETE')<button class="icon-action danger-icon" title="حذف">⌫</button></form>
        </div>
    </article>
@empty <div class="empty-state">لا توجد أقسام. أضف القسم الأول للبدء.</div> @endforelse
</div>
<div class="pagination-wrap">{{ $departments->links() }}</div>
@endsection
