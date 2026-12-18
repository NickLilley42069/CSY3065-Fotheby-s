<?php

function startTemplate()
{
    ob_start();
}

function endTemplate($pageTitle)
{
    $content = ob_get_clean();

    require __DIR__ . "/layout.php";
}