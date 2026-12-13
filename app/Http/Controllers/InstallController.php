<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Browser-based installer for shared hosting without SSH: runs migrations and
 * the seeders in small steps so no single request hits a PHP time limit.
 * Protected by INSTALL_TOKEN from the environment.
 */
class InstallController extends Controller
{
    private function guard(Request $request): void
    {
        $token = (string) env('INSTALL_TOKEN', '');
        abort_if($token === '' || ! hash_equals($token, (string) $request->query('token', $request->input('token', ''))), 403, 'Installer locked.');
    }

    public function index(Request $request)
    {
        $this->guard($request);

        return view('install', [
            'token' => $request->query('token'),
            'migrated' => Schema::hasTable('users'),
            'seeded' => Schema::hasTable('users') ? DB::table('users')->count() : 0,
        ]);
    }

    public function run(Request $request)
    {
        $this->guard($request);
        $step = (string) $request->input('step', 'migrate');

        try {
            switch ($step) {
                case 'migrate':
                    Artisan::call('migrate', ['--force' => true]);
                    $out = Artisan::output();
                    break;
                case 'core':
                    Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\CoreSeeder', '--force' => true]);
                    $out = Artisan::output();
                    break;
                case 'students':
                    Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder', '--force' => true]);
                    $out = Artisan::output();
                    break;
                case 'reseed':
                    Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\StudentReseedSeeder', '--force' => true]);
                    $out = Artisan::output();
                    break;
                case 'optimize':
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    $out = 'caches cleared';
                    break;
                default:
                    abort(422, 'Unknown step');
            }

            return response()->json([
                'ok' => true,
                'step' => $step,
                'output' => $out,
                'users' => Schema::hasTable('users') ? DB::table('users')->count() : 0,
                'courses' => Schema::hasTable('courses') ? DB::table('courses')->count() : 0,
                'enrollments' => Schema::hasTable('enrollments') ? DB::table('enrollments')->count() : 0,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'step' => $step, 'error' => $e->getMessage()], 500);
        }
    }
}
