<?php
if (!function_exists('user_logined')) {
    function user_logined(){
        return session()->get('admin_logined') ?? null;
    }
}