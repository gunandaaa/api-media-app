<?php

namespace App\Repositories;

use App\Models\Media;

class MediaRepository
{
    public function getAll()
    {
        return Media::with(['mahasiswa', 'kategori'])->get();
    }

    public function getById($id)
    {
        return Media::with(['mahasiswa', 'kategori'])->find($id);
    }

    public function store($data)
    {
        $media = new Media();
        $media->fill($data);
        $media->save();

        return $media;
    }

    public function update($id, $data)
    {
        $media = Media::find($id);

        if (!$media) {
            return false;
        }

        $media->fill($data);
        return $media->save();
    }

    public function delete($id)
    {
        $media = Media::find($id);

        if (!$media) {
            return false;
        }

        return $media->delete();
    }
}