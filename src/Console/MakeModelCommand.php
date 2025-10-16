<?php

namespace Mier48\LaravelAdminTheme\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModelCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin-theme:model {name} {--translatable} {--migration}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new model with admin theme traits';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name');
        $translatable = $this->option('translatable');
        
        $modelName = Str::studly($name);
        $modelPath = app_path("Models/{$modelName}.php");

        if (File::exists($modelPath)) {
            $this->error("Model already exists: {$modelPath}");
            return self::FAILURE;
        }

        $stub = $this->getStub($modelName, $translatable);
        File::put($modelPath, $stub);
        
        $this->info("Model created: app/Models/{$modelName}.php");

        if ($this->option('migration') || $this->confirm('Create migration?', true)) {
            $this->call('make:migration', [
                'name' => 'create_' . Str::snake(Str::plural($name)) . '_table',
            ]);
        }

        return self::SUCCESS;
    }

    /**
     * Get the stub content.
     */
    protected function getStub(string $modelName, bool $translatable): string
    {
        $useStatement = $translatable ? "\nuse Mier48\LaravelAdminTheme\Traits\HasTranslations;" : '';
        $traitUsage = $translatable ? "\n    use HasTranslations;" : '';
        $translatableProperty = $translatable ? "\n\n    protected array \$translatable = [\n        'title',\n        'content',\n    ];" : '';

        return <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;{$useStatement}

class {$modelName} extends Model
{{$traitUsage}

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
}
