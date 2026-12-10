<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Mail;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
            Paginator::useBootstrapFive();

             // START: SMTP SSL Certificate Configuration
        $streamOptions = config('mail.mailers.smtp.stream', []);

        if (!empty($streamOptions)) {
            Mail::mailer('smtp')
                ->getSymfonyTransport()
                ->getStream()
                ->setStreamOptions($streamOptions);
        }
        // END: SMTP SSL Certificate Configuration

    }
}
