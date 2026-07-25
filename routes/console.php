<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('websites:check')->everyFifteenMinutes();
