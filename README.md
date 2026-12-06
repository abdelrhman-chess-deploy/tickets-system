# نظام إدارة التذاكر (Ticket Management System)

نظام متكامل لإدارة التذاكر والمشاريع مبني على Laravel و Nuxt.js

## المميزات

- ✅ نظام تسجيل دخول وخروج
- ✅ إدارة التذاكر (إنشاء، عرض، تحديث)
- ✅ نظام الردود على التذاكر
- ✅ إدارة المشاريع
- ✅ نظام الأدوار (عميل، دعم فني)
- ✅ واجهة مستخدم حديثة وجذابة
- ✅ دعم المرفقات
- ✅ إشعارات تغيير حالة التذكرة

## المتطلبات

- PHP 8.1+
- Composer
- Node.js 16+
- MySQL 8.0+
- Laravel 10
- Nuxt 3

## التثبيت والتشغيل

### 1. إعداد Backend (Laravel)

```bash
# الانتقال إلى مجلد Backend
cd backend

# تثبيت التبعيات
composer install

# نسخ ملف البيئة
cp .env.example .env

# إنشاء مفتاح التطبيق
php artisan key:generate

# إعداد قاعدة البيانات في ملف .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticket_system
DB_USERNAME=root
DB_PASSWORD=

# تشغيل الهجرات
php artisan migrate

# تشغيل البذور (اختياري)
php artisan db:seed

# إنشاء رابط رمزي للتخزين
php artisan storage:link

# تشغيل الخادم
php artisan serve
```

### 2. إعداد Frontend (Nuxt.js)

```bash
# الانتقال إلى مجلد Frontend
cd frontend

# تثبيت التبعيات
npm install

# تشغيل الخادم التطويري
npm run dev
```

## هيكل المشروع

```
ticket-system/
├── backend/                 # Laravel Backend
│   ├── app/
│   │   ├── Http/Controllers/
│   │   ├── Models/
│   │   └── Notifications/
│   ├── database/migrations/
│   └── routes/api.php
├── frontend/               # Nuxt.js Frontend
│   ├── pages/
│   ├── components/
│   ├── composables/
│   └── assets/css/
└── README.md
```

## API Endpoints

### المصادقة
- `POST /api/register` - تسجيل مستخدم جديد
- `POST /api/login` - تسجيل الدخول
- `POST /api/logout` - تسجيل الخروج

### التذاكر
- `GET /api/tickets` - عرض جميع التذاكر
- `GET /api/tickets/{id}` - عرض تذكرة محددة
- `POST /api/tickets` - إنشاء تذكرة جديدة
- `PUT /api/tickets/{id}/status` - تحديث حالة التذكرة

### الردود
- `GET /api/tickets/{ticketId}/replies` - عرض ردود التذكرة
- `POST /api/tickets/{ticketId}/replies` - إضافة رد جديد
- `PUT /api/replies/{id}` - تحديث رد
- `DELETE /api/replies/{id}` - حذف رد

### المشاريع
- `GET /api/projects` - عرض جميع المشاريع
- `POST /api/projects` - إنشاء مشروع جديد

## الأدوار والصلاحيات

### العميل (Client)
- إنشاء مشاريع
- إنشاء تذاكر
- عرض تذاكره
- إضافة ردود على تذاكره

### الدعم الفني (Support)
- عرض جميع التذاكر
- تحديث حالة التذكرة
- إضافة ردود على أي تذكرة
- إدارة المشاريع

## الملفات المهمة

### Backend
- `app/Http/Controllers/TicketsController.php` - إدارة التذاكر
- `app/Http/Controllers/TicketReplyController.php` - إدارة الردود
- `app/Models/Ticket.php` - نموذج التذكرة
- `app/Models/TicketReply.php` - نموذج الرد

### Frontend
- `pages/details.vue` - صفحة تفاصيل التذكرة
- `components/TicketTable.vue` - جدول التذاكر
- `composables/useAuth.js` - إدارة المصادقة

## المشاكل المحلولة

1. **مشكلة التوكن**: تم إصلاح استخدام التوكن الصحيح (`auth_token`)
2. **عرض البيانات**: تم تحسين عرض البيانات لتطابق التصميم المطلوب
3. **المرفقات**: تم تحسين عرض المرفقات مع معلومات الملف
4. **التواريخ**: تم تحسين تنسيق التواريخ
5. **التصميم**: تم إضافة CSS مخصص لتحسين المظهر
6. **الردود**: تم إصلاح عرض الردود وإضافة ردود جديدة

## المساهمة

1. Fork المشروع
2. إنشاء فرع جديد (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push إلى الفرع (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

## الترخيص

هذا المشروع مرخص تحت رخصة MIT.

## الدعم

إذا واجهت أي مشاكل، يرجى فتح issue في GitHub. 