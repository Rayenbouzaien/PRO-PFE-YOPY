<?php
$router->get('/auth/register', 'AuthController@register');
$router->post('/auth/register', 'AuthController@register');