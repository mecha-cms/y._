<?php namespace y\_;

if (\is_string(\State::get('x.layout.use'))) {
    return;
}

if ($part = \x\page\part($path = \trim($link->path ?? $state->home ?? 'index', '/'))) {
    $path = \substr($path, 0, -\strlen('/' . $part));
}

$at = '{#,}' . \strtr($path, ['/' => '/{#,}']);
$page = new \Page(\exist(\LOT . \D . 'page' . \D . $at . '.{' . \x\page\x() . '}', 1) ?: []);

$folder = __DIR__ . \D . '..';

if (!\is_string($use = $page->layout['use'] ?? \cookie('layout.use') ?? $state->y->_->use ?? 0) || "" === $use) {
    foreach (\glob($folder . \D . '*' . \D . '.index.php', \GLOB_NOSORT) as $f) {
        $use = \basename(\dirname($f));
        break;
    }
}

\State::set('x.layout.use', $use = \basename($use));

if (\is_file($f = $folder . \D . $use . \D . 'state.php')) {
    \State::set('y.' . \strtr($use, ['.' => "\\."]), require $f);
}

if (\is_file($f = $folder . \D . $use . \D . '.index.php')) {
    require $f;
}