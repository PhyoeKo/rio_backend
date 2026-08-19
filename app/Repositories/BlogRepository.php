<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Repositories\BaseRepository;

class BlogRepository extends BaseRepository
{
    public function __construct(Blog $model)
    {
        $this->model = $model;
    }

    public function index()
    {
       $res = $this->getPaginated();
       return $res;
    }

    public function getByCategoryPaginated($categoryId = null)
    {
        $query = $this->model->orderBy('id', 'DESC');
        if ($categoryId) {
            $query->where('blog_category_id', $categoryId);
        }
        return $query->paginate(config('enums.itemPerPage'));
    }

    public function show($id)
    {
       $res = $this->getById($id);
       return $res;
    }
}