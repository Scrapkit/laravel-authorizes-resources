<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\AltModels;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';

    protected $guarded = [];
}
