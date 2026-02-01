<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\CommunicationController;
use App\Http\Controllers\Admin\AutomationController;
use Illuminate\Support\Facades\Route;

// SEO Routes
Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'index'])->name('sitemap');
Route::get('/sitemap_index.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'indexFile'])->name('sitemap.index');
Route::get('/robots.txt', [\App\Http\Controllers\Frontend\RobotsController::class, 'index'])->name('robots');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Services flow
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{category:slug}', [ServiceController::class, 'subcategories'])->name('services.category');
Route::get('/services/{category:slug}/{sub:slug}', [ServiceController::class, 'nested'])->name('services.sub');
Route::get('/services/{category:slug}/{sub:slug}/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/services/{category:slug}/direct/{service:slug}', [ServiceController::class, 'showDirect'])->name('services.show-direct');

// Products flow
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{category:slug}', [ProductController::class, 'subcategories'])->name('products.category');
Route::get('/products/{category:slug}/{sub:slug}', [ProductController::class, 'nested'])->name('products.sub');
Route::get('/products/{category:slug}/{sub:slug}/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{category:slug}/direct/{product:slug}', [ProductController::class, 'showDirect'])->name('products.show-direct');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Auth Routes
require __DIR__.'/auth.php';

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin,staff'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Notification Routes (Real-time)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/count', [\App\Http\Controllers\Admin\NotificationController::class, 'getUnreadCount'])->name('count');
        Route::get('/list', [\App\Http\Controllers\Admin\NotificationController::class, 'getNotifications'])->name('list');
        Route::get('/dashboard-metrics', [\App\Http\Controllers\Admin\NotificationController::class, 'getDashboardMetrics'])->name('dashboard-metrics');
    });
    
    // Dashboard Preferences Routes
    Route::prefix('dashboard-preferences')->name('dashboard-preferences.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardPreferenceController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Admin\DashboardPreferenceController::class, 'store'])->name('store');
        Route::post('/toggle/{category}/{widget}', [\App\Http\Controllers\Admin\DashboardPreferenceController::class, 'toggleWidget'])->name('toggle');
        Route::post('/reset', [\App\Http\Controllers\Admin\DashboardPreferenceController::class, 'reset'])->name('reset');
    });
    
    // Activity Logs Routes
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('index');
        Route::get('/{activityLog}', [\App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('show');
        Route::get('/api/recent', [\App\Http\Controllers\Admin\ActivityLogController::class, 'recent'])->name('recent');
    });
    
    // Export Routes
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/dashboard/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'dashboardPdf'])->name('dashboard.pdf');
        Route::get('/dashboard/csv', [\App\Http\Controllers\Admin\ExportController::class, 'dashboardCsv'])->name('dashboard.csv');
        Route::get('/leads/csv', [\App\Http\Controllers\Admin\ExportController::class, 'leadsCsv'])->name('leads.csv');
        Route::get('/projects/csv', [\App\Http\Controllers\Admin\ExportController::class, 'projectsCsv'])->name('projects.csv');
    });
    
    // Email & WhatsApp Templates
    Route::resource('email-templates', \App\Http\Controllers\Admin\EmailTemplateController::class);
    Route::post('email-templates/{emailTemplate}/toggle-status', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'toggleStatus'])->name('email-templates.toggle-status');
    Route::resource('whatsapp-templates', \App\Http\Controllers\Admin\WhatsAppTemplateController::class);
    Route::post('whatsapp-templates/{whatsAppTemplate}/toggle-status', [\App\Http\Controllers\Admin\WhatsAppTemplateController::class, 'toggleStatus'])->name('whatsapp-templates.toggle-status');
    
    // Services Management
    Route::resource('services', \App\Http\Controllers\Admin\ServiceManageController::class);
    Route::post('services/{service}/packages', [\App\Http\Controllers\Admin\ServiceManageController::class, 'storePackage'])->name('services.packages.store');
    Route::put('services/{service}/packages/{package}', [\App\Http\Controllers\Admin\ServiceManageController::class, 'updatePackage'])->name('services.packages.update');
    Route::delete('services/{service}/packages/{package}', [\App\Http\Controllers\Admin\ServiceManageController::class, 'destroyPackage'])->name('services.packages.destroy');
    
    // Categories & Tags Management
    Route::resource('service-categories', \App\Http\Controllers\Admin\ServiceCategoryController::class)->parameters([
        'service-categories' => 'serviceCategory'
    ]);
    Route::resource('service-tags', \App\Http\Controllers\Admin\ServiceTagController::class)->parameters([
        'service-tags' => 'serviceTag'
    ]);

    // Subcategories Management
    Route::resource('service-sub-categories', \App\Http\Controllers\Admin\ServiceSubCategoryController::class)->parameters([
        'service-sub-categories' => 'serviceSubCategory'
    ]);

    // Products Management
    Route::resource('products', \App\Http\Controllers\Admin\ProductManageController::class);
    Route::post('products/{product}/packages', [\App\Http\Controllers\Admin\ProductManageController::class, 'storePackage'])->name('products.packages.store');
    Route::put('products/{product}/packages/{package}', [\App\Http\Controllers\Admin\ProductManageController::class, 'updatePackage'])->name('products.packages.update');
    Route::delete('products/{product}/packages/{package}', [\App\Http\Controllers\Admin\ProductManageController::class, 'destroyPackage'])->name('products.packages.destroy');

    // Leads Management
    Route::resource('leads', \App\Http\Controllers\Admin\LeadController::class);
    Route::put('leads/{lead}/status', [\App\Http\Controllers\Admin\LeadController::class, 'updateStatus'])->name('leads.update-status');

    // Staff Management
    Route::resource('staff', \App\Http\Controllers\Admin\StaffController::class);
    Route::post('staff/{staff}/toggle-status', [\App\Http\Controllers\Admin\StaffController::class, 'toggleStatus'])->name('staff.toggle-status');

    // Product Categories & Tags Management
    Route::resource('product-categories', \App\Http\Controllers\Admin\ProductCategoryController::class)->parameters([
        'product-categories' => 'productCategory'
    ]);
    Route::resource('product-sub-categories', \App\Http\Controllers\Admin\ProductSubCategoryController::class)->parameters([
        'product-sub-categories' => 'productSubCategory'
    ]);
    Route::resource('product-tags', \App\Http\Controllers\Admin\ProductTagController::class)->parameters([
        'product-tags' => 'productTag'
    ]);

    // Sales Management
    Route::resource('quotations', \App\Http\Controllers\Admin\QuotationController::class);
    Route::post('quotations/{quotation}/send', [\App\Http\Controllers\Admin\QuotationController::class, 'send'])->name('quotations.send');
    Route::post('quotations/{quotation}/accept', [\App\Http\Controllers\Admin\QuotationController::class, 'accept'])->name('quotations.accept');
    Route::post('quotations/{quotation}/reject', [\App\Http\Controllers\Admin\QuotationController::class, 'reject'])->name('quotations.reject');
    Route::get('quotations/{quotation}/pdf', [\App\Http\Controllers\Admin\QuotationController::class, 'pdf'])->name('quotations.pdf');

    Route::resource('bills', \App\Http\Controllers\Admin\BillController::class);
    Route::post('bills/{bill}/mark-paid', [\App\Http\Controllers\Admin\BillController::class, 'markPaid'])->name('bills.mark-paid');
    Route::post('bills/{bill}/cancel', [\App\Http\Controllers\Admin\BillController::class, 'cancel'])->name('bills.cancel');
    Route::get('bills/{bill}/pdf', [\App\Http\Controllers\Admin\BillController::class, 'pdf'])->name('bills.pdf');

    // Operations Management
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);
    Route::post('projects/{project}/tasks', [\App\Http\Controllers\Admin\ProjectController::class, 'storeTask'])->name('projects.tasks.store');
    Route::put('projects/{project}/tasks/{task}', [\App\Http\Controllers\Admin\ProjectController::class, 'updateTask'])->name('projects.tasks.update');
    Route::delete('projects/{project}/tasks/{task}', [\App\Http\Controllers\Admin\ProjectController::class, 'destroyTask'])->name('projects.tasks.destroy');
    Route::post('projects/{project}/files', [\App\Http\Controllers\Admin\ProjectController::class, 'storeFile'])->name('projects.files.store')->middleware('auth');
    Route::delete('projects/{project}/files/{file}', [\App\Http\Controllers\Admin\ProjectController::class, 'destroyFile'])->name('projects.files.destroy');
    Route::post('projects/{project}/assign-staff', [\App\Http\Controllers\Admin\ProjectController::class, 'assignStaff'])->name('projects.assign-staff');
    Route::delete('projects/{project}/assignments/{assignment}', [\App\Http\Controllers\Admin\ProjectController::class, 'removeStaff'])->name('projects.remove-staff');
    Route::resource('support-tickets', \App\Http\Controllers\Admin\SupportTicketController::class);
    Route::post('support-tickets/{supportTicket}/assign', [\App\Http\Controllers\Admin\SupportTicketController::class, 'assign'])->name('support-tickets.assign');
    Route::post('support-tickets/{supportTicket}/conversation', [\App\Http\Controllers\Admin\SupportTicketController::class, 'addConversation'])->name('support-tickets.add-conversation');
    Route::post('support-tickets/{supportTicket}/update-status', [\App\Http\Controllers\Admin\SupportTicketController::class, 'updateStatus'])->name('support-tickets.update-status');
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::get('communications', [CommunicationController::class, 'index'])->name('communications.index');
    Route::get('communications/create', [CommunicationController::class, 'create'])->name('communications.create');
    Route::post('communications', [CommunicationController::class, 'store'])->name('communications.store');
    Route::get('marketing-automation', [AutomationController::class, 'index'])->name('automations.index');

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('index');
        Route::get('razorpay', [\App\Http\Controllers\Admin\SettingsController::class, 'razorpay'])->name('razorpay');
        Route::put('razorpay', [\App\Http\Controllers\Admin\SettingsController::class, 'updateRazorpay'])->name('razorpay.update');
        Route::get('smtp', [\App\Http\Controllers\Admin\SettingsController::class, 'smtp'])->name('smtp');
        Route::put('smtp', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSmtp'])->name('smtp.update');
        Route::get('whatsapp', [\App\Http\Controllers\Admin\SettingsController::class, 'whatsapp'])->name('whatsapp');
        Route::put('whatsapp', [\App\Http\Controllers\Admin\SettingsController::class, 'updateWhatsapp'])->name('whatsapp.update');
        Route::get('integrations', [\App\Http\Controllers\Admin\SettingsController::class, 'integrations'])->name('integrations');
        Route::put('integrations', [\App\Http\Controllers\Admin\SettingsController::class, 'updateIntegrations'])->name('integrations.update');
        Route::get('seo', [\App\Http\Controllers\Admin\SettingsController::class, 'seo'])->name('seo');
        Route::put('seo', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSeo'])->name('seo.update');
    });

    // Drip Campaigns
    Route::resource('drip-campaigns', \App\Http\Controllers\Admin\DripCampaignController::class);
    Route::post('drip-campaigns/{dripCampaign}/toggle-status', [\App\Http\Controllers\Admin\DripCampaignController::class, 'toggleStatus'])->name('drip-campaigns.toggle-status');

    // Subscribers
    Route::resource('subscribers', \App\Http\Controllers\Admin\SubscriberController::class);
    Route::post('subscribers/{subscriber}/toggle-status', [\App\Http\Controllers\Admin\SubscriberController::class, 'toggleStatus'])->name('subscribers.toggle-status');
    Route::post('subscribers/bulk-import', [\App\Http\Controllers\Admin\SubscriberController::class, 'bulkImport'])->name('subscribers.bulk-import');
});

// User/Client Dashboard Routes
Route::prefix('dashboard')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
});

// User Quotations & Bills Routes
Route::middleware(['auth', 'role:user'])->prefix('my')->name('user.')->group(function () {
    Route::resource('projects', \App\Http\Controllers\User\ProjectController::class)->only(['index', 'show']);
    Route::get('profile', [\App\Http\Controllers\User\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [\App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::resource('messages', \App\Http\Controllers\User\MessageController::class)->only(['index', 'store']);
    Route::get('messages/{user}', [\App\Http\Controllers\User\MessageController::class, 'show'])->name('messages.show');
    Route::get('messages/{user}/project/{project}', [\App\Http\Controllers\User\MessageController::class, 'show'])->name('messages.show.project');
    Route::resource('quotations', \App\Http\Controllers\User\QuotationController::class)->only(['index', 'show']);
    Route::post('quotations/{quotation}/accept', [\App\Http\Controllers\User\QuotationController::class, 'accept'])->name('quotations.accept');
    Route::post('quotations/{quotation}/reject', [\App\Http\Controllers\User\QuotationController::class, 'reject'])->name('quotations.reject');
    Route::resource('bills', \App\Http\Controllers\User\BillController::class)->only(['index', 'show']);
    Route::resource('support-tickets', \App\Http\Controllers\User\SupportTicketController::class);
    Route::post('support-tickets/{supportTicket}/conversation', [\App\Http\Controllers\User\SupportTicketController::class, 'addConversation'])->name('support-tickets.add-conversation');
    Route::resource('notifications', \App\Http\Controllers\User\NotificationController::class)->only(['index']);
    Route::get('notifications/unread-count', [\App\Http\Controllers\User\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::post('notifications/{id}/read', [\App\Http\Controllers\User\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('notifications/read-all', [\App\Http\Controllers\User\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('notifications/{id}', [\App\Http\Controllers\User\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// Payment Routes
Route::middleware('auth')->prefix('payment')->name('payment.')->group(function () {
    Route::get('bill/{bill}/create-order', [\App\Http\Controllers\PaymentController::class, 'createOrder'])->name('create-order');
    Route::post('callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('callback');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

