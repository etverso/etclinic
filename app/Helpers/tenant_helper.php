<?php

if (!function_exists('tenant_id')) {
    function tenant_id()
    {
        return session()->get('tenant_id');
    }
}
