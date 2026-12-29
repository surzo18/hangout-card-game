# Console

This directory contains all custom Artisan console commands and CLI-related logic for the application.

## Purpose

The `Console` directory is responsible for:

- Defining **custom Artisan commands** (`php artisan your:command`)
- Registering command schedules using Laravel's **Task Scheduling** feature
- Organizing CLI-driven logic that should **not be directly triggered via HTTP**

## Structure

```
app/
└── Console/
    ├── Commands/
    │   └── ExampleCommand.php
    └── Kernel.php
```

### `Commands/`

This subdirectory holds all your custom command classes. Each command should extend `Illuminate\Console\Command` and define:

- A **signature** (used in the terminal)
- A **description**
- The logic in the `handle()` method

Example:

```php
class SendDailyReport extends Command
{
    protected $signature = 'report:daily';
    protected $description = 'Send the daily report email';

    public function handle()
    {
        // Your command logic
    }
}
```

### `Kernel.php`

This file is responsible for:

- Registering custom commands so Laravel knows they exist
- Defining scheduled tasks using the `schedule()` method

Example:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('report:daily')->dailyAt('07:00');
}
```

## Best Practices

- Use this directory **only for CLI-related features**.
- If your command logic becomes too complex, extract it into services and inject them into the command.
- Keep commands **single-purpose** and easy to test.

## When to Add New Commands

Add a custom command when:

- You need to run background or batch processes manually or on a schedule.
- You're automating a repetitive task, like database cleanup or report generation.
- You're building internal tooling accessible via CLI.

---

> For more information, see the [Laravel Console Documentation](https://laravel.com/docs/console-commands).
