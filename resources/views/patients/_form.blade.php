<div class="form-card">
    <div class="form-section-title">المعلومات الشخصية <span>الحقول ذات النجمة مطلوبة</span></div>
    <div class="form-grid">
        <div class="field"><label for="full_name">الاسم الكامل <em>*</em></label><input id="full_name" name="full_name" value="{{ old('full_name', $patient->full_name) }}" required maxlength="160" placeholder="الاسم الثلاثي"></div>
        <div class="field"><label for="phone">رقم الهاتف <em>*</em></label><input id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required maxlength="30" dir="ltr" placeholder="09xxxxxxxx"></div>
        <div class="field"><label for="birth_date">تاريخ الميلاد <em>*</em></label><input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required></div>
        <div class="field"><label for="gender">الجنس <em>*</em></label><select id="gender" name="gender" required><option value="">اختر الجنس</option><option value="male" @selected(old('gender', $patient->gender) === 'male')>ذكر</option><option value="female" @selected(old('gender', $patient->gender) === 'female')>أنثى</option></select></div>
        <div class="field full"><label for="department_id">القسم الطبي <em>*</em></label><select id="department_id" name="department_id" required><option value="">اختر القسم الذي سيسجل فيه المريض</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected((string) old('department_id', $patient->department_id) === (string) $department->id)>{{ $department->name }}</option>@endforeach</select></div>
        <div class="field full"><label for="address">العنوان <em>*</em></label><input id="address" name="address" value="{{ old('address', $patient->address) }}" required maxlength="255" placeholder="المدينة، المنطقة، الشارع"></div>
        <div class="field full"><label for="notes">ملاحظات طبية <span class="optional">(اختياري)</span></label><textarea id="notes" name="notes" rows="4" maxlength="2000" placeholder="أي ملاحظات أو معلومات إضافية...">{{ old('notes', $patient->notes) }}</textarea></div>
    </div>
    <div class="form-footer"><a class="btn-quiet" href="{{ route('patients.index') }}">إلغاء</a><button class="btn-primary" type="submit">حفظ سجل المريض</button></div>
</div>
