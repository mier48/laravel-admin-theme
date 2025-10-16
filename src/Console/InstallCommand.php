<?php

namespace Mier48\LaravelAdminTheme\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin-theme:install {--force : Overwrite existing files}';

    /**
     * The console command description.
     */
    protected $description = 'Install the Laravel Admin Theme package';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Installing Laravel Admin Theme...');
        $this->newLine();

        // Publicar configuración
        $this->call('vendor:publish', [
            '--tag' => 'admin-theme-config',
            '--force' => $this->option('force'),
        ]);

        // Publicar vistas
        $this->call('vendor:publish', [
            '--tag' => 'admin-theme-views',
            '--force' => $this->option('force'),
        ]);

        // Publicar assets
        $this->call('vendor:publish', [
            '--tag' => 'admin-theme-assets',
            '--force' => $this->option('force'),
        ]);

        // Publicar traducciones
        $this->call('vendor:publish', [
            '--tag' => 'admin-theme-translations',
            '--force' => $this->option('force'),
        ]);

        // Crear directorios necesarios
        $this->createDirectories();

        // Crear archivos de ejemplo si no existen
        if (!$this->option('force')) {
            $this->createExampleFiles();
        }

        $this->newLine();
        $this->info('✓ Laravel Admin Theme installed successfully!');
        $this->newLine();
        
        $this->comment('Next steps:');
        $this->line('1. Configure your resources in config/admin-theme.php');
        $this->line('2. Run migrations: php artisan migrate');
        $this->line('3. Create your first resource: php artisan admin-theme:resource Page');
        $this->line('4. Visit /admin to access your admin panel');
        
        return self::SUCCESS;
    }

    /**
     * Create necessary directories.
     */
    protected function createDirectories(): void
    {
        $directories = [
            storage_path('app/public/uploads'),
            public_path('vendor/admin-theme'),
        ];

        foreach ($directories as $directory) {
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
                $this->info("Created directory: {$directory}");
            }
        }

        // Create symbolic link if it doesn't exist
        if (!File::exists(public_path('storage'))) {
            $this->call('storage:link');
        }
    }

    /**
     * Create example files.
     */
    protected function createExampleFiles(): void
    {
        $this->info('Creating example files...');

        // Create example model
        $modelPath = app_path('Models/Page.php');
        if (!File::exists($modelPath)) {
            $this->createExampleModel();
        }

        // Create example controller
        $controllerPath = app_path('Http/Controllers/Admin/PageController.php');
        if (!File::exists($controllerPath)) {
            $this->createExampleController();
        }
    }

    /**
     * Create example model.
     */
    protected function createExampleModel(): void
    {
        $stub = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mier48\LaravelAdminTheme\Traits\HasTranslations;

class Page extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'slug_en',
        'content',
        'content_en',
        'image',
        'is_active',
        'meta_title',
        'meta_title_en',
        'meta_description',
        'meta_description_en',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $translatable = [
        'title',
        'content',
        'meta_title',
        'meta_description',
    ];
}
PHP;

        File::put(app_path('Models/Page.php'), $stub);
        $this->info('Created: app/Models/Page.php');
    }

    /**
     * Create example controller.
     */
    protected function createExampleController(): void
    {
        File::ensureDirectoryExists(app_path('Http/Controllers/Admin'));

        $stub = <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use Mier48\LaravelAdminTheme\Http\Controllers\CrudController;
use App\Models\Page;

class PageController extends CrudController
{
    protected string $resource = 'pages';
    protected string $model = Page::class;
    protected string $viewPath = 'admin.pages';
    protected string $routeName = 'admin.pages';
    protected string $title = 'Páginas';
}
PHP;

        File::put(app_path('Http/Controllers/Admin/PageController.php'), $stub);
        $this->info('Created: app/Http/Controllers/Admin/PageController.php');
    }
}
