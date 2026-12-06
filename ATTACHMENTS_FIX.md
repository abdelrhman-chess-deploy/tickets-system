# إصلاح مشكلة المرفقات

## المشكلة
المرفقات لا تظهر في صفحة التفاصيل

## الحل

### 1. التحقق من الرابط الرمزي
```powershell
# في مجلد backend
dir public\storage
```

### 2. إعادة إنشاء الرابط الرمزي
```powershell
# حذف الرابط القديم
rmdir public\storage

# إنشاء رابط جديد
php artisan storage:link
```

### 3. منح الصلاحيات (في PowerShell كـ Administrator)
```powershell
icacls "storage" /grant "Everyone:(OI)(CI)F" /T
icacls "public\storage" /grant "Everyone:(OI)(CI)F" /T
```

### 4. اختبار المرفقات
```powershell
# في المتصفح
http://localhost:8000/api/test-attachments
```

## التعديلات المطبقة

### Frontend (details.vue)
- تحسين `getAttachments()` للتعامل مع مختلف أشكال البيانات
- إضافة `console.log` للتصحيح
- تحسين `getFileName()` و `getFileSize()`

### Backend (TicketsController.php)
- إضافة معالجة للمرفقات في `show()` method
- دعم الملف الواحد والملفات المتعددة

## ملاحظات
- تأكد من تشغيل الخوادم
- تحقق من console في المتصفح للأخطاء
- تأكد من وجود ملفات في مجلد `storage/app/public/attachments` 