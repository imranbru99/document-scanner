<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanDoc extends Model
{
    protected $table = 'scan_docs';

    protected $fillable = ['title', 'pages', 'filed_to', 'readable'];

    protected $casts = ['readable' => 'boolean'];
}
