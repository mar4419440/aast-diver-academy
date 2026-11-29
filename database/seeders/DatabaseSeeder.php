<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookRole;
use App\Models\DivePlan;
use App\Models\DivePlanValue;
use App\Models\FieldOption;
use App\Models\FormTemplate;
use App\Models\FormTemplateField;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $instructorRole = Role::firstOrCreate(['name' => 'instructor', 'guard_name' => 'web']);
        $diverRole = Role::firstOrCreate(['name' => 'diver', 'guard_name' => 'web']);
        $trainingDiverRole = Role::firstOrCreate(['name' => 'training_diver', 'guard_name' => 'web']);

        // 2. Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@aast.edu'],
            [
                'name' => 'مدير النظام - AAST Admin',
                'password' => Hash::make('password'),
                'preferred_locale' => 'ar',
                'status' => 'active',
            ]
        );
        $admin->syncRoles([$adminRole]);

        $instructor1 = User::updateOrCreate(
            ['email' => 'instructor1@aast.edu'],
            [
                'name' => 'كابتن أحمد علي - Instructor Ahmed',
                'password' => Hash::make('password'),
                'preferred_locale' => 'ar',
                'status' => 'active',
            ]
        );
        $instructor1->syncRoles([$instructorRole]);

        $instructor2 = User::updateOrCreate(
            ['email' => 'instructor2@aast.edu'],
            [
                'name' => 'كابتن محمد محمود - Instructor Mohamed',
                'password' => Hash::make('password'),
                'preferred_locale' => 'ar',
                'status' => 'active',
            ]
        );
        $instructor2->syncRoles([$instructorRole]);

        $diver = User::updateOrCreate(
            ['email' => 'diver@aast.edu'],
            [
                'name' => 'طارق غواص - Diver Tarek',
                'password' => Hash::make('password'),
                'preferred_locale' => 'ar',
                'status' => 'active',
            ]
        );
        $diver->syncRoles([$diverRole]);

        $trainingDiver = User::updateOrCreate(
            ['email' => 'training@aast.edu'],
            [
                'name' => 'عمر متدرب - Trainee Omar',
                'password' => Hash::make('password'),
                'preferred_locale' => 'ar',
                'status' => 'active',
            ]
        );
        $trainingDiver->syncRoles([$trainingDiverRole]);

        // 3. Form Templates (The 8 AAST forms)
        $templatesData = [
            [
                'slug' => '1-site-emergency-plan',
                'name_ar' => '1- خطة طوارئ موقع',
                'name_en' => '1- Site Emergency Plan',
                'original_pdf_path' => 'pdf_templates/1-خطة طوارئ موقع.pdf',
                'sort_order' => 1,
                'fields' => [
                    ['key' => 'course_no', 'label_ar' => 'رقم الدورة (Course No)', 'label_en' => 'Course No', 'type' => 'select', 'options' => ['DP-WI-2/1 (Surface Supply)', 'DP-WI-2/2 (Air Diving)', 'DP-WI-3/1 (Deep Diving)'], 'x' => 38, 'y' => 20, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'معلومات الدورة والموقع'],
                    ['key' => 'start_date', 'label_ar' => 'تاريخ البدء (Start Date)', 'label_en' => 'Start Date', 'type' => 'date', 'x' => 38, 'y' => 28.5, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'معلومات الدورة والموقع'],
                    ['key' => 'end_date', 'label_ar' => 'تاريخ الانتهاء (End Date)', 'label_en' => 'End Date', 'type' => 'date', 'x' => 110, 'y' => 28.5, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'معلومات الدورة والموقع'],
                    ['key' => 'emergency_plan_for', 'label_ar' => 'خطة طوارئ لموقع (Emergency Planning For Site)', 'label_en' => 'Emergency Planning For Site', 'type' => 'select', 'options' => ['مقر الأكاديمية - أبو قير', 'رصيف التدريب البحري', 'حمام السباحة الأولمبي', 'موقع الغوص المفتوح - الإسكندرية', 'خليج أبو قير البحري'], 'x' => 84, 'y' => 37, 'width' => 52, 'height' => 5, 'page' => 1, 'section' => 'معلومات الدورة والموقع'],
                    ['key' => 'diver_name', 'label_ar' => 'اسم المتدرب / الغواص المسؤول بالموقع', 'label_en' => 'Site Supervisor / Lead Diver Name', 'type' => 'text', 'is_diver_name' => true, 'x' => 18, 'y' => 250, 'width' => 175, 'height' => 5, 'page' => 1, 'section' => 'معلومات الدورة والموقع'],
                    ['key' => 'phone_ambulance', 'label_ar' => 'طوارئ الإسعاف (Ambulance Phone)', 'label_en' => 'Ambulance Phone', 'type' => 'select', 'options' => ['123 (مرفق الإسعاف السريع)', '123 / 03-5620000'], 'x' => 114, 'y' => 56.5, 'width' => 45, 'height' => 5, 'page' => 1, 'section' => 'أرقام هواتف الطوارئ العامة'],
                    ['key' => 'phone_police', 'label_ar' => 'شرطة النجدة (Police Phone)', 'label_en' => 'Police Phone', 'type' => 'select', 'options' => ['122 (شرطة النجدة)', '122 / 03-5840000'], 'x' => 114, 'y' => 63, 'width' => 45, 'height' => 5, 'page' => 1, 'section' => 'أرقام هواتف الطوارئ العامة'],
                    ['key' => 'phone_fire', 'label_ar' => 'الحماية المدنية والمطافئ (Fire Phone)', 'label_en' => 'Fire Department Phone', 'type' => 'select', 'options' => ['180 (المطافئ والحماية المدنية)', '180 / 03-5900000'], 'x' => 114, 'y' => 69.5, 'width' => 45, 'height' => 5, 'page' => 1, 'section' => 'أرقام هواتف الطوارئ العامة'],
                    ['key' => 'diver_emergency_phone', 'label_ar' => 'تليفون غرفة طوارئ الغوص (Diver Emergency Service Phone)', 'label_en' => 'Diver Emergency Service Phone', 'type' => 'select', 'options' => ['03-5622372 (غرفة طوارئ الغوص)', '03-5611111 (طوارئ الغوص 24/7)', '01001234567 (مشرف الطوارئ المناوب)'], 'x' => 136, 'y' => 79.5, 'width' => 55, 'height' => 5, 'page' => 1, 'section' => 'أرقام طوارئ الغوص والموقع'],
                    ['key' => 'nearest_phone', 'label_ar' => 'أقرب تليفون أرضي بالموقع (Nearest Phone)', 'label_en' => 'Nearest Landline Phone', 'type' => 'select', 'options' => ['مكتب أمن بوابة الأكاديمية (داخلي 101)', 'غرفة التحكم برصيف الغوص (داخلي 205)', 'إدارة العمليات البحرية (03-5620100)'], 'x' => 76, 'y' => 89.5, 'width' => 70, 'height' => 5, 'page' => 1, 'section' => 'أرقام طوارئ الغوص والموقع'],
                    ['key' => 'mobile_available', 'label_ar' => 'توفر تليفون محمول بالموقع (Mobile Available)', 'label_en' => 'Mobile Phone Available', 'type' => 'select', 'options' => ['متوفر وجاهز (Available)', 'غير متوفر (Not Available)'], 'x' => 88, 'y' => 99.5, 'width' => 38, 'height' => 5, 'page' => 1, 'section' => 'أرقام طوارئ الغوص والموقع'],
                    ['key' => 'mobile_number', 'label_ar' => 'رقم المحمول المتاح (Mobile Number)', 'label_en' => 'Mobile Phone Number', 'type' => 'select', 'options' => ['01001234567 (كابتن الموقع)', '01119876543 (مسعف الموقع DMT)', '01223456789 (مشرف الغوص المناوب)'], 'x' => 135, 'y' => 99.5, 'width' => 55, 'height' => 5, 'page' => 1, 'section' => 'أرقام طوارئ الغوص والموقع'],
                    ['key' => 'directions_to_site_line1', 'label_ar' => 'إرشادات الوصول للموقع - سطر 1 (Directions to Site)', 'label_en' => 'Directions to Site (Line 1)', 'type' => 'select', 'options' => ['طريق جمال عبد الناصر - مدخل الأكاديمية البحرية - بوابة أبو قير 1', 'طريق الكورنيش حتى ميناء أبو قير البحري - بوابة التدريب البحري'], 'x' => 84, 'y' => 113.5, 'width' => 105, 'height' => 5, 'page' => 1, 'section' => 'إرشادات ومسارات الوصول للموقع'],
                    ['key' => 'directions_to_site_line2', 'label_ar' => 'إرشادات الوصول للموقع - سطر 2 (Directions to Site Continued)', 'label_en' => 'Directions to Site (Line 2)', 'type' => 'select', 'options' => ['الدخول من البوابة الرئيسية ثم التوجه مباشرة نحو حوض التدريب ورصيف الغوص رقم 3', 'التوجه لمبنى الأنشطة المائية وحمام السباحة الأولمبي بجوار الصالة المغطاة'], 'x' => 18, 'y' => 123.5, 'width' => 175, 'height' => 5, 'page' => 1, 'section' => 'إرشادات ومسارات الوصول للموقع'],
                    ['key' => 'nearest_hospital', 'label_ar' => 'أقرب مستشفى طوارئ (Nearest Hospital)', 'label_en' => 'Nearest Hospital', 'type' => 'select', 'options' => ['مستشفى الأكاديمية البحرية التخصصي - أبو قير (5 دقائق)', 'مستشفى شرق المدينة العام - سيدي بشر (15 دقيقة)', 'مستشفى القوات البحرية برأس التين (25 دقيقة)', 'مستشفى طوسون العام - أبو قير (8 دقائق)'], 'x' => 80, 'y' => 136.5, 'width' => 110, 'height' => 5, 'page' => 1, 'section' => 'المستشفى وطبيب الغوص'],
                    ['key' => 'nearest_hospital_directions', 'label_ar' => 'مسار الوصول للمستشفى (Hospital Route Directions)', 'label_en' => 'Hospital Route Directions', 'type' => 'select', 'options' => ['الخروج من بوابة 1 والتوجه غرباً مباشرة لمبنى المستشفى داخل الحرم الجامعي', 'سلوك شارع مصطفى كامل مباشرة نحو مستشفى شرق المدينة بخط سير مباشر وسريع', 'طريق الكورنيش السريع مباشرة نحو مستشفى القوات البحرية برأس التين'], 'x' => 18, 'y' => 146.5, 'width' => 175, 'height' => 5, 'page' => 1, 'section' => 'المستشفى وطبيب الغوص'],
                    ['key' => 'diving_doctor', 'label_ar' => 'طبيب طب الأعماق (Diving Doctor)', 'label_en' => 'Diving Doctor Name', 'type' => 'select', 'options' => ['د. أحمد فؤاد (استشاري طب أعماق)', 'د. محمد عبد الرؤوف (أخصائي DMT)', 'د. عادل عبد النور (طبيب غوص معتمد)'], 'x' => 80, 'y' => 157, 'width' => 40, 'height' => 5, 'page' => 1, 'section' => 'المستشفى وطبيب الغوص'],
                    ['key' => 'diving_doctor_phone', 'label_ar' => 'تليفون طبيب طب الأعماق (Diving Doctor Phone)', 'label_en' => 'Diving Doctor Phone', 'type' => 'select', 'options' => ['01005551234', '01227778899', '01114443322'], 'x' => 130, 'y' => 157, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'المستشفى وطبيب الغوص'],
                    ['key' => 'ambulance_service', 'label_ar' => 'خدمة الإسعاف (Ambulance Unit)', 'label_en' => 'Ambulance Service Provider', 'type' => 'select', 'options' => ['إسعاف الأكاديمية البحرية (سيارة مجهزة)', 'هيئة الإسعاف المصرية - فرع أبو قير', 'إسعاف القوات البحرية الميداني'], 'x' => 60, 'y' => 171, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'الإسعاف والمقر الرئيسي'],
                    ['key' => 'ambulance_phone', 'label_ar' => 'تليفون الإسعاف (Ambulance Phone)', 'label_en' => 'Ambulance Phone', 'type' => 'select', 'options' => ['123 / 03-5621122', '03-5622372'], 'x' => 130, 'y' => 171, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'الإسعاف والمقر الرئيسي'],
                    ['key' => 'home_base', 'label_ar' => 'موقع المقر الرئيسي (Home Base)', 'label_en' => 'Home Base Location', 'type' => 'select', 'options' => ['معهد الدراسات البحرية - مبنى كلية النقل البحري', 'مقر الأكاديمية البحرية - أبو قير', 'مركز تدريب الغوص التخصصي'], 'x' => 78, 'y' => 185, 'width' => 42, 'height' => 5, 'page' => 1, 'section' => 'الإسعاف والمقر الرئيسي'],
                    ['key' => 'home_base_phone', 'label_ar' => 'تليفون المقر الرئيسي (Home Base Phone)', 'label_en' => 'Home Base Phone', 'type' => 'select', 'options' => ['03-5622366 / داخلي 1200', '03-5622388'], 'x' => 130, 'y' => 185, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'الإسعاف والمقر الرئيسي'],
                    ['key' => 'air_ambulance', 'label_ar' => 'الإسعاف الجوي (Air Ambulance)', 'label_en' => 'Air Ambulance Service & Contact', 'type' => 'select', 'options' => ['مركز التنسيق المشترك للبحث والإنقاذ (JRCC) - 02-24170000', 'مهبط مروحيات الأكاديمية - التنسيق عبر غرفة العمليات البحرية', 'هيئة العمليات البحرية للإنقاذ الجوي'], 'x' => 80, 'y' => 199, 'width' => 110, 'height' => 5, 'page' => 1, 'section' => 'الإسعاف والمقر الرئيسي'],
                    ['key' => 'evacuation_procedure_line1', 'label_ar' => 'ترتيبات وخطة الإخلاء - سطر 1 (Evacuation Procedure)', 'label_en' => 'Evacuation Procedure (Line 1)', 'type' => 'select', 'options' => ['إيقاف الغطسة فوراً وانتشال الغواص إلى سطح المنصة بواسطة حبل الأمان أو السلة', 'فصل معدات الغوص وتأمين التنفس بالأكسجين النقي 100% فور خروج الغواص', 'إعلان حالة الطوارئ بالموقع واستدعاء مسعف الموقع DMT وطاقم الإسعاف'], 'x' => 94, 'y' => 213, 'width' => 95, 'height' => 5, 'page' => 1, 'section' => 'ترتيبات وخطة الإخلاء'],
                    ['key' => 'evacuation_procedure_line2', 'label_ar' => 'ترتيبات وخطة الإخلاء - سطر 2 (Evacuation Procedure Continued)', 'label_en' => 'Evacuation Procedure (Line 2)', 'type' => 'select', 'options' => ['تجهيز غرفة إعادة الضغط Recompression Chamber بالموقع وفحص الأكسجين', 'نقل المصاب في وضع الإفاقة الأفقي واستمرار تدفق الأكسجين حتى وصول المستشفى', 'إخطار طبيب الغوص بحالة المريض وعمق الغطسة وزمن القاع المنفذ'], 'x' => 18, 'y' => 223, 'width' => 175, 'height' => 5, 'page' => 1, 'section' => 'ترتيبات وخطة الإخلاء'],
                    ['key' => 'evacuation_procedure_line3', 'label_ar' => 'ترتيبات وخطة الإخلاء - سطر 3 (Evacuation Procedure Final Step)', 'label_en' => 'Evacuation Procedure (Line 3)', 'type' => 'select', 'options' => ['تأمين خط سير سيارة الإسعاف عبر البوابة والتنسيق مع مستشفى الاستقبال', 'تسليم ملف الغوص وسجل الغطسة لطاقم الإسعاف والطبيب المعالج', 'إخطار مدير المركز وإعداد تقرير الحادث الأولي خلال ساعتين'], 'x' => 18, 'y' => 233, 'width' => 175, 'height' => 5, 'page' => 1, 'section' => 'ترتيبات وخطة الإخلاء'],
                ]
            ],
            [
                'slug' => '2-dive-plan',
                'name_ar' => '2- خطة الغوص ومصفوفة تقييم المخاطر',
                'name_en' => '2- Dive Plan & Risk Assessment Matrix',
                'original_pdf_path' => 'pdf_templates/2-Dive Plan-1.pdf',
                'sort_order' => 2,
                'fields' => [
                    // Section 1: Course & Site Info
                    ['key' => 'course_no', 'label_ar' => 'رقم الدورة (Course No)', 'label_en' => 'Course No', 'type' => 'select', 'options' => ['DP-WI-2/1 (Surface Supply)', 'DP-WI-2/2 (Air Diving)', 'DP-WI-3/1 (Deep Diving)'], 'x' => 38, 'y' => 20, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'start_date', 'label_ar' => 'تاريخ البدء (Start Date)', 'label_en' => 'Start Date', 'type' => 'date', 'x' => 38, 'y' => 28.5, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'end_date', 'label_ar' => 'تاريخ الانتهاء (End Date)', 'label_en' => 'End Date', 'type' => 'date', 'x' => 110, 'y' => 28.5, 'width' => 60, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'site_location', 'label_ar' => 'موقع الغوص (Site)', 'label_en' => 'Diving Site', 'type' => 'select', 'options' => ['مقر الأكاديمية - أبو قير', 'حمام السباحة الأولمبي', 'رصيف التدريب البحري', 'موقع الغوص المفتوح - الإسكندرية', 'خليج أبو قير البحري'], 'x' => 58, 'y' => 44.5, 'width' => 130, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'structure', 'label_ar' => 'البناء / المنشأة (Structure)', 'label_en' => 'Structure', 'type' => 'select', 'options' => ['رصيف خرساني بحري (Concrete Pier)', 'منصة تدريب غوص (Training Platform)', 'قاع رملي مفتوح (Sandy Seabed)', 'حوض تدريب مغلق (Training Basin)', 'جدار رصيف ميناء (Quay Wall)'], 'x' => 58, 'y' => 54.5, 'width' => 130, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'task', 'label_ar' => 'المهمة / التدريب (Task)', 'label_en' => 'Task / Training', 'type' => 'select', 'options' => ['تدريب عملي على الغوص السطحي (Surface Supply Drill)', 'تفتيش ومعاينة المنشآت تحت الماء (Underwater Inspection)', 'تدريب لحام وقطع تحت الماء (Cutting & Welding)', 'تدريب طوارئ وانتشال (Emergency & Rescue Drill)', 'أعمال مد خطوط وتثبيت كابلات (Rigging & Cable Laying)'], 'x' => 58, 'y' => 64.5, 'width' => 130, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'team', 'label_ar' => 'اسم الغواص / طاقم التدريب (Team)', 'label_en' => 'Diver / Training Team', 'type' => 'text', 'is_diver_name' => true, 'x' => 58, 'y' => 74.5, 'width' => 130, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'supervisor', 'label_ar' => 'المشرف (Supervisor)', 'label_en' => 'Supervisor', 'type' => 'select', 'options' => ['كابتن / أحمد عصام', 'كابتن / محمد شريف', 'كابتن / خالد عبد الرحمن', 'كابتن / طارق فاروق'], 'x' => 58, 'y' => 84.5, 'width' => 38, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],
                    ['key' => 'water_temp', 'label_ar' => 'درجة حرارة الماء (Water Temp)', 'label_en' => 'Water Temperature', 'type' => 'select', 'options' => ['16°C', '18°C', '20°C', '22°C', '24°C', '26°C'], 'x' => 175, 'y' => 84.5, 'width' => 20, 'height' => 5, 'page' => 1, 'section' => 'بيانات الدورة والموقع'],

                    // Section 2: Table
                    ['key' => 'dive_depth', 'label_ar' => 'العمق (Dive Depth)', 'label_en' => 'Dive Depth', 'type' => 'select', 'options' => ['0-10m', '10-20m', '20-30m', '30-40m', '40-50m'], 'x' => 75, 'y' => 95, 'width' => 30, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],
                    ['key' => 'gas_mixture', 'label_ar' => 'نوع المخلوط (Gas Mixture)', 'label_en' => 'Gas Mixture', 'type' => 'select', 'options' => ['Air 21% O2', 'Nitrox EAN32', 'Nitrox EAN36', 'Heliox 80/20', 'Oxygen 100%'], 'x' => 161, 'y' => 95, 'width' => 33, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],
                    ['key' => 'bottom_time', 'label_ar' => 'زمن الغوصة المقترح (Duration Proposed)', 'label_en' => 'Duration Proposed', 'type' => 'select', 'options' => ['20 min', '30 min', '45 min', '60 min', '90 min', '120 min'], 'x' => 75, 'y' => 102.5, 'width' => 30, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],
                    ['key' => 'decompression_time', 'label_ar' => 'زمن وإجراءات الصعود (Decompression)', 'label_en' => 'Decompression', 'type' => 'select', 'options' => ['No Decompression (NDL)', '3m / 5 min', '6m / 10 min', 'SurDO2 12m', 'In-Water Stop'], 'x' => 161, 'y' => 102.5, 'width' => 33, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],
                    ['key' => 'chamber_availability', 'label_ar' => 'توفر غرفة الضغط (Chamber Availability)', 'label_en' => 'Chamber Availability', 'type' => 'select', 'options' => ['Available On-Site (متاحة بالموقع)', 'Standby 30min (جاهزة خلال 30 دقيقة)', 'Emergency Evacuation (نقل طوارئ)'], 'x' => 75, 'y' => 110, 'width' => 30, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],
                    ['key' => 'altitude', 'label_ar' => 'الارتفاع عن سطح البحر (Altitude)', 'label_en' => 'Altitude', 'type' => 'select', 'options' => ['Sea Level (<300m)', '300m - 700m', '>700m (High Altitude)'], 'x' => 161, 'y' => 110, 'width' => 33, 'height' => 5.5, 'page' => 1, 'section' => 'جدول خطة الغوص'],

                    // Section 3: Checkboxes
                    ['key' => 'emergency_sheet_completed', 'label_ar' => 'استيفاء ملف خطة الطوارئ', 'label_en' => 'Emergency Planning Sheet Completed', 'type' => 'select', 'options' => ['Yes (نعم)', 'No (لا)'], 'x' => 150.5, 'y' => 119.5, 'width' => 6, 'height' => 5, 'page' => 1, 'section' => 'استيفاء متطلبات السلامة'],
                    ['key' => 'risk_assessment_completed', 'label_ar' => 'استيفاء تقييم المخاطر', 'label_en' => 'Risk Assessment Completed', 'type' => 'select', 'options' => ['Yes (نعم)', 'No (لا)'], 'x' => 150.5, 'y' => 126.0, 'width' => 6, 'height' => 5, 'page' => 1, 'section' => 'استيفاء متطلبات السلامة'],
                    ['key' => 'communication_established', 'label_ar' => 'التأكد من الاتصالات', 'label_en' => 'Communication Established', 'type' => 'select', 'options' => ['Yes (نعم)', 'No (لا)'], 'x' => 150.5, 'y' => 132.5, 'width' => 6, 'height' => 5, 'page' => 1, 'section' => 'استيفاء متطلبات السلامة'],

                    // Section 4: Special Equipment & Risk
                    ['key' => 'special_equipment', 'label_ar' => 'معدات خاصة (Special Equipment)', 'label_en' => 'Special Equipment', 'type' => 'select', 'options' => ['قناع غوص كامل مزود باتصال سلكي (Full Face Mask + Comms)', 'مشعل قطع كهرومائي وقضبان بروكو (Underwater Cutting Torch)', 'مضخة هيدروليكية ومفتاح عزم غاطس (Hydraulic Power Pack)', 'بالونات رفع هوائية وأحزمة تثبيت (Pneumatic Lift Bags & Rigging)', 'معدة غوص سكوبا كاملة مع أسطوانة طوارئ (SCUBA + Bailout)'], 'x' => 35, 'y' => 152, 'width' => 150, 'height' => 5, 'page' => 1, 'section' => 'المعدات الخاصة والمخاطر'],
                    ['key' => 'risk_considerations', 'label_ar' => 'متطلبات خاصة لتقييم المخاطر (Specific Risk Consideration)', 'label_en' => 'Specific Risk Considerations', 'type' => 'select', 'options' => ['التأكد من خلو منطقة الغوص تماماً من الملاحة والرفاصات', 'التحقق من جاهزية أسطوانة الغواص الاحتياطي وفحص الصمامات', 'اختبار الاتصال الصوتي السلكي وفحص ضغط خط الإمداد السطحي', 'التأكد من توفر مسعف الغوص DMT والإسعافات الأولية بجوار المنصة'], 'x' => 35, 'y' => 171.5, 'width' => 150, 'height' => 5, 'page' => 1, 'section' => 'المعدات الخاصة والمخاطر'],

                    // Section 5: Staffing
                    ['key' => 'staff_log_keeping', 'label_ar' => 'مسؤول سجل التسجيل (Log keeping)', 'label_en' => 'Log keeping Staff', 'type' => 'select', 'options' => ['غواص أول / كريم مدحت', 'متدرب / حسام الدين', 'مساعد غواص / وليد سعيد'], 'x' => 72, 'y' => 191.5, 'width' => 110, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_operate_panel', 'label_ar' => 'مشغل لوحة الإمداد / الاتصال (Operate Panel/Comms)', 'label_en' => 'Panel Operator', 'type' => 'select', 'options' => ['كابتن / محمد شريف', 'فني لوحة غوص / سامح مصطفى', 'غواص مشرف / أحمد عصام'], 'x' => 118, 'y' => 200, 'width' => 68, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_operate_plant', 'label_ar' => 'مشغل معدات (Operate Other Plant)', 'label_en' => 'Plant Operator', 'type' => 'select', 'options' => ['فني ضواغط / إبراهيم كمال', 'مشغل وحدة هواء / ماهر علي', 'فني صيانة غوص / أشرف عادل'], 'x' => 88, 'y' => 208.5, 'width' => 98, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_first_aid', 'label_ar' => 'مسعف طبي (First Aid / DMT)', 'label_en' => 'Diver Medic Technician (DMT)', 'type' => 'select', 'options' => ['دكتور / عادل عبد النور (DMT Certified)', 'مسعف بحري / تامر جلال', 'مسعف طوارئ / حسام عزمي'], 'x' => 89, 'y' => 217, 'width' => 97, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_chamber_operator', 'label_ar' => 'مشغل غرفة الضغط (Chamber Operation)', 'label_en' => 'Chamber Operator', 'type' => 'select', 'options' => ['مشغل معتمد / فتحي محمود', 'كابتن / خالد عبد الرحمن', 'فني غرفة ضغط / عماد رجب'], 'x' => 86, 'y' => 225.5, 'width' => 100, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_chamber_attendant', 'label_ar' => 'مساعد مشغل الغرفة (Chamber Attendant)', 'label_en' => 'Chamber Attendant', 'type' => 'select', 'options' => ['مساعد مشغل / ياسر إبراهيم', 'غواص معتمد / هاني عبد الله'], 'x' => 97, 'y' => 234, 'width' => 89, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_extra_standby', 'label_ar' => 'غواص احتياطي إضافي (Extra Standby)', 'label_en' => 'Extra Standby Diver', 'type' => 'select', 'options' => ['غواص طوارئ / حازم شريف', 'غواص جاهز / إسلام مجدي', 'غواص مناوب / عمر هشام'], 'x' => 82, 'y' => 242.5, 'width' => 104, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_extra_attendant', 'label_ar' => 'مساعد إضافي (Extra Attendant)', 'label_en' => 'Extra Attendant', 'type' => 'select', 'options' => ['مساعد مناولة / مصطفى سالم', 'فني حبل إنقاذ / زياد ناصر'], 'x' => 82, 'y' => 251, 'width' => 104, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                    ['key' => 'staff_crane_winches', 'label_ar' => 'عامل أوناش / رافعة (Crane or Winches)', 'label_en' => 'Crane / Winch Operator', 'type' => 'select', 'options' => ['مشغل أوناش بحرية / عبد الله رزق', 'سائق ونش رصيف / صبري حسن'], 'x' => 92, 'y' => 259.5, 'width' => 94, 'height' => 5, 'page' => 1, 'section' => 'مسؤوليات طاقم العمل الإضافي'],
                ]
            ],
            [
                'slug' => '3-dive-record-sheet',
                'name_ar' => '3- سجل الغوص ISO',
                'name_en' => '3- Dive Record Sheet ISO',
                'original_pdf_path' => 'pdf_templates/3-Dive Record Sheet ISO (3).pdf',
                'sort_order' => 3,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم الغواص', 'label_en' => 'Diver Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 45, 'section' => 'معلومات السجل'],
                    ['key' => 'actual_depth', 'label_ar' => 'العمق الفعلي المنفذ (متر)', 'label_en' => 'Actual Depth (m)', 'type' => 'number', 'page' => 1, 'x' => 130, 'y' => 45, 'section' => 'معلومات السجل'],
                    ['key' => 'start_time', 'label_ar' => 'وقت النزول تحت الماء', 'label_en' => 'Left Surface Time', 'type' => 'text', 'page' => 1, 'x' => 45, 'y' => 65, 'section' => 'توقيتات الغطسة'],
                    ['key' => 'surfaced_time', 'label_ar' => 'وقت الخروج إلى السطح', 'label_en' => 'Arrived Surface Time', 'type' => 'text', 'page' => 1, 'x' => 130, 'y' => 65, 'section' => 'توقيتات الغطسة'],
                    ['key' => 'breathing_mixture', 'label_ar' => 'خليط التنفس المستخدم', 'label_en' => 'Breathing Gas Mixture', 'type' => 'select', 'options' => ['Air 21% O2', 'Nitrox 32%', 'Nitrox 36%', 'Oxygen 100%'], 'page' => 1, 'x' => 45, 'y' => 85, 'section' => 'الغازات والمعدة'],
                    ['key' => 'dive_status', 'label_ar' => 'تقييم أداء الغطسة', 'label_en' => 'Dive Outcome Evaluation', 'type' => 'select', 'options' => ['Satisfactory (ناجح ومطابق للتعليمات)', 'Unsatisfactory (غير مطابق)', 'Aborted for Safety (ملغاة لدواعي الأمان)'], 'page' => 1, 'x' => 130, 'y' => 85, 'section' => 'التقييم'],
                ]
            ],
            [
                'slug' => '4-planned-min-times',
                'name_ar' => '4- الحد الأدنى المخطط لأوقات الغوص',
                'name_en' => '4- Planned Minimum Diving Times for each diver',
                'original_pdf_path' => 'pdf_templates/4-Planned Minimum Diving Times for each diver (2).pdf',
                'sort_order' => 4,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم الغواص', 'label_en' => 'Diver Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 50, 'section' => 'بيانات المتدرب'],
                    ['key' => 'total_accumulated_hours', 'label_ar' => 'إجمالي الساعات المجمعة السابقة', 'label_en' => 'Total Accumulated Hours', 'type' => 'number', 'page' => 1, 'x' => 130, 'y' => 50, 'section' => 'أوقات الغوص'],
                    ['key' => 'planned_session_hours', 'label_ar' => 'ساعات الغطسة المخططة اليوم', 'label_en' => 'Planned Session Hours', 'type' => 'number', 'page' => 1, 'x' => 45, 'y' => 70, 'section' => 'أوقات الغوص'],
                    ['key' => 'target_course_requirement', 'label_ar' => 'المتطلب الأدنى المستهدف للدورة', 'label_en' => 'Target Course Requirement', 'type' => 'select', 'options' => ['Commercial Diver 30m (30 Hours)', 'Commercial Diver 50m (50 Hours)', 'Supervisor Level (100 Hours)'], 'page' => 1, 'x' => 130, 'y' => 70, 'section' => 'أوقات الغوص'],
                ]
            ],
            [
                'slug' => '5-pool-hours',
                'name_ar' => '5- ساعات حمام السباحة',
                'name_en' => '5- Pool Hours Record',
                'original_pdf_path' => 'pdf_templates/5-ساعات حمام السباحة.pdf',
                'sort_order' => 5,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم المتدرب', 'label_en' => 'Trainee Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 50, 'section' => 'معلومات التدريب بالحمّام'],
                    ['key' => 'pool_depth', 'label_ar' => 'عمق حمام السباحة المستخدم', 'label_en' => 'Pool Depth Used', 'type' => 'select', 'options' => ['حمام ضحل (0-2m)', 'حمام تدريب عميق (5m)', 'برج القفز والغوص (10m)'], 'page' => 1, 'x' => 130, 'y' => 50, 'section' => 'معلومات التدريب بالحمّام'],
                    ['key' => 'skills_practiced', 'label_ar' => 'المهارات العملية المنفذة', 'label_en' => 'Practical Skills Practiced', 'type' => 'select', 'options' => ['إزالة واستعادة القناع تحت الماء', 'مشاركة الهواء والطفو الإيجابي/المتعادل', 'إزالة وارتداء المعدات تحت الماء (Ditch & Don)', 'التنفس من المنظم الحر وسحب الزميل'], 'page' => 1, 'x' => 45, 'y' => 70, 'section' => 'المهارات والتقييم'],
                    ['key' => 'session_minutes', 'label_ar' => 'مدة التدريب بالدقائق', 'label_en' => 'Duration (Minutes)', 'type' => 'number', 'page' => 1, 'x' => 130, 'y' => 70, 'section' => 'المهارات والتقييم'],
                    ['key' => 'trainer_rating', 'label_ar' => 'تقييم المدرب للمهارة', 'label_en' => 'Instructor Skill Assessment', 'type' => 'select', 'options' => ['Excellent (ممتاز)', 'Good (جيد جداً)', 'Needs Improvement (يحتاج تدريب إضافي)', 'Failed (غير مؤهل)'], 'page' => 1, 'x' => 45, 'y' => 90, 'section' => 'المهارات والتقييم'],
                ]
            ],
            [
                'slug' => '6-oral-theoretical-exam',
                'name_ar' => '6- نتيجة المواد النظرية والشفهي ISO',
                'name_en' => '6- Theoretical & Oral Exam Results ISO',
                'original_pdf_path' => 'pdf_templates/6-oral-theoretical-exam.pdf',
                'sort_order' => 6,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم الطالب / المتدرب', 'label_en' => 'Student / Trainee Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 50, 'section' => 'الدرجات النظرية والشفهية'],
                    ['key' => 'diving_physics_score', 'label_ar' => 'فيزياء الغوص (درجة من 100)', 'label_en' => 'Diving Physics Score', 'type' => 'number', 'page' => 1, 'x' => 130, 'y' => 50, 'section' => 'الدرجات النظرية والشفهية'],
                    ['key' => 'decompression_tables_score', 'label_ar' => 'جداول تخفيف الضغط (درجة من 100)', 'label_en' => 'Decompression Tables Score', 'type' => 'number', 'page' => 1, 'x' => 45, 'y' => 70, 'section' => 'الدرجات النظرية والشفهية'],
                    ['key' => 'oral_exam_evaluation', 'label_ar' => 'تقييم الامتحان الشفهي ولجنة الاختبار', 'label_en' => 'Oral Board Evaluation', 'type' => 'select', 'options' => ['Pass with Distinction (امتياز)', 'Pass (ناجح)', 'Retake Required (إعادة اختبار)', 'Fail (راسب)'], 'page' => 1, 'x' => 130, 'y' => 70, 'section' => 'القرار النهائي'],
                ]
            ],
            [
                'slug' => '7-practical-exam-results',
                'name_ar' => '7- نتيجة المواد العملية ISO',
                'name_en' => '7- Practical Exam Results ISO',
                'original_pdf_path' => 'pdf_templates/7-نتيجه المواد العملية ISO.pdf',
                'sort_order' => 7,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم الغواص المفحوص', 'label_en' => 'Examined Diver Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 50, 'section' => 'التقييم العملي'],
                    ['key' => 'knot_rigging_score', 'label_ar' => 'العقد والتجهيزات البحرية (درجة)', 'label_en' => 'Rigging & Seamanship Score', 'type' => 'number', 'page' => 1, 'x' => 130, 'y' => 50, 'section' => 'التقييم العملي'],
                    ['key' => 'underwater_cutting_score', 'label_ar' => 'اللحام والقطع تحت الماء (درجة)', 'label_en' => 'Underwater Cutting/Welding Score', 'type' => 'number', 'page' => 1, 'x' => 45, 'y' => 70, 'section' => 'التقييم العملي'],
                    ['key' => 'practical_verdict', 'label_ar' => 'النتيجة العملية العامة', 'label_en' => 'Final Practical Verdict', 'type' => 'select', 'options' => ['Competent (مؤهل عملياً)', 'Not Yet Competent (غير مؤهل حالياً)', 'Recommended for Certification (معتمد للشهادة)'], 'page' => 1, 'x' => 130, 'y' => 70, 'section' => 'القرار النهائي'],
                ]
            ],
            [
                'slug' => '8-diver-medical-details',
                'name_ar' => '8- الفحص الطبي للغواصين وإقرار اللياقة',
                'name_en' => '8- Diver Medical Examination & Fitness Sign-off',
                'original_pdf_path' => 'pdf_templates/8-diver-medical-details.pdf',
                'sort_order' => 8,
                'fields' => [
                    ['key' => 'diver_name', 'label_ar' => 'اسم الغواص', 'label_en' => 'Diver Full Name', 'type' => 'text', 'is_diver_name' => true, 'page' => 1, 'x' => 45, 'y' => 45, 'section' => 'الفحص السريري'],
                    ['key' => 'ear_nose_throat', 'label_ar' => 'فحص الأذن والأنف ومعادلة الضغط', 'label_en' => 'ENT & Equalization Exam', 'type' => 'select', 'options' => ['Normal - Clears Easily (سليم - يعادل بسهولة)', 'Tympanic Congestion (احتقان بطبلة الأذن)', 'Eustachian Dysfunction (عطل في قناة استاكيوس)'], 'page' => 1, 'x' => 130, 'y' => 45, 'section' => 'الفحص السريري'],
                    ['key' => 'pulmonary_function', 'label_ar' => 'وظائف الرئة والصدر', 'label_en' => 'Chest & Lung Function', 'type' => 'select', 'options' => ['Clear & Normal (سليم تماماً)', 'Restricted Flow (ضيق بالتنفس)', 'Abnormal X-Ray (فحص غير سليم)'], 'page' => 1, 'x' => 45, 'y' => 65, 'section' => 'الفحص السريري'],
                    ['key' => 'medical_verdict', 'label_ar' => 'القرار الطبي النهائي', 'label_en' => 'Final Medical Sign-off', 'type' => 'select', 'options' => ['Fit for Commercial Diving (لائق للغوص التجاري)', 'Fit with Restriction Max 20m (لائق بحد أقصى 20 متر)', 'Temporarily Unfit (غير لائق مؤقتاً)', 'Permanently Unfit (غير لائق نهائياً)'], 'page' => 1, 'x' => 130, 'y' => 65, 'section' => 'القرار الطبي'],
                ]
            ],
        ];

        foreach ($templatesData as $tData) {
            $template = FormTemplate::updateOrCreate(
                ['slug' => $tData['slug']],
                [
                    'name_ar' => $tData['name_ar'],
                    'name_en' => $tData['name_en'],
                    'original_pdf_path' => $tData['original_pdf_path'],
                    'is_active' => true,
                    'sort_order' => $tData['sort_order'],
                ]
            );

            foreach ($tData['fields'] as $order => $fData) {
                $field = FormTemplateField::updateOrCreate(
                    [
                        'form_template_id' => $template->id,
                        'field_key' => $fData['key'],
                    ],
                    [
                        'label_ar' => $fData['label_ar'],
                        'label_en' => $fData['label_en'],
                        'type' => $fData['type'],
                        'x' => $fData['x'] ?? 50,
                        'y' => $fData['y'] ?? 50,
                        'width' => $fData['width'] ?? 100,
                        'height' => $fData['height'] ?? 5,
                        'page' => $fData['page'] ?? 1,
                        'section' => $fData['section'] ?? 'عام',
                        'is_diver_name' => $fData['is_diver_name'] ?? false,
                        'sort_order' => $order + 1,
                    ]
                );

                if (! empty($fData['options']) && $fData['type'] === 'select') {
                    foreach ($fData['options'] as $opt) {
                        FieldOption::firstOrCreate([
                            'form_template_field_id' => $field->id,
                            'value' => $opt,
                        ], [
                            'label_ar' => $opt,
                            'label_en' => $opt,
                        ]);
                    }
                }
            }
        }

        // 4. Seed Books for the Library
        $booksData = [
            [
                'title_ar' => 'دليل غواص العمليات البحرية والتجارية',
                'title_en' => 'Commercial Diving Manual & Safety Standards',
                'file_path' => 'books/commercial_diving_manual.pdf',
                'allow_download' => true,
                'is_published' => true,
                'roles' => ['diver', 'training_diver'],
            ],
            [
                'title_ar' => 'جداول تقليل الضغط للبحرية الأمريكية - الإصدار 7',
                'title_en' => 'US Navy Decompression Tables Revision 7',
                'file_path' => 'books/us_navy_decompression_tables.pdf',
                'allow_download' => false,
                'is_published' => true,
                'roles' => ['diver', 'training_diver'],
            ],
            [
                'title_ar' => 'أسس تدريب الغواص المبتدئ والمهارات الأساسية',
                'title_en' => 'Trainee Diver Fundamentals & Pool Skills',
                'file_path' => 'books/trainee_fundamentals.pdf',
                'allow_download' => false,
                'is_published' => true,
                'roles' => ['training_diver'],
            ],
        ];

        foreach ($booksData as $bData) {
            $book = Book::updateOrCreate(
                ['title_en' => $bData['title_en']],
                [
                    'title_ar' => $bData['title_ar'],
                    'file_path' => $bData['file_path'],
                    'allow_download' => $bData['allow_download'],
                    'is_published' => $bData['is_published'],
                ]
            );

            // Assign roles
            BookRole::where('book_id', $book->id)->delete();
            foreach ($bData['roles'] as $roleName) {
                BookRole::create([
                    'book_id' => $book->id,
                    'role_name' => $roleName,
                ]);
            }
        }

        // 5. Seed Initial Dive Plans for Instructors (to test SKU, search & ownership)
        $divePlanTemplate = FormTemplate::where('slug', '2-dive-plan')->first();

        $plansData = [
            [
                'id' => 1001,
                'sku' => 'DP-1001',
                'instructor_id' => $instructor1->id,
                'diver_name' => 'طارق غواص (Tarek Diver)',
                'status' => 'completed',
                'values' => [
                    'course_no' => 'DP-WI-2/1 (Surface Supply)',
                    'start_date' => '2026-11-20',
                    'site_location' => 'مقر الأكاديمية - أبو قير',
                    'structure' => 'رصيف خرساني بحري (Concrete Pier)',
                    'task' => 'تدريب عملي على الغوص السطحي (Surface Supply Drill)',
                    'team' => 'طارق غواص (Tarek Diver)',
                    'supervisor' => 'كابتن / أحمد عصام',
                    'water_temp' => '22°C',
                    'dive_depth' => '20-30m',
                    'gas_mixture' => 'Air 21% O2',
                    'bottom_time' => '45 min',
                    'decompression_time' => 'No Decompression (NDL)',
                    'chamber_availability' => 'Available On-Site (متاحة بالموقع)',
                    'altitude' => 'Sea Level (<300m)',
                    'emergency_sheet_completed' => 'Yes (نعم)',
                    'risk_assessment_completed' => 'Yes (نعم)',
                    'communication_established' => 'Yes (نعم)',
                    'special_equipment' => 'قناع غوص كامل مزود باتصال سلكي (Full Face Mask + Comms)',
                    'risk_considerations' => 'التأكد من خلو منطقة الغوص تماماً من الملاحة والرفاصات',
                    'staff_log_keeping' => 'غواص أول / كريم مدحت',
                    'staff_operate_panel' => 'كابتن / محمد شريف',
                    'staff_operate_plant' => 'فني ضواغط / إبراهيم كمال',
                    'staff_first_aid' => 'دكتور / عادل عبد النور (DMT Certified)',
                    'staff_chamber_operator' => 'مشغل معتمد / فتحي محمود',
                    'staff_chamber_attendant' => 'مساعد مشغل / ياسر إبراهيم',
                    'staff_extra_standby' => 'غواص طوارئ / حازم شريف',
                    'staff_extra_attendant' => 'مساعد مناولة / مصطفى سالم',
                    'staff_crane_winches' => 'مشغل أوناش بحرية / عبد الله رزق',
                ],
            ],
            [
                'id' => 1002,
                'sku' => 'DP-1002',
                'instructor_id' => $instructor1->id,
                'diver_name' => 'سعيد محمود (Saeed Mahmoud)',
                'status' => 'draft',
                'values' => [
                    'course_no' => 'DP-WI-2/1 (Surface Supply)',
                    'start_date' => '2026-11-25',
                    'site_location' => 'رصيف التدريب البحري',
                    'structure' => 'منصة تدريب غوص (Training Platform)',
                    'task' => 'تفتيش ومعاينة المنشآت تحت الماء (Underwater Inspection)',
                    'team' => 'سعيد محمود (Saeed Mahmoud)',
                    'supervisor' => 'كابتن / محمد شريف',
                    'water_temp' => '20°C',
                    'dive_depth' => '10-20m',
                    'gas_mixture' => 'Nitrox EAN32',
                    'bottom_time' => '30 min',
                    'decompression_time' => 'No Decompression (NDL)',
                    'chamber_availability' => 'Available On-Site (متاحة بالموقع)',
                    'altitude' => 'Sea Level (<300m)',
                    'emergency_sheet_completed' => 'Yes (نعم)',
                    'risk_assessment_completed' => 'Yes (نعم)',
                    'communication_established' => 'Yes (نعم)',
                    'special_equipment' => 'معدة غوص سكوبا كاملة مع أسطوانة طوارئ (SCUBA + Bailout)',
                    'risk_considerations' => 'التحقق من جاهزية أسطوانة الغواص الاحتياطي وفحص الصمامات',
                    'staff_log_keeping' => 'متدرب / حسام الدين',
                    'staff_operate_panel' => 'فني لوحة غوص / سامح مصطفى',
                    'staff_operate_plant' => 'مشغل وحدة هواء / ماهر علي',
                    'staff_first_aid' => 'مسعف بحري / تامر جلال',
                    'staff_chamber_operator' => 'كابتن / خالد عبد الرحمن',
                    'staff_chamber_attendant' => 'غواص معتمد / هاني عبد الله',
                    'staff_extra_standby' => 'غواص جاهز / إسلام مجدي',
                    'staff_extra_attendant' => 'فني حبل إنقاذ / زياد ناصر',
                    'staff_crane_winches' => 'سائق ونش رصيف / صبري حسن',
                ],
            ],
            [
                'id' => 1003,
                'sku' => 'DP-1003',
                'instructor_id' => $instructor2->id,
                'diver_name' => 'حازم شريف (Hazem Sherif)',
                'status' => 'completed',
                'values' => [
                    'course_no' => 'DP-WI-2/2 (Air Diving)',
                    'start_date' => '2026-11-22',
                    'site_location' => 'موقع الغوص المفتوح - الإسكندرية',
                    'structure' => 'قاع رملي مفتوح (Sandy Seabed)',
                    'task' => 'تدريب طوارئ وانتشال (Emergency & Rescue Drill)',
                    'team' => 'حازم شريف (Hazem Sherif)',
                    'supervisor' => 'كابتن / خالد عبد الرحمن',
                    'water_temp' => '18°C',
                    'dive_depth' => '30-40m',
                    'gas_mixture' => 'Air 21% O2',
                    'bottom_time' => '20 min',
                    'decompression_time' => '3m / 5 min',
                    'chamber_availability' => 'Standby 30min (جاهزة خلال 30 دقيقة)',
                    'altitude' => 'Sea Level (<300m)',
                    'emergency_sheet_completed' => 'Yes (نعم)',
                    'risk_assessment_completed' => 'Yes (نعم)',
                    'communication_established' => 'Yes (نعم)',
                    'special_equipment' => 'بالونات رفع هوائية وأحزمة تثبيت (Pneumatic Lift Bags & Rigging)',
                    'risk_considerations' => 'اختبار الاتصال الصوتي السلكي وفحص ضغط خط الإمداد السطحي',
                    'staff_log_keeping' => 'مساعد غواص / وليد سعيد',
                    'staff_operate_panel' => 'غواص مشرف / أحمد عصام',
                    'staff_operate_plant' => 'فني صيانة غوص / أشرف عادل',
                    'staff_first_aid' => 'مسعف طوارئ / حسام عزمي',
                    'staff_chamber_operator' => 'فني غرفة ضغط / عماد رجب',
                    'staff_chamber_attendant' => 'مساعد مشغل / ياسر إبراهيم',
                    'staff_extra_standby' => 'غواص مناوب / عمر هشام',
                    'staff_extra_attendant' => 'مساعد مناولة / مصطفى سالم',
                    'staff_crane_winches' => 'مشغل أوناش بحرية / عبد الله رزق',
                ],
            ],
        ];

        foreach ($plansData as $pData) {
            $plan = DivePlan::withoutGlobalScopes()->updateOrCreate(
                ['id' => $pData['id']],
                [
                    'sku' => $pData['sku'],
                    'instructor_id' => $pData['instructor_id'],
                    'form_template_id' => $divePlanTemplate->id,
                    'diver_name' => $pData['diver_name'],
                    'status' => $pData['status'],
                ]
            );

            foreach ($pData['values'] as $key => $val) {
                DivePlanValue::updateOrCreate(
                    [
                        'dive_plan_id' => $plan->id,
                        'field_key' => $key,
                    ],
                    [
                        'value' => $val,
                    ]
                );
            }
        }

        // Seed Master Variables and options from template fields
        \App\Services\MasterVariableSyncService::seedFromExistingFields();
    }
}
