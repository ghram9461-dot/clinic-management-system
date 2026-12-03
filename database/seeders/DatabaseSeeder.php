<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Patient;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = collect([
            ['name' => 'الباطنية', 'description' => 'تشخيص وعلاج الأمراض الباطنية ومتابعة الحالات المزمنة.'],
            ['name' => 'الأطفال', 'description' => 'الرعاية الصحية للأطفال ومتابعة نموهم.'],
            ['name' => 'العظمية', 'description' => 'علاج إصابات وأمراض العظام والمفاصل.'],
            ['name' => 'القلبية', 'description' => 'تشخيص ومتابعة أمراض القلب والأوعية الدموية.'],
            ['name' => 'الجلدية', 'description' => 'تشخيص وعلاج أمراض الجلد والشعر والأظافر.'],
        ])->mapWithKeys(fn ($data) => [$data['name'] => Department::firstOrCreate(['name' => $data['name']], $data)]);

        $samples = [
            ['department' => 'الباطنية', 'full_name' => 'أحمد خالد', 'phone' => '0991000001', 'birth_date' => '1988-04-12', 'gender' => 'male', 'address' => 'دمشق - المزة', 'notes' => 'مراجعة دورية.'],
            ['department' => 'الأطفال', 'full_name' => 'ليان محمود', 'phone' => '0991000002', 'birth_date' => '2018-09-20', 'gender' => 'female', 'address' => 'دمشق - كفرسوسة', 'notes' => null],
            ['department' => 'القلبية', 'full_name' => 'سامر يوسف', 'phone' => '0991000003', 'birth_date' => '1975-01-08', 'gender' => 'male', 'address' => 'ريف دمشق', 'notes' => 'متابعة ضغط الدم.'],
        ];

        foreach ($samples as $sample) {
            $department = $departments->get($sample['department']);
            unset($sample['department']);
            Patient::firstOrCreate(
                ['phone' => $sample['phone']],
                [...$sample, 'department_id' => $department->id]
            );
        }
    }
}
