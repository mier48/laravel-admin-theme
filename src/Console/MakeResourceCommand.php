<?php

namespace Mier48\LaravelAdminTheme\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeResourceCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin-theme:resource {name} {--translatable} {--migration}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new admin resource (model, controller, views, migration)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name');
        $translatable = $this->option('translatable');
        
        $this->info("Creating resource: {$name}");
        $this->newLine();

        // Create model
        $this->createModel($name, $translatable);

        // Create controller
        $this->createController($name);

        // Create views
        $this->createViews($name);

        // Create migration
        if ($this->option('migration') || $this->confirm('Do you want to create a migration?', true)) {
            $this->createMigration($name, $translatable);
        }

        // Update config
        $this->updateConfig($name);

        $this->newLine();
        $this->info("✓ Resource '{$name}' created successfully!");
        $this->newLine();
        
        $this->comment('Next steps:');
        $this->line("1. Review the generated files");
        $this->line("2. Run migrations: php artisan migrate");
        $this->line("3. Configure the resource in config/admin-theme.php");
        $this->line("4. Visit /admin/{$this->getRouteName($name)} to manage your resource");
        
        return self::SUCCESS;
    }

    /**
     * Create model.
     */
    protected function createModel(string $name, bool $translatable): void
    {
        $modelName = Str::studly(Str::singular($name));
        $modelPath = app_path("Models/{$modelName}.php");

        if (File::exists($modelPath)) {
            $this->warn("Model already exists: {$modelPath}");
            return;
        }

        $stub = $this->getModelStub($modelName, $translatable);
        File::put($modelPath, $stub);
        $this->info("Created: app/Models/{$modelName}.php");
    }

    /**
     * Create controller.
     */
    protected function createController(string $name): void
    {
        $controllerName = Str::studly(Str::singular($name)) . 'Controller';
        $controllerPath = app_path("Http/Controllers/Admin/{$controllerName}.php");

        File::ensureDirectoryExists(app_path('Http/Controllers/Admin'));

        if (File::exists($controllerPath)) {
            $this->warn("Controller already exists: {$controllerPath}");
            return;
        }

        $stub = $this->getControllerStub($name);
        File::put($controllerPath, $stub);
        $this->info("Created: app/Http/Controllers/Admin/{$controllerName}.php");
    }

    /**
     * Create views.
     */
    protected function createViews(string $name): void
    {
        $viewPath = resource_path("views/admin/{$name}");
        File::ensureDirectoryExists($viewPath);

        $views = ['index', 'create', 'edit', 'show'];
        
        foreach ($views as $view) {
            $viewFile = "{$viewPath}/{$view}.blade.php";
            
            if (File::exists($viewFile)) {
                $this->warn("View already exists: {$viewFile}");
                continue;
            }

            $stub = $this->getViewStub($name, $view);
            File::put($viewFile, $stub);
            $this->info("Created: resources/views/admin/{$name}/{$view}.blade.php");
        }
    }

    /**
     * Create migration.
     */
    protected function createMigration(string $name, bool $translatable): void
    {
        $tableName = Str::snake(Str::plural($name));
        $migrationName = "create_{$tableName}_table";
        
        $this->call('make:migration', [
            'name' => $migrationName,
        ]);
    }

    /**
     * Update config file.
     */
    protected function updateConfig(string $name): void
    {
        $this->info('Add this to your config/admin-theme.php resources array:');
        $this->newLine();
        
        $modelName = Str::studly(Str::singular($name));
        $routeName = $this->getRouteName($name);
        $label = Str::title(str_replace('-', ' ', $name));
        
        $configExample = <<<PHP
    '{$routeName}' => [
        'model' => \App\Models\\{$modelName}::class,
        'icon' => 'bi-file-text',
        'label' => '{$label}',
        'singular' => '{$modelName}',
        'translatable' => ['title', 'content'],
        'fields' => [
            'title' => ['type' => 'text', 'required' => true],
            'slug' => ['type' => 'slug', 'from' => 'title'],
            'content' => ['type' => 'wysiwyg'],
            'image' => ['type' => 'image', 'disk' => 'public', 'path' => '{$routeName}'],
            'is_active' => ['type' => 'boolean', 'default' => true],
        ],
        'order' => 1,
    ],
PHP;

        $this->line($configExample);
    }

    /**
     * Get route name from resource name.
     */
    protected function getRouteName(string $name): string
    {
        return Str::kebab(Str::plural($name));
    }

    /**
     * Get model stub.
     */
    protected function getModelStub(string $modelName, bool $translatable): string
    {
        $translatableTrait = $translatable ? "\n    use HasTranslations;" : '';
        $translatableProperty = $translatable ? "\n\n    protected array \$translatable = [\n        'title',\n        'content',\n    ];" : '';

        return <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;{$translatable ? "\nuse Mier48\LaravelAdminTheme\Traits\HasTranslations;" : ''}

class {$modelName} extends Model
{{$translatableTrait}

    protected \$fillable = [
        'title',
        'slug',
        'content',
        'image',
        'is_active',
    ];

    protected \$casts = [
        'is_active' => 'boolean',
    ];{$translatableProperty}
}
PHP;
    }

    /**
     * Get controller stub.
     */
    protected function getControllerStub(string $name): string
    {
        $modelName = Str::studly(Str::singular($name));
        $routeName = $this->getRouteName($name);
        $label = Str::title(str_replace('-', ' ', $name));

        return <<<PHP
<?php

namespace App\Http\Controllers\Admin;

use Mier48\LaravelAdminTheme\Http\Controllers\CrudController;
use App\Models\\{$modelName};

class {$modelName}Controller extends CrudController
{
    protected string \$resource = '{$routeName}';
    protected string \$model = {$modelName}::class;
    protected string \$viewPath = 'admin.{$routeName}';
    protected string \$routeName = 'admin.{$routeName}';
    protected string \$title = '{$label}';
}
PHP;
    }

    /**
     * Get view stub.
     */
    protected function getViewStub(string $name, string $view): string
    {
        $routeName = $this->getRouteName($name);
        $modelVariable = Str::singular($name);
        
        switch ($view) {
            case 'index':
                return $this->getIndexViewStub($routeName, $modelVariable);
            case 'create':
                return $this->getCreateViewStub($routeName);
            case 'edit':
                return $this->getEditViewStub($routeName, $modelVariable);
            case 'show':
                return $this->getShowViewStub($routeName, $modelVariable);
            default:
                return '';
        }
    }

    /**
     * Get index view stub.
     */
    protected function getIndexViewStub(string $routeName, string $modelVariable): string
    {
        return <<<BLADE
@extends('admin-theme::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ \$title }}</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.{$routeName}.create') }}" class="btn btn-primary">
                    <i class="ri-add-line align-bottom me-1"></i> Crear nuevo
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\$items as \$item)
                                <tr>
                                    <td>{{ \$item->id }}</td>
                                    <td>{{ \$item->title }}</td>
                                    <td>
                                        @if(\$item->is_active ?? true)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>{{ admin_format_date(\$item->created_at) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.{$routeName}.edit', \$item) }}" class="btn btn-sm btn-primary">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        <form action="{{ route('admin.{$routeName}.destroy', \$item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">No hay registros</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ \$items->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
BLADE;
    }

    /**
     * Get create view stub.
     */
    protected function getCreateViewStub(string $routeName): string
    {
        return <<<BLADE
@extends('admin-theme::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ \$title }}</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.{$routeName}.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <x-admin-theme::form-field 
                        name="title" 
                        label="Título" 
                        type="text" 
                        :required="true"
                        :translatable="true"
                    />

                    <x-admin-theme::form-field 
                        name="content" 
                        label="Contenido" 
                        type="wysiwyg"
                        :translatable="true"
                    />

                    <x-admin-theme::form-field 
                        name="image" 
                        label="Imagen" 
                        type="image"
                    />

                    <x-admin-theme::form-field 
                        name="is_active" 
                        label="Activo" 
                        type="boolean"
                        help="Marcar para activar"
                    />

                    <div class="text-end">
                        <a href="{{ route('admin.{$routeName}.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Crear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE;
    }

    /**
     * Get edit view stub.
     */
    protected function getEditViewStub(string $routeName, string $modelVariable): string
    {
        return <<<BLADE
@extends('admin-theme::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ \$title }}</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.{$routeName}.update', \$item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <x-admin-theme::form-field 
                        name="title" 
                        label="Título" 
                        type="text" 
                        :required="true"
                        :translatable="true"
                        :model="\$item"
                    />

                    <x-admin-theme::form-field 
                        name="content" 
                        label="Contenido" 
                        type="wysiwyg"
                        :translatable="true"
                        :model="\$item"
                    />

                    <x-admin-theme::form-field 
                        name="image" 
                        label="Imagen" 
                        type="image"
                        :model="\$item"
                    />

                    <x-admin-theme::form-field 
                        name="is_active" 
                        label="Activo" 
                        type="boolean"
                        help="Marcar para activar"
                        :model="\$item"
                    />

                    <div class="text-end">
                        <a href="{{ route('admin.{$routeName}.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE;
    }

    /**
     * Get show view stub.
     */
    protected function getShowViewStub(string $routeName, string $modelVariable): string
    {
        return <<<BLADE
@extends('admin-theme::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ \$title }}</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.{$routeName}.edit', \$item) }}" class="btn btn-primary">
                    <i class="ri-pencil-line align-bottom me-1"></i> Editar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">ID</dt>
                    <dd class="col-sm-9">{{ \$item->id }}</dd>

                    <dt class="col-sm-3">Título</dt>
                    <dd class="col-sm-9">{{ \$item->title }}</dd>

                    <dt class="col-sm-3">Estado</dt>
                    <dd class="col-sm-9">
                        @if(\$item->is_active ?? true)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Creado</dt>
                    <dd class="col-sm-9">{{ admin_format_date(\$item->created_at, true) }}</dd>

                    <dt class="col-sm-3">Actualizado</dt>
                    <dd class="col-sm-9">{{ admin_format_date(\$item->updated_at, true) }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE;
    }
}
