<?php

namespace App\Repositories;

use App\Models\Material;

class MaterialRepository
{
    public function getAll()
    {
         return Material::with([
        'category',
        'transactions'])->orderBy('material_name')->get();
    }

    public function find($id)
    {
        return Material::findOrFail($id);
    }

    public function create(array $data)
    {
        return Material::create($data);
    }

    public function update($id, array $data)
    {
        $material = $this->find($id);
        $material->update($data);

        return $material;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function getByCategory($categoryId)
    {
         return Material::where('category_id',$categoryId)
                    ->orderBy('material_name')
                    ->get();
    }
}