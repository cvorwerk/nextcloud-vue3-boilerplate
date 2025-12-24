<?php
declare(strict_types=1);

use OCP\Util;

// Loads compiled JS and CSS (name must match vite.config.js)
Util::addScript('todo_boilerplate', 'todo_boilerplate-main');
Util::addStyle('todo_boilerplate', 'style');
?>

<div id="content" class="app-todo_boilerplate">
</div>
