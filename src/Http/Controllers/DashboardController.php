<?php

namespace Mier48\LaravelAdminTheme\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends AdminController
{
    protected string $title = 'Dashboard';

    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = $this->getStats();

        return view('admin-theme::dashboard', [
            'title' => $this->title,
            'stats' => $stats,
            'breadcrumb' => $this->getBreadcrumbs(),
        ]);
    }

    /**
     * Get dashboard statistics.
     */
    protected function getStats(): array
    {
        $stats = [];
        $resources = admin_resources();

        foreach ($resources as $key => $config) {
            if (isset($config['model']) && class_exists($config['model'])) {
                $model = $config['model'];
                $stats[$key] = [
                    'label' => $config['label'] ?? ucfirst($key),
                    'count' => $model::count(),
                    'icon' => $config['icon'] ?? 'bi-file-text',
                    'route' => route("admin.{$key}.index"),
                ];
            }
        }

        return $stats;
    }
}
