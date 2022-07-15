<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Elasticquent\ElasticquentTrait;

class Article extends Model
{
    use HasFactory;
    use ElasticquentTrait;

    protected $fillable = ['title', 'body'];

    protected $mappingProperties = array(
        'title' => array(
            'type' => 'string',
            'analyzer' => 'standard'
        ),
        'body' => array(
            'type' => 'string',
            'analyzer' => 'standard'
        )
    );
}
