<?php
function usuario_logueado()
{
    return [
        'id'        => session()->get('usuario_id'),
        'rol'       => session()->get('usuario_rol'),
        'tenant_id' => session()->get('tenant_id'),
    ];
}
