<?php
use Illuminate\Support\Facades\Schema;
if (!function_exists('schema')) {
    function schema() { return app('db.schema'); }
}
