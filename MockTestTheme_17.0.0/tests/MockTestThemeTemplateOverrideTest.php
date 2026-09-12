<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use Piwigo\Core\Kernel;
use Piwigo\Core\Lang;
use Piwigo\Core\Paths;
use Piwigo\Core\Projection\Navbar;
use Piwigo\Core\TemplatePageContext;
use Piwigo\Tests\Support\CurrentConfigTestFactory;
use Piwigo\Tests\Support\CurrentUserTestFactory;
use Piwigo\Tests\Support\TemplateTestFactory;

/**
 * Real-theme-level companion to piwigo17-rewrite's own
 * tests/Unit/Template/LatteBlockInheritanceCrossDirectoryTest.php (the
 * P29.6-U regression test for `Piwigo\Template\Latte\ThemeChainLoader`,
 * docs/PLAN.md).
 *
 * That test proves the resolution *mechanism* against synthetic,
 * hand-written template strings. This one proves the real, packaged
 * `MockTestTheme_17.0.0.zip`'s own `template/layout.latte` +
 * `template/index.latte` override the same real shape modus's real
 * theme has -- default's own `index.latte` reaching its own
 * `layout.latte` via a *bare* reference -- through the real
 * `ThemeChain::resolve()`-built directory chain (`Template::
 * setTheme()`), not a hand-added `TemplateLocator` dirs list. Catches
 * what either test alone could miss: a mechanism regression the unit
 * test's synthetic fixture doesn't happen to exercise the same way, or
 * a real `theme.json`/`parent`-chain wiring bug the unit test's
 * synthetic setup never touches at all.
 *
 * Skipped entirely when `../piwigo16-themes/MockTestTheme_17.0.0.zip`
 * doesn't exist on disk (a fresh checkout of this repo alone, without
 * its sibling porting-catalog repos checked out) -- matches every real
 * ported-extension test's own convention (see
 * `ModusThemeIntegrationTest.php`'s own docblock).
 */
const MOCK_TEST_THEME_TEMPLATE_OVERRIDE_TEST_ZIP = '../piwigo16-themes/MockTestTheme_17.0.0.zip';

/**
 * A plain key/value bag for whichever ambient vars this test needs to
 * pre-assign -- none of these come from a real per-page renderer here
 * (there is none; this test drives `Template::parse()` directly), so a
 * single ad hoc context standing in for all of them is simpler than one
 * throwaway class per key.
 */
final readonly class MockTestThemeTemplateOverrideTestContext implements TemplatePageContext
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(private array $data) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }
}

function mock_test_theme_template_override_test_lang(): Lang
{
    $lang = Kernel::container()->get(Lang::class);
    if (! $lang instanceof Lang) {
        throw new LogicException('Container returned an unexpected type for ' . Lang::class);
    }

    return $lang;
}

function mock_test_theme_template_override_test_rrmdir(string $dir): void
{
    if (! is_dir($dir)) {
        return;
    }
    $nodes = scandir($dir);
    foreach ($nodes !== false ? $nodes : [] as $node) {
        if ($node === '.' || $node === '..') {
            continue;
        }
        $path = $dir . '/' . $node;
        if (is_link($path)) {
            unlink($path);
        } elseif (is_dir($path)) {
            mock_test_theme_template_override_test_rrmdir($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

beforeEach(function (): void {
    if (! is_file(MOCK_TEST_THEME_TEMPLATE_OVERRIDE_TEST_ZIP)) {
        Assert::markTestSkipped(MOCK_TEST_THEME_TEMPLATE_OVERRIDE_TEST_ZIP . ' not found -- sibling porting-catalog repo not checked out.');
    }

    $projectRoot = rtrim((string) realpath('.'), '/');

    $this->root = sys_get_temp_dir() . '/mock_test_theme_template_override_test_' . bin2hex(random_bytes(8));
    mkdir($this->root, 0o777, true);

    $zip = new ZipArchive();
    if ($zip->open(MOCK_TEST_THEME_TEMPLATE_OVERRIDE_TEST_ZIP) !== true) {
        Assert::fail('Could not open ' . MOCK_TEST_THEME_TEMPLATE_OVERRIDE_TEST_ZIP);
    }
    $zip->extractTo($this->root);
    $zip->close();

    // ThemeChain::resolve()'s own real parent-chain walk needs a real
    // sibling default/ theme directory next to MockTestTheme/ under the
    // same root, exactly like a real themes/ directory has both side by
    // side -- symlinked, not copied, so afterEach() below never recurses
    // into (and deletes) the real source.
    symlink($projectRoot . '/themes/default', $this->root . '/default');

    $this->realProjectDataDirPreexisted = is_dir($projectRoot . '/data');

    // Kernel boots against the *real* project root (matching
    // ModusThemeIntegrationTest.php's own pattern, not
    // LatteBlockInheritanceCrossDirectoryTest.php's) -- MockTestTheme's
    // own layout.latte/index.latte reach default via
    // {layout $ROOT_PATH . 'themes/default/template/...'}, an absolute
    // path anchored at Paths::root, which must therefore still be the
    // real root (its own real themes/default exists there at that exact
    // relative path; this test's own flat, themes/-less temp root does
    // not). Only $this->root -- passed as setTheme()'s own separate
    // $root param below, entirely independent of Paths::root -- needs to
    // be the temp directory, for ThemeChain::resolve()'s own dirs walk.
    Kernel::reset();
    Kernel::boot(Paths::fromRoot($projectRoot . '/'));
    CurrentConfigTestFactory::get()->dataLocation = 'data/';
    CurrentConfigTestFactory::get()->dataDirChecked = '1';
    CurrentUserTestFactory::get()->attachGlobals();
});

afterEach(function (): void {
    mock_test_theme_template_override_test_rrmdir($this->root);
    // Kernel boots against the real project root above (see its own
    // comment), so LatteEngine::defaultCacheDir()'s own
    // dataLocation-relative Latte compile-cache dir lands there too, not
    // in a throwaway temp dir -- only remove it if this test is the one
    // that created it (never touch a real, pre-existing data/ directory).
    if (! $this->realProjectDataDirPreexisted) {
        mock_test_theme_template_override_test_rrmdir(rtrim((string) realpath('.'), '/') . '/data');
    }
    CurrentUserTestFactory::get()->reset();
    CurrentConfigTestFactory::get()->reset();
    Kernel::reset();
});

test('a real, packaged theme\'s own layout.latte override actually runs for a real page, through the real ThemeChain-built directory chain', function (): void {
    mock_test_theme_template_override_test_lang()->setLangInfo(['code' => 'en', 'direction' => 'ltr']);

    $t = TemplateTestFactory::build($this->root, 'MockTestTheme', 'template');

    // default/template/index.latte's own real body reads dozens of
    // ambient vars a real GalleryController normally assigns -- this
    // test drives Template::parse() directly, with none of that
    // context, on purpose: it exists to prove the *override chain*
    // resolves to this real, packaged theme's own layout.latte, not to
    // exercise a full page render. Only the handful of vars actually
    // dereferenced in a way that hard-throws even under plain PHP (an
    // object method call on null, or Latte's own CachingIterator-backed
    // {foreach}, used for a $iterator->first/->last-aware loop) get a
    // real value here; every other undeclared var in layout.latte's own
    // huge cross-page varType union is left alone and its warning
    // suppressed below, matching plain PHP's own "undefined variable"
    // behavior (null, not fatal) rather than PHPUnit's stricter
    // warnings-as-failures default.
    $t->assignContext(new MockTestThemeTemplateOverrideTestContext([
        'imageDerivatives' => [],
        'pluginIndexActions' => [],
        'tagSearchResults' => [],
        'thumbNavbar' => Navbar::none(),
    ]));

    set_error_handler(static fn (): bool => true);
    try {
        $output = $t->parse('index.latte');
    } finally {
        // restore_error_handler(), not set_error_handler($previous) --
        // pops PHP's own internal handler stack the way PHPUnit's own
        // "did this test clean up its error handlers" check expects,
        // rather than merely re-installing the previous callable.
        restore_error_handler();
    }

    expect($output)
        ->toContain('<!-- MockTestTheme layout.latte override applied -->')
        ->not->toContain('id="theHeader"');
});
