<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\DataCollector;

use DebugBar\DataCollector\TemplateCollector;
use Symfony\Component\HttpFoundation\Response;

/**
 * Collector for Ineratia.
 */
class InertiaCollector extends TemplateCollector
{
    public function addFromView(\Illuminate\View\View $view): void
    {
        // Every view is checked, so `page` can be anything when it is not an Inertia root view
        $page = $view->getData()['page'] ?? null;
        if (is_array($page) && is_string($page['component'] ?? null) && is_array($page['props'] ?? [])) {
            $this->addInertiaTemplate($page, $view->getPath());
        }
    }

    public function addFromResponse(Response $response): void
    {
        if (!$response->headers->has('X-Inertia') || $response->headers->get('Content-Type') !== 'application/json' || $this->templates) {
            return;
        }

        $content = $response->getContent();
        if (is_string($content)) {
            $content = json_decode($content, true);
        }

        if (is_array($content)) {
            $this->addInertiaTemplate($content);
        }
    }

    private function addInertiaTemplate(array $page, ?string $path = null): void
    {
        if (!isset($page['component'])) {
            return;
        }

        $type = '';
        $component = $page['component'];
        $props = $page['props'] ?? [];

        if ($pageFile = $this->findPageFile($component)) {
            $path = $pageFile;
            $type = pathinfo($path, PATHINFO_EXTENSION);

            if (in_array($type, ['js', 'jsx'], true)) {
                $type = 'react';
            }
        }

        $this->addTemplate($component, $props, $type, $path);

        // addTemplate() cuts off nested values, so replace the params with the fully formatted props.
        // Formatting the props before addTemplate() would format them twice.
        if ($this->collect_data && $this->collect_data !== 'keys') {
            $this->templates[array_key_last($this->templates)]['params'] = array_map(
                fn(mixed $value): mixed => $this->getDataFormatter()->formatVar($value),
                $props,
            );
        }
    }

    /**
     * Find the source file of a page component
     */
    private function findPageFile(string $component): ?string
    {
        // The Inertia 2 starter kits only set their js/pages path for the testing finder
        foreach (['inertia.view-finder', 'inertia.testing.view-finder'] as $finder) {
            try {
                return app($finder)->find($component);
            } catch (\Throwable) {
                // Not found in these page paths
            }
        }

        $pagePath = config('debugbar.options.inertia.pages', 'js/Pages');
        $files = glob(resource_path($pagePath . '/' . $component . '.*'));

        return $files ? $files[0] : null;
    }

    public function collect(): array
    {
        $data = parent::collect();

        $data['sentence'] = 'Inertia page' . ($data['nb_templates'] !== 1 ? 's' : '');

        return $data;
    }

    /**
     * {@inheritDoc}
     */
    public function getName(): string
    {
        return 'inertia';
    }

    public function getWidgets(): array
    {
        $widgets = parent::getWidgets();
        $widgets[$this->getName()]['icon'] = 'brand-inertia';
        return $widgets;
    }
}
