<?php

namespace App\Providers;

use App\Policies\ActivityPolicy;
use Filament\Actions\MountableAction;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\Filament\Http\Responses\Auth\Contracts\LogoutResponse::class, function () {
            return new class implements \Filament\Http\Responses\Auth\Contracts\LogoutResponse {
                public function toResponse($request)
                {
                    return redirect('/');
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Rental::observe(\App\Observers\RentalObserver::class);

        Relation::enforceMorphMap([
            'bike' => \App\Models\Bike::class,
            'owner' => \App\Models\User::class,
            'permission' => \Spatie\Permission\Models\Permission::class,
            'role' => \Spatie\Permission\Models\Role::class,
            'user' => \App\Models\User::class,
            'rental' => \App\Models\Rental::class,
            'payment' => \App\Models\Payment::class,
            'review' => \App\Models\Review::class,
            'dispute' => \App\Models\Dispute::class,
            'broadcast' => \App\Models\Broadcast::class,
            'setting' => \App\Models\Setting::class,
        ]);

        Gate::policy(Activity::class, ActivityPolicy::class);
        Page::formActionsAlignment(Alignment::Right);
        Notifications::alignment(Alignment::End);
        Notifications::verticalAlignment(VerticalAlignment::End);
        Page::$reportValidationErrorUsing = function (ValidationException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();
        };
        MountableAction::configureUsing(function (MountableAction $action) {
            $action->modalFooterActionsAlignment(Alignment::Right);
        });
    }
}
