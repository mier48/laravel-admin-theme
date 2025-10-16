# Guía de Contribución

¡Gracias por considerar contribuir a Laravel Admin Theme! Esta guía te ayudará a entender cómo puedes aportar al proyecto.

## Código de Conducta

Este proyecto y todos los participantes están gobernados por nuestro [Código de Conducta](CODE_OF_CONDUCT.md). Al participar, se espera que mantengas este código.

## ¿Cómo puedo contribuir?

### Reportando Bugs

Los bugs se rastrean como issues de GitHub. Antes de crear un issue:

1. **Verifica** que el bug no haya sido reportado ya
2. **Incluye** detalles específicos sobre tu entorno:
   - Versión de Laravel
   - Versión de PHP
   - Sistema operativo
   - Pasos para reproducir el bug
   - Comportamiento esperado
   - Comportamiento actual
   - Capturas de pantalla (si aplica)

### Sugiriendo Mejoras

Las sugerencias también se rastrean como issues de GitHub. Cuando crees una sugerencia:

1. **Usa un título claro** y descriptivo
2. **Proporciona** una descripción paso a paso de la mejora sugerida
3. **Explica** por qué esta mejora sería útil
4. **Lista** ejemplos de cómo funcionaría

### Pull Requests

1. **Fork** el repositorio y crea tu branch desde `develop`
2. **Sigue** los estándares de código del proyecto
3. **Añade** tests si es apropiado
4. **Asegúrate** de que el test suite pase
5. **Actualiza** la documentación según sea necesario
6. **Escribe** mensajes de commit claros y descriptivos

#### Estándares de Código

- Seguimos [PSR-12](https://www.php-fig.org/psr/psr-12/) para el código PHP
- Usamos [camelCase](https://en.wikipedia.org/wiki/Camel_case) para métodos
- Usamos [snake_case](https://en.wikipedia.org/wiki/Snake_case) para nombres de archivos de configuración
- Los archivos deben terminar con una línea en blanco
- Documentar métodos públicos con PHPDoc

#### Proceso de Pull Request

1. Asegúrate de que tu código siga los estándares mencionados
2. Actualiza el README.md con detalles de cambios si es necesario
3. Actualiza el CHANGELOG.md con tus cambios
4. El PR será revisado por los mantenedores
5. Puede que necesites hacer cambios basados en el feedback
6. Una vez aprobado, será merged

### Desarrollo Local

```bash
# Clonar el repositorio
git clone https://github.com/mier48/laravel-admin-theme.git
cd laravel-admin-theme

# Instalar dependencias
composer install

# Ejecutar tests
composer test

# Ejecutar análisis de código
composer analyse
```

### Estructura del Proyecto

```
laravel-admin-theme/
├── config/           # Archivos de configuración
├── database/         # Migraciones de ejemplo
├── lang/             # Archivos de traducción
├── resources/
│   ├── assets/       # CSS y JavaScript
│   └── views/        # Vistas Blade
├── routes/           # Archivos de rutas
├── src/
│   ├── Console/      # Comandos Artisan
│   ├── Facades/      # Facades
│   ├── Http/         # Controladores
│   └── Traits/       # Traits reutilizables
└── tests/            # Tests automatizados
```

### Escribiendo Tests

Por favor, incluye tests para nuevas funcionalidades:

```php
<?php

namespace Mier48\LaravelAdminTheme\Tests;

use Orchestra\Testbench\TestCase;
use Mier48\LaravelAdminTheme\LaravelAdminThemeServiceProvider;

class ExampleTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [
            LaravelAdminThemeServiceProvider::class,
        ];
    }

    /** @test */
    public function example_test()
    {
        // Tu test aquí
        $this->assertTrue(true);
    }
}
```

### Documentación

- Documenta nuevas características en el README.md
- Incluye ejemplos de código cuando sea apropiado
- Mantén la documentación clara y concisa
- Usa español para documentación en archivos .md
- Usa inglés para comentarios en código

## Preguntas

¿Tienes preguntas? Puedes:

1. Abrir un issue con la etiqueta "question"
2. Contactar por email a contact@mier48.com
3. Buscar en issues cerrados por si ya fue respondida

## Reconocimientos

Tu nombre será añadido a la lista de contribuidores en el README.md cuando tu PR sea merged.

¡Gracias por tu interés en mejorar Laravel Admin Theme!
