<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use DebugBar\DataFormatter\JsonDataFormatter;
use Fruitcake\LaravelDebugbar\DataCollector\InertiaCollector;
use Fruitcake\LaravelDebugbar\Tests\Models\Person;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Http\JsonResponse;
use Illuminate\View\FileViewFinder;
use Illuminate\View\View;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;

class InertiaCollectorTest extends TestCase
{
    public function testNestedInertiaPropsAreNotTruncated(): void
    {
        $collector = new InertiaCollector();

        $view = Mockery::mock(View::class);

        $view->shouldReceive('getData')->once()->andReturn([
            'page' => [
                'component' => 'Users/Index',
                'props' => [
                    'users' => [
                        [
                            'profile' => [
                                'name' => 'John Doe',
                            ],
                        ],
                    ],
                    'string' => 'value',
                    'integer' => 42,
                    'null' => null,
                    'boolean' => true,
                    'object' => (object) [
                        'name' => 'Jane Doe',
                    ],
                ],
            ],
        ]);

        $view->shouldReceive('getPath')->once()->andReturn(null);

        $collector->addFromView($view);

        $params = $collector->collect()['templates'][0]['params'];

        $this->assertStringContainsString('John Doe', $params['users']);
        $this->assertSame('value', $params['string']);
        $this->assertSame('42', $params['integer']);
        $this->assertSame('NULL', $params['null']);
        $this->assertSame('true', $params['boolean']);
        $this->assertStringContainsString('Jane Doe', $params['object']);
    }

    public function testPropsAreFormattedOnce(): void
    {
        $collector = new InertiaCollector();
        $collector->setDataFormatter(new JsonDataFormatter());

        $users = ['data' => [['name' => 'John Doe', 'company' => ['name' => 'Acme']]]];

        $collector->addFromView(view('dashboard', [
            'page' => [
                'component' => 'Users/Index',
                'props' => ['errors' => (object) [], 'users' => $users],
            ],
        ]));

        $params = $collector->collect()['templates'][0]['params'];

        $this->assertSame(['_vd'], array_keys($params['errors']));
        $this->assertSame($users, $params['users']);
    }

    #[DataProvider('collectDataProvider')]
    public function testItOnlyCollectsTheRequestedData(bool|string $collectData, array $expected): void
    {
        $collector = new InertiaCollector($collectData);
        $collector->setDataFormatter(new JsonDataFormatter());

        $collector->addFromView(view('dashboard', [
            'page' => ['component' => 'Users/Index', 'props' => ['users' => ['John Doe']]],
        ]));

        $this->assertSame($expected, $collector->collect()['templates'][0]['params']);
    }

    public static function collectDataProvider(): array
    {
        return [
            'all data' => [true, ['users' => ['John Doe']]],
            'only keys' => ['keys', ['users']],
            'no data' => [false, []],
        ];
    }

    #[DataProvider('pageVariableProvider')]
    public function testItIgnoresAPageVariableThatIsNotAnInertiaPage(mixed $page): void
    {
        $collector = new InertiaCollector();

        $collector->addFromView(view('dashboard', ['page' => $page]));

        $this->assertSame(0, $collector->collect()['nb_templates']);
    }

    public static function pageVariableProvider(): array
    {
        return [
            'object' => [(object) ['title' => 'About us']],
            'model' => [new Person(['component' => 'hero'])],
            'array' => [['component' => ['name' => 'hero']]],
            'array with other props' => [['component' => 'hero', 'props' => 'large']],
            'page number' => [2],
        ];
    }

    #[TestWith(['inertia.view-finder'])]
    #[TestWith(['inertia.testing.view-finder'])]
    public function testItLinksToThePageFoundByInertia(string $finder): void
    {
        $this->app->bind($finder, fn($app) => new FileViewFinder(
            $app['files'],
            [__DIR__ . '/../resources/js/pages'],
            ['js', 'tsx'],
        ));

        $this->assertLinksToPage();
    }

    public function testItLinksToThePageInTheConfiguredPath(): void
    {
        $this->app->setBasePath(dirname(__DIR__));
        config(['debugbar.options.inertia.pages' => 'js/pages']);

        $this->assertLinksToPage();
    }

    private function assertLinksToPage(): void
    {
        $page = ['component' => 'Users/Index', 'props' => []];

        $fromView = new InertiaCollector();
        $fromView->setEditorLinkTemplate('vscode');
        $fromView->addFromView(view('dashboard', ['page' => $page]));

        $fromResponse = new InertiaCollector();
        $fromResponse->setEditorLinkTemplate('vscode');
        $fromResponse->addFromResponse(new JsonResponse($page, 200, ['X-Inertia' => 'true']));

        foreach ([$fromView, $fromResponse] as $collector) {
            $template = $collector->collect()['templates'][0];

            $this->assertSame('tsx', $template['type']);
            $this->assertSame('Index.tsx', $template['xdebug_link']['filename']);
        }
    }
}
