# نبض | Nabd Clinic Management System

نظام ويب لإدارة المرضى والأقسام الطبية باستخدام Laravel 12، بواجهة عربية RTL وألوان طبية راقية (أخضر زمردي، عاجي، ولمسات ذهبية).

## محتويات المشروع
- مشروع Laravel كامل المصدر (ملفات التطبيق والإعدادات وملفات التشغيل الأساسية).
- تسجيل حساب وتسجيل دخول وخروج وحماية صفحات النظام عبر `auth` middleware.
- إدارة الأقسام الطبية CRUD.
- إدارة المرضى CRUD وربط كل مريض بقسم واحد.
- علاقات Eloquent: `Department::hasMany(Patient::class)` و`Patient::belongsTo(Department::class)`.
- تحقق من المدخلات ورسائل نجاح وأخطاء.
- بحث بالاسم أو الهاتف، وترقيم صفحات، وعدد المرضى بكل قسم.
- Seeder لأقسام ومرضى تجريبيين.

## متطلبات التشغيل
- PHP 8.2 أو أحدث مع إضافات PDO وSQLite (أو MySQL).
- Composer.
- Node.js 20+ و npm.

## إعداد نسخة محلية
1. انسخ المستودع إلى جهازك وافتح مجلده.
2. أنشئ ملف البيئة:
   ```bash
   cp .env.example .env
   ```
   في Windows PowerShell استخدم `Copy-Item .env.example .env`.
3. ثبّت اعتماديات PHP وJavaScript:
   ```bash
   composer install
   npm install
   ```
4. أنشئ مفتاح التطبيق وشغّل قاعدة البيانات:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
5. ابنِ ملفات الواجهة وشغّل الخادم:
   ```bash
   npm run build
   php artisan serve
   ```
6. افتح `http://127.0.0.1:8000`، ثم أنشئ حساباً من صفحة التسجيل.

> قاعدة البيانات الافتراضية SQLite لتسهيل البداية. يمكن تغيير إعدادات `DB_*` في `.env` لاستخدام MySQL.

## رفع المشروع إلى GitHub
أنشئ مستودعاً فارغاً على GitHub، ثم من مجلد المشروع نفّذ:
```bash
git init
git add .
git commit -m "Build Nabd clinic management system"
git branch -M main
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git push -u origin main
```
استبدل `USERNAME/REPOSITORY` بعنوان مستودعك. لا ترفع ملف `.env` أو مجلد `vendor` أو `node_modules`؛ فهي مستثناة عبر `.gitignore`.

## ملاحظة التسليم
رفع الملفات إلى GitHub ينشئ مستودعاً للكود ولا ينشر الموقع تلقائياً على الإنترنت. لتشغيل الموقع للآخرين، يلزم استضافته على خادم يدعم PHP وLaravel وقاعدة بيانات.

بيانات Seeder أسماء وأرقام تجريبية وليست بيانات أشخاص حقيقيين.
