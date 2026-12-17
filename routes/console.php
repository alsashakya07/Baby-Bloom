<?php
use Illuminate\Support\Facades\Schedule;

// Daily: expire old pending COD orders, send low-stock alerts (see Admin dashboard).
Schedule::command('inspire')->hourly();
