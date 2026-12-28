<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    // Notification (unread-count must be before {id} pattern)
    Route::get('/notifications/unread-count', [\App\Domains\NotificationSystem\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications', [\App\Domains\NotificationSystem\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Domains\NotificationSystem\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Domains\NotificationSystem\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

Route::middleware('auth')->group(function () {
    Route::resource('organizations', \App\Domains\OrganizationUser\Controllers\OrganizationController::class);
    Route::get('/users', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'show'])->middleware('audit.user')->name('users.show');
    Route::get('/users/{user}/profile', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'profile'])->middleware('audit.user')->name('users.profile');
    Route::get('/users/{user}/edit', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/avatar', [\App\Domains\OrganizationUser\Controllers\UserController::class, 'uploadAvatar'])->name('users.avatar');
});

Route::middleware('auth')->group(function () {
    Route::get('/calendar', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events/create', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'create'])->name('calendar.events.create');
    Route::post('/calendar/events', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'store'])->name('calendar.events.store');
    Route::get('/calendar/events/{event}', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'show'])->name('calendar.events.show');
    Route::get('/calendar/events/{event}/edit', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'edit'])->name('calendar.events.edit');
    Route::put('/calendar/events/{event}', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'update'])->name('calendar.events.update');
    Route::delete('/calendar/events/{event}', [\App\Domains\CalendarManagement\Controllers\EventController::class, 'destroy'])->name('calendar.events.destroy');
    Route::post('/calendar/events/{event}/attend', [\App\Domains\CalendarManagement\Controllers\AttendeeController::class, 'respond'])->name('calendar.events.attend');
});

Route::middleware('auth')->group(function () {
    Route::get('/messages', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'inbox'])->name('messages.inbox');
    Route::get('/messages/sent', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'sent'])->name('messages.sent');
    Route::get('/messages/create', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/{message}', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/reply', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'reply'])->name('messages.reply');
    Route::delete('/messages/{message}', [\App\Domains\Communication\Messaging\Controllers\MessageController::class, 'destroy'])->name('messages.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/chat', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/groups/create', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'createGroup'])->name('chat.groups.create');
    Route::post('/chat/groups', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'storeGroup'])->name('chat.groups.store');
    Route::get('/chat/groups/{id}', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'show'])->name('chat.groups.show');
    Route::post('/chat/groups/{id}/messages', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'sendMessage'])->name('chat.groups.messages.store');
    Route::get('/chat/groups/{id}/messages', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'fetchMessages'])->name('chat.groups.messages.fetch');
    Route::post('/chat/groups/{id}/read', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'markRead'])->name('chat.groups.read');
    Route::get('/chat/files/{id}/download', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'downloadFile'])->name('chat.files.download');
    Route::post('/chat/groups/{id}/webhook-test', [\App\Domains\Communication\Chat\Controllers\ChatController::class, 'testWebhook'])->name('chat.groups.webhook-test');
});

Route::middleware('auth')->group(function () {
    Route::get('/files', [\App\Domains\FileManagement\Controllers\FileController::class, 'index'])->name('files.index');
    Route::get('/files/folders/create', [\App\Domains\FileManagement\Controllers\FolderController::class, 'create'])->name('files.folders.create');
    Route::post('/files/folders', [\App\Domains\FileManagement\Controllers\FolderController::class, 'store'])->name('files.folders.store');
    Route::get('/files/folders/{id}', [\App\Domains\FileManagement\Controllers\FileController::class, 'folderContents'])->name('files.folders.show');
    Route::post('/files/upload', [\App\Domains\FileManagement\Controllers\FileController::class, 'upload'])->name('files.upload');
    Route::get('/files/{id}/download', [\App\Domains\FileManagement\Controllers\FileController::class, 'download'])->name('files.download');
    Route::get('/files/preview', [\App\Domains\FileManagement\Controllers\FileController::class, 'previewFile'])->name('files.preview');
    Route::post('/files/{id}/new-version', [\App\Domains\FileManagement\Controllers\FileController::class, 'uploadVersion'])->name('files.version');
    Route::delete('/files/{id}', [\App\Domains\FileManagement\Controllers\FileController::class, 'destroy'])->name('files.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/bulletin', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'index'])->name('bulletin.index');
    Route::get('/bulletin/categories/{id}', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'category'])->name('bulletin.category');
    Route::get('/bulletin/posts/create', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'create'])->name('bulletin.posts.create');
    Route::post('/bulletin/posts', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'store'])->name('bulletin.posts.store');
    Route::get('/bulletin/posts/{id}', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'show'])->name('bulletin.posts.show');
    Route::get('/bulletin/posts/{id}/edit', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'edit'])->name('bulletin.posts.edit');
    Route::put('/bulletin/posts/{id}', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'update'])->name('bulletin.posts.update');
    Route::delete('/bulletin/posts/{id}', [\App\Domains\InformationSharing\BulletinBoard\Controllers\BulletinController::class, 'destroy'])->name('bulletin.posts.destroy');
    Route::post('/bulletin/posts/{id}/comments', [\App\Domains\InformationSharing\BulletinBoard\Controllers\CommentController::class, 'store'])->name('bulletin.comments.store');
    Route::delete('/bulletin/comments/{id}', [\App\Domains\InformationSharing\BulletinBoard\Controllers\CommentController::class, 'destroy'])->name('bulletin.comments.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/file-sharing', [\App\Domains\InformationSharing\FileSharing\Controllers\FileSharingController::class, 'index'])->name('file-sharing.index');
    Route::get('/file-sharing/create', [\App\Domains\InformationSharing\FileSharing\Controllers\FileSharingController::class, 'create'])->name('file-sharing.create');
    Route::post('/file-sharing', [\App\Domains\InformationSharing\FileSharing\Controllers\FileSharingController::class, 'store'])->name('file-sharing.store');
    Route::get('/file-sharing/{id}', [\App\Domains\InformationSharing\FileSharing\Controllers\FileSharingController::class, 'show'])->name('file-sharing.show');
    Route::delete('/file-sharing/{id}', [\App\Domains\InformationSharing\FileSharing\Controllers\FileSharingController::class, 'destroy'])->name('file-sharing.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/tasks', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskBoardController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/boards/create', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskBoardController::class, 'create'])->name('tasks.boards.create');
    Route::post('/tasks/boards', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskBoardController::class, 'store'])->name('tasks.boards.store');
    Route::get('/tasks/boards/{id}', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskBoardController::class, 'show'])->name('tasks.boards.show');
    Route::delete('/tasks/boards/{id}', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskBoardController::class, 'destroy'])->name('tasks.boards.destroy');
    Route::post('/tasks/boards/{id}/tasks', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{id}/edit', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'update'])->name('tasks.update');
    Route::put('/tasks/{id}/move', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'move'])->name('tasks.move');
    Route::delete('/tasks/{id}', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{id}/comments', [\App\Domains\TaskWorkflow\TaskManagement\Controllers\TaskCommentController::class, 'store'])->name('tasks.comments.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/workflow/templates', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'index'])->name('workflow.templates.index');
    Route::get('/workflow/templates/create', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'create'])->name('workflow.templates.create');
    Route::post('/workflow/templates', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'store'])->name('workflow.templates.store');
    Route::get('/workflow/templates/{id}/edit', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'edit'])->name('workflow.templates.edit');
    Route::put('/workflow/templates/{id}', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'update'])->name('workflow.templates.update');
    Route::delete('/workflow/templates/{id}', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowTemplateController::class, 'destroy'])->name('workflow.templates.destroy');
    Route::get('/workflow/applications', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'index'])->name('workflow.applications.index');
    Route::get('/workflow/applications/create/{templateId}', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'create'])->name('workflow.applications.create');
    Route::post('/workflow/applications', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'store'])->name('workflow.applications.store');
    Route::get('/workflow/applications/{id}', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'show'])->name('workflow.applications.show');
    Route::post('/workflow/applications/{id}/approve', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'approve'])->name('workflow.applications.approve');
    Route::post('/workflow/applications/{id}/reject', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'reject'])->name('workflow.applications.reject');
    Route::get('/workflow/approvals', [\App\Domains\TaskWorkflow\Workflow\Controllers\WorkflowApplicationController::class, 'approvals'])->name('workflow.approvals');
});

Route::middleware('auth')->group(function () {
    Route::get('/contacts', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/search', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'search'])->name('contacts.search');
    Route::get('/contacts/create', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'create'])->name('contacts.create');
    Route::post('/contacts', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'store'])->name('contacts.store');
    Route::post('/contacts/import', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'import'])->name('contacts.import');
    Route::get('/contacts/{id}', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'show'])->name('contacts.show');
    Route::get('/contacts/{id}/edit', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'edit'])->name('contacts.edit');
    Route::put('/contacts/{id}', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{id}', [\App\Domains\ContactManagement\Controllers\ContactController::class, 'destroy'])->name('contacts.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/daily-reports', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'index'])->name('daily-reports.index');
    Route::get('/daily-reports/create', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'create'])->name('daily-reports.create');
    Route::post('/daily-reports', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'store'])->name('daily-reports.store');
    Route::get('/daily-reports/{id}', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'show'])->name('daily-reports.show');
    Route::get('/daily-reports/{id}/edit', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'edit'])->name('daily-reports.edit');
    Route::put('/daily-reports/{id}', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'update'])->name('daily-reports.update');
    Route::delete('/daily-reports/{id}', [\App\Domains\DailyReport\Controllers\DailyReportController::class, 'destroy'])->name('daily-reports.destroy');
    Route::post('/daily-reports/{id}/comments', [\App\Domains\DailyReport\Controllers\DailyReportCommentController::class, 'store'])->name('daily-reports.comments.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/facilities', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/facilities/create', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'create'])->name('facilities.create');
    Route::post('/facilities', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'store'])->name('facilities.store');
    Route::get('/facilities/{id}', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'show'])->name('facilities.show');
    Route::get('/facilities/{id}/edit', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'edit'])->name('facilities.edit');
    Route::put('/facilities/{id}', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/facilities/{id}', [\App\Domains\FacilityManagement\Controllers\FacilityController::class, 'destroy'])->name('facilities.destroy');
    Route::get('/facilities/{id}/reservations/create', [\App\Domains\FacilityManagement\Controllers\ReservationController::class, 'create'])->name('facilities.reservations.create');
    Route::post('/facilities/{id}/reservations', [\App\Domains\FacilityManagement\Controllers\ReservationController::class, 'store'])->name('facilities.reservations.store');
    Route::delete('/facilities/reservations/{id}', [\App\Domains\FacilityManagement\Controllers\ReservationController::class, 'destroy'])->name('facilities.reservations.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/databases', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'index'])->name('databases.index');
    Route::get('/databases/create', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'create'])->name('databases.create');
    Route::post('/databases', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'store'])->name('databases.store');
    Route::get('/databases/{id}', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'show'])->name('databases.show');
    Route::get('/databases/{id}/edit', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'edit'])->name('databases.edit');
    Route::put('/databases/{id}', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'update'])->name('databases.update');
    Route::delete('/databases/{id}', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'destroy'])->name('databases.destroy');
    Route::post('/databases/{id}/import', [\App\Domains\DataManagement\Database\Controllers\WebDatabaseController::class, 'import'])->name('databases.import');
    Route::post('/databases/{id}/fields', [\App\Domains\DataManagement\Database\Controllers\FieldController::class, 'store'])->name('databases.fields.store');
    Route::delete('/databases/{id}/fields/{fieldId}', [\App\Domains\DataManagement\Database\Controllers\FieldController::class, 'destroy'])->name('databases.fields.destroy');
    Route::get('/databases/{id}/records/create', [\App\Domains\DataManagement\Database\Controllers\RecordController::class, 'create'])->name('databases.records.create');
    Route::post('/databases/{id}/records', [\App\Domains\DataManagement\Database\Controllers\RecordController::class, 'store'])->name('databases.records.store');
    Route::get('/databases/{id}/records/{recordId}/edit', [\App\Domains\DataManagement\Database\Controllers\RecordController::class, 'edit'])->name('databases.records.edit');
    Route::put('/databases/{id}/records/{recordId}', [\App\Domains\DataManagement\Database\Controllers\RecordController::class, 'update'])->name('databases.records.update');
    Route::delete('/databases/{id}/records/{recordId}', [\App\Domains\DataManagement\Database\Controllers\RecordController::class, 'destroy'])->name('databases.records.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/search', [\App\Domains\DataManagement\Search\Controllers\SearchController::class, 'index'])->name('search.index');
    Route::get('/search/results', [\App\Domains\DataManagement\Search\Controllers\SearchController::class, 'search'])->name('search.results');
});

Route::middleware('auth')->group(function () {
    Route::get('/visual-boards', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'index'])->name('visual-boards.index');
    Route::get('/visual-boards/create', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'create'])->name('visual-boards.create');
    Route::post('/visual-boards', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'store'])->name('visual-boards.store');
    Route::get('/visual-boards/{id}', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'show'])->name('visual-boards.show');
    Route::put('/visual-boards/{id}', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'update'])->name('visual-boards.update');
    Route::delete('/visual-boards/{id}', [\App\Domains\VisualCollaboration\Controllers\VisualBoardController::class, 'destroy'])->name('visual-boards.destroy');
    Route::post('/visual-boards/{id}/nodes', [\App\Domains\VisualCollaboration\Controllers\NodeController::class, 'store'])->name('visual-boards.nodes.store');
    Route::put('/visual-boards/{id}/nodes/{nodeId}', [\App\Domains\VisualCollaboration\Controllers\NodeController::class, 'update'])->name('visual-boards.nodes.update');
    Route::delete('/visual-boards/{id}/nodes/{nodeId}', [\App\Domains\VisualCollaboration\Controllers\NodeController::class, 'destroy'])->name('visual-boards.nodes.destroy');
    Route::post('/visual-boards/{id}/edges', [\App\Domains\VisualCollaboration\Controllers\EdgeController::class, 'store'])->name('visual-boards.edges.store');
    Route::delete('/visual-boards/{id}/edges/{edgeId}', [\App\Domains\VisualCollaboration\Controllers\EdgeController::class, 'destroy'])->name('visual-boards.edges.destroy');
});

// 認証不要ルート
Route::get('/share/{token}', [\App\Domains\InformationSharing\FileSharing\Controllers\PublicDownloadController::class, 'show'])->name('share.show');
Route::post('/share/{token}/download', [\App\Domains\InformationSharing\FileSharing\Controllers\PublicDownloadController::class, 'download'])->name('share.download');

// システムステータス（デバッグ用）
Route::get('/status', [\App\Domains\SystemAdministration\Controllers\StatusController::class, 'index'])->name('status');
Route::get('/go', [\App\Domains\SystemAdministration\Controllers\LinkController::class, 'redirect'])->name('go');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Domains\SystemAdministration\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [\App\Domains\SystemAdministration\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [\App\Domains\SystemAdministration\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [\App\Domains\SystemAdministration\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::post('/users/{id}/toggle', [\App\Domains\SystemAdministration\Controllers\Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::get('/organizations', [\App\Domains\SystemAdministration\Controllers\Admin\OrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/settings', [\App\Domains\SystemAdministration\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Domains\SystemAdministration\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('/demo-data', function() { return view('domains.admin.demo-data'); })->name('demo-data.index');
    Route::post('/demo-data', [\App\Domains\SystemAdministration\Controllers\Admin\DemoDataController::class, 'generate'])->name('demo-data.generate');
});

require __DIR__.'/auth.php';
