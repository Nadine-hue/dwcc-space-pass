<?php

/** Read-only application database and private request-file fingerprint. */
require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (app()->environment('testing') || config('database.default') !== 'mysql'
    || DB::selectOne('SELECT DATABASE() AS name')->name !== 'dwcc_space_pass') {
    throw new RuntimeException('This read-only baseline requires the application database.');
}
$tables = ['users', 'personnel_assignments', 'departments', 'roles', 'offices', 'resources',
    'resource_unavailability', 'requests', 'request_items', 'request_documents',
    'document_versions', 'attachments', 'signature_versions', 'request_approvals',
    'approval_actions', 'approval_action_documents', 'schedule_blocks', 'equipment_movements',
    'equipment_incidents', 'appeals', 'notifications', 'audit_events', 'request_events',
    'idempotency_keys', 'settings', 'migrations'];
$result = ['database' => 'dwcc_space_pass', 'tables' => []];
foreach ($tables as $table) {
    $rows = DB::table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row)->all();
    $result['tables'][$table] = ['count' => count($rows), 'sha256' => hash('sha256', json_encode($rows, JSON_THROW_ON_ERROR))];
}
$files = [];
$root = storage_path('app/private/request-documents');
if (is_dir($root)) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        if (! $file->isFile()) continue;
        $files[] = [str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1)), $file->getSize(), hash_file('sha256', $file->getPathname())];
    }
}
sort($files);
$result['request_files'] = ['count' => count($files), 'sha256' => hash('sha256', json_encode($files, JSON_THROW_ON_ERROR))];
echo json_encode($result, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
