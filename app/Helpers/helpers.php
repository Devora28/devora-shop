<?php
if(!function_exists("normalizeMobile")){
    function normalizeMobile($mobile){
        $mobile = preg_replace('/\D/', '', $mobile);
        if (str_starts_with($mobile, '0098')) {
            $mobile = substr($mobile, 4);
        } elseif (str_starts_with($mobile, '98')) {
            $mobile = substr($mobile, 2);
        }
        if (str_starts_with($mobile, '9')) {
            $mobile = '0' . $mobile;
        }
        if (!preg_match('/^09\d{9}$/', $mobile)) {
            return null;
        }
        return $mobile;
    }
}
