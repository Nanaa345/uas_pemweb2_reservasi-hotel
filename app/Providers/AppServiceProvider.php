<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Observers\ActivityLogObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $models = [User::class, RoomType::class, Room::class, Guest::class, Booking::class];
        foreach ($models as $model) {
            $model::observe(ActivityLogObserver::class);
        }
    }
}
