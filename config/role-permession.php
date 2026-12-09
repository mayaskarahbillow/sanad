<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Abilities catalog (code => label)
    |--------------------------------------------------------------------------
    */
    'abilities' => [

    // Dashboard
    'dashboard.view' => 'عرض لوحة التحكم',

    // Roles and Permissions
    'roles.view' => 'عرض الأدوار',
    'roles.create' => 'إضافة دور',
    'roles.update' => 'تعديل دور',
    'roles.delete' => 'حذف دور',
    'roles.assign' => 'توزيع الأدوار',

   // Project Categories
        'project_categories.view' => 'عرض تصنيفات المشاريع',
        'project_categories.create' => 'إضافة تصنيف مشروع',
        'project_categories.update' => 'تعديل تصنيف مشروع',
        'project_categories.status' => 'تغيير حالة تصنيف المشروع',
    // Admins
    'admins.view' => 'عرض الموظفين',
    'admins.create' => 'إضافة موظف',
    'admins.update' => 'تعديل موظف',
    'admins.delete' => 'حذف موظف',
    'admins.status' => 'تغيير حالة الموظف',

    // Projects
    'projects.view' => 'عرض المشاريع',
    'projects.create' => 'إضافة مشروع',
    'projects.update' => 'تعديل مشروع',
    'projects.delete' => 'حذف مشروع',
    'projects.status' => 'تغيير حالة المشروع',
    // Project Assignments
        'projects.assignments.view' => 'عرض توزيع الموظفين',
        'projects.assignments.create' => 'توزيع الموظفين على المشاريع',
        'projects.assignments.delete' => 'إلغاء توزيع الموظفين',

    // Project Categories
    'categories.view' => 'عرض التصنيفات',
    'categories.create' => 'إضافة تصنيف',
    'categories.update' => 'تعديل تصنيف',
    'categories.delete' => 'حذف تصنيف',

    // Beneficiaries
    'beneficiaries.view' => 'عرض المستفيدين',
    'beneficiaries.create' => 'إضافة مستفيد',
    'beneficiaries.update' => 'تعديل مستفيد',
    'beneficiaries.delete' => 'حذف مستفيد',
    'beneficiaries.status' => 'تغيير حالة المستفيد',
    // Family Members
'family_members.view' => 'عرض أفراد الأسرة',
'family_members.create' => 'إضافة فرد للأسرة',
'family_members.update' => 'تعديل بيانات فرد الأسرة',
'family_members.delete' => 'حذف فرد من الأسرة',
// Beneficiary Documents
'documents.view' => 'عرض الوثائق',
'documents.create' => 'رفع وثيقة',
'documents.update' => 'تعديل بيانات الوثيقة',
'documents.download' => 'تنزيل الوثيقة',
'documents.delete' => 'حذف الوثيقة',

    // Aid Requests
    'aid_requests.view' => 'عرض طلبات المساعدة',
    'aid_requests.create' => 'إضافة طلب مساعدة',
    'aid_requests.update' => 'تعديل طلب مساعدة',
    'aid_requests.approve' => 'قبول طلب مساعدة',
    'aid_requests.reject' => 'رفض طلب مساعدة',

    // Donors
    'donors.view' => 'عرض المتبرعين',
    'donors.create' => 'إضافة متبرع',
    'donors.update' => 'تعديل متبرع',
    'donors.delete' => 'حذف متبرع',
    'donors.status' => 'تغيير حالة المتبرع',

    // Donations
    'donations.view' => 'عرض التبرعات',
    'donations.create' => 'إضافة تبرع',
    'donations.update' => 'تعديل تبرع',
    'donations.delete' => 'حذف تبرع',

    // Warehouses
    'warehouses.view' => 'عرض المستودعات',
    'warehouses.create' => 'إضافة مستودع',
    'warehouses.update' => 'تعديل مستودع',
    'warehouses.delete' => 'حذف مستودع',
'warehouses.status' => 'تغيير حالة المستودع',
    // Inventory
    'inventory.view' => 'عرض المخزون',
    'inventory.manage' => 'إدارة المخزون',

    // Distributions
    'distributions.view' => 'عرض عمليات التوزيع',
    'distributions.create' => 'إضافة عملية توزيع',
    'distributions.update' => 'تعديل عملية توزيع',

    // Reports
    'reports.view' => 'عرض التقارير',
    'reports.export' => 'تصدير التقارير',

    // Activity Logs
    'logs.view' => 'عرض سجل النشاطات',

],

    /*
    |--------------------------------------------------------------------------
    | Super-admin column on the user model (null = disabled)
    |--------------------------------------------------------------------------
    */
    'super_admin_column' => 'super_admin',

    'models' => [
        'role' => Melbedran\RolePermession\Models\Role::class,
        'role_ability' => Melbedran\RolePermession\Models\RoleAbility::class,
    ],

    'tables' => [
        'roles' => 'roles',
        'role_abilities' => 'role_abilities',
        'role_user' => 'role_user',
    ],

    'morph' => 'authorizable',

    'register_gates' => true,

    /*
    |--------------------------------------------------------------------------
    | Load package migrations automatically
    |--------------------------------------------------------------------------
    */
    'load_migrations' => true,

    'blade' => [
        'enabled' => true,
        'can' => 'canAbility',
        'cannot' => 'cannotAbility',
        'canAny' => 'canAnyAbility',
        'canAll' => 'canAllAbility',
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in admin UI (Blade)
    |--------------------------------------------------------------------------
    */
    'ui' => [
        'enabled' => false,
        'prefix' => 'admin/roles',
        'middleware' => ['web', 'auth'],
        'route_name_prefix' => 'role-permession.',
    ],

];
