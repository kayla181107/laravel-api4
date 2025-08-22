<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,
            'nama'  => $this->name, // ubah name jadi nama
            'email' => $this->email,
            'kelas' => $this->kelas ? [
                'id'         => $this->kelas->id,
                'nama_kelas' => $this->kelas->nama_kelas,
                'deskripsi'  => $this->kelas->deskripsi
            ] : null
        ];
    }
}
