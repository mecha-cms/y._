✨ Layout for [Mecha](https://github.com/mecha-cms/mecha)
=========================================================

![Code Size](https://img.shields.io/github/languages/code-size/mecha-cms/y._?color=%23444&style=for-the-badge)

This is an implementation of the `x.layout.use` state to load a layout dynamically per page.

### Usage

First, install layouts that you want to load dynamically. Make sure that the folder name does not start with a dot,
while the `index.php` file does:

~~~ txt
.\
├── boot\
│   ├── kernel\
│   ├── plug\
│   ├── y\
│   │   ├── .layout-0\ ← ignored!
│   │   ├── .layout-1\ ← ignored!
│   │   ├── .layout-2\ ← ignored!
│   │   ├── _\ ← you are here
│   │   │   ├── …
│   │   │   └── index.php
│   │   ├── layout-3\ ✔
│   │   │   ├── …
│   │   │   └── .index.php
│   │   ├── layout-4\ ✔
│   │   │   ├── …
│   │   │   └── .index.php
│   │   └── layout-5\ ✔
│   │       ├── …
│   │       └── .index.php
├── lot\
│   ├── …
│   └── page\
├── …
├── index.php
├── state.php
└── …
~~~

As shown above, the layouts `layout-3`, `layout-4`, and `layout-5` are available for dynamic loading.

Open the `.\boot\y\_\state.php` file, then specify the layout name that you want to load by default:

~~~ php
<?php

return [
    'use' => 'layout-5'
];
~~~

### Methods

There are two methods to load a different layout than the one specified in the state file:

#### Via Cookie

Create a mechanism that sets a cookie with a `layout.use` key. The value of the key will be used as the selected layout:

~~~ phtml
<?php

if ('POST' === $_SERVER['REQUEST_METHOD']) {
    cookie('layout.use', $_POST['use'] ?? null);
    kick($link->path);
}

?>
<form method="post">
  <p role="group">
    <select name="use">
      <option value="">
        (reset)
      </option>
      <option value="layout-3">
        Layout 3
      </option>
      <option value="layout-4">
        Layout 4
      </option>
      <option value="layout-5">
        Layout 5
      </option>
    </select>
    <button type="submit">
      <?= i('Use'); ?>
    </button>
  </p>
</form>
~~~

#### Via Page

Add a `layout` property to a page. The value of the `use` key will be used as the selected layout:

~~~ yaml
title: Page Title
description: Page description.
layout:
  use: layout-3
type: Markdown
content: |

  Lorem ipsum dolor sit amet.
~~~