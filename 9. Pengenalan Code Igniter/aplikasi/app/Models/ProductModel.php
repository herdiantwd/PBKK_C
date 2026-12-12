<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model
{
    protected $table = 'products';
    protected $returnType = 'array';
    protected $allowedFields = ['name','category','description','price','stock','image','badge'];
    public function catalog(string $keyword, string $category, string $sort): array
    {
        if ($keyword !== '') {
            $this->groupStart()->like('name', $keyword)->orLike('description', $keyword)->groupEnd();
        }
        if ($category !== '') { $this->where('category', $category); }
        match ($sort) {
            'termurah' => $this->orderBy('price', 'ASC'),
            'termahal' => $this->orderBy('price', 'DESC'),
            'nama' => $this->orderBy('name', 'ASC'),
            default => $this->orderBy('id', 'ASC'),
        };
        return $this->findAll();
    }
}
