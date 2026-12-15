<?php 
$__sections = [];
function section($name) {
    global $__sections;
    ob_start();
    $__sections['__current'] = $name;
}

function end_section() {
    global $__sections;
    $name = $__sections['__current'] ?? null;
    if ($name) {
        $__sections[$name] = ($__sections[$name] ?? '') . ob_get_clean();
        unset($__sections['__current']);
    }
}

function yield_section($name) {
    global $__sections;
    echo $__sections[$name] ?? '';
}