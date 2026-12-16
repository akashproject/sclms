<?php

namespace App\Providers;

use App\Models\Institute;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The globally resolved institute ID from the subdomain.
     */
    private ?int $institute_id = null;

    /**
     * The globally resolved institute model from the subdomain.
     */
    private ?Institute $institute = null;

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
        $this->configureDefaults();
        $this->registerRequestMacros();
        $this->configureGlobalInstitute();

        $this->app->rebinding('request', function ($app, $request) {
            $this->configureGlobalInstitute($request);
        });

        $this->app['router']->matched(function (RouteMatched $event) {
            $this->configureGlobalInstitute($event->request);
        });

        RedirectIfAuthenticated::redirectUsing(function ($request) {
            return $request->user()?->dashboardUrl() ?? route('dashboard');
        });

        View::composer('*', function ($view) {
            $loggedInUser = Auth::user();
            $currentInstituteId = $this->institute_id
                ?? ($this->app->bound('institute_id') ? $this->app->make('institute_id') : config('app.institute_id'));
            $currentInstitute = $this->institute
                ?? ($this->app->bound('current_institute') ? $this->app->make('current_institute') : config('institute.current'));

            $view->with('loggedInUser', $loggedInUser)
                ->with('institute_id', $currentInstituteId)
                ->with('currentInstitute', $currentInstitute);
        });
    }

    /**
     * Get the globally resolved institute ID.
     */
    public function getInstituteId(): ?int
    {
        return $this->institute_id;
    }

    /**
     * Register helper macros on the Request object.
     */
    protected function registerRequestMacros(): void
    {
        Request::macro('instituteId', function () {
            /** @var Request $this */
            return $this->attributes->get('institute_id')
                ?? (app()->bound('institute_id') ? app('institute_id') : null)
                ?? $this->user()?->institute_id
                ?? config('app.institute_id');
        });

        Request::macro('institute', function () {
            /** @var Request $this */
            return $this->attributes->get('institute')
                ?? (app()->bound('current_institute') ? app('current_institute') : null)
                ?? $this->user()?->institute
                ?? config('institute.current');
        });
    }

    /**
     * Resolve and configure global institute from the request subdomain.
     */
    public function configureGlobalInstitute(?Request $request = null): void
    {
        $request = $request ?? ($this->app->bound('request') ? $this->app->make('request') : null);

        if (! $request) {
            return;
        }

        $subdomain = $this->extractSubdomain($request);

        if (! $subdomain) {
            return;
        }

        try {
            if (! Schema::hasTable('institutes')) {
                return;
            }

            $institute = Institute::where('subdomain', $subdomain)->first();

            if (! $institute) {
                return;
            }

            $this->institute_id = $institute->id;
            $this->institute = $institute;

            // Share globally in service container
            $this->app->instance('institute_id', $this->institute_id);
            $this->app->instance('current_institute', $institute);
            $this->app->instance(Institute::class, $institute);

            // Share globally in config
            config([
                'app.institute_id' => $this->institute_id,
                'institute.id' => $this->institute_id,
                'institute.current' => $institute,
            ]);

            // Attach to request attributes
            $request->attributes->set('institute_id', $this->institute_id);
            $request->attributes->set('institute', $institute);

            // Share globally to views
            View::share('institute_id', $this->institute_id);
            View::share('currentInstitute', $institute);

            // Set Spatie Permission team context if teams are enabled
            if (function_exists('setPermissionsTeamId')) {
                setPermissionsTeamId($this->institute_id);
            }
        } catch (\Throwable $e) {
            // Fail gracefully if DB is unreachable
        }
    }

    /**
     * Extract the subdomain from the current request.
     */
    protected function extractSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $baseDomain = env('APP_DOMAIN') ?: parse_url(config('app.url'), PHP_URL_HOST);

        // 1. Direct match with configured base domain (e.g. "apex.sclms.local" with baseDomain "sclms.local")
        if (! empty($baseDomain) && str_ends_with($host, '.'.$baseDomain)) {
            $subdomain = substr($host, 0, -strlen('.'.$baseDomain));
            if (! empty($subdomain) && $subdomain !== 'www') {
                return $subdomain;
            }
        }

        // 2. Generic host parsing (e.g. "apex.localhost" or "apex.example.com")
        if (! filter_var($host, FILTER_VALIDATE_IP)) {
            $parts = explode('.', $host);
            if (count($parts) === 2 && end($parts) === 'localhost' && $parts[0] !== 'www') {
                return $parts[0];
            }
            if (count($parts) >= 3 && $parts[0] !== 'www') {
                return $parts[0];
            }
        }

        // 3. Route parameter match (e.g. {institute:subdomain})
        $route = $request->route();
        if ($route) {
            $instituteParam = $route->parameter('institute') ?? $route->parameter('subdomain');
            if ($instituteParam instanceof Institute) {
                return $instituteParam->subdomain;
            }
            if (is_string($instituteParam) && ! empty($instituteParam)) {
                return $instituteParam;
            }
        }

        // 4. Fallback path match (e.g. /institutes/{subdomain}/*)
        if (preg_match('#^institutes/([^/]+)#', $request->path(), $matches)) {
            if ($matches[1] !== 'www') {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);
        DB::prohibitDestructiveCommands(app()->isProduction());

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
