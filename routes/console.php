<?php

use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('worksmost:about', function () {
    $this->comment('WorksMost application foundation');
})->purpose('Display WorksMost project information');
