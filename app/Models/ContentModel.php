<?php

namespace App\Models;

use CodeIgniter\Model;

class ContentModel extends Model
{
    protected $table = 'content_items';
    protected $allowedFields = ['type', 'category', 'sort_order', 'title', 'slug', 'excerpt', 'body', 'fields', 'cover_image', 'cover_alt', 'cover_focus', 'seo_title', 'seo_description', 'status', 'is_featured', 'published_at'];
    protected $useTimestamps = true;
}
