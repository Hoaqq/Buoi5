<?php

namespace App\Models\Article;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

public function resolveRouteBinding($value, $field = null)
{
    // Giả lập dữ liệu, thực tế sau này sẽ dùng Article::findOrFail($value)
    $mockArticles = [
        1 => ['id' => 1, 'title' => 'Giới thiệu Laravel 12'],
        2 => ['id' => 2, 'title' => 'Blade Components'],
        3 => ['id' => 3, 'title' => 'Validation & Form'],
    ];

    if (isset($mockArticles[$value])) {
        $article = new self();
        $article->id = $mockArticles[$value]['id'];
        $article->title = $mockArticles[$value]['title'];
        return $article;
    }

    abort(404); // không tìm thấy
}
}