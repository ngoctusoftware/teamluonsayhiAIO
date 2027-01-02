<?php

use App\Http\Controllers\Admin\AccountSecurityController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AmericanTextbookReadingController;
use App\Http\Controllers\Admin\ApproveLearningAccessController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DebateController;
use App\Http\Controllers\Admin\EnglishGlobalSuccessController;
use App\Http\Controllers\Admin\GmailRegistrationController;
use App\Http\Controllers\Admin\GuideController;
use App\Http\Controllers\Admin\LeaderRefereeController;
use App\Http\Controllers\Admin\LearningPathMemberCardController;
use App\Http\Controllers\Admin\MatchScheduleFeedbackController;
use App\Http\Controllers\Admin\MaterialAlertController;
use App\Http\Controllers\Admin\MathController;
use App\Http\Controllers\Admin\MembersLearningAccessController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProgressTuitionExcelController;
use App\Http\Controllers\Admin\QualityControlController;
use App\Http\Controllers\Admin\ReadingForVocabularyController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\Season4BrandingImageController;
use App\Http\Controllers\Admin\Season4RegistrationController;
use App\Http\Controllers\Admin\SlotManagementController;
use App\Http\Controllers\Admin\SmartAccessReconciliationController;
use App\Http\Controllers\Admin\SmartLibraryController;
use App\Http\Controllers\Admin\SocialStudies4AdminTestController;
use App\Http\Controllers\Admin\StudyCompetitionScheduleController;
use App\Http\Controllers\Admin\SyncLearningMaterialsAdminTestController;
use App\Http\Controllers\Admin\SyncMindmapController;
use App\Http\Controllers\Admin\SyncRepositoryController;
use App\Http\Controllers\Admin\TedEdController;
use App\Http\Controllers\Admin\ThreeTeamsListController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VietnameseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Sites\HomeController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'show')->name('login')->middleware('guest');
    Route::post('login', 'login')->middleware('throttle:6,1');
    Route::post('register', 'register');
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google')->middleware('guest');
    Route::get('auth/google/callback', 'handleGoogleCallback')->name('auth.google.callback')->middleware('guest');
    Route::post('logout', 'logout')->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('site.home');
    Route::get('/supports', [HomeController::class, 'support'])->name('site.support');
    Route::get('/books', [HomeController::class, 'books'])->name('site.books');

});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'ensure.admin'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('admin.home');

        Route::prefix('dashboard')->name('dashboard.')->controller(DashboardController::class)->group(function () {
            Route::get('/', DashboardController::class)->name('dashboard');
        });

        Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
            Route::get('users/export', 'export')->name('export');
            Route::post('users/import', 'import')->name('import');
            Route::delete('users/bulk-destroy', 'bulkDestroy')->name('bulk-destroy');
        });
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);

        Route::prefix('categories')->name('categories.')->controller(CategoryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{icon}/edit', 'edit')->name('edit');
            Route::put('/{icon}', 'update')->name('update');
            Route::delete('/{icon}', 'destroy')->name('destroy');
        });

        Route::prefix('roles')->name('roles.')->controller(RoleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{icon}/edit', 'edit')->name('edit');
            Route::put('/{icon}', 'update')->name('update');
            Route::delete('/{icon}', 'destroy')->name('destroy');
        });

        // Phần quyền
        Route::prefix('permissions')->name('permissions.')->controller(PermissionController::class)->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index');
            Route::get('/export', [PermissionController::class, 'export'])->name('export');
            Route::post('/import', [PermissionController::class, 'import'])->name('import');
            Route::patch('/{role}', [PermissionController::class, 'update'])->name('update');
        });

        // ---------------------------------------------------------------------------------------------------------------------------
        // Thêm mới router vào đây
        // ---------------------------------------------------------------------------------------------------------------------------
        // Thêm mới router vào đây

        // === 1. TỔNG QUAN ===
        Route::prefix('dashboard')->name('dashboard.')->controller(DashboardController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{dashboard}/edit', 'edit')->name('edit');
            Route::put('/{dashboard}', 'update')->name('update');
            Route::delete('/{dashboard}', 'destroy')->name('destroy');
        });

        Route::prefix('overview')->name('overview.')->controller(OverviewController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{overview}/edit', 'edit')->name('edit');
            Route::put('/{overview}', 'update')->name('update');
            Route::delete('/{overview}', 'destroy')->name('destroy');
        });

        // === 2. QUẢN LÝ THÀNH VIÊN ===
        Route::prefix('season-4-registration')->name('season-4-registration.')->controller(Season4RegistrationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{season4Registration}/edit', 'edit')->name('edit');
            Route::put('/{season4Registration}', 'update')->name('update');
            Route::delete('/{season4Registration}', 'destroy')->name('destroy');
        });

        Route::prefix('smart-access-reconciliation')->name('smart-access-reconciliation.')->controller(SmartAccessReconciliationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{smartAccessReconciliation}/edit', 'edit')->name('edit');
            Route::put('/{smartAccessReconciliation}', 'update')->name('update');
            Route::delete('/{smartAccessReconciliation}', 'destroy')->name('destroy');
        });

        Route::prefix('approve-learning-access')->name('approve-learning-access.')->controller(ApproveLearningAccessController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{approveLearningAccess}/edit', 'edit')->name('edit');
            Route::put('/{approveLearningAccess}', 'update')->name('update');
            Route::delete('/{approveLearningAccess}', 'destroy')->name('destroy');
        });

        Route::prefix('members-learning-access')->name('members-learning-access.')->controller(MembersLearningAccessController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{membersLearningAccess}/edit', 'edit')->name('edit');
            Route::put('/{membersLearningAccess}', 'update')->name('update');
            Route::delete('/{membersLearningAccess}', 'destroy')->name('destroy');
        });

        Route::prefix('3-teams-list')->name('3-teams-list.')->controller(ThreeTeamsListController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{teamList}/edit', 'edit')->name('edit');
            Route::put('/{teamList}', 'update')->name('update');
            Route::delete('/{teamList}', 'destroy')->name('destroy');
        });

        Route::prefix('slot-management')->name('slot-management.')->controller(SlotManagementController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{slotManagement}/edit', 'edit')->name('edit');
            Route::put('/{slotManagement}', 'update')->name('update');
            Route::delete('/{slotManagement}', 'destroy')->name('destroy');
        });

        Route::prefix('gmail-registration')->name('gmail-registration.')->controller(GmailRegistrationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{gmailRegistration}/edit', 'edit')->name('edit');
            Route::put('/{gmailRegistration}', 'update')->name('update');
            Route::delete('/{gmailRegistration}', 'destroy')->name('destroy');
        });

        // === 3. KHO SÁCH ===
        Route::prefix('debate')->name('debate.')->controller(DebateController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{debate}/edit', 'edit')->name('edit');
            Route::put('/{debate}', 'update')->name('update');
            Route::delete('/{debate}', 'destroy')->name('destroy');
        });

        Route::prefix('american-textbook-reading')->name('american-textbook-reading.')->controller(AmericanTextbookReadingController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{americanTextbookReading}/edit', 'edit')->name('edit');
            Route::put('/{americanTextbookReading}', 'update')->name('update');
            Route::delete('/{americanTextbookReading}', 'destroy')->name('destroy');
        });

        Route::prefix('reading-for-vocabulary')->name('reading-for-vocabulary.')->controller(ReadingForVocabularyController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{readingForVocabulary}/edit', 'edit')->name('edit');
            Route::put('/{readingForVocabulary}', 'update')->name('update');
            Route::delete('/{readingForVocabulary}', 'destroy')->name('destroy');
        });

        Route::prefix('ted-ed')->name('ted-ed.')->controller(TedEdController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{tedEd}/edit', 'edit')->name('edit');
            Route::put('/{tedEd}', 'update')->name('update');
            Route::delete('/{tedEd}', 'destroy')->name('destroy');
        });

        Route::prefix('sync-learning-materials-admin-test')->name('sync-learning-materials-admin-test.')->controller(SyncLearningMaterialsAdminTestController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{syncLearningMaterialsAdminTest}/edit', 'edit')->name('edit');
            Route::put('/{syncLearningMaterialsAdminTest}', 'update')->name('update');
            Route::delete('/{syncLearningMaterialsAdminTest}', 'destroy')->name('destroy');
        });

        Route::prefix('social-studies-4-admin-test')->name('social-studies-4-admin-test.')->controller(SocialStudies4AdminTestController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{socialStudies4AdminTest}/edit', 'edit')->name('edit');
            Route::put('/{socialStudies4AdminTest}', 'update')->name('update');
            Route::delete('/{socialStudies4AdminTest}', 'destroy')->name('destroy');
        });

        Route::prefix('math')->name('math.')->controller(MathController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{math}/edit', 'edit')->name('edit');
            Route::put('/{math}', 'update')->name('update');
            Route::delete('/{math}', 'destroy')->name('destroy');
        });

        Route::prefix('vietnamese')->name('vietnamese.')->controller(VietnameseController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{vietnamese}/edit', 'edit')->name('edit');
            Route::put('/{vietnamese}', 'update')->name('update');
            Route::delete('/{vietnamese}', 'destroy')->name('destroy');
        });

        Route::prefix('english-global-success')->name('english-global-success.')->controller(EnglishGlobalSuccessController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{englishGlobalSuccess}/edit', 'edit')->name('edit');
            Route::put('/{englishGlobalSuccess}', 'update')->name('update');
            Route::delete('/{englishGlobalSuccess}', 'destroy')->name('destroy');
        });

        // === 4. ĐÀO TẠO ===
        Route::prefix('activities')->name('activities.')->controller(ActivityController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{activity}/edit', 'edit')->name('edit');
            Route::put('/{activity}', 'update')->name('update');
            Route::delete('/{activity}', 'destroy')->name('destroy');
        });

        Route::prefix('study-competition-schedule')->name('study-competition-schedule.')->controller(StudyCompetitionScheduleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{studyCompetitionSchedule}/edit', 'edit')->name('edit');
            Route::put('/{studyCompetitionSchedule}', 'update')->name('update');
            Route::delete('/{studyCompetitionSchedule}', 'destroy')->name('destroy');
        });

        Route::prefix('leader-referee')->name('leader-referee.')->controller(LeaderRefereeController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{leaderReferee}/edit', 'edit')->name('edit');
            Route::put('/{leaderReferee}', 'update')->name('update');
            Route::delete('/{leaderReferee}', 'destroy')->name('destroy');
        });

        Route::prefix('match-schedule-feedback')->name('match-schedule-feedback.')->controller(MatchScheduleFeedbackController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{matchScheduleFeedback}/edit', 'edit')->name('edit');
            Route::put('/{matchScheduleFeedback}', 'update')->name('update');
            Route::delete('/{matchScheduleFeedback}', 'destroy')->name('destroy');
        });

        Route::prefix('progress-tuition-excel')->name('progress-tuition-excel.')->controller(ProgressTuitionExcelController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{progressTuitionExcel}/edit', 'edit')->name('edit');
            Route::put('/{progressTuitionExcel}', 'update')->name('update');
            Route::delete('/{progressTuitionExcel}', 'destroy')->name('destroy');
        });

        // === 5. HỆ THỐNG ===
        Route::prefix('smart-library')->name('smart-library.')->controller(SmartLibraryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{smartLibrary}/edit', 'edit')->name('edit');
            Route::put('/{smartLibrary}', 'update')->name('update');
            Route::delete('/{smartLibrary}', 'destroy')->name('destroy');
        });

        Route::prefix('quality-control')->name('quality-control.')->controller(QualityControlController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{qualityControl}/edit', 'edit')->name('edit');
            Route::put('/{qualityControl}', 'update')->name('update');
            Route::delete('/{qualityControl}', 'destroy')->name('destroy');
        });

        Route::prefix('material-alerts')->name('material-alerts.')->controller(MaterialAlertController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{materialAlert}/edit', 'edit')->name('edit');
            Route::put('/{materialAlert}', 'update')->name('update');
            Route::delete('/{materialAlert}', 'destroy')->name('destroy');
        });

        Route::prefix('sync-repository')->name('sync-repository.')->controller(SyncRepositoryController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{syncRepository}/edit', 'edit')->name('edit');
            Route::put('/{syncRepository}', 'update')->name('update');
            Route::delete('/{syncRepository}', 'destroy')->name('destroy');
        });

        Route::prefix('sync-mindmap')->name('sync-mindmap.')->controller(SyncMindmapController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{syncMindmap}/edit', 'edit')->name('edit');
            Route::put('/{syncMindmap}', 'update')->name('update');
            Route::delete('/{syncMindmap}', 'destroy')->name('destroy');
        });

        Route::prefix('season-4-branding-images')->name('season-4-branding-images.')->controller(Season4BrandingImageController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{season4BrandingImage}/edit', 'edit')->name('edit');
            Route::put('/{season4BrandingImage}', 'update')->name('update');
            Route::delete('/{season4BrandingImage}', 'destroy')->name('destroy');
        });

        Route::prefix('learning-path-member-cards')->name('learning-path-member-cards.')->controller(LearningPathMemberCardController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{learningPathMemberCard}/edit', 'edit')->name('edit');
            Route::put('/{learningPathMemberCard}', 'update')->name('update');
            Route::delete('/{learningPathMemberCard}', 'destroy')->name('destroy');
        });

        Route::prefix('notifications')->name('notifications.')->controller(NotificationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{notification}/edit', 'edit')->name('edit');
            Route::put('/{notification}', 'update')->name('update');
            Route::delete('/{notification}', 'destroy')->name('destroy');
        });

        Route::prefix('account-security')->name('account-security.')->controller(AccountSecurityController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{accountSecurity}/edit', 'edit')->name('edit');
            Route::put('/{accountSecurity}', 'update')->name('update');
            Route::delete('/{accountSecurity}', 'destroy')->name('destroy');
        });

        Route::prefix('guides')->name('guides.')->controller(GuideController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/import', 'import')->name('import');
            Route::get('/export', 'export')->name('export');
            Route::delete('/bulk', 'bulkDestroy')->name('bulk-destroy');
            Route::get('/{guide}/edit', 'edit')->name('edit');
            Route::put('/{guide}', 'update')->name('update');
            Route::delete('/{guide}', 'destroy')->name('destroy');
        });

    });
