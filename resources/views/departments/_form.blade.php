<div class="form-card">
    <div class="form-grid">
        <div class="field full"><label for="name">اسم القسم <em>*</em></label><input id="name" name="name" value="{{ old('name', $department->name) }}" required maxlength="120" placeholder="مثال: قسم القلب"><small>اسم واضح ومميز للقسم الطبي.</small></div>
        <div class="field full"><label for="description">وصف مختصر</label><textarea id="description" name="description" rows="4" maxlength="1000" placeholder="اكتب نبذة عن الخدمات التي يقدمها القسم...">{{ old('description', $department->description) }}</textarea></div>
    </div>
    <div class="form-footer"><a class="btn-quiet" href="{{ route('departments.index') }}">إلغاء</a><button class="btn-primary" type="submit">حفظ البيانات</button></div>
</div>
