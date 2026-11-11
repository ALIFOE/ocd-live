<?php

use Illuminate\Support\Facades\Schedule;

/*
| Tâches planifiées — en production, une seule entrée cron suffit :
| * * * * * cd /var/www/ocd-live && php artisan schedule:run >> /dev/null 2>&1
*/

Schedule::command('bookings:expire-holds')->everyMinute()->withoutOverlapping();
Schedule::command('bookings:send-reminders')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('sanctum:prune-expired --hours=24')->daily();
Schedule::command('queue:prune-failed --hours=168')->daily();
