<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;
    protected $fillable = ['original_name', 'path', 'extension', 'size'];

public function user()
{
    return $this->belongsTo(User::class);
}

public function icon(): string{
    return match ($this->extension){
        'pdf' => 'bi-file-earmark-pdf text-danger',
        'doc', 'docx' => 'bi-file-earmark-word text-primary',
        'xls', 'xlsx', 'csv' => 'bi-file-earmark-excel text-success',
        'ppt', 'pptx' => 'bi-file-earmark-ppt text-warning',
        'jpg', 'jpeg', 'png', 'gif', 'svg', 'webp' => 'bi-file-earmark-image text-info',
        'zip', 'rar', '7z' => 'bi-file-earmark-zip text-secondary',
        'txt' => 'bi-file-earmark-text',
        default => 'bi-file-earmark',
    };
}

}
