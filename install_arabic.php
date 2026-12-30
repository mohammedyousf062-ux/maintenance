<?php
// Run once from the project folder: php install_arabic.php

function edit(string $file, array $pairs): void
{
    if (! is_file($file)) { echo "MISSING FILE $file\n"; return; }
    $s = str_replace("\r\n", "\n", file_get_contents($file));
    foreach ($pairs as [$old, $new]) {
        if (str_contains($s, $new)) continue;            // already done
        if (! str_contains($s, $old)) { echo "NOT FOUND in $file: $old\n"; continue; }
        $s = str_replace($old, $new, $s);
    }
    file_put_contents($file, $s);
}
$t = fn (string $x) => "{{ __('$x') }}";
$tag = fn (array $words) => array_map(fn ($w) => [">$w<", ">{$t($w)}<"], $words);
$category = ['{{ ucfirst($c) }}', '{{ __(ucfirst($c)) }}'];
$views = 'resources/views/';

edit($views.'dashboard.blade.php', array_merge($tag(['+ Add task', 'Export history (CSV)', 'Reminders', 'Household', 'All', 'Nothing here.', 'Done', 'History', 'Edit', 'Date, note or cost (optional)']), [
    ['<label>Category', "<label>{$t('Category')}"],
    ["['Overdue', ", "[__('Overdue'), "], ["['Due Soon', ", "[__('Due Soon'), "], ["['Upcoming', ", "[__('Upcoming'), "],
    ['Due {{ $task->next_due_date }}', "{{ __('Due :date', ['date' => \$task->next_due_date]) }}"],
    ['{{ ucfirst($task->category) }}', '{{ __(ucfirst($task->category)) }}'],
    ["?? 'Unassigned' }}", "?? __('Unassigned') }}"],
    ['<label class="block">Date', "<label class=\"block\">{$t('Date')}"],
    ['<label class="block">Note', "<label class=\"block\">{$t('Note')}"],
    ['<label class="block">Cost', "<label class=\"block\">{$t('Cost')}"],
    ['mr-4', 'me-4'], $category,
]));

$labels = fn (array $w) => array_map(fn ($x) => ["<label class=\"block\">$x\n", "<label class=\"block\">{$t($x)}\n"], $w);
edit($views.'tasks/form.blade.php', array_merge($labels(['Start from a template', 'Name', 'Category', 'Repeat every', 'Unit', 'Last done', 'Assigned to']), $tag(['None', 'Unassigned', 'Save', 'Cancel', 'Delete']), [
    ['{{ $t->name }}', '{{ __($t->name) }}'],
    ['>{{ $u }}<', '>{{ __($u) }}<'],
    ["confirm('Delete this task?')", "confirm('{{ __('Delete this task?') }}')"],
    ['ml-3', 'ms-3'], $category,
]));

edit($views.'tasks/history.blade.php', array_merge($tag(['Back', 'Not done yet.']), [
    ['{{ $task->name }}: history', "{{ __(':name: history', ['name' => \$task->name]) }}"],
    ['Cost: {{ $entry->cost }}', "{{ __('Cost: :cost', ['cost' => \$entry->cost]) }}"],
]));

edit($views.'household.blade.php', array_merge($labels(['New household name', 'Or enter an invite code']), $tag(['Create', 'Join']), [
    ['Invite code:', $t('Invite code:')],
]));

edit($views.'preferences.blade.php', array_merge($labels(['Remind me by', 'Days before the due date']), $tag(['Email', 'Browser notification', 'Save', 'Enable notifications in this browser']), [
    ['onclick="enablePush(this)"', "data-ok=\"{$t('This browser can now receive reminders.')}\" data-fail=\"{$t('Could not enable notifications.')}\" onclick=\"enablePush(this)\""],
]));

edit('public/pwa.js', [
    ["'This browser can now receive reminders.'", 'button.dataset.ok'],
    ["'Could not enable: ' + e.message", "button.dataset.fail + ' ' + e.message"],
]);

// Right-to-left layout and the language button
foreach (['app', 'guest'] as $layout) {
    edit($views."layouts/$layout.blade.php", [
        ['app()->getLocale()) }}">', 'app()->getLocale()) }}" dir="{{ app()->getLocale() === \'ar\' ? \'rtl\' : \'ltr\' }}">'],
        ['</body>', "<p class=\"text-center py-4\"><a class=\"underline\" href=\"{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}\">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a></p>\n    </body>"],
    ]);
}

edit('app/Http/Controllers/HouseholdController.php', [["'No household has this code.'", "__('No household has this code.')"]]);
edit('app/Http/Controllers/TaskController.php', [["'name' => \$template->name,", "'name' => __(\$template->name),"]]);
edit('app/Console/Commands/SendReminders.php', [
    ['$text = "{$task->name} is due on {$task->next_due_date}.";', "\$lang = \$user->locale ?? 'en';\n                        \$text = __(':name is due on :date.', ['name' => \$task->name, 'date' => \$task->next_due_date], \$lang);\n                        \$title = __('Reminder: :name', ['name' => \$task->name], \$lang);"],
    ['"Reminder: {$task->name}", $text)', '$title, $text)'],
    ['->subject("Reminder: {$task->name}")', '->subject($title)'],
]);

$boot = file_get_contents('bootstrap/app.php');
if (! str_contains($boot, 'SetLocale')) {
    $boot = preg_replace('/(->withMiddleware\(function \(Middleware \$middleware\)[^{]*\{)/', "$1\n        \$middleware->web(append: [\\App\\Http\\Middleware\\SetLocale::class]);", $boot, 1, $n);
    echo $n ? '' : "NOT FOUND: withMiddleware in bootstrap/app.php\n";
    file_put_contents('bootstrap/app.php', $boot);
}
if (! str_contains(file_get_contents('routes/web.php'), "name('lang')")) {
    file_put_contents('routes/web.php', <<<'PHP'

Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);
    session(['locale' => $locale]);
    if ($user = request()->user()) {
        $user->locale = $locale;
        $user->save();
    }

    return back();
})->name('lang');

PHP, FILE_APPEND);
}
echo "Arabic installed.\n";
