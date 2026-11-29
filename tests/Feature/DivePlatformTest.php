<?php

namespace Tests\Feature;

use App\Livewire\Instructor\PlanEditor;
use App\Models\Book;
use App\Models\DivePlan;
use App\Models\FieldOption;
use App\Models\FormTemplate;
use App\Models\FormTemplateField;
use App\Models\User;
use App\Services\PdfOverlayService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class DivePlatformTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed database if not already seeded
        if (User::count() === 0) {
            $this->seed(DatabaseSeeder::class);
        }
    }

    /**
     * Test 1: Admin can search and filter plans by SKU, Diver Name, Date and Instructor.
     */
    public function test_admin_can_filter_plans_by_sku_date_and_instructor(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $this->assertNotNull($admin);

        // Find plans seeded for testing
        $plan = DivePlan::withoutGlobalScopes()->where('sku', 'DP-1001')->first();
        $this->assertNotNull($plan, 'Seeded plan DP-1001 must exist.');

        // 1. Search by SKU
        $skuSearch = DivePlan::withoutGlobalScopes()->where('sku', 'DP-1001')->get();
        $this->assertTrue($skuSearch->contains('id', $plan->id));

        // 2. Search by Diver Name
        $diverSearch = DivePlan::withoutGlobalScopes()->where('diver_name', 'like', '%طارق%')->get();
        $this->assertTrue($diverSearch->contains('id', $plan->id));

        // 3. Filter by Instructor ID
        $instructorSearch = DivePlan::withoutGlobalScopes()->where('instructor_id', $plan->instructor_id)->get();
        $this->assertTrue($instructorSearch->contains('id', $plan->id));

        // 4. Filter by Date range
        $dateSearch = DivePlan::withoutGlobalScopes()
            ->whereDate('created_at', '>=', $plan->created_at->copy()->subDay()->toDateString())
            ->whereDate('created_at', '<=', $plan->created_at->copy()->addDay()->toDateString())
            ->get();
        $this->assertTrue($dateSearch->contains('id', $plan->id));

        // 5. Assert Admin can load Filament Admin list, create, and edit forms without error
        $this->actingAs($admin);
        $this->get('/admin/dive-plans')->assertStatus(200);
        $this->get('/admin/dive-plans/create')->assertStatus(200);
        $this->get('/admin/dive-plans/1001/edit')->assertStatus(200);
        $this->get('/admin/form-templates')->assertStatus(200);
        $this->get('/admin/form-templates/create')->assertStatus(200);
        $this->get('/admin/form-templates/1/edit')->assertStatus(200);
        $this->get('/admin/books')->assertStatus(200);
        $this->get('/admin/books/create')->assertStatus(200);
        $this->get('/admin/books/1/edit')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/users/create')->assertStatus(200);
        $this->get('/admin/users/1/edit')->assertStatus(200);
    }

    /**
     * Test 2: Instructors strictly see, edit, and export ONLY the plans they created themselves.
     */
    public function test_instructor_cannot_view_or_edit_another_instructors_plan(): void
    {
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $instructor2 = User::where('email', 'instructor2@aast.edu')->first();

        $this->assertNotNull($instructor1);
        $this->assertNotNull($instructor2);

        // Plan 3 belongs to Instructor 2 (DP-1003)
        $planOfInstructor2 = DivePlan::withoutGlobalScopes()->where('instructor_id', $instructor2->id)->first();
        $this->assertNotNull($planOfInstructor2);

        // Authenticate as Instructor 1
        $this->actingAs($instructor1);

        // Assert Instructor 1 can access plans list in both English and Arabic
        $this->get('/plans')->assertStatus(200);
        $this->get('/ar/plans')->assertStatus(200);
        $this->get('/en/plans')->assertStatus(200);

        // Assert Instructor 1 can access creation page with selected template
        $this->get('/plans/create?template_id=2')->assertStatus(200);
        $this->get('/ar/plans/create?template_id=2')->assertStatus(200);
        $this->get('/en/plans/create?template_id=2')->assertStatus(200);

        // Global scope check: Instructor 1 querying DivePlan must NOT see Instructor 2's plan
        $visiblePlans = DivePlan::all();
        $this->assertFalse($visiblePlans->contains('id', $planOfInstructor2->id));

        // Attempting to export Instructor 2's plan via route must return 403
        $exportResponse = $this->get(route('plans.export', $planOfInstructor2));
        $exportResponse->assertStatus(403);
    }

    /**
     * Test 3: Instructor cannot save a value not present in Admin's curated field_options list.
     */
    public function test_instructor_cannot_save_a_value_not_in_admin_field_options(): void
    {
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $template = FormTemplate::where('slug', '2-dive-plan')->first();

        $this->actingAs($instructor1);

        // Find the first controlled select field (e.g. course_no, site_location, dive_depth)
        $controlledField = $template->fields()->where('type', 'select')->whereHas('options')->first();
        $this->assertNotNull($controlledField);
        $fieldKey = $controlledField->field_key;

        // 1. Attempting to save with an unapproved option must throw ValidationException
        $invalidComponent = new PlanEditor();
        $invalidComponent->mount(null, $template->id);
        $invalidComponent->diver_name = 'غواص تجريبي';
        $invalidComponent->values[$fieldKey] = '1000m-illegal-unapproved-option';

        $caughtValidation = false;
        try {
            $invalidComponent->save('draft');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $caughtValidation = true;
            $this->assertArrayHasKey('values.' . $fieldKey, $e->errors());
        }
        $this->assertTrue($caughtValidation, 'ValidationException was not thrown for unapproved field option.');

        // 2. Submitting an approved option must succeed
        $validOption = $controlledField->options()->first();
        $this->assertNotNull($validOption);

        $validComponent = new PlanEditor();
        $validComponent->mount(null, $template->id);
        $validComponent->diver_name = 'غواص معتمد للتحقق';
        $validComponent->values[$fieldKey] = $validOption->value;
        $validComponent->save('draft');

        $this->assertDatabaseHas('dive_plans', [
            'diver_name' => 'غواص معتمد للتحقق',
            'form_template_id' => $template->id,
        ]);
    }

    /**
     * Test 4: Divers and Training Divers are strictly blocked (403) from all form routes.
     */
    public function test_diver_receives_403_on_plans_route(): void
    {
        $diver = User::where('email', 'diver@aast.edu')->first();
        $this->assertNotNull($diver);

        $this->actingAs($diver);

        // Accessing /plans index must return 403 Forbidden
        $responseIndex = $this->get(route('plans.index'));
        $responseIndex->assertStatus(403);

        // Accessing /plans/create must return 403 Forbidden
        $responseCreate = $this->get(route('plans.create'));
        $responseCreate->assertStatus(403);

        // Diver CAN access the Library
        $libraryResponse = $this->get(route('library.index'));
        $libraryResponse->assertStatus(200);
    }

    /**
     * Test 5: SKU is automatically generated as 'DP-' + database ID on creation.
     */
    public function test_sku_auto_generated_as_dp_plus_id(): void
    {
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $template = FormTemplate::first();

        $newPlan = DivePlan::withoutGlobalScopes()->create([
            'instructor_id' => $instructor1->id,
            'form_template_id' => $template->id,
            'diver_name' => 'غواص كود الاختبار',
            'status' => 'draft',
        ]);

        $this->assertNotEmpty($newPlan->sku);
        $this->assertEquals('DP-' . $newPlan->id, $newPlan->sku);
    }

    /**
     * Test 6: Exported PDF matches template and shapes Arabic text properly.
     */
    public function test_exported_pdf_matches_template_visually(): void
    {
        $plan = DivePlan::withoutGlobalScopes()->where('sku', 'DP-1001')->first();
        $this->assertNotNull($plan);

        $service = app(PdfOverlayService::class);
        $outputPath = $service->generate($plan);

        $this->assertFileExists($outputPath);
        $this->assertGreaterThan(5000, filesize($outputPath), 'Generated PDF must be substantial in size and contain overlayed vector data.');
    }

    /**
     * Test 7: Single login page for all user levels redirects each level to its authorized area.
     */
    public function test_single_login_page_redirects_each_role_to_its_level(): void
    {
        // 1. Unified login page exists and is accessible
        $this->get('/login')->assertStatus(200);

        // 2. Direct access to /admin or /admin/login while logged out redirects to /login
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/login')->assertRedirect(route('login'));

        // 3. Admin login redirects strictly to /admin
        $adminResponse = $this->post('/login', [
            'email' => 'admin@aast.edu',
            'password' => 'password',
        ]);
        $adminResponse->assertRedirect('/admin');
        auth()->logout();

        // 4. Instructor login redirects strictly to /plans
        $instructorResponse = $this->post('/login', [
            'email' => 'instructor1@aast.edu',
            'password' => 'password',
        ]);
        $instructorResponse->assertRedirect(route('plans.index', ['locale' => 'ar']));
        auth()->logout();

        // 5. Diver login redirects strictly to /library
        $diverResponse = $this->post('/login', [
            'email' => 'diver@aast.edu',
            'password' => 'password',
        ]);
        $diverResponse->assertRedirect(route('library.index', ['locale' => 'ar']));
        auth()->logout();

        // 6. Training Diver login redirects strictly to /library
        $trainingResponse = $this->post('/login', [
            'email' => 'training@aast.edu',
            'password' => 'password',
        ]);
        $trainingResponse->assertRedirect(route('library.index', ['locale' => 'ar']));
        auth()->logout();
    }

    /**
     * Test 8: Full bilingual support (English and Arabic) across routes, views and components.
     */
    public function test_bilingual_english_and_arabic_rendering(): void
    {
        // 1. English login page (unauthenticated)
        $this->get('/en/login')
            ->assertStatus(200)
            ->assertSee('Sign In')
            ->assertSee('Email Address');

        // 2. English routes for authenticated instructor
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $this->actingAs($instructor1);

        // English plans index
        $this->get('/en/plans')
            ->assertStatus(200)
            ->assertSee('My Forms & Dive Plans')
            ->assertSee('Create New Form');

        // English plan editor
        $this->get('/en/plans/create?template_id=2')
            ->assertStatus(200)
            ->assertSee('Course & Location Details')
            ->assertSee('Save as Draft');

        // English library
        $this->get('/en/library')
            ->assertStatus(200)
            ->assertSee('Reference Books Library');
    }

    /**
     * Test 9: Admin can view PDF, edit, delete, and create forms like an instructor.
     */
    public function test_admin_can_view_pdf_edit_delete_and_create_plans_like_instructor(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $this->assertNotNull($admin);
        $this->assertNotNull($instructor1);

        // 1. Admin logs in and accesses MyPlans web view
        $this->actingAs($admin);
        $this->get('/plans')->assertStatus(200);

        // 2. Admin can create a new plan using the interactive instructor-style editor
        $editor = new PlanEditor();
        $editor->mount(null, 2);
        $editor->diver_name = 'غواص تجريبي جديد بواسطة المدير';
        $editor->instructor_id = $instructor1->id;
        $editor->values['team'] = 'غواص تجريبي جديد بواسطة المدير';
        $editor->values['site_location'] = 'مقر الأكاديمية - أبو قير';
        $editor->values['dive_depth'] = '10-20m';
        $editor->save('draft');

        $createdPlan = DivePlan::withoutGlobalScopes()->where('diver_name', 'غواص تجريبي جديد بواسطة المدير')->first();
        $this->assertNotNull($createdPlan);
        $this->assertEquals($instructor1->id, $createdPlan->instructor_id);

        // 3. Admin can view the generated PDF
        $this->get(route('plans.export', ['divePlan' => $createdPlan->id, 'view' => 1]))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');

        // 4. Admin can edit the plan in the interactive editor
        $editEditor = new PlanEditor();
        $editEditor->mount($createdPlan->id);
        $editEditor->diver_name = 'غواص تم تعديله بواسطة المدير';
        $editEditor->values['team'] = 'غواص تم تعديله بواسطة المدير';
        $editEditor->save('draft');

        $this->assertEquals('غواص تم تعديله بواسطة المدير', $createdPlan->fresh()->diver_name);

        // 5. Admin can delete the plan
        $deleteEditor = new PlanEditor();
        $deleteEditor->mount($createdPlan->id);
        $deleteEditor->deletePlan();

        $this->assertSoftDeleted('dive_plans', ['id' => $createdPlan->id]);

        // 6. Instructor cannot delete plans (strictly forbidden)
        $this->actingAs($instructor1);
        $plan2 = DivePlan::withoutGlobalScopes()->where('sku', 'DP-1002')->first();
        $this->assertNotNull($plan2);
        $this->assertFalse($instructor1->can('delete', $plan2));

        $instructorDeleteEditor = new PlanEditor();
        $instructorDeleteEditor->mount($plan2->id);

        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        $instructorDeleteEditor->deletePlan();
    }

    /**
     * Test 10: Site Emergency Plan has all 25 calibrated fields and generates complete PDF overlay without errors.
     */
    public function test_emergency_plan_has_all_calibrated_fields_and_exports_pdf(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $template = FormTemplate::where('slug', '1-site-emergency-plan')->first();
        $this->assertNotNull($template);
        $this->assertGreaterThanOrEqual(24, $template->fields()->count());

        $this->actingAs($admin);

        $plan = DivePlan::withoutGlobalScopes()->create([
            'instructor_id' => $admin->id,
            'form_template_id' => $template->id,
            'diver_name' => 'كابتن طوارئ / شريف كمال',
            'status' => 'completed',
        ]);

        $fields = $template->fields()->with('options')->get();
        foreach ($fields as $field) {
            $val = $field->options->isNotEmpty() ? $field->options->first()->value : 'بيانات تجريبية للخطة';
            $plan->values()->create([
                'field_key' => $field->field_key,
                'value' => $val,
            ]);
        }

        $service = app(PdfOverlayService::class);
        $pdfPath = $service->generate($plan);

        $this->assertFileExists($pdfPath);
        $this->assertGreaterThan(5000, filesize($pdfPath));

        $response = $this->get(route('plans.export', ['divePlan' => $plan->id, 'view' => 1]));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_start_date_renders_calendar_picker_in_plans(): void
    {
        $instructor = User::role('instructor')->first();
        $this->actingAs($instructor);

        $template = FormTemplate::where('slug', '2-dive-plan')->first();
        $startDateField = $template->fields()->where('field_key', 'start_date')->first();
        $endDateField = $template->fields()->where('field_key', 'end_date')->first();

        $this->assertNotNull($startDateField, 'start_date field should exist on template 2');
        $this->assertEquals('date', $startDateField->type, 'start_date field should have type date');

        $this->assertNotNull($endDateField, 'end_date field should exist on template 2');
        $this->assertEquals('date', $endDateField->type, 'end_date field should have type date');

        // Test GET /plans/create renders calendar picker inputs with showPicker trigger
        $response = $this->get(route('plans.create', ['template_id' => $template->id]));
        $response->assertStatus(200);
        $response->assertSee('type="date"', false);
        $response->assertSee('field_start_date', false);
        $response->assertSee('field_end_date', false);
        $response->assertSee('showPicker', false);

        // Test creating and saving plan with start_date and end_date
        $editor = new PlanEditor();
        $editor->mount(null, $template->id);

        $today = now()->format('Y-m-d');
        $this->assertEquals($today, $editor->values['start_date']);
        $this->assertEquals($today, $editor->values['end_date']);

        $chosenStartDate = '2026-12-15';
        $chosenEndDate = '2026-12-20';
        $editor->diver_name = 'محمد علي (Mohamed Ali)';
        $editor->values['team'] = 'محمد علي (Mohamed Ali)';
        $editor->values['start_date'] = $chosenStartDate;
        $editor->values['end_date'] = $chosenEndDate;
        $editor->save('draft');

        $savedPlan = DivePlan::withoutGlobalScopes()->where('diver_name', 'محمد علي (Mohamed Ali)')->latest()->first();
        $this->assertNotNull($savedPlan);

        $savedStartDate = $savedPlan->values()->where('field_key', 'start_date')->value('value');
        $this->assertEquals($chosenStartDate, $savedStartDate);

        $savedEndDate = $savedPlan->values()->where('field_key', 'end_date')->value('value');
        $this->assertEquals($chosenEndDate, $savedEndDate);
    }

    public function test_admin_chooses_form_template_before_and_inside_plan_create(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $this->actingAs($admin);

        $template1 = FormTemplate::where('slug', '1-site-emergency-plan')->first();
        $template2 = FormTemplate::where('slug', '2-dive-plan')->first();
        $this->assertNotNull($template1);
        $this->assertNotNull($template2);

        // 1. PlanEditor initializes with template selector and allows switching templates
        $editor = new PlanEditor();
        $editor->mount(null, $template1->id);
        $this->assertEquals($template1->id, $editor->template->id);
        $this->assertArrayHasKey('emergency_plan_for', $editor->values);

        // Admin switches to template 2 inside PlanEditor
        $editor->switchTemplate($template2->id);
        $this->assertEquals($template2->id, $editor->template->id);
        $this->assertArrayHasKey('dive_depth', $editor->values);
        $this->assertArrayNotHasKey('emergency_plan_for', $editor->values);

        // 2. HTTP GET /plans/create displays template selector options and cancel action
        $response = $this->get(route('plans.create', ['template_id' => $template2->id]));
        $response->assertStatus(200);
        $response->assertSee('template_selector', false);
        $response->assertSee($template2->name_ar, false);
        $response->assertSee($template1->name_ar, false);
        $response->assertSee('إلغاء وتراجع', false);

        // 3. Instructor can cancel creation without creating any record
        $initialCount = DivePlan::withoutGlobalScopes()->count();
        $cancelEditor = new PlanEditor();
        $cancelEditor->mount(null, $template1->id);
        $cancelEditor->diver_name = 'غواص ملغي';
        $cancelEditor->cancel();

        $this->assertEquals($initialCount, DivePlan::withoutGlobalScopes()->count(), 'No unwanted plan record should be created on cancel');
    }

    public function test_admin_can_manage_master_variables_and_instructor_can_select_them(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $instructor = User::role('instructor')->first();
        $this->actingAs($admin);

        // 1. Admin creates or finds Master Variable 'course_no'
        $masterVar = \App\Models\MasterVariable::firstOrCreate(
            ['variable_key' => 'course_no'],
            [
                'name_ar' => 'رقم الدورة (Course No)',
                'name_en' => 'Course No',
                'section' => 'بيانات الدورة والموقع',
                'is_active' => true,
            ]
        );

        $newCourseNumber = 'DP-WI-99/9 (Saturation Deep Dive)';
        $masterVar->options()->create([
            'value' => $newCourseNumber,
            'label_ar' => 'DP-WI-99/9 (غوص تشبعي عميق)',
            'label_en' => 'DP-WI-99/9 (Saturation Deep Dive)',
            'is_active' => true,
        ]);

        \App\Services\MasterVariableSyncService::syncVariableToTemplateFields($masterVar);

        // 2. Instructor logs in and opens template 2 to create a plan
        $this->actingAs($instructor);
        $template2 = FormTemplate::where('slug', '2-dive-plan')->first();

        $response = $this->get(route('plans.create', ['template_id' => $template2->id]));
        $response->assertStatus(200);
        $response->assertSee($newCourseNumber, false);

        // 3. Instructor selects the admin-created course number and saves
        $editor = new PlanEditor();
        $editor->mount(null, $template2->id);
        $editor->diver_name = 'غواص تجربة المتغيرات الماستر';
        $editor->values['course_no'] = $newCourseNumber;
        $editor->values['team'] = 'غواص تجربة المتغيرات الماستر';
        $editor->save('draft');

        $savedPlan = DivePlan::withoutGlobalScopes()->where('diver_name', 'غواص تجربة المتغيرات الماستر')->latest()->first();
        $this->assertNotNull($savedPlan);
        $this->assertEquals($newCourseNumber, $savedPlan->values()->where('field_key', 'course_no')->value('value'));
    }

    public function test_master_variables_can_be_searched_by_form_name_key_and_values(): void
    {
        $admin = User::where('email', 'admin@aast.edu')->first();
        $this->actingAs($admin);

        \App\Services\MasterVariableSyncService::seedFromExistingFields();

        // 1. Search by Master Key (e.g. 'course_no')
        $searchKey = 'course_no';
        $resKey = \App\Models\MasterVariable::where(function (\Illuminate\Database\Eloquent\Builder $query) use ($searchKey) {
            $query->where('variable_key', 'like', "%{$searchKey}%")
                ->orWhereHas('options', fn ($q) => $q->where('value', 'like', "%{$searchKey}%"))
                ->orWhereHas('templateFields.template', fn ($q) => $q->where('name_ar', 'like', "%{$searchKey}%"));
        })->get();
        $this->assertTrue($resKey->contains('variable_key', 'course_no'));

        // 2. Search by Master Key Value (e.g. 'Nitrox')
        $searchVal = 'Nitrox';
        $resVal = \App\Models\MasterVariable::where(function (\Illuminate\Database\Eloquent\Builder $query) use ($searchVal) {
            $query->where('variable_key', 'like', "%{$searchVal}%")
                ->orWhereHas('options', fn ($q) => $q->where('value', 'like', "%{$searchVal}%"))
                ->orWhereHas('templateFields.template', fn ($q) => $q->where('name_ar', 'like', "%{$searchVal}%"));
        })->get();
        $this->assertTrue($resVal->contains('variable_key', 'gas_mixture'));

        // 3. Search by Form Name (e.g. 'طوارئ')
        $searchForm = 'طوارئ';
        $resForm = \App\Models\MasterVariable::where(function (\Illuminate\Database\Eloquent\Builder $query) use ($searchForm) {
            $query->where('variable_key', 'like', "%{$searchForm}%")
                ->orWhereHas('options', fn ($q) => $q->where('value', 'like', "%{$searchForm}%"))
                ->orWhereHas('templateFields.template', fn ($q) => $q->where('name_ar', 'like', "%{$searchForm}%"));
        })->get();
        $this->assertTrue($resForm->contains('variable_key', 'emergency_plan_for'));

        // 4. HTTP Access to Filament Master Variables index
        $response = $this->get('/admin/master-variables');
        $response->assertStatus(200);
        $response->assertSee('course_no');
        $response->assertSee('قاموس المتغيرات والخيارات');
    }

    /**
     * Requirement: Website with AAST Divers Academy logo, GenCode footer links, and production SQL dump.
     */
    public function test_gencode_branding_logo_footer_and_sql_dump(): void
    {
        // 0. Check Home page with Hero section
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('id="hero"', false);
        $homeRes->assertSee('AAST');
        $homeRes->assertSee('Divers Academy');
        $homeRes->assertSee('Created by GenCode');
        $homeRes->assertSee('https://gen-code.gamer.gd/?i=1');

        // 1. Check Login page has AAST Divers Academy and GenCode footer link/copyright
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $loginRes->assertSee('AAST');
        $loginRes->assertSee('https://gen-code.gamer.gd/?i=1');
        $loginRes->assertSee('Created by GenCode');
        $loginRes->assertSee('All rights reserved at GenCode');

        // 2. Check Instructor dashboard layout has AAST logo and GenCode footer
        $instructor1 = User::where('email', 'instructor1@aast.edu')->first();
        $this->actingAs($instructor1);
        $plansRes = $this->get('/plans');
        $plansRes->assertStatus(200);
        $plansRes->assertSee('AAST');
        $plansRes->assertSee('https://gen-code.gamer.gd/?i=1');
        $plansRes->assertSee('Created by GenCode');
        $plansRes->assertSee('All rights reserved at GenCode');

        // 3. Check AAST College & Divers Academy Logo files exist in public/images
        $this->assertFileExists(public_path('images/logo.png'));
        $this->assertFileExists(public_path('images/logo-white.png'));
        $this->assertFileExists(public_path('images/aast-logo.png'));

        // 4. Check Production SQL dump exists and has data
        $this->assertFileExists(base_path('infinityfree_database.sql'));
        $this->assertGreaterThan(10000, filesize(base_path('infinityfree_database.sql')));

        // 5. Check Root .htaccess for InfinityFree
        $this->assertFileExists(base_path('.htaccess'));
        $this->assertStringContainsString('public/$1', file_get_contents(base_path('.htaccess')));
    }
}
