<?php

namespace app;

class Alert
{
public static function PrintMessege($message, $type)
{
if ($type == 'success') {
    echo '<div style="text-align: center; margin-bottom:0;" class="alert-success" role="alert">' . $message . '</div>';
} 
else {
    echo '<div style="text-align: center; margin-bottom:0;" class="alert-danger" role="alert">' . $message . '</div>';}
}}