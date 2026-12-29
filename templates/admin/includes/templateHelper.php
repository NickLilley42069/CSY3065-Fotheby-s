<?php

function startTemplate()
{
    ob_start();
}

function endTemplate($pageTitle, $showNav = true)
{
    $content = ob_get_clean();

    require __DIR__ . '/layout.php';
}